(function () {
  'use strict';
  var toggle = document.querySelector('.webhoda-menu-toggle');
  var navigation = document.getElementById('webhoda-primary-navigation');
  if (!toggle || !navigation) return;
  function setOpen(open) {
    navigation.classList.toggle('webhoda-menu-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'بستن فهرست' : 'باز کردن فهرست');
  }
  toggle.addEventListener('click', function () {
    setOpen(toggle.getAttribute('aria-expanded') !== 'true');
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      setOpen(false);
      toggle.focus();
    }
  });
  window.matchMedia('(max-width: 900px)').addEventListener('change', function (event) {
    if (!event.matches) setOpen(false);
  });
  toggle.parentElement.classList.add('menu-enhanced');
}());
