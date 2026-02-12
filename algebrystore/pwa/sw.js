const CACHE = 'algebrystore-v1';
const OFFLINE = ['/','/public/assets/css/app.css','/public/assets/js/app.js'];
self.addEventListener('install', (event) => event.waitUntil(caches.open(CACHE).then(c=>c.addAll(OFFLINE))));
self.addEventListener('fetch', (event) => {
  event.respondWith(caches.match(event.request).then(r => r || fetch(event.request).catch(() => caches.match('/'))));
});
