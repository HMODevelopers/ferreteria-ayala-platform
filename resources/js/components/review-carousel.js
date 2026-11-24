import Swiper from 'swiper';
import { A11y, Keyboard, Navigation } from 'swiper/modules';

export function reviewCarousels() {
  document.querySelectorAll('[data-review-carousel]').forEach(root => {
    const viewport = root.querySelector('.review-swiper');
    const previous = root.querySelector('[data-review-prev]');
    const next = root.querySelector('[data-review-next]');
    if (!viewport || !previous || !next) return;

    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const swiper = new Swiper(viewport, {
      modules: [A11y, Keyboard, Navigation],
      slidesPerView: 1,
      slidesPerGroup: 1,
      spaceBetween: 16,
      speed: reducedMotion.matches ? 0 : 420,
      watchOverflow: true,
      keyboard: { enabled: true, onlyInViewport: true },
      navigation: { prevEl: previous, nextEl: next },
      a11y: {
        prevSlideMessage: 'Mostrar reseña anterior',
        nextSlideMessage: 'Mostrar reseña siguiente',
        firstSlideMessage: 'Esta es la primera reseña',
        lastSlideMessage: 'Esta es la última reseña',
      },
      breakpoints: {
        768: { slidesPerView: 2, spaceBetween: 20 },
        1100: { slidesPerView: 3, spaceBetween: 24 },
      },
    });

    reducedMotion.addEventListener('change', event => { swiper.params.speed = event.matches ? 0 : 420; });
  });
}
