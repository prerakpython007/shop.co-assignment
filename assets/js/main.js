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

  // Mobile search toggle — closes nav first, then opens search
  if (searchToggle && mobileSearch) {
    searchToggle.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      mobileNav.classList.remove('is-active');
      mobileSearch.classList.toggle('is-active');
    });

    document.addEventListener('click', function (e) {
      if (mobileSearch.classList.contains('is-active')) {
        if (!searchToggle.contains(e.target) && !mobileSearch.contains(e.target)) {
          mobileSearch.classList.remove('is-active');
        }
      }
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

  // View more — expand hidden products in place
  var viewMoreBtn = document.getElementById('viewMoreBtn');
  if (viewMoreBtn) {
    viewMoreBtn.addEventListener('click', function () {
      var arrivalsSection = document.querySelector('.new-arrivals');
      arrivalsSection.classList.toggle('is-expanded');
      viewMoreBtn.textContent = arrivalsSection.classList.contains('is-expanded') ? 'Show less' : 'View more';
      if (arrivalsSection.classList.contains('is-expanded')) {
        arrivalsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  }

  // Live product search
  var searchInput = document.querySelector('.shopco-search-input');
  var searchResults = document.getElementById('searchResults');

  if (searchInput && searchResults) {
    var searchTimeout;

    searchInput.addEventListener('input', function () {
      var query = this.value.trim();

      clearTimeout(searchTimeout);

      if (query.length < 2) {
        searchResults.classList.remove('is-active');
        searchResults.innerHTML = '';
        return;
      }

      searchTimeout = setTimeout(function () {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', shopco.ajax_url + '?action=shopco_product_search&q=' + encodeURIComponent(query), true);
        xhr.onload = function () {
          if (xhr.status === 200) {
            var results = JSON.parse(xhr.responseText);
            renderSearchResults(results);
          }
        };
        xhr.send();
      }, 300);
    });

    function renderSearchResults(results) {
      if (results.length === 0) {
        searchResults.innerHTML = '<div class="shopco-search-no-results">No products found</div>';
        searchResults.classList.add('is-active');
        return;
      }

      var html = '';
      results.forEach(function (product) {
        html += '<a href="' + product.url + '" class="shopco-search-result-item">';
        if (product.image) {
          html += '<img src="' + product.image + '" alt="">';
        } else {
          html += '<img src="data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 40 40\'%3E%3Crect fill=\'%23f0f0f0\' width=\'40\' height=\'40\'/%3E%3C/svg%3E" alt="">';
        }
        html += '<span>' + product.title + '</span>';
        if (product.price) {
          html += '<span style="margin-left:auto;font-weight:700;">' + product.price + '</span>';
        }
        html += '</a>';
      });

      searchResults.innerHTML = html;
      searchResults.classList.add('is-active');
    }

    // Close search results when clicking outside
    document.addEventListener('click', function (e) {
      if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
        searchResults.classList.remove('is-active');
      }
    });

    // Close on escape key
    searchInput.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        searchResults.classList.remove('is-active');
        searchInput.blur();
      }
    });
  }
});
