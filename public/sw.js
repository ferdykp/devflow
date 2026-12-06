/* DevFlow app shell service worker. Never cache authenticated HTML or API responses. */
const CACHE_NAME = 'devflow-static-v3';
const OFFLINE_URL = '/offline.html';
const PRECACHE = [OFFLINE_URL, '/icons/icon-192.png', '/icons/icon-512.png'];
self.addEventListener('install', (event) => {
  event.waitUntil(caches.open(CACHE_NAME).then(cache => cache.addAll(PRECACHE)).then(() => self.skipWaiting()));
});
self.addEventListener('activate', (event) => {
  event.waitUntil(Promise.all([
    caches.keys().then(keys => Promise.all(keys.filter(key => key.startsWith('devflow-static-') && key !== CACHE_NAME).map(key => caches.delete(key)))),
    self.clients.claim()
  ]));
});
self.addEventListener('fetch', (event) => {
  const request = event.request;
  if (request.method !== 'GET') return;
  const url = new URL(request.url);
  if (url.origin !== self.location.origin) return;
  // Navigation responses are always network-only: never persist login, dashboard, CSRF, or project data.
  if (request.mode === 'navigate') {
    event.respondWith(fetch(request).catch(async () => (await caches.match(OFFLINE_URL)) || Response.error()));
    return;
  }
  // Only known public assets are eligible for offline cache. Nothing from /api or /build is persisted.
  if (PRECACHE.includes(url.pathname)) {
    event.respondWith(caches.match(request).then(cached => cached || fetch(request)));
  }
});

self.addEventListener('push', (event) => {
  let payload = {};

  try {
    payload = event.data?.json() || {};
  } catch {
    payload = { body: event.data?.text() || '' };
  }

  const notificationUrl = new URL(payload.url || '/notifications', self.location.origin);
  const safeUrl = notificationUrl.origin === self.location.origin ? notificationUrl.href : self.location.origin + '/notifications';

  event.waitUntil(self.registration.showNotification(payload.title || 'Pengingat DevFlow', {
    body: payload.body || 'Ada pengingat baru di DevFlow.',
    icon: '/icons/icon-192.png',
    badge: '/icons/icon-192.png',
    tag: payload.tag || 'devflow-reminder',
    data: { url: safeUrl },
  }).then(async () => {
    if (!payload.test_id) return;

    const clients = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
    clients.forEach((client) => client.postMessage({
      type: 'devflow-push-test-shown',
      testId: payload.test_id,
    }));
  }).catch(async (error) => {
    if (!payload.test_id) return;

    const clients = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
    clients.forEach((client) => client.postMessage({
      type: 'devflow-push-test-failed',
      testId: payload.test_id,
      errorName: error?.name || 'NotificationError',
    }));
  }));
});

self.addEventListener('notificationclick', (event) => {
  event.notification.close();

  const targetUrl = new URL(event.notification.data?.url || '/notifications', self.location.origin);
  const safeUrl = targetUrl.origin === self.location.origin ? targetUrl.href : self.location.origin + '/notifications';

  event.waitUntil(self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clients) => {
    const existingClient = clients.find((client) => client.url.startsWith(self.location.origin));

    if (existingClient) {
      return existingClient.navigate(safeUrl).then(() => existingClient.focus());
    }

    return self.clients.openWindow(safeUrl);
  }));
});
