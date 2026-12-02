(() => {
  const button = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#primary-navigation');
  if (!button || !nav) return;
  button.addEventListener('click', () => {
    const open = button.getAttribute('aria-expanded') === 'true';
    button.setAttribute('aria-expanded', String(!open));
    nav.classList.toggle('is-open', !open);
  });
  nav.addEventListener('click', (event) => {
    if (event.target.closest('a')) {
      button.setAttribute('aria-expanded', 'false');
      nav.classList.remove('is-open');
      nav.querySelectorAll('details').forEach((item) => { item.open = false; });
    }
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      const focusedSubmenu = document.activeElement.closest('details[open]');
      nav.querySelectorAll('details[open]').forEach((item) => { item.open = false; });
      if (focusedSubmenu) focusedSubmenu.querySelector('summary').focus();
      if (button.getAttribute('aria-expanded') === 'true') {
        button.setAttribute('aria-expanded', 'false');
        nav.classList.remove('is-open');
        button.focus();
      }
    }
  });
})();
