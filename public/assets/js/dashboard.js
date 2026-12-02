/**
 * Dashboard helpers: confirmations, copy to clipboard and printing.
 *
 * @author abdullah
 */
(() => {
  document.querySelectorAll('[data-toggle]').forEach((button) => {
    button.addEventListener('click', () => document.querySelector(button.dataset.toggle).classList.toggle('is-open'));
  });

  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
  });

  document.querySelectorAll('[data-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(button.dataset.copy);
        button.textContent = 'تم النسخ';
      } catch {
        window.prompt('انسخ الرابط', button.dataset.copy);
      }
    });
  });

  document.querySelectorAll('[data-print]').forEach((button) => button.addEventListener('click', () => window.print()));
})();
