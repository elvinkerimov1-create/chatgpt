{
const box = document.querySelector('#drive'), $ = s => box.querySelector(s), rad = Math.PI / 180;
const store = (k, v) => { try { if (v === undefined) return JSON.parse(localStorage.getItem(k)); localStorage.setItem(k, JSON.stringify(v)); } catch { return null; } };
const send = d => fetch('/api/kamera', { method: 'POST', body: new URLSearchParams(d) }).then(r => r.ok ? r.json() : Promise.reject(r.status));
const vec = (a, b) => { const y = (b.la - a.la) * 111195, x = (b.lo - a.lo) * 111195 * Math.cos(a.la * rad); return { m: Math.hypot(x, y), to: (Math.atan2(x, y) / rad + 360) % 360 }; };
const turn = (a, b) => { const d = Math.abs(a - b) % 360; return Math.min(d, 360 - d); };

/* Siyahı telefonda da saxlanılır ki, internet kəsiləndə işləsin */
let cams = [], fresh = false, draw = () => {}, track = () => {};
const read = d => { cams = (d || []).map(([id, la, lo, dir, lim, ok]) => ({ id, la: la / 1e5, lo: lo / 1e5, dir, lim, ok })); const n = cams.filter(c => c.ok).length, my = cams.length - n;
  $('[data-count]').textContent = (n ? `Siyahıda ${n} kamera var.` : 'Hələ kamera yoxdur, ilk qeydi sən et.') + (my ? ` Təsdiq gözləyən qeydlərin: ${my}.` : ''); draw(); };
const load = async () => { try { const d = await fetch('/api/kamera').then(r => r.ok ? r.json() : Promise.reject()); store('cams', d); read(d); fresh = true; } catch { if (!fresh) { read(store('cams')); $('[data-count]').textContent += ' İnternet yoxdur, son siyahı işləyir.'; } } };
const flush = async () => { let l; while ((l = store('camq') || []).length) { try { await send(l[0]); } catch (e) { if (typeof e !== 'number' || e === 429 || e >= 500) return; } store('camq', (store('camq') || []).slice(1)); } };
flush().then(load); addEventListener('online', () => flush().then(load));

/* Səs: siqnal həmişə, danışıq telefonda azərbaycanca və ya türkcə səs varsa */
let ac, mute = false, voice = null;
const pick = () => { const v = window.speechSynthesis ? speechSynthesis.getVoices() : []; voice = v.find(x => /^az/i.test(x.lang)) || v.find(x => /^tr/i.test(x.lang)) || null; };
if (window.speechSynthesis) { pick(); speechSynthesis.addEventListener?.('voiceschanged', pick); }
const beep = (n, hz) => { if (mute || !ac) return; if (ac.state !== 'running') ac.resume(); for (let i = 0; i < n; i++) { const o = ac.createOscillator(), g = ac.createGain(), t = ac.currentTime + i * .22; o.frequency.value = hz; g.gain.setValueAtTime(.5, t); g.gain.exponentialRampToValueAtTime(.001, t + .18); o.connect(g).connect(ac.destination); o.start(t); o.stop(t + .2); } };
const say = (az, tr) => { if (mute || !voice) return; const u = new SpeechSynthesisUtterance(/^az/i.test(voice.lang) ? az : tr); u.voice = voice; u.lang = voice.lang; speechSynthesis.cancel(); setTimeout(() => speechSynthesis.speak(u), 500); };

let on = false, follow = true, watch, lock, last, head = null, spd = 0, seen = new Map(), passed = null, warned = 0, mine = null, seenAt = 0;
const awake = async () => { if (!on || document.visibilityState !== 'visible') return; try { lock = await navigator.wakeLock.request('screen'); } catch { $('[data-st]').textContent = 'Ekranın sönməsini telefonun ayarından bağla, bu brauzer özü saxlaya bilmir.'; } };
document.addEventListener('visibilitychange', () => { if (on && document.visibilityState === 'visible') { awake(); ac?.resume(); } });

const move = p => {
  const g = p.coords, now = { la: g.latitude, lo: g.longitude, t: p.timestamp, m: g.accuracy }; seenAt = Date.now();
  if (g.accuracy > 100) { $('[data-cam]').textContent = 'GPS zəifdir, açıq yerə çıx.'; return; }
  if (g.speed != null && g.speed >= 0) { spd = g.speed * 3.6; if (spd > 8 && g.heading != null && !isNaN(g.heading)) head = g.heading; else if (spd > 8 && last && vec(last, now).m > 8) head = vec(last, now).to; last = now; }
  else if (!last) last = now;
  else { const d = vec(last, now), s = (now.t - last.t) / 1000; if (s >= .8 && d.m > 8) { spd = Math.min(d.m / s * 3.6, 250); head = d.to; last = now; } else if (s > 4) { spd = 0; last = now; } }
  $('[data-speed]').textContent = Math.round(spd);
  let next = null; const range = spd > 90 ? 900 : 500;
  if (head !== null) for (const c of cams) {
    const v = vec(now, c); if (v.m > 3000) { seen.delete(c.id); continue; } if (c.dir >= 0 && turn(head, c.dir) > 45) continue;
    const off = turn(head, v.to);
    if (seen.has(c.id) && off > 90 && v.m > 30) { if (seen.get(c.id) === 1) { seen.set(c.id, 2); passed = c; $('[data-no]').hidden = false; setTimeout(() => { if (passed === c) { passed = null; $('[data-no]').hidden = true; } }, 40000); } continue; }
    if (seen.get(c.id) !== 2 && off <= 40 && v.m <= 2000 && (!next || v.m < next.m)) next = { c, m: v.m };
  }
  const el = $('[data-cam]'), fast = next && next.c.lim && spd > next.c.lim + 2, near = next && next.m <= range && spd > 5;
  el.className = 'cam' + (near ? fast ? ' bad' : ' on' : '');
  el.textContent = next ? `Kamera ${Math.max(10, Math.round(next.m / 10) * 10)} m` + (next.c.lim ? ` · hədd ${next.c.lim}` : '') + (next.c.ok ? '' : ' · sənin qeydin') : 'Yaxında məlum kamera yoxdur';
  track(now, near ? next.c.id : null);
  if (!near) return;
  if (!seen.has(next.c.id)) { seen.set(next.c.id, 1); warned = Date.now(); beep(fast ? 4 : 2, fast ? 1200 : 880); const l = next.c.lim; say('Qabaqda kamera' + (l ? `, hədd ${l}` : ''), 'Gabakta kamera' + (l ? `, hedd ${l}` : '')); }
  else if (fast && Date.now() - warned > 5000) { warned = Date.now(); beep(4, 1200); }
};
const fail = e => { if (e.code === 1) { stop(); $('[data-count]').textContent = 'Yerə icazə verilməyib. Telefonun ayarlarında brauzerə icazə ver.'; } else $('[data-cam]').textContent = 'GPS siqnalı yoxdur, xəbərdarlıq işləmir.'; };
const stop = () => { on = false; navigator.geolocation.clearWatch(watch); lock?.release?.().catch(() => {}); $('[data-off]').hidden = false; $('[data-on]').hidden = true; document.body.classList.remove('drv'); track(null, null); };
setInterval(() => { if (on && seenAt && Date.now() - seenAt > 15000) { spd = 0; $('[data-speed]').textContent = '–'; $('[data-cam]').className = 'cam'; $('[data-cam]').textContent = 'GPS siqnalı yoxdur, xəbərdarlıq işləmir.'; } }, 3000);

$('[data-start]').onclick = () => {
  if (!navigator.geolocation) { $('[data-count]').textContent = 'Bu brauzer yeri göstərə bilmir.'; return; }
  on = true; follow = true; last = null; head = null; spd = 0; seenAt = 0; seen.clear(); $('[data-off]').hidden = true; $('[data-on]').hidden = false; $('[data-cam]').textContent = 'Yer axtarılır…'; $('[data-cam]').className = 'cam'; document.body.classList.add('drv'); scrollTo(0, 0);
  ac ??= new (window.AudioContext || window.webkitAudioContext)(); ac.resume(); beep(1, 880); say('Sürüş başladı', 'Sürüş başladı'); awake(); load();
  watch = navigator.geolocation.watchPosition(move, fail, { enableHighAccuracy: true, maximumAge: 0, timeout: 20000 });
};
$('[data-stop]').onclick = stop;
$('[data-mute]').onclick = e => { mute = !mute; e.target.textContent = mute ? 'Səsi aç' : 'Səsi bağla'; e.target.setAttribute('aria-pressed', mute); if (mute) window.speechSynthesis?.cancel(); };
const queue = d => { store('camq', [...(store('camq') || []), d].slice(-30)); };
$('[data-add]').onclick = async () => {
  const st = $('[data-st]'); if (!last || head === null || Date.now() - seenAt > 10000) { st.textContent = 'Hərəkətdə olanda, kameranın yanında bas: istiqamət də lazımdır.'; return; }
  if (last.m > 50) { st.textContent = 'GPS hələ dəqiq deyil, bir azdan yenidən bas.'; return; }
  const d = { la: last.la.toFixed(5), lo: last.lo.toFixed(5), dir: Math.round(head) % 360 }; st.textContent = 'Göndərilir…';
  try { mine = (await send(d)).id; seen.set(mine, 2); st.textContent = 'Yazıldı, təşəkkür edirik!'; $('[data-ask]').hidden = false; const m = mine; setTimeout(() => { if (mine === m) $('[data-ask]').hidden = true; }, 60000); load(); }
  catch (e) { if (typeof e === 'number') st.textContent = e === 429 ? 'Bu gün üçün limit dolub.' : e === 400 ? 'Yalnız Azərbaycandakı yerlər qəbul olunur.' : 'Alınmadı, yenidən bas.'; else { queue(d); st.textContent = 'İnternet yoxdur, qayıdanda göndəriləcək.'; } }
};
for (const b of box.querySelectorAll('[data-lim]')) b.onclick = async () => { try { await send({ id: mine, lim: b.dataset.lim }); $('[data-st]').textContent = `Hədd ${b.dataset.lim} yazıldı.`; $('[data-ask]').hidden = true; load(); } catch { $('[data-st]').textContent = 'Hədd yazılmadı, yenidən bas.'; } };
$('[data-no]').onclick = async () => { const c = passed; if (!c) return; $('[data-no]').hidden = true; passed = null; const d = { id: c.id, yox: 1 }; $('[data-st]').textContent = 'Qeyd olundu.'; try { await send(d); load(); } catch (e) { if (typeof e !== 'number') queue(d); else $('[data-st]').textContent = 'Alınmadı.'; } };

/* ---------- Xəritə: Leaflet yalnız "Xəritə" basanda yüklənir ---------- */
const WAY = ['şimala', 'şimal-şərqə', 'şərqə', 'cənub-şərqə', 'cənuba', 'cənub-qərbə', 'qərbə', 'şimal-qərbə'];
const el = (t, c, x) => { const e = document.createElement(t); if (c) e.className = c; if (x != null) e.textContent = x; return e; };
const need = () => window.L ? Promise.resolve() : new Promise((ok, no) => { const c = el('link'), s = el('script'); c.rel = 'stylesheet'; c.href = '/leaflet.css'; s.src = '/leaflet.js'; s.onload = ok; s.onerror = () => { s.remove(); no(); }; document.head.append(c, s); });
let map, dot, marks = new Map(), hot = null;
const open = c => { // nöqtənin pəncərəsi
  const d = el('div'), b = el('button', 'btn', 'Burada kamera yoxdur'); let sure = false; b.type = 'button';
  d.append(el('b', '', c.lim ? `Hədd ${c.lim} km/saat` : 'Hədd bilinmir'), el('div', '', c.dir < 0 ? 'Hər iki istiqamət' : `${WAY[Math.round(c.dir / 45) % 8]} gedənlər üçün`)); if (!c.ok) d.append(el('div', 'mut', 'Sənin qeydin, təsdiq gözləyir')); d.append(b);
  b.onclick = async () => { if (!sure) { sure = true; b.textContent = 'Əminsən? Yenidən bas'; return; } b.disabled = true; try { await send({ id: c.id, yox: 1 }); map.closePopup(); $('[data-mapst]').textContent = 'Qeyd olundu, bu kamera səndə daha görünməyəcək.'; load(); } catch { b.disabled = false; b.textContent = 'Alınmadı, yenidən bas'; } };
  return d;
};
const pin = c => { // eyni dirəkdə iki tərəfin kamerası üst-üstə düşməsin deyə nöqtə yolun sağına çəkilir
  const h = c.dir * rad, x = c.dir < 0 ? 0 : Math.cos(h) * 17, y = c.dir < 0 ? 0 : Math.sin(h) * 17;
  const m = L.marker([c.la, c.lo], { title: 'Kamera' + (c.lim ? `, hədd ${c.lim}` : ''), icon: L.divIcon({ className: 'pt' + (c.ok ? '' : ' my') + (c.id === hot ? ' hot' : ''), iconSize: [32, 32], iconAnchor: [16 - x, 16 - y], popupAnchor: [x, y - 14], html: (c.dir < 0 ? '' : `<i style="transform:rotate(${c.dir}deg)"></i>`) + `<span>${c.lim || '•'}</span>` }) });
  return m.bindPopup(() => open(c), { autoPanPadding: [20, 20] });
};
const heap = (g, z) => L.marker([g.la / g.n, g.lo / g.n], { title: `${g.n} kamera`, icon: L.divIcon({ className: 'hp', iconSize: [42, 42], html: `<span>${g.n}</span>` }) }).on('click', () => map.setView([g.la / g.n, g.lo / g.n], Math.min(z + 2, 15)));
const paint = () => {
  const z = map.getZoom(), area = map.getBounds().pad(.3), want = new Map(), grid = new Map();
  for (const c of cams) { if (z >= 14) { if (area.contains([c.la, c.lo])) want.set(`c${c.id}:${c.lim}:${c.ok}`, () => pin(c)); continue; }
    const p = map.project([c.la, c.lo], z), k = `${Math.floor(p.x / 64)}:${Math.floor(p.y / 64)}`, g = grid.get(k) || { n: 0, la: 0, lo: 0, c }; g.n++; g.la += c.la; g.lo += c.lo; grid.set(k, g); }
  const done = []; // bir-birinə toxunan qruplar birləşir
  for (const [k, g] of [...grid].sort((a, b) => b[1].n - a[1].n)) { const p = map.project([g.la / g.n, g.lo / g.n], z), t = done.find(d => d.p.distanceTo(p) < 46); if (t) { t.g.n += g.n; t.g.la += g.la; t.g.lo += g.lo; grid.delete(k); } else done.push({ p, g }); }
  for (const [k, g] of grid) if (area.contains([g.la / g.n, g.lo / g.n])) g.n === 1 ? want.set(`c${g.c.id}:${g.c.lim}:${g.c.ok}`, () => pin(g.c)) : want.set(`g${z}:${k}:${g.n}`, () => heap(g, z));
  for (const [k, m] of marks) if (!want.has(k)) { m.remove(); marks.delete(k); }
  for (const [k, f] of want) if (!marks.has(k)) marks.set(k, f().addTo(map));
};
const here = p => { if (!dot) dot = L.circleMarker([p.la, p.lo], { radius: 9, color: '#fff', weight: 3, fillColor: '#1668dc', fillOpacity: 1, interactive: false }).addTo(map); else dot.setLatLng([p.la, p.lo]); };
const start = () => {
  let far = null; try { far = JSON.parse(sessionStorage.getItem('xerite')); } catch {}
  map = L.map('map', { center: far?.c || [40.4, 49.87], zoom: far?.z || 11, minZoom: 6, maxZoom: 18, maxBounds: [[37, 43], [43, 52.5]] });
  map.attributionControl.setPrefix('<a href="https://leafletjs.com" rel="noopener">Leaflet</a>');
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '<a href="https://www.openstreetmap.org/copyright" rel="noopener">© OpenStreetMap contributors</a>' })
    .on('tileerror', () => { $('[data-mapst]').textContent = 'Xəritənin fonu yüklənmir, kameralar yenə görünür.'; }).on('tileload', () => { if (/fonu/.test($('[data-mapst]').textContent)) $('[data-mapst]').textContent = ''; }).addTo(map);
  map.on('moveend', () => { paint(); const c = map.getCenter(); try { sessionStorage.setItem('xerite', JSON.stringify({ c: [c.lat, c.lng], z: map.getZoom() })); } catch {} }).on('dragstart', () => { follow = false; });
  draw = paint; paint();
  new ResizeObserver(() => map.invalidateSize()).observe($('#map'));
  track = (p, id) => {
    if (id !== hot) { for (const [k, m] of marks) { const i = k[0] === 'c' ? parseInt(k.slice(1)) : 0; if (i) m.getElement()?.classList.toggle('hot', i === id); } hot = id; }
    if (!p || box.dataset.v !== 'map') return; here(p); if (follow && !map._popup?.isOpen()) map.setView([p.la, p.lo], Math.max(map.getZoom(), 15), { animate: false });
  };
};
for (const b of box.querySelectorAll('[data-v]')) b.onclick = async () => {
  const m = b.dataset.v === 'map'; box.dataset.v = b.dataset.v; for (const x of box.querySelectorAll('[data-v]')) x.setAttribute('aria-pressed', x === b); $('[data-map]').hidden = !m; if (!m) return;
  try { await need(); if (!map) start(); else map.invalidateSize(); if (on && last) { follow = true; track(last, hot); } } catch { $('[data-mapst]').textContent = 'Xəritə açılmadı. İnterneti yoxla və yenidən bas.'; }
};
$('[data-me]').onclick = () => {
  const st = $('[data-mapst]'); if (!map) return; follow = true; if (on && last) { track(last, hot); return; } if (!navigator.geolocation) { st.textContent = 'Bu brauzer yeri göstərə bilmir.'; return; } st.textContent = 'Yer axtarılır…';
  navigator.geolocation.getCurrentPosition(p => { st.textContent = ''; const g = { la: p.coords.latitude, lo: p.coords.longitude }; here(g); map.setView([g.la, g.lo], 15); }, e => { st.textContent = e.code === 1 ? 'Yerə icazə verilməyib. Telefonun ayarlarında brauzerə icazə ver.' : 'Yer tapılmadı, yenidən yoxla.'; }, { enableHighAccuracy: true, timeout: 20000, maximumAge: 15000 });
};
}
