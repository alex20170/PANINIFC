const CACHE_NAME = 'paninifc-v4-legendary';
const STATIC_ASSETS = [
  'dashboard.html',
  'coleccion.html',
  'equipo.html',
  'sobres.html',
  'mercado.html',
  'liga.html',
  'ranking.html',
  'misiones.html',
  'tienda.html',
  'offline.html',
  'css/styles.css',
  'js/api.js',
  'js/auth.js',
  'js/global.js',
  'js/cartas.js',
  'js/dashboard.js',
  'js/sobres.js',
  'js/equipo.js',
  'js/mercado.js',
  'js/liga.js',
  'js/ranking.js',
  'js/misiones.js',
  'js/recompensas.js',
  'js/notificaciones.js',
  'js/ads.js',
  'js/afiliados.js',
  'js/pwa.js',
  'img/icons/icon-192.png',
  'img/icons/icon-512.png'
];

// Instalar SW y cachear assets
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      console.log('Caching assets estáticos');
      return cache.addAll(STATIC_ASSETS);
    })
  );
  self.skipWaiting();
});

// Activar y limpiar caches antiguos
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys => {
      return Promise.all(
        keys.filter(key => key !== CACHE_NAME).map(key => caches.delete(key))
      );
    })
  );
  self.clients.claim();
});

// Interceptar peticiones
self.addEventListener('fetch', event => {
  const url = new URL(event.request.url);

  // Red SOLAMENTE para API (siempre tiempo real)
  if (url.pathname.includes('/api/')) {
    event.respondWith(fetch(event.request));
    return;
  }

  // Estrategia Cache-First para el resto
  event.respondWith(
    caches.match(event.request).then(response => {
      return response || fetch(event.request).catch(() => {
        // Si no hay red ni cache, mostrar offline.html para navegación
        if (event.request.mode === 'navigate') {
          return caches.match('offline.html');
        }
      });
    })
  );
});

// Mensaje para actualizar
self.addEventListener('message', event => {
  if (event.data.action === 'skipWaiting') {
    self.skipWaiting();
  }
});
