document.addEventListener('DOMContentLoaded', () => {
    const popup = document.querySelector('#plant-popup');
    const closeBtn = document.querySelector('#plant-popup-close');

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

    const cards = document.querySelectorAll('.plant-card');

    cards.forEach((card) => {
        card.addEventListener('click', () => {
            const plantId = card.dataset.id;

            if (!plantId) {
                return;
            }

            fetch('/plant/' + plantId, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            })
                .then((response) => response.json())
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

                    popup.classList.add('active');
                });
        });
    });
});
