document.addEventListener('DOMContentLoaded', function () {
  const menuToggle = document.getElementById('menuToggle');
  const mobileNav = document.getElementById('mobileNav');
  const searchToggle = document.getElementById('searchToggle');
  const mobileSearch = document.getElementById('mobileSearch');

  menuToggle.addEventListener('click', function () {
    mobileNav.classList.toggle('is-active');
    menuToggle.setAttribute('aria-expanded', mobileNav.classList.contains('is-active'));
  });

  searchToggle.addEventListener('click', function () {
    mobileSearch.classList.toggle('is-active');
    searchToggle.setAttribute('aria-expanded', mobileSearch.classList.contains('is-active'));
  });
});