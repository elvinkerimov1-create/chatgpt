// İnternetsiz rejim: ümumi səhifələr saxlanılır, şəxsi səhifələr (maşın, xərc, VIN) heç vaxt saxlanılmır
const C = 'ustakod-5', PAGES = /^\/($|yolda$|surus$|park$|offline$|haqqinda$|(kod|lampa|elamet|marka)(\/|$))/, FILES = /\.(css|js|png|json)$/;
const save = async (req, res) => { if (res.ok && !/no-store/.test(res.headers.get('Cache-Control') || '')) { const c = await caches.open(C); await c.put(req, res.clone()); const k = await c.keys(); if (k.length > 300) await c.delete(k[60]); } return res; };
self.addEventListener('install', e => e.waitUntil((async () => {
  const urls = await (await fetch('/offline.json')).json();
  for (let i = 0; i < urls.length; i += 6) await Promise.allSettled(urls.slice(i, i + 6).map(async u => save(u, await fetch(u))));
  await self.skipWaiting();
})()));
self.addEventListener('activate', e => e.waitUntil((async () => { for (const k of await caches.keys()) if (k !== C) await caches.delete(k); await clients.claim(); })()));
self.addEventListener('fetch', e => {
  const r = e.request, u = new URL(r.url); if (r.method !== 'GET' || u.origin !== location.origin) return;
  if (r.mode === 'navigate') e.respondWith((async () => {
    const mine = PAGES.test(u.pathname), old = mine && await caches.match(u.pathname);
    const net = fetch(r).then(x => { if (mine && !u.search && !x.redirected) save(u.pathname, x.clone()); return x; });
    try { return await (old ? Promise.race([net, new Promise((_, no) => setTimeout(no, 5000))]) : net); }
    catch { net.catch(() => {}); return old || await caches.match('/offline') || Response.error(); }
  })());
  else if (FILES.test(u.pathname) && u.pathname !== '/offline.json') e.respondWith((async () => await caches.match(r) || fetch(r).then(x => save(r, x)).catch(async () => await caches.match(r, { ignoreSearch: true }) || Response.error()))());
});
self.addEventListener('push', e => e.waitUntil((async () => {
  let text = 'Maşının üçün xatırlatma var.';
  try { text = (await (await fetch('/api/mesaj', { credentials: 'same-origin' })).json()).text; } catch {}
  await self.registration.showNotification('UstaKod', { body: text, icon: '/icon-192.png', data: '/masinim' });
})()));
self.addEventListener('notificationclick', e => { e.notification.close(); e.waitUntil(clients.openWindow(e.notification.data)); });
