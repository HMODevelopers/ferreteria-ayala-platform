import { navigation } from './components/navigation.js';
import { interactions } from './components/interactions.js';
import { admin } from './components/admin.js';
import { initAdminCatalogDirectory } from './components/admin-catalog-directory.js';
import { publicQuoteRequest } from './components/public-quote-request.js';
import { brandCarousels } from './components/brand-carousel.js';
import { backToTop } from './components/back-to-top.js';
import { publicCatalog } from './components/public-catalog.js';
import { publicReview } from './components/public-review.js';
import { initAdminReviews } from './components/admin-reviews.js';
navigation();
interactions();
publicQuoteRequest();
brandCarousels();
backToTop();
publicCatalog();
publicReview();
admin();
initAdminReviews();
initAdminCatalogDirectory();
if (document.querySelector('.hero-swiper')) import('./components/sliders.js').then(({ sliders }) => sliders()).catch(() => {
  document.querySelector('.hero-controls').hidden = true;
});
if (document.querySelector('[data-review-carousel]')) import('./components/review-carousel.js').then(({ reviewCarousels }) => reviewCarousels()).catch(() => {
  document.querySelectorAll('.review-carousel-controls').forEach(controls => { controls.hidden = true; });
});
if (document.querySelector('[data-promotion-carousel]')) import('./components/promotion-carousel.js').then(({ promotionCarousels }) => promotionCarousels()).catch(() => {
  document.querySelectorAll('.promotion-carousel-controls').forEach(controls => { controls.hidden = true; });
});

import { initAdminQuotes } from './modules/admin-quotes.js';
initAdminQuotes();

import { initTransfers } from './modules/transfers.js';
initTransfers();

import { initDeliveries } from './modules/deliveries.js';
initDeliveries();

import { initCmsTerms } from './modules/cms.js';
initCmsTerms();

const notificationCenter = document.querySelector('[data-notification-center]');
if (notificationCenter) {
  const badge = notificationCenter.querySelector('[data-notification-count]');
  let polling = false;
  const refreshNotifications = async () => {
    if (polling || document.visibilityState !== 'visible') return;
    polling = true;
    try {
      const response = await fetch(notificationCenter.dataset.statusUrl, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
      if (!response.ok) return;
      const data = await response.json();
      const count = Number.isInteger(data.unread) && data.unread >= 0 ? data.unread : 0;
      badge.textContent = count > 99 ? '99+' : String(count);
      badge.hidden = count === 0;
    } catch (_) {
      // El centro conserva el último conteo confirmado si la red falla.
    } finally { polling = false; }
  };
  document.addEventListener('visibilitychange', refreshNotifications);
  window.setInterval(refreshNotifications, 60000);
}
