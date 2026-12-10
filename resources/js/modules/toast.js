// Toasts are non-blocking; focus/hover pause auto dismissal.
function initializeToast(toast) {
  let timer;
  const dismiss = () => { toast.classList.add('is-hiding'); setTimeout(() => toast.remove(), 220); };
  const start = () => { const timeout = Number(toast.dataset.timeout); if (timeout > 0) timer = setTimeout(dismiss, timeout); };
  const stop = () => clearTimeout(timer);
  toast.addEventListener('mouseenter', stop);
  toast.addEventListener('mouseleave', start);
  toast.addEventListener('focusin', stop);
  toast.addEventListener('focusout', start);
  toast.querySelector('[data-dismiss-toast]')?.addEventListener('click', () => { stop(); dismiss(); });
  start();
}
document.querySelectorAll('[data-toast]').forEach(initializeToast);
const showAsyncActionError = (message) => {
  const stack = document.querySelector('[data-toast-stack]');
  const template = document.querySelector('[data-error-toast-template]');
  if (!stack || !template) return;
  const toast = template.content.firstElementChild.cloneNode(true);
  toast.querySelector('[data-error-message]').textContent = message;
  stack.appendChild(toast);
  initializeToast(toast);
};
const fadeAndRemove = (element) => {
  if (!element) return;
  element.style.transition = 'opacity 160ms ease, transform 160ms ease';
  element.style.opacity = '0';
  element.style.transform = 'translateY(-4px)';
  window.setTimeout(() => element.remove(), 170);
};

export { fadeAndRemove, initializeToast, showAsyncActionError };
