let historyBound = false;

const parseRoot = html => new DOMParser().parseFromString(html, 'text/html').querySelector('[data-admin-reviews]');

const feedback = (root, message, type = 'success') => {
  const node = root?.querySelector('[data-review-admin-feedback]');
  if (!node) return;
  node.className = `review-admin-feedback is-${type}`;
  node.textContent = message;
  node.hidden = false;
};

const bind = root => {
  if (!root || root.dataset.reviewsBound === 'true') return;
  root.dataset.reviewsBound = 'true';

  const load = async (url, push = true) => {
    root.classList.add('is-loading');
    const loader = root.querySelector('[data-review-admin-loader]');
    if (loader) loader.hidden = false;
    try {
      const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' }, credentials: 'same-origin' });
      if (!response.ok) throw new Error('No pudimos actualizar la bandeja.');
      const next = parseRoot(await response.text());
      if (!next) throw new Error('La respuesta de la bandeja no es válida.');
      root.replaceWith(next);
      if (push) window.history.pushState({}, '', url);
      bind(next);
      document.dispatchEvent(new CustomEvent('admin:content-updated', { detail: { root: next } }));
      return next;
    } catch (error) {
      root.classList.remove('is-loading');
      if (loader) loader.hidden = true;
      feedback(root, error instanceof Error ? error.message : 'No pudimos actualizar la bandeja.', 'error');
      return null;
    }
  };
  root.reviewLoad = load;

  root.querySelectorAll('[data-review-filter]').forEach(link => link.addEventListener('click', event => {
    event.preventDefault();
    load(link.href);
  }));

  root.querySelectorAll('[data-review-action]').forEach(form => form.addEventListener('submit', async event => {
    event.preventDefault();
    if (form.dataset.submitting === 'true') return;
    form.dataset.submitting = 'true';
    root.classList.add('is-loading');
    const loader = root.querySelector('[data-review-admin-loader]');
    if (loader) loader.hidden = false;
    try {
      const endpoint = form.getAttribute('action') || '/admin/reviews/action';
      const response = await fetch(endpoint, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
      const raw = await response.text();
      let payload = null;
      try { payload = JSON.parse(raw); } catch { /* The status-specific fallback below explains non-JSON responses. */ }
      if (!payload || typeof payload !== 'object') {
        if (response.redirected || response.status === 401) throw new Error('Tu sesión terminó. Ingresa nuevamente antes de moderar.');
        if (response.status === 419) throw new Error('La solicitud caducó. Actualiza la bandeja e intenta nuevamente.');
        if (response.status === 403) throw new Error('No tienes permiso para moderar reseñas.');
        throw new Error('El servidor no devolvió una respuesta válida. Actualiza la bandeja e intenta nuevamente.');
      }
      if (!response.ok || !payload.ok) throw new Error(payload.message || 'No pudimos moderar la reseña.');
      const next = await load(window.location.href, false);
      feedback(next, payload.message, 'success');
    } catch (error) {
      root.classList.remove('is-loading');
      if (loader) loader.hidden = true;
      feedback(root, error instanceof Error ? error.message : 'No pudimos moderar la reseña.', 'error');
    } finally { delete form.dataset.submitting; }
  }));
};

export function initAdminReviews() {
  bind(document.querySelector('[data-admin-reviews]'));
  if (!historyBound) {
    historyBound = true;
    window.addEventListener('popstate', () => {
      const root = document.querySelector('[data-admin-reviews]');
      if (!root) return;
      root.reviewLoad?.(window.location.href, false);
    });
  }
}
