const toggle = document.querySelector('.menu-toggle');
const mobile = window.matchMedia('(max-width: 700px)');
function setMenu(open) {
  toggle.setAttribute('aria-expanded', String(open));
}
toggle.addEventListener('click', () => {
  setMenu(toggle.getAttribute('aria-expanded') !== 'true');
});
document.addEventListener('keydown', event => {
  if (event.key === 'Escape' && mobile.matches && toggle.getAttribute('aria-expanded') === 'true') {
    setMenu(false);
    toggle.focus();
  }
});
mobile.addEventListener('change', () => setMenu(false));
