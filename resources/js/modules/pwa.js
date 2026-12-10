// Keep native submit controls enabled during form submission.
// Disabling the submitter synchronously inside `submit` can prevent a form
// navigation in some browsers. Server-side validation remains authoritative.

// Installable PWA: register only on secure origins; no authenticated content is cached.
if ('serviceWorker' in navigator && (window.isSecureContext || location.hostname === 'localhost')) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {
            // Offline availability is optional; normal navigation continues to work.
        });
    });
}
