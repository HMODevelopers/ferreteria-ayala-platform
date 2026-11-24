export function publicReview() {
  const dialog = document.querySelector('#review-dialog');
  if (!dialog) return;

  const close = () => { if (dialog.open) dialog.close(); };
  const open = () => {
    if (!dialog.open) dialog.showModal();
    document.body.classList.add('has-modal-open');
    window.requestAnimationFrame(() => dialog.querySelector('input[name="author"]')?.focus());
  };

  document.querySelectorAll('[data-review-open]').forEach(button => button.addEventListener('click', open));
  dialog.querySelectorAll('[data-review-close]').forEach(button => button.addEventListener('click', close));
  dialog.addEventListener('click', event => { if (event.target === dialog) close(); });
  dialog.addEventListener('close', () => document.body.classList.remove('has-modal-open'));
  const form = dialog.querySelector('[data-review-form]');
  form?.addEventListener('submit', async event => {
    event.preventDefault();
    const submit = dialog.querySelector('[data-review-submit]');
    const loader = dialog.querySelector('[data-review-loader]');
    const feedback = dialog.querySelector('[data-review-feedback]');
    if (submit) submit.disabled = true;
    if (loader) loader.hidden = false;
    dialog.querySelector('.review-dialog-body')?.classList.add('is-loading');
    if (feedback) feedback.hidden = true;
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
      });
      if (!response.headers.get('content-type')?.includes('application/json')) throw new Error('No pudimos validar la respuesta del servidor. Intenta nuevamente.');
      const payload = await response.json();
      if (!response.ok || !payload.ok) throw new Error(payload.message || 'No pudimos enviar la reseña.');
      form.reset();
      const operation = form.querySelector('[name="operation_key"]');
      if (operation && payload.operation_key) operation.value = payload.operation_key;
      if (feedback) {
        feedback.className = 'review-form-notice is-success';
        feedback.innerHTML = '<strong>Reseña recibida</strong><span></span>';
        feedback.querySelector('span').textContent = payload.message;
        feedback.hidden = false;
        feedback.focus({ preventScroll: true });
      }
      dialog.querySelector('.review-dialog-body')?.scrollTo({ top: 0, behavior: 'smooth' });
    } catch (error) {
      if (feedback) {
        feedback.className = 'review-form-notice is-error';
        feedback.innerHTML = '<strong>No pudimos enviarla</strong><span></span>';
        feedback.querySelector('span').textContent = error instanceof Error ? error.message : 'Revisa tu conexión e intenta nuevamente.';
        feedback.hidden = false;
      }
    } finally {
      if (submit) submit.disabled = false;
      if (loader) loader.hidden = true;
      dialog.querySelector('.review-dialog-body')?.classList.remove('is-loading');
    }
  });
  if (dialog.hasAttribute('data-review-reopen')) open();
}
