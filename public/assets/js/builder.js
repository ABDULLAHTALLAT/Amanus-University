/**
 * Visual page builder: sections > columns > widgets with a live server-rendered preview.
 *
 * @author abdullah
 */
/* Visual page builder: sections > columns > widgets, with a live server-rendered preview. */
(() => {
  const config = JSON.parse(document.getElementById('builder-config').textContent);
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  const $ = (selector) => document.querySelector(selector);
  const frame = $('#preview');
  const inspector = $('#inspector');
  const media = [...config.media];

  let blocks = Array.isArray(config.blocks) ? config.blocks : [];
  let selected = null; // { kind: 'section' | 'widget', id }
  let drag = null; // { type } for a new widget, { id } for a move
  let past = [];
  let future = [];
  let snapshot = JSON.stringify(blocks);
  let savedState = snapshot;
  let renderTimer;
  let historyTimer;
  let renderToken = 0;

  const uid = () => Array.from(crypto.getRandomValues(new Uint8Array(10)), (n) => (n % 36).toString(36)).join('');
  const clone = (value) => JSON.parse(JSON.stringify(value));
  const el = (tag, props = {}, ...children) => {
    const node = Object.assign(document.createElement(tag), props);
    node.append(...children);
    return node;
  };
  const button = (label, onClick, className = '') => el('button', { type: 'button', textContent: label, className, onclick: onClick });
  const notify = (message) => { $('#notice').textContent = message; };

  /* ---------- model helpers ---------- */
  const defaults = (fields) => Object.fromEntries(Object.entries(fields).map(([name, field]) => [name, field[2]]));
  const newWidget = (type) => ({ id: uid(), type, props: defaults(config.widgets[type].fields) });
  const newSection = (count) => ({ id: uid(), settings: defaults(config.section), columns: Array.from({ length: count }, () => []) });

  function findWidget(id) {
    for (const section of blocks) {
      for (const column of section.columns) {
        const index = column.findIndex((widget) => widget.id === id);
        if (index !== -1) return { section, column, index, widget: column[index] };
      }
    }
    return null;
  }

  /* ---------- history ---------- */
  function commit() {
    clearTimeout(historyTimer);
    const current = JSON.stringify(blocks);
    if (current === snapshot) return;
    past.push(snapshot);
    if (past.length > 60) past.shift();
    future = [];
    snapshot = current;
    updateHistoryButtons();
  }

  function travel(from, to) {
    commit();
    if (!from.length) return;
    to.push(snapshot);
    snapshot = from.pop();
    blocks = JSON.parse(snapshot);
    updateHistoryButtons();
    drawInspector();
    render();
  }

  function updateHistoryButtons() {
    $('#undo').disabled = !past.length;
    $('#redo').disabled = !future.length;
  }

  /** Structural change: record, redraw preview and inspector. */
  function changed() {
    commit();
    drawInspector();
    render();
  }

  /** Typing: debounce so that one edit is one undo step. */
  function typed() {
    clearTimeout(historyTimer);
    historyTimer = setTimeout(commit, 600);
    clearTimeout(renderTimer);
    renderTimer = setTimeout(render, 350);
  }

  /* ---------- server ---------- */
  async function request(url, method, body) {
    const isForm = body instanceof FormData;
    const response = await fetch(url, {
      method,
      credentials: 'same-origin',
      headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json', ...(isForm ? {} : { 'Content-Type': 'application/json' }) },
      body: isForm ? body : JSON.stringify(body),
    });
    if (!response.ok) {
      const data = await response.json().catch(() => ({}));
      const expired = response.status === 419 || response.status === 401;
      throw new Error(expired ? 'انتهت الجلسة. سجّل الدخول في تبويب آخر ثم أعد تحميل المحرر.' : data.message || `خطأ ${response.status}`);
    }
    return response.json();
  }

  async function render() {
    const doc = frame.contentDocument;
    const canvas = doc && doc.getElementById('canvas');
    if (!canvas) return;
    const token = ++renderToken;
    try {
      const data = await request(config.urls.render, 'POST', { blocks });
      if (token !== renderToken) return; // a newer render is on its way
      const scroll = frame.contentWindow.scrollY;
      canvas.innerHTML = data.html.trim() || '<p class="canvas-empty">الصفحة فارغة. أضف قسماً من لوحة العناصر.</p>';
      frame.contentWindow.scrollTo({ top: scroll, behavior: 'instant' });
      highlight();
    } catch (error) {
      notify(error.message);
    }
  }

  async function persist(url, method) {
    commit();
    notify('جارٍ الحفظ...');
    const sent = JSON.stringify(blocks);
    try {
      const data = await request(url, method, { blocks });
      savedState = sent;
      notify(data.message);
    } catch (error) {
      notify(error.message);
    }
  }

  /* ---------- selection ---------- */
  function select(kind, id) {
    selected = kind ? { kind, id } : null;
    showTab('settings');
    drawInspector();
    highlight();
  }

  function highlight() {
    const doc = frame.contentDocument;
    doc.querySelectorAll('.is-selected').forEach((node) => node.classList.remove('is-selected'));
    if (selected) doc.querySelector(`[data-${selected.kind}="${selected.id}"]`)?.classList.add('is-selected');
  }

  /* ---------- inspector ---------- */
  function drawInspector() {
    inspector.replaceChildren();
    if (!selected) {
      inspector.append(el('p', { className: 'hint', textContent: 'اضغط على أي عنصر أو قسم في الصفحة لتعديله. اضغط مرتين على العنوان لتعديله مباشرة.' }));
      return;
    }
    if (selected.kind === 'widget') {
      const found = findWidget(selected.id);
      if (!found) { selected = null; drawInspector(); return; }
      const definition = config.widgets[found.widget.type];
      inspector.append(el('h2', { textContent: definition.label }), widgetTools(found));
      drawFields(definition.fields, found.widget.props);
      inspector.append(el('div', { className: 'tools' }, button('إعدادات القسم', () => select('section', found.section.id))));
      return;
    }
    const index = blocks.findIndex((section) => section.id === selected.id);
    if (index === -1) { selected = null; drawInspector(); return; }
    inspector.append(el('h2', { textContent: 'إعدادات القسم' }), sectionTools(index), columnPicker(blocks[index]));
    drawFields(config.section, blocks[index].settings);
  }

  function widgetTools({ column, index, widget }) {
    const swap = (offset) => {
      const target = index + offset;
      if (target < 0 || target >= column.length) return;
      [column[index], column[target]] = [column[target], column[index]];
      changed();
    };
    return el('div', { className: 'tools' },
      button('للأعلى', () => swap(-1)),
      button('للأسفل', () => swap(1)),
      button('تكرار', () => { const copy = { ...clone(widget), id: uid() }; column.splice(index + 1, 0, copy); selected.id = copy.id; changed(); }),
      button('حذف', () => { column.splice(index, 1); selected = null; changed(); }, 'danger'));
  }

  function sectionTools(index) {
    const section = blocks[index];
    const swap = (offset) => {
      const target = index + offset;
      if (target < 0 || target >= blocks.length) return;
      [blocks[index], blocks[target]] = [blocks[target], blocks[index]];
      changed();
    };
    const duplicate = () => {
      const copy = clone(section);
      copy.id = uid();
      copy.columns.flat().forEach((widget) => { widget.id = uid(); });
      blocks.splice(index + 1, 0, copy);
      selected.id = copy.id;
      changed();
    };
    return el('div', { className: 'tools' },
      button('للأعلى', () => swap(-1)),
      button('للأسفل', () => swap(1)),
      button('تكرار', duplicate),
      button('حذف القسم', () => {
        if (!window.confirm('حذف القسم وكل عناصره؟')) return;
        blocks.splice(index, 1);
        selected = null;
        changed();
      }, 'danger'));
  }

  function columnPicker(section) {
    const input = el('select', {}, ...[1, 2, 3, 4].map((n) => el('option', { value: n, textContent: n })));
    input.value = section.columns.length;
    input.onchange = () => {
      const count = Number(input.value);
      while (section.columns.length < count) section.columns.push([]);
      // Widgets from removed columns move into the last remaining one.
      while (section.columns.length > count) {
        const removed = section.columns.pop();
        section.columns[section.columns.length - 1].push(...removed);
      }
      changed();
    };
    return el('label', { className: 'field' }, 'عدد الأعمدة', input);
  }

  function drawFields(fields, values) {
    for (const [name, [type, label, , options]] of Object.entries(fields)) {
      const set = (value) => { values[name] = value; typed(); };
      inspector.append(control(type, label, values[name] ?? '', set, options));
    }
  }

  function control(type, label, value, set, options) {
    if (type === 'richtext') return richText(label, value, set);
    let input;
    if (type === 'select') {
      input = el('select', {}, ...Object.entries(options).map(([key, text]) => el('option', { value: key, textContent: text })));
    } else if (type === 'textarea' || type === 'lines') {
      input = el('textarea', { rows: type === 'lines' ? 6 : 3 });
    } else if (type === 'number') {
      input = el('input', { type: 'number', min: options[0], max: options[1] });
    } else if (type === 'color') {
      return colorControl(label, value, set);
    } else {
      input = el('input', { type: 'text', dir: type === 'url' || type === 'image' ? 'ltr' : 'auto' });
    }
    input.value = value;
    input.oninput = () => set(type === 'number' ? Number(input.value) : input.value);
    const wrapper = el('label', { className: 'field' }, label, input);
    return type === 'image' ? el('div', {}, wrapper, mediaPicker((url) => { input.value = url; set(url); })) : wrapper;
  }

  function colorControl(label, value, set) {
    const input = el('input', { type: 'color', value: value || '#10302a' });
    const state = el('small', { textContent: value || 'الافتراضي' });
    input.oninput = () => { state.textContent = input.value; set(input.value); };
    const reset = button('إلغاء اللون', () => { state.textContent = 'الافتراضي'; set(''); });
    return el('div', { className: 'field' }, label, el('div', { className: 'color-row tools' }, input, state, reset));
  }

  function mediaPicker(onPick) {
    const grid = el('div', { className: 'thumbs' });
    const addThumb = (url) => grid.append(el('button', { type: 'button', title: url, onclick: () => onPick(url) }, el('img', { src: url, alt: '' })));
    media.forEach(addThumb);
    const file = el('input', { type: 'file', accept: '.jpg,.jpeg,.png,.webp,.gif' });
    file.onchange = async () => {
      if (!file.files.length) return;
      const form = new FormData();
      form.append('file', file.files[0]);
      notify('جارٍ رفع الصورة...');
      try {
        const { url } = await request(config.urls.upload, 'POST', form);
        media.unshift(url);
        addThumb(url);
        onPick(url);
        notify('تم رفع الصورة');
      } catch (error) {
        notify(error.message);
      }
    };
    return el('div', { className: 'field' }, el('label', { className: 'upload' }, 'رفع صورة', file), grid);
  }

  function richText(label, value, set) {
    const body = el('div', { className: 'rich__body', contentEditable: 'true' });
    body.innerHTML = value; // content was sanitised on the server; CSP blocks inline handlers
    body.oninput = () => set(body.innerHTML);
    body.onpaste = (event) => {
      event.preventDefault();
      document.execCommand('insertText', false, event.clipboardData.getData('text/plain'));
    };
    const run = (command, argument) => { body.focus(); document.execCommand(command, false, argument); set(body.innerHTML); };
    const bar = el('div', { className: 'rich__bar' },
      button('عريض', () => run('bold')),
      button('مائل', () => run('italic')),
      button('قائمة', () => run('insertUnorderedList')),
      button('عنوان', () => run('formatBlock', 'h3')),
      button('فقرة', () => run('formatBlock', 'p')),
      button('رابط', () => { const url = window.prompt('الرابط', 'https://'); if (url) run('createLink', url); }),
      button('مسح التنسيق', () => run('removeFormat')));
    return el('div', { className: 'field' }, label, el('div', { className: 'rich' }, bar, body));
  }

  /* ---------- canvas events ---------- */
  function bindCanvas() {
    const doc = frame.contentDocument;
    const clearMarks = () => doc.querySelectorAll('.drop-before,.drop-after,.drop-into').forEach((n) => n.classList.remove('drop-before', 'drop-after', 'drop-into'));

    const dropTarget = (event) => {
      const column = event.target.closest?.('[data-column]');
      if (!column) return null;
      const items = [...column.querySelectorAll(':scope > [data-widget]')];
      const index = items.findIndex((item) => {
        const box = item.getBoundingClientRect();
        return event.clientY < box.top + box.height / 2;
      });
      return { column, items, index: index === -1 ? items.length : index };
    };

    doc.addEventListener('click', (event) => {
      if (event.target.isContentEditable) return;
      event.preventDefault(); // links and accordions must not act while editing
      const widget = event.target.closest('[data-widget]');
      const section = event.target.closest('[data-section]');
      if (widget) select('widget', widget.dataset.widget);
      else if (section) select('section', section.dataset.section);
    });

    // Inline text editing directly on the page.
    doc.addEventListener('dblclick', (event) => {
      const target = event.target.closest('[data-edit]');
      if (!target) return;
      const found = findWidget(target.closest('[data-widget]').dataset.widget);
      target.contentEditable = 'plaintext-only';
      target.closest('[data-widget]').draggable = false;
      target.focus();
      target.addEventListener('blur', () => {
        found.widget.props[target.dataset.edit] = target.innerText.trim();
        changed();
      }, { once: true });
    });

    doc.addEventListener('dragstart', (event) => {
      const widget = event.target.closest?.('[data-widget]');
      if (!widget) return;
      drag = { id: widget.dataset.widget };
      event.dataTransfer.setData('text/plain', drag.id);
    });

    doc.addEventListener('dragover', (event) => {
      const target = drag && dropTarget(event);
      if (!target) return;
      event.preventDefault();
      clearMarks();
      if (!target.items.length) target.column.classList.add('drop-into');
      else if (target.index < target.items.length) target.items[target.index].classList.add('drop-before');
      else target.items[target.items.length - 1].classList.add('drop-after');
    });

    doc.addEventListener('drop', (event) => {
      event.preventDefault();
      const target = drag && dropTarget(event);
      clearMarks();
      if (!target) return;
      const section = blocks.find((s) => s.id === target.column.closest('[data-section]').dataset.section);
      const column = section.columns[Number(target.column.dataset.column)];
      let index = target.index;
      let widget;
      if (drag.type) {
        widget = newWidget(drag.type);
      } else {
        const origin = findWidget(drag.id);
        if (!origin) return;
        if (origin.column === column && origin.index < index) index -= 1;
        [widget] = origin.column.splice(origin.index, 1);
      }
      column.splice(index, 0, widget);
      drag = null;
      selected = { kind: 'widget', id: widget.id };
      showTab('settings');
      changed();
    });

    doc.addEventListener('dragend', () => { drag = null; clearMarks(); });
    doc.addEventListener('keydown', shortcuts);
    render();
  }

  /* ---------- editor chrome ---------- */
  function showTab(name) {
    document.querySelectorAll('[data-tab]').forEach((t) => t.classList.toggle('is-active', t.dataset.tab === name));
    document.querySelectorAll('[data-pane]').forEach((p) => { p.hidden = p.dataset.pane !== name; });
  }

  function addToEnd(type) {
    // Clicking a widget (useful on touch screens) adds it to the selected place.
    let column;
    if (selected?.kind === 'widget') column = findWidget(selected.id)?.column;
    if (selected?.kind === 'section') column = blocks.find((s) => s.id === selected.id)?.columns[0];
    if (!column) {
      const section = newSection(1);
      blocks.push(section);
      [column] = section.columns;
    }
    const widget = newWidget(type);
    column.push(widget);
    selected = { kind: 'widget', id: widget.id };
    showTab('settings');
    changed();
  }

  for (const [type, definition] of Object.entries(config.widgets)) {
    const item = el('button', { type: 'button', draggable: true, onclick: () => addToEnd(type) },
      el('i', { textContent: definition.icon }), definition.label);
    item.ondragstart = (event) => { drag = { type }; event.dataTransfer.setData('text/plain', type); };
    $('#palette').append(item);
  }

  document.querySelectorAll('[data-tab]').forEach((t) => t.addEventListener('click', () => showTab(t.dataset.tab)));
  document.querySelectorAll('[data-add-section]').forEach((b) => b.addEventListener('click', () => {
    const section = newSection(Number(b.dataset.addSection));
    blocks.push(section);
    selected = { kind: 'section', id: section.id };
    changed();
  }));
  document.querySelectorAll('[data-device]').forEach((b) => b.addEventListener('click', () => {
    frame.style.width = b.dataset.device;
    document.querySelectorAll('[data-device]').forEach((other) => other.classList.toggle('is-active', other === b));
  }));

  $('#undo').addEventListener('click', () => travel(past, future));
  $('#redo').addEventListener('click', () => travel(future, past));
  $('#save').addEventListener('click', () => persist(config.urls.save, 'PUT'));
  $('#publish').addEventListener('click', () => persist(config.urls.publish, 'POST'));

  function shortcuts(event) {
    if (!(event.ctrlKey || event.metaKey)) return;
    const key = event.key.toLowerCase();
    if (key === 's') { event.preventDefault(); persist(config.urls.save, 'PUT'); return; }
    const typing = event.target.isContentEditable || /^(INPUT|TEXTAREA)$/.test(event.target.tagName);
    if (typing) return;
    if (key === 'z') { event.preventDefault(); travel(past, future); }
    if (key === 'y') { event.preventDefault(); travel(future, past); }
  }
  document.addEventListener('keydown', shortcuts);

  window.addEventListener('beforeunload', (event) => {
    if (JSON.stringify(blocks) !== savedState) event.preventDefault();
  });

  updateHistoryButtons();
  // The frame may already be loaded by the time this deferred script runs.
  const ready = () => frame.contentDocument?.getElementById('canvas');
  if (ready()) bindCanvas();
  else frame.addEventListener('load', bindCanvas, { once: true });
})();
