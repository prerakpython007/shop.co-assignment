document.addEventListener('DOMContentLoaded', function () {
  var menuToggle = document.getElementById('menuToggle');
  var mobileNav = document.getElementById('mobileNav');
  var searchToggle = document.getElementById('searchToggle');
  var mobileSearch = document.getElementById('mobileSearch');
  var arrivalsGrid = document.querySelector('.new-arrivals__grid');
  var scrollHint = document.querySelector('.new-arrivals__scroll-hint');

  // Mobile menu toggle
  if (menuToggle && mobileNav) {
    menuToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      mobileNav.classList.toggle('is-active');
    });

    // Close when clicking outside
    document.addEventListener('click', function (e) {
      if (mobileNav.classList.contains('is-active')) {
        if (!menuToggle.contains(e.target) && !mobileNav.contains(e.target)) {
          mobileNav.classList.remove('is-active');
        }
      }
    });
  }

  // Mobile search toggle
  if (searchToggle && mobileSearch) {
    searchToggle.addEventListener('click', function () {
      mobileSearch.classList.toggle('is-active');
    });
  }

  // Sub-menu toggle on mobile
  var parentItems = document.querySelectorAll('.menu-item-has-children > a');
  parentItems.forEach(function (link) {
    link.addEventListener('click', function (e) {
      var subMenu = this.parentElement.querySelector('.sub-menu');
      if (subMenu) {
        e.preventDefault();
        e.stopPropagation();
        subMenu.classList.toggle('is-open');
        this.parentElement.classList.toggle('is-open');
      }
    });
  });

  // Hide swipe hint on first scroll
  if (arrivalsGrid && scrollHint) {
    var swiped = false;
    arrivalsGrid.addEventListener('scroll', function () {
      if (!swiped && arrivalsGrid.scrollLeft > 10) {
        swiped = true;
        scrollHint.classList.add('is-hidden');
      }
    }, { passive: true });
  }
});
