document.addEventListener('DOMContentLoaded', () => {
    const catalogSection = document.querySelector('#catalog');

    if (!catalogSection) {
        return;
    }

    catalogSection.addEventListener('click', (e) => {
        const pageBtn = e.target.closest('[data-page]');

        if (!pageBtn) {
            return;
        }

        e.preventDefault();
        const page = pageBtn.dataset.page;

        fetch(`/?page=${page}`, {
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
                document.querySelector('.catalog-list').outerHTML = data.html;

                const pagination = document.querySelector('.catalog-pagination');
                if (pagination) {
                    pagination.outerHTML = data.pagination;
                } else {
                    catalogSection.insertAdjacentHTML('beforeend', data.pagination);
                }

                window.history.pushState(null, '', `/?page=${page}`);
                catalogSection.scrollIntoView({ behavior: 'smooth' });
            })
            .catch((error) => {
                console.error(error);
            });
    });
});
