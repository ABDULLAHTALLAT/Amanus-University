/**
 * Public website behaviour: mobile menu, single open drop-down and tab switcher.
 * No inline scripts are used anywhere because the CSP only allows files from this origin.
 *
 * @author abdullah
 */
(() => {
  // Buttons with data-toggle="#id" open or close the element with that id (mobile menu).
  document.querySelectorAll('[data-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
      const open = document.querySelector(button.dataset.toggle).classList.toggle('is-open');
      button.setAttribute('aria-expanded', String(open));
    });
  });

  // Only one drop-down stays open; clicking elsewhere or pressing Escape closes it.
  const drops = [...document.querySelectorAll('.drop')];
  const closeOthers = (keep) => drops.forEach((drop) => { if (drop !== keep) drop.open = false; });
  document.addEventListener('click', (event) => closeOthers(event.target.closest('.drop')));
  document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeOthers(null); });

  // Tab switcher (mission / vision). Without JavaScript every panel simply stays visible.
  document.querySelectorAll('[data-tabs]').forEach((group) => {
    const buttons = [...group.querySelectorAll('[data-tab-target]')];
    const panels = [...group.querySelectorAll('[data-tab-panel]')];

    const show = (name) => {
      buttons.forEach((b) => b.setAttribute('aria-selected', String(b.dataset.tabTarget === name)));
      panels.forEach((p) => { p.hidden = p.dataset.tabPanel !== name; });
    };

    buttons.forEach((button) => button.addEventListener('click', () => show(button.dataset.tabTarget)));
    if (buttons.length) show(buttons[0].dataset.tabTarget);
  });
})();
