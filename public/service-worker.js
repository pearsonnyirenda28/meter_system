const CACHE_NAME = 'metersys-v5';
const STATIC_ASSETS = [
    '/',
    '/dashboard',
    '/login',
    '/offline',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
];

// ===================== INSTALL =====================
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS))
    );
    self.skipWaiting();
});

// ===================== ACTIVATE =====================
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

// ===================== FETCH =====================
self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') return;

    // ── Navigation requests (HTML pages) ──
    if (event.request.mode === 'navigate' || event.request.headers.get('Accept')?.includes('text/html')) {
        event.respondWith(
            fetch(event.request).then((response) => {
                // Cache the fresh response
                const cloned = response.clone();
                caches.open(CACHE_NAME).then((cache) => cache.put(event.request, cloned));
                return response;
            }).catch(() => {
                // Offline – serve the cached version, or the /offline page
                return caches.match(event.request).then((cached) => {
                    return cached || caches.match('/offline');
                });
            })
        );
        return;
    }

    // ── Other resources (JS, CSS, images, etc.) – cache first, then network, with fallback ──
    event.respondWith(
        caches.match(event.request).then((cached) => {
            return cached || fetch(event.request).then((response) => {
                // Cache the fresh resource
                const cloned = response.clone();
                caches.open(CACHE_NAME).then((cache) => cache.put(event.request, cloned));
                return response;
            }).catch(() => {
                // When offline and not in cache, return a simple fallback
                // For images, a transparent 1px PNG; for others, an empty text
                if (event.request.destination === 'image') {
                    return new Response(
                        'R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7',
                        { headers: { 'Content-Type': 'image/gif' } }
                    );
                }
                return new Response('', { status: 503, statusText: 'Service Unavailable' });
            });
        })
    );
});