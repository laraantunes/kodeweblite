// sw.js - O KodeWeb Lite foi aposentado. Este service worker só substitui o antigo,
// apaga o cache da interface antiga e deixa tudo ir direto para o servidor (o aviso).
self.addEventListener('install', () => self.skipWaiting());

self.addEventListener('activate', (e) => {
    e.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.map((key) => caches.delete(key))))
            .then(() => self.clients.claim())
    );
});
