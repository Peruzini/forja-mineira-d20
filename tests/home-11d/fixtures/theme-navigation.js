(() => {
  const button = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#menu-principal');
  if (!button || !nav) return;
  document.documentElement.classList.add('js');
  const narrow = matchMedia('(max-width: 600px)');
  const reset = () => { nav.hidden = narrow.matches; button.setAttribute('aria-expanded', String(!nav.hidden)); };
  button.addEventListener('click', () => { nav.hidden = !nav.hidden; button.setAttribute('aria-expanded', String(!nav.hidden)); });
  nav.addEventListener('click', event => { if (narrow.matches && event.target.closest('a')) reset(); });
  document.addEventListener('keydown', event => { if(event.key === 'Escape' && narrow.matches && !nav.hidden) { reset(); button.focus(); } });
  narrow.addEventListener('change', reset);
  reset();
})();
