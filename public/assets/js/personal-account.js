document.addEventListener('DOMContentLoaded', () => {
  const burgers = document.querySelectorAll('.header-burger');
  const sidebar = document.querySelector('.sidebar');

  if (!sidebar || burgers.length === 0) {
    return;
  }

  burgers.forEach((burger) => {
    burger.addEventListener('click', () => {
      sidebar.classList.toggle('active');
    });
  });
});
