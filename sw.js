// Asignar un nombre y versión al caché
const CACHE_NAME = 'planillas_worker';
const urlsToCache = [
    './',
    "https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" 
];

// Durante la fase de instalación, almacena en caché los activos estáticos
self.addEventListener('install', e => {
    e.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                return cache.addAll(urlsToCache)
                    .then(() => self.skipWaiting())
            })
            .catch(err => console.log('Falló registro de caché', err))
    )
});

// Una vez que se instala el SW, se activa y busca los recursos para funcionar sin conexión
self.addEventListener('activate', e => {
    const cacheWhitelist = [CACHE_NAME];

    e.waitUntil(
        caches.keys()
            .then(cacheNames => {
                return Promise.all(
                    cacheNames.map(cacheName => {
                        // Eliminamos lo que ya no se necesita en caché
                        if (cacheWhitelist.indexOf(cacheName) === -1) {
                            return caches.delete(cacheName);
                        }
                    })
                );
            })
            // Le indica al SW activar el caché actual
            .then(() => self.clients.claim())
    );
});

// Cuando el navegador recupera una URL
self.addEventListener('fetch', e => {
    // Responder ya sea con el objeto en caché o continuar y buscar la URL real
    e.respondWith(
        caches.match(e.request)
            .then(res => {
                if (res) {
                    // Recuperar del caché
                    return res;
                }
                // Recuperar de la petición a la URL
                return fetch(e.request);
            })
    );
});
