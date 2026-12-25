{
const $ = (s, r = document) => r.querySelector(s);
const post = (u, d) => fetch(u, { method: 'POST', body: new URLSearchParams(d) }).then(r => r.ok ? r.json() : Promise.reject(r.status));

for (const b of document.querySelectorAll('[data-copy]')) b.onclick = async () => {
  try { await navigator.clipboard.writeText(document.getElementById(b.dataset.copy).textContent.replace(/[“”]/g, '')); b.textContent = 'Kopyalandı'; }
  catch { b.textContent = 'Alınmadı, mətni əl ilə seç'; }
  setTimeout(() => b.textContent = 'Kopyala', 2500);
};

const vote = $('[data-vote]');
if (vote) for (const b of vote.querySelectorAll('button')) b.onclick = async () => {
  const st = $('[role=status]', vote);
  try {
    await post('/api/ses', { page: vote.dataset.vote, v: b.dataset.v });
    for (const x of vote.querySelectorAll('button')) x.setAttribute('aria-pressed', x === b);
    st.textContent = 'Təşəkkür edirik!';
  } catch { st.textContent = 'Göndərilmədi, yenidən yoxla.'; }
};

const del = $('#del');
if (del) del.onsubmit = () => confirm('Maşın məlumatın və xatırlatmaların silinsin?');

const push = $('#push');
if (push) {
  const st = $('#push-st');
  const ios = /iPhone|iPad/.test(navigator.userAgent) && !matchMedia('(display-mode: standalone)').matches;
  const done = () => { push.textContent = 'Brauzer bildirişi açıqdır'; push.disabled = true; };
  if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
    push.hidden = true;
    st.textContent = ios ? 'iPhone-da bildiriş üçün Paylaş düyməsindən “Ana ekrana əlavə et” seç, sonra saytı oradan aç.' : 'Bu brauzer bildirişi dəstəkləmir.';
  } else {
    navigator.serviceWorker.getRegistration().then(async r => { if (r && await r.pushManager.getSubscription() && Notification.permission === 'granted') done(); });
    push.onclick = async () => {
      push.disabled = true; st.textContent = '';
      try {
        if (await Notification.requestPermission() !== 'granted') throw 'Brauzerdə bildirişə icazə verilməyib.';
        await navigator.serviceWorker.register('/sw.js');
        const reg = await navigator.serviceWorker.ready;
        const raw = atob(push.dataset.key.replace(/-/g, '+').replace(/_/g, '/'));
        const sub = await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: Uint8Array.from(raw, c => c.charCodeAt(0)) });
        const r = await post('/api/bildiris', { endpoint: sub.endpoint });
        done(); st.textContent = r.ok ? 'Sınaq bildirişi göndərildi.' : 'Qoşuldu, amma sınaq bildirişi getmədi.';
      } catch (e) { push.disabled = false; st.textContent = typeof e === 'string' ? e : 'Alınmadı, yenidən yoxla.'; }
    };
  }
}
}
