// Thin progress bar while a same-origin link navigates.
const navigationProgress = document.getElementById('df-navigation-progress');
document.addEventListener('click', (event) => {
  if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
  const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
  if (!link || link.target || link.hasAttribute('download')) return;
  const destination = new URL(link.href, window.location.href);
  if (destination.origin !== window.location.origin || destination.hash || (destination.pathname === window.location.pathname && destination.search === window.location.search)) return;
  navigationProgress?.classList.add('is-loading');
}, { capture: true });
window.addEventListener('pageshow', () => {
  navigationProgress?.classList.remove('is-loading');
});
