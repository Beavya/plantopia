document.addEventListener('DOMContentLoaded', () => {
  const collectionPage = document.querySelector('#collection-page');

  if (!collectionPage) {
    return;
  }

  const loadCollection = (url, updateHistory = true) => {
    fetch(url, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
      },
    })
      .then((response) => {
        if (!response.ok) {
          throw new Error('Ошибка загрузки коллекции');
        }

        return response.text();
      })
      .then((html) => {
        const parser = new DOMParser();
        const documentPage = parser.parseFromString(html, 'text/html');
        const newCollectionPage = documentPage.querySelector('#collection-page');

        if (!newCollectionPage) {
          throw new Error('Не удалось найти коллекцию на странице');
        }

        collectionPage.innerHTML = newCollectionPage.innerHTML;

        if (updateHistory) {
          window.history.pushState(null, '', url);
        }
      })
      .catch((error) => {
        console.error(error);
      });
  };

  collectionPage.addEventListener('click', (e) => {
    const pageBtn = e.target.closest('[data-page]');

    if (!pageBtn) {
      return;
    }

    const page = pageBtn.dataset.page;
    const url = new URL(window.location.href);

    url.searchParams.set('page', page);

    loadCollection(url.toString());
  });

  window.addEventListener('popstate', () => {
    loadCollection(window.location.href, false);
  });
});
