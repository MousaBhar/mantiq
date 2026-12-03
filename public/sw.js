/* Mantiq service worker: caches static assets, falls back to /offline for pages. */
const VERSION = 'mantiq-v1';
const ASSETS = ['/offline', '/icons/icon-192.png', '/manifest.webmanifest'];

self.addEventListener('install', (e) => {
    e.waitUntil(caches.open(VERSION).then((c) => c.addAll(ASSETS)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (e) => {
    e.waitUntil(
        caches.keys().then((keys) => Promise.all(keys.filter((k) => k !== VERSION).map((k) => caches.delete(k)))).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (e) => {
    const req = e.request;
    if (req.method !== 'GET') return;
    const url = new URL(req.url);
    if (url.origin !== location.origin) return;

    // Built assets are fingerprinted: cache-first.
    if (url.pathname.startsWith('/build/')) {
        e.respondWith(
            caches.match(req).then((hit) => hit || fetch(req).then((res) => {
                const copy = res.clone();
                caches.open(VERSION).then((c) => c.put(req, copy));
                return res;
            }))
        );
        return;
    }

    // Pages: network first, offline page as fallback. Never cache private areas.
    if (req.mode === 'navigate') {
        e.respondWith(fetch(req).catch(() => caches.match('/offline')));
    }
});
