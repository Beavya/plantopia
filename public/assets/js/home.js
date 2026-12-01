
document.addEventListener('DOMContentLoaded', () => {
  const menuBurger = document.querySelector('.header-burger');
  const menuBurgerClose = document.querySelector('.header-burger-close');
  const headerNav = document.querySelector('.header-nav');

  if (headerNav && menuBurger && menuBurgerClose) {
    menuBurger.addEventListener('click', () => {
      headerNav.classList.add('active');
      menuBurger.style.display = 'none';
    });

    menuBurgerClose.addEventListener('click', () => {
      headerNav.classList.remove('active');
      menuBurger.style.display = '';
    });

    headerNav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        headerNav.classList.remove('active');
        menuBurger.style.display = '';
      });
    });
  }

  const catalogSection = document.querySelector('#catalog');
  const resultsContainer = document.querySelector('.catalog-results');
  const searchForm = document.querySelector('.catalog-search-form');

  if (!catalogSection || !resultsContainer) {
    return;
  }

  const filterButtons = document.querySelectorAll('.catalog-filter button');

  const loadCatalog = (page = 1) => {
    const activeFilters = Array.from(document.querySelectorAll('.catalog-filter-item-active'))
      .map((btn) => btn.dataset.category)
      .filter((cat) => cat && cat !== 'all');

    const searchInput = document.querySelector('input[name="search"]');
    const searchValue = searchInput ? searchInput.value.trim() : '';

    const activeSort = document.querySelector('.sort-dropdown li.active');
    const sortValue = activeSort ? activeSort.dataset.sort : 'name';

    const params = new URLSearchParams();

    if (page > 1) {
      params.append('page', page);
    }

    activeFilters.forEach((cat) => params.append('category_id[]', cat));

    if (searchValue) {
      params.append('search', searchValue);
    }

    if (sortValue !== 'name') {
      params.append('sort', sortValue);
    }

    const url = `/?${params.toString()}`;

    fetch(url, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
      },
    })
      .then((response) => {
        if (!response.ok) {
          throw new Error('Ошибка загрузки');
        }

        return response.json();
      })
      .then((data) => {
        resultsContainer.innerHTML = data.html + data.pagination;
        catalogSection.scrollIntoView({ behavior: 'smooth' });
      })
      .catch((error) => {
        console.error(error);
      });
  };

  filterButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      if (btn.dataset.category === 'all') {
        filterButtons.forEach((b) => b.classList.remove('catalog-filter-item-active'));
        btn.classList.add('catalog-filter-item-active');

        const searchInput = document.querySelector('input[name="search"]');

        if (searchInput) {
          searchInput.value = '';
        }
      } else {
        document.querySelector('.catalog-filter button[data-category="all"]').classList.remove('catalog-filter-item-active');
        btn.classList.toggle('catalog-filter-item-active');
      }

      const searchInput = document.querySelector('input[name="search"]');
      const searchValue = searchInput ? searchInput.value.trim() : '';

      const activeFilters = Array.from(document.querySelectorAll('.catalog-filter-item-active'))
        .map((b) => b.dataset.category)
        .filter((cat) => cat && cat !== 'all');

      if (activeFilters.length === 0 && !searchValue) {
        document.querySelector('.catalog-filter button[data-category="all"]').classList.add('catalog-filter-item-active');
      }

      loadCatalog(1);
    });
  });

  catalogSection.addEventListener('click', (e) => {
    const pageBtn = e.target.closest('[data-page]');

    if (!pageBtn) {
      return;
    }

    e.preventDefault();

    const page = pageBtn.dataset.page;

    loadCatalog(page);
  });

  if (searchForm) {
    searchForm.addEventListener('submit', (e) => {
      e.preventDefault();

      filterButtons.forEach((b) => b.classList.remove('catalog-filter-item-active'));

      loadCatalog(1);
    });
  }

  const sortWrapper = document.querySelector('.catalog-sort');
  const sortToggle = document.querySelector('#sort-toggle');
  const sortItems = document.querySelectorAll('.sort-dropdown li');
  const currentSortName = document.querySelector('#current-sort-name');

  if (sortToggle) {
    sortToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      sortWrapper.classList.toggle('active');
    });

    document.addEventListener('click', () => {
      sortWrapper.classList.remove('active');
    });

    sortItems.forEach((item) => {
      item.addEventListener('click', (e) => {
        e.preventDefault();

        sortItems.forEach((i) => i.classList.remove('active'));
        item.classList.add('active');
        currentSortName.textContent = item.textContent;

        sortWrapper.classList.remove('active');
        loadCatalog(1);
      });
    });
  }
});
