const form = document.querySelector('form');
const result = document.querySelector('#resultado');
form.addEventListener('submit', event => {
  event.preventDefault();
  result.value = Array.from(new FormData(form), ([label, value]) => value.trim() ? label + ': ' + value.trim() : '').filter(Boolean).join('\n');
  result.hidden = false;
  result.focus();
  result.select();
});
