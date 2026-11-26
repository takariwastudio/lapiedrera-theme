/**
 * Interacciones globales del tema La Piedrera.
 */
document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn = document.querySelector('.lp-header__toggle');
  const navWrap = document.getElementById('primary-menu-wrap');

  if (toggleBtn && navWrap) {
    toggleBtn.addEventListener('click', () => {
      const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
      toggleBtn.setAttribute('aria-expanded', String(!isExpanded));
      navWrap.classList.toggle('is-open', !isExpanded);
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && navWrap.classList.contains('is-open')) {
        toggleBtn.setAttribute('aria-expanded', 'false');
        navWrap.classList.remove('is-open');
        toggleBtn.focus();
      }
    });
  }
});
