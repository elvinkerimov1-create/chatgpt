self.addEventListener('push', e => e.waitUntil((async () => {
  let text = 'Maşının üçün xatırlatma var.';
  try { text = (await (await fetch('/api/mesaj', { credentials: 'same-origin' })).json()).text; } catch {}
  await self.registration.showNotification('UstaKod', { body: text, icon: '/icon-192.png', data: '/masinim' });
})()));
self.addEventListener('notificationclick', e => { e.notification.close(); e.waitUntil(clients.openWindow(e.notification.data)); });
