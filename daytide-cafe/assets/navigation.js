(function () {
  const btn = document.querySelector('.nav-toggle');
  const nav = document.getElementById('cafe-nav');
  if (!btn || !nav) return;
  const phone = window.matchMedia('(max-width: 760px)');
  function set(open) {
    btn.hidden = !phone.matches;
    btn.setAttribute('aria-expanded', String(open));
    nav.hidden = phone.matches && !open;
  }
  btn.addEventListener('click', () => set(nav.hidden));
  nav.addEventListener('click', e => { if (e.target.closest('a')) set(false); });
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && phone.matches && !nav.hidden) { set(false); btn.focus(); }
  });
  if (phone.addEventListener) phone.addEventListener('change', () => set(false));
  else phone.addListener(() => set(false));
  set(false);
}());
