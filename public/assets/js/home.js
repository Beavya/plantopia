document.addEventListener('DOMContentLoaded', () => {
    const catalogSection = document.querySelector('#catalog');
    const resultsContainer = document.querySelector('.catalog-results');

    if (!catalogSection || !resultsContainer) {
        return;
    }

    const filterButtons = document.querySelectorAll('.catalog-filter button');

    const loadCatalog = (page = 1) => {
        const activeFilters = Array.from(document.querySelectorAll('.catalog-filter-item-active'))
            .map((btn) => btn.dataset.category)
            .filter((cat) => cat && cat !== 'all');

        const params = new URLSearchParams();
        if (page > 1) params.append('page', page);
        activeFilters.forEach((cat) => params.append('category_id[]', cat));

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
                window.history.pushState(null, '', url);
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
            } else {
                document.querySelector('.catalog-filter button[data-category="all"]').classList.remove('catalog-filter-item-active');
                btn.classList.toggle('catalog-filter-item-active');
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
});
