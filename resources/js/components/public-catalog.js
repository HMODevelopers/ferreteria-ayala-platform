const CATALOG_SELECTOR = '[data-public-catalog]';

export function publicCatalog() {
  if (document.body.dataset.siteMode !== 'published' || !document.querySelector(CATALOG_SELECTOR)) return;

  let request = null;
  let searchTimer = null;

  const setLoading = (loading) => {
    const catalog = document.querySelector(CATALOG_SELECTOR);
    if (!catalog) return;
    catalog.classList.toggle('is-loading', loading);
    catalog.setAttribute('aria-busy', loading ? 'true' : 'false');
    const loader = catalog.querySelector('[data-public-catalog-loader]');
    if (loader) loader.hidden = !loading;
  };

  const showError = () => {
    const status = document.querySelector(`${CATALOG_SELECTOR} .search-status`);
    if (!status) return;
    status.setAttribute('role', 'alert');
    status.textContent = 'No pudimos actualizar los productos. Revisa tu conexión e intenta nuevamente.';
  };

  const load = async (target, { push = true, scroll = false, focusName = '' } = {}) => {
    const url = new URL(target, window.location.href);
    url.hash = '';
    request?.abort();
    const controller = new AbortController();
    request = controller;
    setLoading(true);

    try {
      const response = await fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
        credentials: 'same-origin',
        signal: controller.signal,
      });
      if (!response.ok) throw new Error(`Catalog request failed: ${response.status}`);

      const html = await response.text();
      const page = new DOMParser().parseFromString(html, 'text/html');
      const incoming = page.querySelector(CATALOG_SELECTOR);
      const current = document.querySelector(CATALOG_SELECTOR);
      if (!incoming || !current) throw new Error('Catalog response is incomplete');

      current.replaceWith(incoming);
      const incomingSearch = page.querySelector('#product-search input[name="q"]');
      const currentSearch = document.querySelector('#product-search input[name="q"]');
      if (incomingSearch && currentSearch) currentSearch.value = incomingSearch.value;

      const nextUrl = new URL(url);
      nextUrl.hash = 'productos';
      if (push) history.pushState({ publicCatalog: true }, '', nextUrl);

      if (focusName) {
        const focusTarget = document.querySelector(`${CATALOG_SELECTOR} [name="${CSS.escape(focusName)}"]`);
        focusTarget?.focus();
        if (focusTarget instanceof HTMLInputElement) focusTarget.setSelectionRange(focusTarget.value.length, focusTarget.value.length);
      }
      if (scroll) incoming.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
    } catch (error) {
      if (error.name !== 'AbortError') showError();
    } finally {
      if (request === controller) {
        request = null;
        setLoading(false);
      }
    }
  };

  const formUrl = (form) => {
    const url = new URL(form.action, window.location.href);
    const data = new FormData(form);
    for (const [name, value] of data) {
      if (String(value) !== '') url.searchParams.set(name, String(value));
      else url.searchParams.delete(name);
    }
    url.searchParams.delete('offset');
    return url;
  };

  document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (form.matches('#product-search')) {
      event.preventDefault();
      load(formUrl(form), { scroll: true });
      return;
    }
    if (form.matches(`${CATALOG_SELECTOR} .public-catalog-filters`)) {
      event.preventDefault();
      clearTimeout(searchTimer);
      load(formUrl(form));
    }
  });

  document.addEventListener('change', (event) => {
    const field = event.target.closest(`${CATALOG_SELECTOR} .public-catalog-filters select`);
    if (!field) return;
    load(formUrl(field.form), { focusName: field.name });
  });

  document.addEventListener('input', (event) => {
    const field = event.target.closest(`${CATALOG_SELECTOR} .public-catalog-filters input[type="search"]`);
    if (!field) return;
    clearTimeout(searchTimer);
    if (request) {
      request.abort();
      request = null;
      setLoading(false);
    }
    searchTimer = window.setTimeout(() => load(formUrl(field.form), { focusName: field.name }), 350);
  });

  document.addEventListener('click', (event) => {
    if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const link = event.target.closest(`${CATALOG_SELECTOR} .public-catalog-pagination a, ${CATALOG_SELECTOR} .public-filter-clear, .category-card[href*="#productos"]`);
    if (!link || link.origin !== window.location.origin) return;
    event.preventDefault();
    load(link.href, { scroll: link.classList.contains('category-card') });
  });

  window.addEventListener('popstate', () => load(window.location.href, { push: false }));
}
