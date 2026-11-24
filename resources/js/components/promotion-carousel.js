import Swiper from 'swiper';
import { A11y, Autoplay, Keyboard, Navigation } from 'swiper/modules';

export function promotionCarousels() {
  document.querySelectorAll('[data-promotion-carousel]').forEach(root => {
    const viewport = root.querySelector('.promotion-swiper');
    const section = root.closest('.promotion-section');
    const previous = section?.querySelector('[data-promotion-prev]');
    const next = section?.querySelector('[data-promotion-next]');
    const motion = section?.querySelector('[data-promotion-motion]');
    if (!viewport || !previous || !next) return;

    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const swiper = new Swiper(viewport, {
      modules: [A11y, Autoplay, Keyboard, Navigation],
      slidesPerView: 1,
      slidesPerGroup: 1,
      spaceBetween: 18,
      speed: reducedMotion.matches ? 0 : 420,
      rewind: true,
      autoplay: { enabled: !reducedMotion.matches, delay: 40000, disableOnInteraction: false },
      watchOverflow: true,
      keyboard: { enabled: true, onlyInViewport: true },
      navigation: { prevEl: previous, nextEl: next },
      a11y: {
        prevSlideMessage: 'Mostrar promoción anterior',
        nextSlideMessage: 'Mostrar promoción siguiente',
        firstSlideMessage: 'Esta es la primera promoción',
        lastSlideMessage: 'Esta es la última promoción',
      },
    });

    let paused = false;
    const updateMotion = () => {
      const enabled = !reducedMotion.matches && !paused;
      swiper.params.speed = reducedMotion.matches ? 0 : 420;
      if (enabled) swiper.autoplay.start();
      else swiper.autoplay.stop();
      if (motion) {
        motion.hidden = reducedMotion.matches;
        motion.setAttribute('aria-pressed', String(paused));
        motion.setAttribute('aria-label', paused ? 'Reanudar cambio automático' : 'Pausar cambio automático');
        motion.firstElementChild.textContent = paused ? '▶' : 'Ⅱ';
      }
    };
    motion?.addEventListener('click', () => { paused = !paused; updateMotion(); });
    reducedMotion.addEventListener('change', updateMotion);
    updateMotion();
  });
}
