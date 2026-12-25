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

// VIN ünvan sətrinə və server jurnalına düşməsin deyə axtarışdan POST ilə göndərilir
for (const f of document.querySelectorAll('.find')) f.onsubmit = e => {
  const w = f.q.value.trim().toUpperCase(), v = w.replace(/[\s.-]+/g, '');
  if (!/^(?=.*[A-ZА-Я])(?=(.*\d){4})[A-ZА-Я\d]{15,19}$/.test(v) || /[A-ZА-Я]{8}/.test(v) || w.split(/\s+/).some(x => /^\p{L}{5,}$/u.test(x) && !x.includes('ZZZ'))) return;
  e.preventDefault();
  const p = document.createElement('form'), i = document.createElement('input');
  p.method = 'post'; p.action = '/vin'; i.type = 'hidden'; i.name = 'vin'; i.value = v; p.append(i); document.body.append(p); p.submit();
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

// Neçə seçim olduğu bölmənin başlığında görünür, alıcının siyahısı yalnız telefonda saxlanılır
const buy = $('#buy'), key = buy && 'buy:' + buy.dataset.car;
if (buy) try { for (const n of JSON.parse(localStorage.getItem(key) || '[]')) { const i = $(`[name="${n}"]`, buy); if (i) i.checked = true; } } catch {}
for (const d of document.querySelectorAll('.pick')) {
  const c = d.querySelectorAll('input'), show = () => { const n = d.querySelectorAll(':checked').length; $('summary i', d).textContent = buy ? `${n}/${c.length}` : n ? `${n} seçilib` : ''; };
  show(); d.addEventListener('change', () => { show(); if (buy) try { localStorage.setItem(key, JSON.stringify([...buy.querySelectorAll(':checked')].map(i => i.name))); } catch {} });
}

const cost = $('#cost');
if (cost) { const f = () => { for (const n of ['litr', 'full']) $(`[data-f="${n}"]`, cost).hidden = cost.kind.value !== 'fuel'; }; cost.kind.onchange = f; f(); }

const rem = $('#rem');
if (rem) { const f = first => { const o = rem.kind.selectedOptions[0]; $('#hint').textContent = o.dataset.hint; $('[data-f=title]', rem).hidden = rem.kind.value !== 'other'; if (!first) rem.mo.value = o.dataset.mo; }; rem.kind.onchange = () => f(); f(true); }
const pr = $('[data-print]'); if (pr) pr.onclick = () => print();

// Yer yalnız telefonda oxunur, serverə göndərilmir
const where = st => new Promise((ok, no) => {
  if (!navigator.geolocation) return no('Bu brauzer yeri göstərə bilmir.');
  st.textContent = 'Yer axtarılır…';
  navigator.geolocation.getCurrentPosition(p => { st.textContent = ''; ok({ la: p.coords.latitude.toFixed(5), lo: p.coords.longitude.toFixed(5), m: Math.round(p.coords.accuracy) }); },
    e => no(e.code === 1 ? 'Yerə icazə verilməyib. Telefonun ayarlarında brauzerə icazə ver.' : 'Yer tapılmadı. Açıq yerə çıx və yenidən yoxla.'), { enableHighAccuracy: true, timeout: 20000, maximumAge: 15000 });
});
const loc = $('#loc');
if (loc) loc.querySelector('button').onclick = async () => {
  const st = $('[role=status]', loc);
  try {
    const g = await where(st), t = `${loc.dataset.text} Yerim: https://maps.google.com/?q=${g.la},${g.lo} (dəqiqlik təxminən ${g.m} m)`, e = encodeURIComponent(t);
    $('#loc-t').textContent = t; $('[data-wa]', loc).href = 'https://wa.me/?text=' + e; $('[data-sms]', loc).href = 'sms:?&body=' + e; $('div[hidden]', loc)?.removeAttribute('hidden');
  } catch (e) { st.textContent = e; }
};
const when = t => { const d = new Date(t), z = n => String(n).padStart(2, '0'); return `${z(d.getDate())}.${z(d.getMonth() + 1)}, ${z(d.getHours())}:${z(d.getMinutes())}`; };
const park = $('#park');
if (park) {
  const st = $('[role=status]', park), read = () => { try { return JSON.parse(localStorage.getItem('park')); } catch { return null; } };
  const show = () => { const s = read(); $('[data-off]', park).hidden = !!s; $('[data-on]', park).hidden = !s; if (!s) return;
    $('[data-info]', park).textContent = when(s.t) + (s.n ? ' · ' + s.n : '') + (s.la ? ` · dəqiqlik ${s.m} m` : '');
    $('[data-go]', park).hidden = !s.la; $('[data-go]', park).href = /iPhone|iPad/.test(navigator.userAgent) ? `https://maps.apple.com/?daddr=${s.la},${s.lo}&dirflg=w` : `https://www.google.com/maps/dir/?api=1&destination=${s.la},${s.lo}&travelmode=walking`; };
  const keep = s => { try { localStorage.setItem('park', JSON.stringify({ t: Date.now(), n: $('#p-note').value.trim(), ...s })); show(); } catch { st.textContent = 'Brauzer yadda saxlamağa icazə vermir.'; } };
  $('[data-save]', park).onclick = async () => { try { keep(await where(st)); } catch (e) { if ($('#p-note').value.trim()) keep({}); st.textContent = e + ($('#p-note').value.trim() ? ' Yalnız qeydin saxlanıldı.' : ' Yeri qeyddə yazıb da saxlaya bilərsən.'); } };
  $('[data-del]', park).onclick = () => { localStorage.removeItem('park'); $('#p-note').value = ''; st.textContent = ''; show(); };
  show();
}
if (location.hash) try { const d = $(location.hash); if (d && d.tagName === 'DETAILS') d.open = true; } catch {}
if ('serviceWorker' in navigator) addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
}
