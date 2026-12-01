document.addEventListener('DOMContentLoaded', () => {
  const popup = document.querySelector('#plant-popup');
  const closeBtn = document.querySelector('#plant-popup-close');
  const collectionBtn = document.querySelector('#popup-collection-button');

  if (!popup || !closeBtn) {
    return;
  }

  closeBtn.addEventListener('click', () => {
    popup.classList.remove('active');
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      popup.classList.remove('active');
    }
  });

  popup.addEventListener('click', (e) => {
    if (e.target === popup) {
      popup.classList.remove('active');
    }
  });

  document.addEventListener('click', (e) => {
    const card = e.target.closest('.plant-card');

    if (!card) {
      return;
    }

    const plantId = card.dataset.id;

    if (!plantId) {
      return;
    }

    fetch('/plant/' + plantId, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
      },
    })
      .then((response) => {
        if (!response.ok) {
          throw new Error('Ошибка загрузки растения');
        }

        return response.json();
      })
      .then((plant) => {
        document.querySelector('#popup-image').src = plant.image;
        document.querySelector('#popup-name').textContent = plant.name;
        document.querySelector('#popup-categories').textContent = plant.categories.join(', ');
        document.querySelector('#popup-description').textContent = plant.description;
        document.querySelector('#popup-light').textContent = plant.care_light;
        document.querySelector('#popup-water').textContent = plant.care_water;
        document.querySelector('#popup-humidity').textContent = plant.care_humidity;
        document.querySelector('#popup-fertilizer').textContent = plant.care_fertilizer;

        if (plant.pet_safe) {
          document.querySelector('#popup-pet').textContent = 'Безопасно для животных';
        } else {
          document.querySelector('#popup-pet').textContent = 'Не безопасно для животных';
        }

        if (plant.child_safe) {
          document.querySelector('#popup-child').textContent = 'Безопасно для детей';
        } else {
          document.querySelector('#popup-child').textContent = 'Не безопасно для детей';
        }

        if (collectionBtn) {
          collectionBtn.dataset.plantId = plantId;
          collectionBtn.dataset.inCollection = String(plant.is_in_collection);

          if (plant.is_in_collection) {
            collectionBtn.textContent = 'Удалить из коллекции';
          } else {
            collectionBtn.textContent = 'В коллекцию';
          }
        }

        popup.classList.add('active');
      })
      .catch((error) => {
        console.error(error);
      });
  });

  if (collectionBtn) {
    collectionBtn.addEventListener('click', () => {
      const plantId = collectionBtn.dataset.plantId;
      const isInCollection = collectionBtn.dataset.inCollection === 'true';

      if (!plantId) {
        return;
      }

      let url = collectionBtn.dataset.addUrl;
      let method = 'POST';

      if (isInCollection) {
        url = collectionBtn.dataset.removeUrl;
        method = 'DELETE';
      }

      url = url.replace('__PLANT_ID__', plantId);

      collectionBtn.disabled = true;

      fetch(url, {
        method: method,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': collectionBtn.dataset.csrfToken,
          'Accept': 'application/json',
        },
      })
        .then((response) => {
          if (!response.ok) {
            throw new Error('Ошибка изменения коллекции');
          }

          return response.json();
        })
        .then((data) => {
          collectionBtn.dataset.inCollection = String(data.is_in_collection);

          if (data.is_in_collection) {
            collectionBtn.textContent = 'Удалить из коллекции';
          } else {
            collectionBtn.textContent = 'В коллекцию';

            if (document.querySelector('#collection-page')) {
              window.location.reload();
            }
          }
        })
        .catch((error) => {
          console.error(error);
        })
        .finally(() => {
          collectionBtn.disabled = false;
        });
    });
  }
});
