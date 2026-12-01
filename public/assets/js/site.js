(() => {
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
})();
