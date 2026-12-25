const CACHE_NAME = 'mgmp-tikka-v1';
const OFFLINE_URL = '/offline.html';
const PRECACHE_ASSETS = [
    OFFLINE_URL,
    '/favicon.svg',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(PRECACHE_ASSETS))
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys
                    .filter((key) => key !== CACHE_NAME)
                    .map((key) => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const request = event.request;

    // Only handle GET requests on same origin
    if (request.method !== 'GET') return;

    // Network-first for HTML page navigations; fallback to offline.html when disconnected
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(() => caches.match(OFFLINE_URL))
        );
        return;
    }

    // Stale-while-revalidate for static built assets (/build/*, /favicon.svg)
    const url = new URL(request.url);
    if (url.origin === self.location.origin && (url.pathname.startsWith('/build/') || url.pathname === '/favicon.svg')) {
        event.respondWith(
            caches.match(request).then((cached) => {
                const fetched = fetch(request)
                    .then((response) => {
                        if (response && response.ok) {
                            const copy = response.clone();
                            caches.open(CACHE_NAME).then((cache) => cache.put(request, copy));
                        }
                        return response;
                    })
                    .catch(() => cached);
                return cached || fetched;
            })
        );
    }
});
