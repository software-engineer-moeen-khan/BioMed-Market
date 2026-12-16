const API = window.API_BASE;
const S = { token: localStorage.getItem('token'), user: null, deps: [] };
const F = { q: '', department_id: '', condition: '', city: '' };
const AF = { ads: 'review', stores: 'pending', engineers: 'pending', q: '' };
const EF = { city: '', speciality: '', emergency: '', verified: '' };
const MACHINES = ['Ultrasound', 'X-ray & Radiology', 'CT & MRI', 'Patient Monitoring', 'ICU & Ventilators', 'Laboratory', 'Dental', 'Cardiology (ECG, Echo)', 'Operation Theatre', 'General Biomedical'];
const SERVICES = ['Repair', 'Installation', 'Maintenance (PPM)', 'Calibration', 'Inspection', 'Training'];
const BUYER_TYPES = ['Hospital', 'Clinic', 'Laboratory', 'Dealer', 'Other'];
const CITIES = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Sialkot', 'Gujranwala', 'Hyderabad', 'Bahawalpur', 'Sargodha', 'Abbottabad', 'Other'];
const COND = { new: 'New', used: 'Used', refurbished: 'Refurbished', disposables: 'Disposables', pharma: 'Pharma' };
const STATUS = { draft: 'Draft', review: 'Under review', published: 'Published', rejected: 'Rejected', archived: 'Archived', banned: 'Banned' };
const REASONS = { not_medical: 'Product not related to medical', spam: 'Spam', scam: 'Scam / Fraud', inappropriate: 'Inappropriate content', other: 'Other' };
const P = {
  home: '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
  store: '<path d="M3 9l1.5-5h15L21 9M4 9v11h16V9M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M9 20v-6h6v6"/>',
  plus: '<path d="M12 5v14M5 12h14"/>',
  heart: '<path d="M12 21s-7-4.6-9.3-9A5.4 5.4 0 0 1 12 6.3 5.4 5.4 0 0 1 21.3 12C19 16.4 12 21 12 21z"/>',
  user: '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
  bell: '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 0 0 4 0"/>',
  search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
  back: '<path d="M19 12H5M12 19l-7-7 7-7"/>',
  check: '<path d="M20 6 9 17l-5-5"/>',
  pin: '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
  phone: '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
  chat: '<path d="M21 12a8.5 8.5 0 0 1-12.6 7.4L3 21l1.6-5.4A8.5 8.5 0 1 1 21 12z"/>',
  mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
  flag: '<path d="M4 21V4h13l-2 4 2 4H4"/>',
  trash: '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>',
  shield: '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.500-1 8-4 8-9V6z"/>',
  chev: '<path d="m9 6 6 6-6 6"/>',
  camera: '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>',
  box: '<path d="M3 8l9-5 9 5v8l-9 5-9-5zM3 8l9 5 9-5M12 13v8"/>',
  out: '<path d="M9 21H5V3h4M16 17l5-5-5-5M21 12H9"/>',
  eye: '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
  eyeOff: '<path d="M3 3l18 18M10.6 5.1A10.9 10.9 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.2 4.2M6.6 6.6C3.8 8.4 2 12 2 12s3.5 7 10 7a10 10 0 0 0 5.4-1.6M9.9 9.9a3 3 0 0 0 4.2 4.2"/>',
  copy: '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v1"/>',
  up: '<path d="M12 19V5M5 12l7-7 7 7"/>',
  share: '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"/>',
  wrench: '<path d="M14.7 6.3a4 4 0 0 0 5 5L21 13l-8 8-3-3 8-8-1.3-1.3a4 4 0 0 1-5-5L13 2.4A6 6 0 0 0 14.7 6.3zM3 21l6-6"/>',
  list: '<path d="M9 6h12M9 12h12M9 18h12M4 6h.01M4 12h.01M4 18h.01"/>',
  cross: '<path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/>',
  tag: '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.5"/>',
  grid: '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
  help: '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.7M12 17v.01"/>',
};
const $ = (s, r = document) => r.querySelector(s);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const ic = n => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${P[n]}</svg>`;
const money = n => 'Rs ' + Number(n).toLocaleString('en-PK');
const priceOf = a => a.call_for_price ? 'Contact for Price' : money(a.price);
const MAX_PICS = 5;
const ago = d => { const m = (Date.now() - new Date(d)) / 6e4; return m < 60 ? Math.max(1, m | 0) + 'm ago' : m < 1440 ? (m / 60 | 0) + 'h ago' : (m / 1440 | 0) + 'd ago'; };
const opts = (o, sel) => (Array.isArray(o) ? o.map(v => Array.isArray(v) ? v : [v, v]) : Object.entries(o)).map(([v, t]) => `<option value="${esc(v)}" ${String(sel ?? '') === String(v) ? 'selected' : ''}>${esc(t)}</option>`).join('');
const waNum = n => { n = String(n || '').replace(/\D/g, ''); return n.startsWith('0') ? '92' + n.slice(1) : n; };
const BRAND = `<div class="brand"><img class="logo" src="logo.png" alt=""><span>BioMed <b>Market</b></span></div>`;
const VERIFIED = `<i class="vf">${ic('check')}</i>`;
const EMPTY = t => `<div class="empty">${t}</div>`;
const LOADING = '<div class="load"></div>';

async function api(path, opt = {}) {
  const headers = { Accept: 'application/json' };
  if (S.token) headers.Authorization = 'Bearer ' + S.token;
  let body = opt.body;
  if (body && !(body instanceof FormData)) { headers['Content-Type'] = 'application/json'; body = JSON.stringify(body); }
  let res;
  try { res = await fetch(API + path, { method: opt.method || (body ? 'POST' : 'GET'), headers, body }); }
  catch (e) { throw new Error('Cannot reach the server. Check your connection.'); }
  if (opt.blob && res.ok) return res.blob();
  const data = await res.json().catch(() => ({}));
  if (res.status === 401 && S.token) logout(true);
  if (!res.ok) throw new Error(data.errors ? Object.values(data.errors)[0][0] : data.message || 'Something went wrong.');
  return data;
}

async function run(fn, btn) {
  try { if (btn) btn.disabled = true; return await fn(); }
  catch (e) { toast(e.message, true); }
  finally { if (btn) btn.disabled = false; }
}

function toast(msg, bad) {
  const t = $('#toast');
  t.textContent = msg;
  t.className = 'show' + (bad ? ' bad' : '');
  clearTimeout(t.timer);
  t.timer = setTimeout(() => t.className = '', 2800);
}

function sheet(html) {
  const s = $('#sheet');
  s.innerHTML = html ? `<div class="bg" onclick="sheet()"></div><div class="panel">${html}</div>` : '';
  s.className = html ? 'open' : '';
}

function ask(heading, done, value = '') {
  sheet(`<h3>${heading}</h3><form onsubmit="event.preventDefault();const v=this.reason.value;sheet();ask.done(v)"><textarea name="reason" placeholder="Write here…" required>${esc(value)}</textarea><button class="btn">Confirm</button></form>`);
  ask.done = done;
}

const act = (path, body, msg, method = 'POST') => run(async () => { await api(path, { method, body }); toast(msg || 'Done'); await loadMe(); route(); });

function shrink(file) {
  return new Promise(done => {
    const im = new Image();
    im.onload = () => {
      const k = Math.min(1, 1600 / Math.max(im.width, im.height)), c = document.createElement('canvas');
      c.width = im.width * k; c.height = im.height * k;
      c.getContext('2d').drawImage(im, 0, 0, c.width, c.height);
      c.toBlob(b => done(b || file), 'image/jpeg', .82);
    };
    im.onerror = () => done(file);
    im.src = URL.createObjectURL(file);
  });
}

async function fd(form) {
  const d = new FormData();
  for (const el of form.elements) {
    if (!el.name || el.disabled) continue;
    if (el.type === 'checkbox') d.append(el.name, el.checked ? 1 : 0);
    else if (el.type === 'select-multiple') d.append(el.name, [...el.selectedOptions].map(o => o.value).join(', '));
    else if (el.type === 'file') { for (const file of el.files) d.append(el.name, await shrink(file), 'photo.jpg'); }
    else d.append(el.name, el.value);
  }
  return d;
}

function send(e, path, msg, after) {
  e.preventDefault();
  const f = e.target;
  run(async () => { const r = await api(path, { body: await fd(f) }); sheet(); if (msg) toast(msg); if (after) after(r); }, $('.btn', f));
  return false;
}

function bar(heading, back) {
  $('#top').innerHTML = heading ? `${back ? `<button class="ib" onclick="history.back()">${ic('back')}</button>` : ''}<h1>${esc(heading)}</h1>` : `${BRAND}<a class="ib bell" id="bell" href="#/notifications">${ic('bell')}</a>`;
  if (!heading) refreshBell();
}

function view(html) { $('#view').innerHTML = html; }

function tabs(path) {
  const t = [['/', 'home', 'Home'], ['/stores', 'store', 'Stores'], ['/ad-form', 'plus', 'Sell'], ['/favorites', 'heart', 'Saved'], ['/account', 'user', 'Account']];
  $('#tabs').innerHTML = t.map(([p, i, l]) => `<a href="#${p}" ${p === '/' ? 'onclick="return goHome()"' : ''} class="${p === '/ad-form' ? 'sell ' : ''}${path === p ? 'on' : ''}">${ic(i)}<span>${l}</span></a>`).join('');
}

async function refreshBell() {
  if (S.token && Date.now() - (refreshBell.at || 0) > 30000) {
    refreshBell.at = Date.now();
    try { S.user = await api('/me'); } catch (e) {}
  }
  const b = $('#bell'), n = S.user ? S.user.unread_count : 0;
  if (b) b.innerHTML = ic('bell') + (n ? `<i class="badge">${n > 99 ? '99+' : n}</i>` : '');
}

function goHome() {
  Object.assign(F, { q: '', department_id: '', condition: '', city: '' });
  if ((location.hash || '#/') !== '#/') return true;
  route();
  return false;
}

function need() {
  if (S.user) return true;
  toast('Please log in first');
  location.hash = '/account';
  return false;
}

async function loadMe() {
  if (!S.token) return;
  try { S.user = await api('/me'); } catch (e) { if (S.token) toast(e.message, true); }
}

function logout(silent) {
  if (!silent) api('/logout', { method: 'POST' }).catch(() => {});
  S.token = S.user = null;
  localStorage.removeItem('token');
  if (location.hash === '#/account') route(); else location.hash = '/account';
}

const pic = a => a.images && a.images[0] ? a.images[0].url : '';
const card = a => `<a class="card" href="#/ad/${a.id}"><div class="ph">${pic(a) ? `<img src="${esc(pic(a))}" loading="lazy">` : ic('camera')}<span class="tag">${a.is_offer ? 'Offer' : COND[a.condition]}</span><button class="fav cf ${a.is_favorite ? 'on' : ''}" aria-label="Save ad" onclick="event.preventDefault();event.stopPropagation();fav(${a.id},this)">${ic('heart')}</button></div><div class="cb"><b>${priceOf(a)}</b><p>${esc(a.title)}</p><small class="sn">${ic('store')}<span>${esc(a.store ? a.store.name : '')}</span>${a.store && a.store.is_verified ? VERIFIED : ''}</small><small>${ic('pin')}${esc(a.store ? a.store.city : '')}</small></div></a>`;
const grid = (list, none) => list.length ? `<div class="grid">${list.map(card).join('')}</div>` : EMPTY(none);
const thumb = a => pic(a) ? `<img class="av sq" src="${esc(pic(a))}">` : `<span class="av sq">${ic('camera')}</span>`;
const avatar = s => s.logo_url ? `<img class="av" src="${esc(s.logo_url)}">` : `<span class="av">${esc((s.name || '?')[0].toUpperCase())}</span>`;
const menu = (href, icon, label, extra = '') => `<a class="item" href="${href}"><span class="av">${ic(icon)}</span><div><b>${label}</b>${extra}</div>${ic('chev')}</a>`;
const reach = (phone, wa, email, text) => phone || wa || email ? `<div class="cta">${phone ? `<a class="btn ghost" href="tel:${esc(phone)}">${ic('phone')}Call</a>` : ''}${wa ? `<a class="btn wa" href="https://wa.me/${waNum(wa)}${text ? '?text=' + encodeURIComponent(text) : ''}">${ic('chat')}WhatsApp</a>` : ''}${email ? `<a class="btn ghost" href="mailto:${esc(email)}">${ic('mail')}Email</a>` : ''}</div>` : '<small>Contact details are not available.</small>';
const contact = (s, text) => s.status && s.status !== 'approved' ? '<div class="note pending"><b>Store is under review</b><br>You can contact this store once admin approves it.</div>'
  : s.is_verified ? reach(s.phone || s.whatsapp, s.whatsapp, s.email, text) : reach(null, null, s.email, text) + '<small>Call and WhatsApp are available for verified stores only.</small>';

async function home() {
  bar();
  view(`<div id="banners"></div><div id="headline"></div><div class="search">${ic('search')}<input placeholder="Search medical equipment…" value="${esc(F.q)}" oninput="searchAds(this.value)" onkeydown="if(event.key==='Enter'){this.blur();searchAds(this.value,1)}"></div>
    <div class="chips" id="deps"></div>
    <div class="filters"><select onchange="F.condition=this.value;loadAds()">${opts({ '': 'Any condition', ...COND }, F.condition)}</select><select onchange="F.city=this.value;loadAds()">${opts([['', 'All cities'], ...CITIES], F.city)}</select></div><div id="promo-home"></div>
    <div class="short"><a href="#/categories">${ic('grid')}<span>Categories</span></a><a href="#/offers">${ic('tag')}<span>Offers</span></a><a href="#/hospitals">${ic('cross')}<span>Hospitals</span></a><a href="#/packages">${ic('box')}<span>Packages</span></a><a href="#/engineers">${ic('wrench')}<span>Engineers</span></a><a href="#/requests">${ic('list')}<span>Buyer Requests</span></a></div>
    <div id="reqs"></div><div id="feed">${LOADING}</div>`);
  await loadDeps();
  drawExtras();
  drawReqs();
  drawDeps();
  loadAds();
}

function drawDeps() {
  $('#deps').innerHTML = [{ id: '', name: 'All' }, ...S.deps].map(d => `<button class="chip ${String(F.department_id) === String(d.id) ? 'on' : ''}" onclick="F.department_id='${d.id}';drawDeps();loadAds()">${esc(d.name)}</button>`).join('');
}

function searchAds(value, now) {
  const q = value.trim();
  clearTimeout(searchAds.timer);
  searchAds.timer = setTimeout(() => { if (q !== F.q) { F.q = q; loadAds(); } }, now || !q ? 0 : 400);
}

function loadAds(page = 1) {
  const feed = $('#feed'), turn = loadAds.turn = (loadAds.turn || 0) + 1;
  if (page === 1) feed.innerHTML = LOADING;
  return run(async () => {
    const r = await api('/ads?' + new URLSearchParams({ ...F, page }));
    if (turn !== loadAds.turn || !feed.isConnected) return;
    if ($('#reqs')) $('#reqs').hidden = !!F.q;
    if (page === 1) feed.innerHTML = r.data.length ? '<div class="grid"></div>' : EMPTY(F.q ? `No products found for "${esc(F.q)}".<br>Post a buyer request and sellers will contact you.<a class="btn" href="#/request-form/${encodeURIComponent(F.q)}">${ic('plus')}Post a buyer request</a>` : 'No ads found.');
    if (!r.data.length) return;
    const more = $('.more', feed);
    if (more) more.remove();
    $('.grid', feed).insertAdjacentHTML('beforeend', r.data.map(card).join(''));
    if (r.current_page < r.last_page) feed.insertAdjacentHTML('beforeend', `<button class="btn ghost more" onclick="loadAds(${page + 1})">Load more</button>`);
  });
}

async function adDetail(id) {
  bar('Ad details', true);
  view(LOADING);
  const a = await api('/ads/' + id), s = a.store || {}, mine = S.user && S.user.id === a.user_id, canShare = isOn((await settings().catch(() => ({}))).share_ads);
  shareAd.a = a;
  const rows = [['Condition', COND[a.condition]], ['Department', a.department && a.department.name], ['Make', a.make], ['Model', a.model], ['Manufactured', a.manufactured_on], ['Quantity', a.quantity], ...a.properties.map(p => [p.label, p.value])].filter(r => r[1]);
  const n = a.images.length, arrow = d => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="${d}"/></svg>`;
  view(`<div class="gal"><div class="gallery" id="gal" onscroll="galSync()">${n ? a.images.map(i => `<img src="${esc(i.url)}" onclick="zoom(this.src)">`).join('') : `<div class="noimg">${ic('camera')}</div>`}</div>${n > 1 ? `<button class="gnav prev" aria-label="Previous photo" onclick="galGo(-1)">${arrow('m15 6-6 6 6 6')}</button><button class="gnav next" aria-label="Next photo" onclick="galGo(1)">${arrow('m9 6 6 6-6 6')}</button><span class="gcount" id="gcount">1 / ${n}</span>` : ''}</div>${n > 1 ? `<div class="thumbs">${a.images.map((i, k) => `<img src="${esc(i.url)}" class="${k ? '' : 'on'}" onclick="galTo(${k})">`).join('')}</div>` : ''}
    <section class="pad">
      ${a.status !== 'published' ? `<div class="note ${a.status}"><b>${STATUS[a.status]}</b>${a.rejection_reason ? '<br>' + esc(a.rejection_reason) : ''}</div>` : ''}
      ${a.is_offer ? '<div class="note approved"><b>Special offer</b></div>' : ''}
      <div class="row"><h2 class="price">${priceOf(a)}</h2><span style="display:flex">${canShare ? `<button class="ib" aria-label="Share" onclick="shareAd()">${ic('share')}</button>` : ''}<button class="ib fav ${a.is_favorite ? 'on' : ''}" onclick="fav(${a.id},this)">${ic('heart')}</button></span></div>
      <h3>${esc(a.title)}</h3>
      <table class="info">${rows.map(r => `<tr><th>${esc(r[0])}</th><td>${esc(r[1])}</td></tr>`).join('')}</table>
      <div id="promo-ad"></div>${a.description ? `<h4>Description</h4><p class="txt">${esc(a.description)}</p>` : ''}
      ${a.sections.map(x => `<h4>${esc(x.title)}</h4><p class="txt">${esc(x.body)}</p>`).join('')}
      <a class="seller" href="#/store/${s.id}">${avatar(s)}<div><b>${esc(s.name)}</b> ${s.is_verified ? VERIFIED : ''}<small>${ic('pin')}${esc(s.city)}</small></div>${ic('chev')}</a>
      ${mine ? `<a class="btn" href="#/ad-form/${a.id}">Edit ad</a>` : contact(s, 'Hi, I am interested: ' + a.title + ', Found this on BioMed Market. Please share details.') + `<button class="link danger" onclick="reportAd(${a.id})">${ic('flag')}Report ad</button>`}
    </section>`);
  drawPromos('ad');
}

function fav(id, el) {
  if (!need()) return;
  run(async () => {
    const r = await api(`/ads/${id}/favorite`, { method: 'POST' });
    el.classList.toggle('on', r.is_favorite);
    toast(r.is_favorite ? 'Saved' : 'Removed from saved');
  });
}

function reportAd(id) {
  if (!need()) return;
  sheet(`<h3>Report ad</h3><form onsubmit="return send(event,'/ads/${id}/report','Report sent. Thank you.')"><label>Reason<select name="reason" required>${opts([['', 'Select a reason'], ...Object.entries(REASONS)])}</select></label><label>Description (optional)<textarea name="description" placeholder="Add any additional details…"></textarea></label><button class="btn">Send report</button></form>`);
}

async function stores() {
  bar('Stores');
  view(`<div class="search">${ic('search')}<input placeholder="Search stores…" oninput="stores.q=this.value;drawStores()"></div><div class="chips" style="padding-bottom:12px"><button class="chip" id="vchip" onclick="stores.verified=!stores.verified;drawStores()">Verified stores only</button></div><div id="list">${LOADING}</div>`);
  stores.q = '';
  stores.all = await api('/stores');
  drawStores();
}

function drawStores() {
  const q = stores.q.toLowerCase(), l = stores.all.filter(s => (s.name + ' ' + s.city).toLowerCase().includes(q) && (!stores.verified || s.is_verified));
  $('#vchip').classList.toggle('on', !!stores.verified);
  $('#list').innerHTML = l.length ? l.map(s => `<a class="item" href="#/store/${s.id}">${avatar(s)}<div><b>${esc(s.name)} ${s.is_verified ? VERIFIED : ''}</b><small>${ic('pin')}${esc(s.city)} · ${s.ads_count} ads</small></div>${ic('chev')}</a>`).join('') : EMPTY('No stores found.');
}

async function storeDetail(id) {
  bar('Store', true);
  view(LOADING);
  const [s, ads] = await Promise.all([api('/stores/' + id), api('/ads?store_id=' + id)]), canShare = isOn((await settings().catch(() => ({}))).share_stores);
  shareStore.s = s; shareStore.ads = ads.data || ads;
  view(`<section class="pad shead">${avatar(s)}<h2>${esc(s.name)} ${s.is_verified ? VERIFIED : ''}</h2><small>${ic('pin')}${esc(s.address)}, ${esc(s.city)}</small>${canShare ? `<button class="btn ghost" style="width:auto;margin:8px auto 0;padding:8px 18px" onclick="shareStore()">${ic('share')}Share store</button>` : ''}${s.description ? `<p class="txt">${esc(s.description)}</p>` : ''}${contact(s)}</section><h4 class="pad" style="padding-bottom:0">Ads (${ads.total})</h4>${grid(ads.data, 'No published ads for this store.')}`);
}

const reqCard = (r, mine) => `<div class="item col"><div class="item in"><span class="av">${ic('list')}</span><div><b>${esc(r.title)}</b><small>${esc(r.buyer_type)} · ${ic('pin')}${esc(r.city)} · ${ago(r.created_at)}</small><small>${[r.condition && COND[r.condition], r.quantity && 'Qty ' + r.quantity, 'Budget: ' + (r.budget || 'ask buyer')].filter(Boolean).map(esc).join(' · ')}</small>${r.details ? `<small>${esc(r.details)}</small>` : ''}${mine ? `<small class="st ${r.status === 'open' ? 'approved' : 'archived'}">${r.status === 'open' ? 'Open' : 'Closed'}</small>` : ''}</div></div><div class="acts">${mine ? `<button class="mini" onclick="act('/buyer-requests/${r.id}/close')">${r.status === 'open' ? 'Close' : 'Reopen'}</button>` : `<a class="mini ok" href="https://wa.me/${waNum(r.whatsapp)}?text=${encodeURIComponent('Hi, I saw your request on BioMed Market: ' + r.title)}">WhatsApp buyer</a>`}${mine || (S.user && S.user.is_admin) ? `<button class="mini bad" onclick="act('/buyer-requests/${r.id}',null,'Request deleted','DELETE')">Delete</button>` : ''}</div></div>`;

const isSeller = () => !!(S.user && (S.user.is_admin || (S.user.store && S.user.store.status === 'approved')));
const POST_REQ = `<section class="pad" style="padding-bottom:0"><a class="btn ghost" href="#/request-form">${ic('plus')}Post your equipment request</a></section>`;

async function drawReqs() {
  if (!isSeller()) { if ($('#reqs')) $('#reqs').innerHTML = POST_REQ; return; }
  const box = $('#reqs'), r = await api('/buyer-requests?per_page=10').catch(() => null);
  if (!r || !box || !box.isConnected) return;
  box.hidden = !!F.q;
  box.innerHTML = `<div class="sec"><h4>What buyers are looking for</h4><a href="#/requests">See all</a></div><div class="hs">${r.data.map(x => `<div class="rq"><b>${esc(x.title)}</b><small>${esc(x.buyer_type)} · ${ic('pin')}${esc(x.city)}</small><small>Budget: ${esc(x.budget || 'ask buyer')}</small><small>${ago(x.created_at)}</small><a class="mini ok" href="https://wa.me/${waNum(x.whatsapp)}?text=${encodeURIComponent('Hi, I saw your request on BioMed Market: ' + x.title)}">WhatsApp buyer</a></div>`).join('')}<a class="rq add" href="#/request-form">${ic('plus')}<b>Post your equipment request</b></a></div>`;
}

async function requests() {
  bar('Buyer Requests', true);
  if (!isSeller()) return view(EMPTY(`Buyer requests are visible to sellers with an approved store.<a class="btn" href="#/request-form">${ic('plus')}Post a buyer request</a><a class="btn ghost" href="#/my-store">Start your own store</a>`));
  view(LOADING);
  const r = await api('/buyer-requests');
  view(`<section class="pad"><small>Equipment buyers need right now. Contact them on WhatsApp.</small><a class="btn" style="margin-top:10px" href="#/request-form">${ic('plus')}Post a buyer request</a></section>${r.data.map(x => reqCard(x)).join('') || EMPTY('No open requests yet.')}`);
}

async function myRequests() {
  bar('My buyer requests', true);
  if (!need()) return;
  view(LOADING);
  const l = await api('/my-requests');
  view(`<section class="pad"><a class="btn" href="#/request-form">${ic('plus')}Post a buyer request</a></section>${l.map(x => reqCard(x, 1)).join('') || EMPTY('You have not posted any requests yet.')}`);
}

async function requestForm(title) {
  bar('Post a buyer request', true);
  if (!need()) return;
  await loadDeps();
  view(`<section class="pad"><div class="note">Tell sellers what you need. They will contact you on WhatsApp.</div><form onsubmit="return send(event,'/buyer-requests','Request posted',()=>location.hash='/my-requests')">
    <label>What do you need? <i class="req">*</i><input name="title" maxlength="150" value="${esc(title ? decodeURIComponent(title) : '')}" placeholder="e.g. Used CT scanner 16 slice" required></label>
    <div class="two"><label>Department<select name="department_id">${opts([['', 'Any'], ...S.deps.map(d => [d.id, d.name])])}</select></label><label>Condition<select name="condition">${opts([['', 'Any'], ['new', 'New'], ['used', 'Used'], ['refurbished', 'Refurbished']])}</select></label></div>
    <div class="two"><label>Quantity<input name="quantity" type="number" min="1"></label><label>Budget<input name="budget" maxlength="60" placeholder="e.g. Rs 5-7 lakh"></label></div>
    <div class="two"><label>City <i class="req">*</i><select name="city" required>${opts([['', 'Select city'], ...CITIES])}</select></label><label>You are <i class="req">*</i><select name="buyer_type" required>${opts([['', 'Select'], ...BUYER_TYPES])}</select></label></div>
    <label>WhatsApp number <i class="req">*</i><input name="whatsapp" value="${esc(S.user.phone || '')}" placeholder="03xx xxxxxxx" inputmode="tel" required></label>
    <label>Details<textarea name="details" rows="3" maxlength="2000" placeholder="Brand, model, specs, delivery time…"></textarea></label>
    <button class="btn">Post request</button></form></section>`);
}

async function engineers() {
  bar('Engineers', true);
  view(`<section class="pad" style="padding-bottom:0"><small>Biomedical engineers for repair, installation, maintenance and calibration.</small><a class="btn ghost" style="margin:10px 0" href="#/my-engineer">${ic('wrench')}Register as an engineer</a>
    <div class="filters" style="padding:0"><select onchange="EF.city=this.value;drawEngineers()">${opts([['', 'All cities'], ...CITIES], EF.city)}</select><select onchange="EF.speciality=this.value;drawEngineers()">${opts([['', 'All machines'], ...MACHINES, 'Others'], EF.speciality)}</select></div>
    <label class="sw" style="margin-top:8px"><input type="checkbox" ${EF.emergency ? 'checked' : ''} onchange="EF.emergency=this.checked?1:'';drawEngineers()"><span></span>Emergency service only</label><label class="sw"><input type="checkbox" ${EF.verified ? 'checked' : ''} onchange="EF.verified=this.checked?1:'';drawEngineers()"><span></span>Verified engineers only</label></section><div id="list">${LOADING}</div>`);
  drawEngineers();
}

async function drawEngineers() {
  const l = await api('/engineers?' + new URLSearchParams(EF)), box = $('#list');
  if (!box) return;
  box.innerHTML = l.map(e => `<div class="item col"><div class="item in">${avatar(e)}<div><b>${esc(e.name)} ${e.is_verified ? VERIFIED : ''}</b><small>${esc(e.speciality)}</small><small>${ic('pin')}${esc(e.city)} · ${e.experience_years} yr experience</small>${e.services ? `<small>${esc(e.services)}</small>` : ''}${e.emergency ? '<small class="st rejected">⚡ Emergency service</small>' : ''}${e.about ? `<small>${esc(e.about)}</small>` : ''}</div></div><div class="acts">${e.is_verified ? `<a class="mini" href="tel:${esc(e.phone || e.whatsapp)}">Call</a><a class="mini ok" href="https://wa.me/${waNum(e.whatsapp)}?text=${encodeURIComponent('Hi, I found you on BioMed Market. I need help with ' + e.speciality)}">WhatsApp</a>` : ''}${e.email ? `<a class="mini" href="mailto:${esc(e.email)}?subject=${encodeURIComponent('BioMed Market: ' + e.speciality)}">Email</a>` : ''}</div></div>`).join('') || EMPTY('No engineers found.');
}

async function myEngineer() {
  bar('Engineer profile', true);
  if (!need()) return;
  view(LOADING);
  const e = (await api('/my-engineer')).engineer, v = k => esc(e ? e[k] ?? '' : ''), svc = e && e.services ? e.services.split(', ') : [], other = e && !MACHINES.includes(e.speciality);
  const note = !e ? '<div class="note">Register as a service engineer. After admin approval, users can find and contact you.</div>'
    : e.status === 'pending' ? '<div class="note pending"><b>Under review</b><br>Your profile is being reviewed.</div>'
    : e.status === 'rejected' ? `<div class="note rejected"><b>Profile rejected</b><br>Reason: ${esc(e.rejection_reason || 'Not given')}<br>Update it and save to resubmit.</div>`
    : `<div class="note approved"><b>Profile approved${e.is_verified ? ' · Verified' : ''}</b><br>Users can see you in the Engineers section. Any change you save goes to admin for approval again.</div>`;
  view(`<section class="pad">${note}<form onsubmit="return send(event,'/my-engineer','Profile saved',route)">
    <label>Full name <i class="req">*</i><input name="name" value="${e ? v('name') : esc(S.user.name)}" maxlength="150" required></label>
    <label>Main speciality <i class="req">*</i><select name="speciality" required onchange="const o=this.form.speciality_other;o.parentNode.hidden=this.value!=='Others';o.required=this.value==='Others';if(o.required)o.focus()">${opts([['', 'Select machine type'], ...MACHINES, 'Others'], other ? 'Others' : e && e.speciality)}</select></label>
    <label ${other ? '' : 'hidden'}>Your speciality <i class="req">*</i><input name="speciality_other" maxlength="100" value="${other ? v('speciality') : ''}" placeholder="Type your speciality, e.g. Dialysis machines" ${other ? 'required' : ''}></label>
    <label>Services you offer<select name="services" multiple>${SERVICES.map(x => `<option ${svc.includes(x) ? 'selected' : ''}>${x}</option>`).join('')}</select></label>
    <div class="two"><label>City <i class="req">*</i><select name="city" required>${opts([['', 'Select city'], ...CITIES], e && e.city)}</select></label><label>Experience (years) <i class="req">*</i><input name="experience_years" type="number" min="0" max="60" value="${v('experience_years')}" required></label></div>
    <div class="two"><label>WhatsApp <i class="req">*</i><input name="whatsapp" value="${e ? v('whatsapp') : esc(S.user.phone || '')}" inputmode="tel" required></label><label>Phone<input name="phone" value="${v('phone')}" inputmode="tel"></label></div>
    <label>Email <i class="req">*</i><input name="email" type="email" maxlength="150" value="${e ? v('email') : esc(S.user.email)}" required></label><small>Until admin verifies you, users only see your email. After verification they can also call and WhatsApp you.</small>
    <label>About you<textarea name="about" rows="3" maxlength="2000" placeholder="Brands you work on, training, company…">${v('about')}</textarea></label>
    ${[['id_card_front', 'ID card front', e], ['id_card_back', 'ID card back', e], ['qualification_doc', 'Qualification document (degree / diploma photo)', e && e.has_qualification]].map(([n, l, has]) => `<label class="up">${ic('camera')}<span>${has ? l + ' (replace)' : l + ' *'}</span><input type="file" name="${n}" accept="image/*" ${has ? '' : 'required'} onchange="this.previousElementSibling.textContent=this.files[0]?this.files[0].name:'${l}'"></label>`).join('')}<small>Your ID card is only used for verification and is never shown publicly.</small>
    <label class="sw"><input type="checkbox" name="emergency" ${e && e.emergency ? 'checked' : ''}><span></span>Emergency service<small>Available for urgent breakdown calls</small></label>
    <button class="btn">${e ? 'Save changes' : 'Submit for review'}</button></form>${e ? `<button class="link danger" onclick="act('/my-engineer',null,'Profile deleted','DELETE')">Delete engineer profile</button>` : ''}</section>`);
}

async function hospitals() {
  bar('Verified Hospitals', true);
  view(LOADING);
  hospitals.all = await api('/hospitals');
  const cities = [...new Set(hospitals.all.map(h => h.city))].sort();
  view(`<section class="pad" style="padding-bottom:0"><small>Trusted hospitals verified by BioMed Market.</small><select style="margin:10px 0 12px" onchange="drawHospitals(this.value)">${opts([['', 'All cities'], ...cities])}</select></section><div id="list"></div>`);
  drawHospitals('');
}

function drawHospitals(city) {
  const l = hospitals.all.filter(h => !city || h.city === city);
  $('#list').innerHTML = l.length ? l.map(h => `<div class="item col"><div class="item in">${avatar(h)}<div><b>${esc(h.name)} ${VERIFIED}</b>${h.speciality ? `<small>${esc(h.speciality)}</small>` : ''}<small>${ic('pin')}${esc(h.address)}, ${esc(h.city)}</small></div></div><div class="acts">${h.phone ? `<a class="mini" href="tel:${esc(h.phone)}">Call</a>` : ''}${h.email ? `<a class="mini" href="mailto:${esc(h.email)}">Email</a>` : ''}${h.website ? `<a class="mini" href="${esc(h.website)}">Website</a>` : ''}</div></div>`).join('') : EMPTY('No verified hospitals yet.');
}

const settings = async () => settings.data || (settings.data = await api('/settings'));

async function loadDeps() {
  if (!S.deps.length) S.deps = (await api('/departments')).filter(d => !d.is_archived);
}

async function drawPromos(place) {
  const [l, st] = await Promise.all([api('/promos'), settings()]).catch(() => [[], {}]), box = $('#promo-' + place), list = l.filter(p => p.placement === place && p.logo_url);
  if (!box || !list.length) return;
  box.innerHTML = `<div class="promo-s">${list.map(p => `<a ${p.link ? `href="${esc(p.link)}" target="_blank" rel="noopener"` : ''}><img src="${esc(p.logo_url)}" alt="Advertisement"></a>`).join('')}</div>`;
  const s = box.firstChild;
  clearInterval(drawPromos[place]);
  if (list.length > 1) drawPromos[place] = setInterval(() => {
    if (!document.body.contains(s)) return clearInterval(drawPromos[place]);
    const n = Math.round(s.scrollLeft / s.clientWidth) + 1;
    s.scrollTo({ left: (n % list.length) * s.clientWidth, behavior: 'smooth' });
  }, (+st.promo_seconds || 5) * 1000);
}

async function drawExtras() {
  drawPromos('home');
  const [b, h] = await Promise.all([api('/banners'), api('/headlines')]).catch(() => [[], []]);
  clearInterval(drawExtras.timer);
  clearInterval(BN.timer);
  if (!$('#banners')) return;
  BN.list = b;
  BN.i = 0;
  BN.ms = (+(await settings().catch(() => ({}))).banner_seconds || 4) * 1000;
  if (b.length) slideBanner(0); else $('#banners').innerHTML = '';
  if (!h.length) return;
  let i = 0;
  const show = () => {
    const el = $('#headline');
    if (!el) return clearInterval(drawExtras.timer);
    el.innerHTML = `<div class="hl">${ic('bell')}<span>${esc(h[i++ % h.length].text)}</span></div>`;
  };
  show();
  drawExtras.timer = setInterval(show, (+(await settings().catch(() => ({}))).headline_seconds || 4) * 1000);
}

const galAt = () => { const g = $('#gal'); return g ? Math.round(g.scrollLeft / g.clientWidth) : 0; };
function galTo(k) { const g = $('#gal'), n = g.children.length; g.scrollTo({ left: ((k + n) % n) * g.clientWidth, behavior: 'smooth' }); }
function galGo(d) { galTo(galAt() + d); }
function galSync() {
  const k = galAt(), c = $('#gcount');
  if (c) c.textContent = `${k + 1} / ${$('#gal').children.length}`;
  document.querySelectorAll('.thumbs img').forEach((t, i) => { t.classList.toggle('on', i === k); if (i === k) t.scrollIntoView({ block: 'nearest', inline: 'nearest' }); });
}

function zoom(src) { sheet(`<img class="idc" src="${esc(src)}">`); }

async function categories(cond) {
  cond = categories.cond = cond || categories.cond || 'new';
  bar('Categories', true);
  view(`<div class="chips" style="padding-bottom:12px">${Object.entries(COND).map(([v, t]) => `<button class="chip ${v === cond ? 'on' : ''}" onclick="categories('${v}')">${t}</button>`).join('')}</div><div id="list">${LOADING}</div>`);
  const l = await api('/categories?condition=' + cond);
  $('#list').innerHTML = l.length ? l.map(d => `<a class="item" onclick="Object.assign(F,{q:'',city:'',department_id:'${d.id}',condition:'${cond}'});location.hash='/'"><span class="av">${ic('box')}</span><div><b>${esc(d.name)}</b><small>${d.ads_count} item(s)</small></div>${ic('chev')}</a>`).join('') : EMPTY('No departments have items for this condition yet.');
}

async function offers() {
  bar('Offers', true);
  view(LOADING);
  view('<section class="pad" style="padding-bottom:0"><small>Special sale and product offers selected by BioMed Market.</small></section>' + grid((await api('/ads?offers=1')).data, 'No special offers right now. Check back soon!'));
}

async function packages() {
  bar('Packages', true);
  view(LOADING);
  const [l, s] = await Promise.all([api('/packages'), settings()]);
  packages.l = l;
  view(`<section class="pad">${l.map(p => `<div class="pkg ${p.is_featured ? 'best' : ''}" ${p.is_subscribable ? `onclick="pkgOpen(${p.id})"` : ''}>${p.is_featured ? '<span class="tag">Best value</span>' : ''}<h3>${esc(p.name)}</h3>${p.tagline ? `<small>${esc(p.tagline)}</small>` : ''}<b class="price">${esc(p.price)}</b>${p.features ? `<p class="txt">${esc(p.features).split('\n').map(x => '✓ ' + x).join('\n')}</p>` : ''}${p.is_subscribable ? '<span class="sub">Tap to subscribe</span>' : ''}</div>`).join('') || EMPTY('No packages yet.')}<h4>Book a slot</h4>${reach(s.support_phone, s.support_whatsapp, s.support_email)}</section>`);
}

function pkgOpen(id) {
  const p = packages.l.find(x => x.id === id), close = '<button class="btn out" onclick="$(\'#pay\').remove()">Not Now</button>';
  document.body.insertAdjacentHTML('beforeend', `<div class="pay" id="pay"><div class="pin"><h2>${esc(p.name)}</h2>${p.tagline ? `<p>${esc(p.tagline)}</p>` : ''}<button class="btn" onclick="pkgPay(${id})">Subscribe</button>${close}</div></div>`);
  addEventListener('hashchange', () => $('#pay') && $('#pay').remove(), { once: true });
  pkgOpen.close = close;
}

async function pkgPay(id) {
  if (!need()) return;
  const p = packages.l.find(x => x.id === id), s = await settings();
  $('#pay .pin').innerHTML = `<h2>${esc(p.name)}</h2><b class="price">${esc(p.price)}</b>${s.payment_qr ? `<img class="qr" src="${esc(s.payment_qr)}">` : '<div class="note">Payment QR code is not added yet. Please contact support.</div>'}<small style="justify-content:center">Scan the QR code and pay, then enter your Transaction ID.</small><form onsubmit="return send(event,'/packages/${id}/pay','Payment sent. Admin will activate your package soon.',()=>$('#pay').remove())"><label>Transaction ID <i class="req">*</i><input name="transaction_id" maxlength="100" required></label>${p.needs_details ? `<label>Description <i class="req">*</i><small>${esc(p.details_prompt || 'Add the details admin needs')}</small><textarea name="details" rows="6" maxlength="8000" placeholder="Up to 1000 words" required></textarea></label>` : ''}<button class="btn">Paid</button></form>${pkgOpen.close}`;
}

async function help() {
  bar('Help & Support', true);
  view(LOADING);
  const [f, s] = await Promise.all([api('/faqs'), settings()]);
  view(`<section class="pad"><h4 style="margin-top:0">Contact us</h4>${reach(s.support_phone, s.support_whatsapp, s.support_email)}<h4>Frequently asked questions</h4>${f.map(x => `<details class="faq"><summary>${esc(x.question)}</summary><p class="txt">${esc(x.answer)}</p></details>`).join('') || '<small>No FAQs yet.</small>'}</section>`);
}

async function privacy() {
  bar('Privacy Policy', true);
  view(LOADING);
  const s = await settings();
  view(`<section class="pad"><p class="txt">${esc(s.privacy_policy || 'The privacy policy has not been added yet.')}</p></section>`);
}

async function favorites() {
  bar('Saved ads');
  if (!need()) return;
  view(LOADING);
  view(grid(await api('/me/favorites'), 'No saved ads yet. Tap the heart on an ad to save it.'));
}

async function notifications() {
  bar('Notifications', true);
  if (!need()) return;
  view(LOADING);
  const l = await api('/notifications');
  view(l.length ? l.map(n => `<a class="item ${n.read_at ? '' : 'unread'}" ${n.ad_id ? `href="#/ad/${n.ad_id}"` : ''}><span class="av">${ic('bell')}</span><div><b>${esc(n.title)}</b><small>${esc(n.body)}</small><small>${ago(n.created_at)}</small></div></a>`).join('') : EMPTY('No notifications yet.'));
  api('/notifications/read-all', { method: 'POST' }).then(() => { if (S.user) S.user.unread_count = 0; }).catch(() => {});
}

function authForm(mode) {
  const login = mode === 'login';
  view(`<section class="pad auth">${BRAND}<h2>${login ? 'Welcome back' : 'Create your account'}</h2>
    <form onsubmit="return send(event,'/${mode}',null,onAuth)">
      ${login ? '' : '<input name="name" placeholder="Full name" required><input name="phone" placeholder="Phone (03xx xxxxxxx)" inputmode="tel"><input name="referral_code" placeholder="Referral code (optional)">'}
      <input name="email" type="email" placeholder="Email" required><div class="pw"><input name="password" type="password" placeholder="Password" minlength="6" required><button type="button" class="eye" onclick="peek(this)" aria-label="Show password">${ic('eye')}</button></div>
      <button class="btn">${login ? 'Log in' : 'Sign up'}</button>
    </form>
    <p class="alt">${login ? 'New here?' : 'Already have an account?'} <a onclick="authForm('${login ? 'register' : 'login'}')">${login ? 'Create an account' : 'Log in'}</a></p><p class="alt"><a href="#/help">Help & Support</a> · <a href="#/privacy">Privacy Policy</a></p></section>`);
}

function peek(b) {
  const i = b.previousElementSibling, show = i.type === 'password';
  i.type = show ? 'text' : 'password';
  b.innerHTML = ic(show ? 'eyeOff' : 'eye');
  b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
}

async function onAuth(r) {
  S.token = r.token;
  localStorage.setItem('token', r.token);
  S.user = r.user;
  await loadMe();
  toast('Welcome, ' + r.user.name);
  location.hash = '/';
}

async function account() {
  bar('Account');
  if (!S.user) return authForm('login');
  await loadMe();
  if (!S.user) return authForm('login');
  const u = S.user, st = u.store;
  view(`<section class="pad profile"><span class="av big">${esc(u.name[0].toUpperCase())}</span><div><h3>${esc(u.name)}</h3><small>${esc(u.email)}</small><small>${esc(u.phone || '')}</small></div><button class="link" onclick="editProfile()">Edit</button></section>
    ${u.referral_code ? `<section class="pad refer"><small>Your referral code</small><div class="code"><b>${esc(u.referral_code)}</b><button class="btn ghost" onclick="copyText('${esc(u.referral_code)}')">${ic('copy')}Copy</button><button class="btn wa" onclick="shareCode('${esc(u.referral_code)}')">${ic('share')}Share</button></div><small>${u.referrals_count ? `<a style="color:var(--b);font-weight:600" onclick="myReferrals()">${u.referrals_count} ${u.referrals_count === 1 ? 'person has' : 'people have'} joined with your code · See list</a>` : 'Share it with friends. They enter it when they sign up.'}</small></section>` : ''}
    ${menu('#/my-store', 'store', st ? 'My Store' : 'Start your own store', st ? `<small class="st ${st.status}">${st.status === 'pending' ? 'Under review' : st.status}</small>` : '<small>Register as a seller to post ads</small>')}
    ${menu('#/my-ads', 'box', 'My Ads')}${menu('#/my-requests', 'list', 'My buyer requests')}${menu('#/complaints', 'flag', 'Complaints & Appeals', '<small>Send a complaint or appeal to admin</small>')}${menu('#/my-engineer', 'wrench', 'Engineer profile', '<small>Register as a service engineer</small>')}${menu('#/favorites', 'heart', 'Saved ads')}${menu('#/notifications', 'bell', 'Notifications')}
    ${u.is_admin ? menu('#/admin', 'shield', 'Admin Panel') : ''}
    ${menu('#/packages', 'tag', 'Packages', u.current_package ? `<small class="st approved">${esc(u.current_package.package_name)} · until ${u.current_package.ends_on}</small>` : '')}${menu('#/help', 'help', 'Help & Support')}${menu('#/privacy', 'shield', 'Privacy Policy')}
    <a class="item" onclick="logout()"><span class="av">${ic('out')}</span><div><b>Log out</b></div></a>
    <a class="item danger" onclick="deleteAccount()"><span class="av">${ic('trash')}</span><div><b>Delete account</b></div></a>
    <p class="ver">BioMed Market · Version 1.0</p>`);
}

async function shareCode(code) {
  const link = (await settings().catch(() => ({}))).app_download_link;
  const text = `Join BioMed Market, Pakistan's medical equipment marketplace. Use my referral code ${code} when you sign up.` + (link ? `\nUse web app: ${link}` : '');
  shareOut(text);
}

const WEB = 'https://biomedmarket.alwaysdata.net/app/', isOn = v => ['1', 'true'].includes(String(v));
function shareOut(text) {
  if (window.Android && Android.share) return Android.share(text);
  if (navigator.share) return navigator.share({ text }).catch(() => {});
  location.href = 'https://wa.me/?text=' + encodeURIComponent(text);
}

// Photo link first so WhatsApp shows it as a preview; the ad link last.
function shareAd() {
  const a = shareAd.a, line = (k, v) => v ? `*${k}:* ${v}\n` : '';
  shareOut((a.images[0] ? a.images[0].url + '\n\n' : '') + `*${a.title}*\n${priceOf(a)}\n\n` + line('Condition', COND[a.condition]) + line('Department', a.department && a.department.name) + line('Make', a.make) + line('Model', a.model) + a.properties.map(x => line(x.label, x.value)).join('') + (a.description ? `\n*Description*\n${a.description}\n` : '') + a.sections.map(x => `\n*${x.title}*\n${x.body}\n`).join('') + `\nView on BioMed Market:\n${WEB}#/ad/${a.id}`);
}

function shareStore() {
  const s = shareStore.s, l = shareStore.ads;
  shareOut(`*${s.name}*${s.is_verified ? ' ✓ Verified store' : ''}\n${s.city}\n\n` + (l.length ? '*Products*\n' + l.map((a, i) => `${i + 1}. ${a.title}`).join('\n') + '\n\n' : '') + `Visit the store on BioMed Market:\n${WEB}#/store/${s.id}`);
}

function copyText(t) {
  const done = () => toast('Copied: ' + t);
  if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(t).then(done, () => copyOld(t, done));
  copyOld(t, done);
}

function copyOld(t, done) {
  const x = document.createElement('textarea');
  x.value = t;
  x.style.cssText = 'position:fixed;opacity:0';
  document.body.appendChild(x);
  x.select();
  try { document.execCommand('copy'); done(); } catch (e) { toast('Could not copy', true); }
  x.remove();
}

function editProfile() {
  sheet(`<h3>Edit profile</h3><form onsubmit="return send(event,'/me','Changes saved',route)"><label>Name<input name="name" value="${esc(S.user.name)}" required></label><label>Phone<input name="phone" value="${esc(S.user.phone || '')}" inputmode="tel"></label><button class="btn">Save changes</button></form>`);
}

function deleteAccount() {
  sheet(`<h3>Delete account</h3><p class="txt">This is permanent. Your profile, store, ads, saved ads and notifications will be deleted immediately and cannot be recovered.</p><br><button class="btn" style="background:#dc2626;border-color:#dc2626" onclick="run(async()=>{await api('/me',{method:'DELETE'});sheet();toast('Account deleted');logout(true)},this)">I understand, delete my account</button>`);
}

async function myStore() {
  bar('My Store', true);
  if (!need()) return;
  view(LOADING);
  const s = (await api('/my-store')).store, v = k => esc(s ? s[k] ?? '' : '');
  const note = !s ? '<div class="note">Create a store to start selling. Your ID card is only used for verification and is never shown publicly.</div>'
    : s.status === 'pending' ? '<div class="note pending"><b>Under review</b><br>Your store is being reviewed. You will be notified once it is processed.</div>'
    : s.status === 'rejected' ? `<div class="note rejected"><b>Registration rejected</b><br>Reason: ${esc(s.rejection_reason || 'Not given')}</div>`
    : `<div class="note approved"><b>Store approved${s.is_verified ? ' · Verified' : ''}</b><br>Any change you save goes to admin for approval again.<br><a href="#/store/${s.id}">View public store page</a></div>`;
  const up = (name, label, req) => `<label class="up">${ic('camera')}<span>${label}</span><input type="file" name="${name}" accept="image/*" ${req && !s ? 'required' : ''} onchange="this.previousElementSibling.textContent=this.files[0]?this.files[0].name:'${label}'"></label>`;
  view(`<section class="pad">${note}<form onsubmit="return send(event,'/my-store','Store saved',()=>act.after())">
      <label>Store name<input name="name" value="${v('name')}" required></label>
      <label>Owner full name<input name="owner_name" value="${v('owner_name')}" required></label>
      <label>Store description<textarea name="description">${v('description')}</textarea></label>
      <div class="two"><label>City<select name="city" required>${opts([['', 'Select city'], ...CITIES], s && s.city)}</select></label><label>WhatsApp number<input name="whatsapp" value="${v('whatsapp')}" placeholder="03xx xxxxxxx" inputmode="tel" required></label></div>
      <label>Phone number<small>Verified stores get a Call button with this number</small><input name="phone" value="${v('phone')}" placeholder="03xx xxxxxxx" inputmode="tel"></label>
      <label>Address<input name="address" value="${v('address')}" required></label>
      <label>Contact email<input name="email" type="email" value="${v('email')}"></label>
      ${up('logo', s ? 'Store logo (optional, replace)' : 'Store logo (optional)')}${up('id_card_front', s ? 'ID card front (replace)' : 'ID card front *', 1)}${up('id_card_back', s ? 'ID card back (replace)' : 'ID card back *', 1)}${s && s.has_business_card ? up('business_card', 'Business card (replace)') : `<label class="up">${ic('camera')}<span>Business card *</span><input type="file" name="business_card" accept="image/*" required onchange="this.previousElementSibling.textContent=this.files[0]?this.files[0].name:'Business card'"></label>`}
      <button class="btn">${!s ? 'Submit for review' : s.status === 'rejected' ? 'Resubmit for review' : 'Save changes'}</button>
    </form>${s && s.status !== 'approved' ? `<button class="link danger" onclick="act('/my-store',null,'Application deleted','DELETE')">Delete application</button>` : ''}</section>`);
}
act.after = async () => { await loadMe(); route(); };

async function myAds() {
  bar('My Ads', true);
  if (!need()) return;
  view(LOADING);
  const l = await api('/my-ads');
  const st = S.user.store, used = l.filter(a => !['archived', 'banned'].includes(a.status)).length;
  view(`<section class="pad"><a class="btn" href="#/ad-form">${ic('plus')}Post a new ad</a>${st ? `<small style="margin-top:8px">Using ${used} of ${st.ad_slots} ad slots</small>` : ''}</section>` + (l.length ? l.map(a => `<a class="item" href="#/ad-form/${a.id}">${thumb(a)}<div><b>${esc(a.title)}</b><small>${priceOf(a)}</small><small class="st ${a.status}">${STATUS[a.status]}</small></div>${ic('chev')}</a>`).join('') : EMPTY('You have not posted any ads yet.')));
}

const rep = (g, o = {}) => g === 'properties'
  ? `<div class="rep two" data-g="properties"><input data-k="label" placeholder="Label" maxlength="100" value="${esc(o.label ?? '')}"><input data-k="value" placeholder="Value" maxlength="255" value="${esc(o.value ?? '')}"></div>`
  : `<div class="rep" data-g="sections"><input data-k="title" placeholder="Section title (e.g. Key Features)" maxlength="150" value="${esc(o.title ?? '')}"><textarea data-k="body" placeholder="Details">${esc(o.body ?? '')}</textarea></div>`;

async function adForm(id) {
  PICK = [];
  bar(id ? 'Edit ad' : 'Post an ad', true);
  if (!need()) return;
  view(LOADING);
  await loadMe();
  const st = S.user.store;
  if (!st || st.status !== 'approved') return view(EMPTY(`You need an approved store before you can post ads.<a class="btn" href="#/my-store">${st ? 'View my store' : 'Create a store'}</a>`));
  await loadDeps();
  const a = id ? await api('/ads/' + id) : { images: [], properties: [], sections: [] }, v = k => esc(a[k] ?? '');
  view(`<section class="pad">
    ${a.status === 'rejected' ? `<div class="note rejected"><b>Ad rejected</b><br>${esc(a.rejection_reason || '')}<br>Please make the necessary changes and resubmit.</div>` : ''}
    ${a.status === 'review' ? '<div class="note review"><b>Ad under review</b><br>Saving changes will keep it in the review queue only if you submit again.</div>' : ''}
    ${a.status === 'banned' ? `<div class="note banned"><b>Ad banned</b><br>${esc(a.rejection_reason || '')}</div>` : ''}
    <form>
      <h4 style="margin-top:0">Photos <i class="req">*</i></h4><small>Up to ${MAX_PICS} photos</small>
      <div class="pics" id="pics">${a.images.map(i => `<div><img src="${esc(i.url)}"><button type="button" onclick="delImage(${i.id},this)">×</button></div>`).join('')}</div>
      <div class="pics" id="newpics"></div>
      <label class="up">${ic('camera')}<span>Add photos</span><input type="file" accept="image/*" multiple onchange="pickPics(this)"></label>
      <label>Title <i class="req">*</i><input name="title" value="${v('title')}" maxlength="200" required></label>
      <label>Department <i class="req">*</i><select name="department_id" required>${opts([['', 'Select department'], ...S.deps.map(d => [d.id, d.name])], a.department_id)}</select></label>
      <div class="two"><label>Product condition <i class="req">*</i><select name="condition" required>${opts([['', 'Select condition'], ...Object.entries(COND)], a.condition)}</select></label><label>Quantity <i class="req">*</i><input name="quantity" type="number" min="1" value="${a.quantity ?? 1}" required></label></div>
      <label class="sw"><input type="checkbox" name="call_for_price" ${a.call_for_price ? 'checked' : ''} onchange="callForPrice(this)"><span></span>Contact for Price<small>Turn on to hide the price. Buyers will contact you for it.</small></label>
      <label id="pricebox" ${a.call_for_price ? 'hidden' : ''}>Price per item (Rs) <i class="req">*</i><input name="price" type="number" min="0" step="0.01" value="${v('price')}" ${a.call_for_price ? 'disabled' : 'required'}></label>
      <div class="two"><label>Make<input name="make" value="${v('make')}" maxlength="100"></label><label>Model<input name="model" value="${v('model')}" maxlength="100"></label></div>
      <label>Manufacturing date<input name="manufactured_on" type="date" value="${v('manufactured_on')}"></label>
      <label>Description <i class="req">*</i><textarea name="description" rows="4" maxlength="5000" required>${v('description')}</textarea></label>
      <h4>Custom properties</h4><small>Short details shown in the product info table</small>
      <div id="properties">${a.properties.map(p => rep('properties', p)).join('')}</div><button type="button" class="link" onclick="addRep('properties')">+ Add property</button>
      <h4>Additional information</h4><small>Detailed sections shown below the description</small>
      <div id="sections">${a.sections.map(x => rep('sections', x)).join('')}</div><button type="button" class="link" onclick="addRep('sections')">+ Add section</button>
      <div class="two" style="margin-top:14px"><button type="button" class="btn ghost" onclick="saveAd(this,${id || 0},0)">Save draft</button><button type="button" class="btn" onclick="saveAd(this,${id || 0},1)">Submit for review</button></div>
    </form>
    ${a.status === 'published' ? `<button class="link" onclick="act('/ads/${id}/archive',null,'Ad archived')">Archive ad</button><br>` : ''}
    ${id ? `<button class="link danger" onclick="run(async()=>{await api('/ads/${id}',{method:'DELETE'});toast('Ad deleted');history.back()},this)">${ic('trash')}Delete ad</button>` : ''}
  </section>`);
}

function callForPrice(c) {
  const box = $('#pricebox'), p = box.querySelector('input');
  box.hidden = c.checked;
  p.disabled = c.checked;
  p.required = !c.checked;
}

let PICK = [];
const picCount = () => $('#pics').children.length + PICK.length;

function pickPics(el) {
  const room = MAX_PICS - picCount(), files = [...el.files];
  el.value = '';
  if (files.length > room) toast(room <= 0 ? `This ad already has ${MAX_PICS} photos. Remove one to add another.` : `You can add only ${room} more photo${room === 1 ? '' : 's'} (max ${MAX_PICS}).`, true);
  PICK.push(...files.slice(0, Math.max(room, 0)).map(file => ({ file, url: URL.createObjectURL(file) })));
  drawPick();
}

function drawPick() {
  $('#newpics').innerHTML = PICK.map((p, i) => `<div><img src="${p.url}"><button type="button" onclick="dropPick(${i})">×</button></div>`).join('');
}

function dropPick(i) {
  URL.revokeObjectURL(PICK[i].url);
  PICK.splice(i, 1);
  drawPick();
}

function addRep(g) { $('#' + g).insertAdjacentHTML('beforeend', rep(g)); }

const delImage = (id, el) => run(async () => { await api('/ad-images/' + id, { method: 'DELETE' }); el.parentNode.remove(); });

function saveAd(btn, id, submit) {
  const f = btn.form, n = {}, total = picCount();
  if (!total) return toast('Add at least one photo.', true);
  if (total > MAX_PICS) return toast(`You can add up to ${MAX_PICS} photos.`, true);
  if (!f.reportValidity()) return;
  f.querySelectorAll('.rep').forEach(row => {
    const els = [...row.querySelectorAll('[data-k]')];
    if (els.every(x => !x.value.trim())) return row.remove();
    const g = row.dataset.g, i = n[g] = (n[g] ?? -1) + 1;
    els.forEach(x => x.name = `${g}[${i}][${x.dataset.k}]`);
  });
  run(async () => {
    const d = await fd(f);
    for (const p of PICK) d.append('images[]', await shrink(p.file), 'photo.jpg');
    d.append('submit', submit);
    await api('/ads' + (id ? '/' + id : ''), { body: d });
    PICK = [];
    toast(submit ? 'Submitted for review' : 'Draft saved');
    if (id) history.back(); else location.hash = '/my-ads';
  }, btn);
}

const CRUD = {
  hospitals: ['Hospital', h => [h.name, [h.speciality, h.city].filter(Boolean).join(' · ')], [['name', 'Name', 1], ['speciality', 'Speciality (e.g. Cardiology, Orthopedics)'], ['city', 'City', 1, 'city'], ['phone', 'Phone'], ['address', 'Address', 1], ['email', 'Email', 0, 'email'], ['website', 'Website (optional, https://…)', 0, 'url'], ['logo', 'Logo (optional)', 0, 'file']]],
  packages: ['Package', p => [p.name, p.price + (p.is_featured ? ' · Best value' : '')], [['name', 'Name', 1], ['tagline', 'Tagline'], ['price', 'Price (e.g. PKR 30,000 / year)', 1], ['features', 'Features (one per line)', 0, 'area'], ['is_featured', 'Highlight as best value', 0, 'bool'], ['is_subscribable', 'Users can subscribe (shows Subscribe button)', 0, 'bool'], ['needs_details', 'Ask for a description after Transaction ID', 0, 'bool'], ['details_prompt', 'What should the user write in the description?', 0, 'area'], ['sort_order', 'Sort order', 0, 'number']]],
  faqs: ['FAQ', f => [f.question, f.answer], [['question', 'Question', 1], ['answer', 'Answer', 1, 'area'], ['sort_order', 'Sort order', 0, 'number']]],
  promos: ['Advertisement', p => [p.placement === 'home' ? 'Home page, after filters' : 'Every ad, before description', p.link || 'No link'], [['logo', 'Banner image (1000 × 400 px)', 0, 'file'], ['link', 'Link (optional, https://…)', 0, 'url'], ['placement', 'Where to show', 1, 'place']]],
  headlines: ['Headline', h => [h.text, ''], [['text', 'Headline (e.g. Free delivery on orders above Rs 10,000)', 1]]],
  announcements: ['Announcement', a => [a.title, a.body], [['title', 'Title', 1], ['body', 'Message', 1, 'area']]],
};
const js = s => esc(String(s ?? '').replace(/['"\\]/g, ''));

async function admin() {
  bar('Admin Panel', true);
  if (!need()) return;
  view(LOADING);
  const s = await api('/admin/stats'), tile = (n, l, to) => `<a class="tile" href="#/admin/${to}"><b>${n}</b><span>${l}</span></a>`;
  view(`<div class="tiles">${tile(s.pending_ads, 'Ads to review', 'ads')}${tile(s.pending_stores, 'Stores to review', 'stores')}${tile(s.pending_engineers, 'Engineers to review', 'engineers')}${tile(s.open_reports, 'Reported ads', 'reports')}${tile(s.open_complaints, 'Complaints & appeals', 'appeals')}${tile(s.ads, 'Published ads', 'ads')}${tile(s.stores, 'Approved stores', 'stores')}${tile(s.users, 'Users', 'users')}${tile(s.new_users_week, 'New users (7 days)', 'users')}${tile(s.engineers, 'Approved engineers', 'engineers')}${tile(s.open_requests, 'Open buyer requests', 'export')}${tile(s.referred_users, 'Referred users', 'referrals')}${tile(s.active_packages, 'Active packages', 'subscriptions')}</div>`
    + menu('#/admin/ads', 'box', 'Ads', '<small>Review, offers, priority, ban</small>') + menu('#/admin/stores', 'store', 'Stores', '<small>Review, verify, ad slots, banner, ban</small>') + menu('#/admin/engineers', 'wrench', 'Engineers', '<small>Review, verify</small>') + menu('#/admin/users', 'user', 'Users', '<small>Ban, admins, referral codes</small>') + menu('#/admin/reports', 'flag', 'Reported ads') + menu('#/admin/appeals', 'chat', 'Complaints & Appeals', '<small>From users, reply and resolve</small>') + menu('#/admin/subscriptions', 'tag', 'Package subscriptions', '<small>Who has which package, expiry, renewals</small>') + menu('#/admin/referrals', 'share', 'Referrals', '<small>Top referrers and who they invited</small>') + menu('#/admin/export', 'list', 'Export data', '<small>Download CSV for Excel</small>')
    + menu('#/admin/departments', 'grid', 'Departments', '<small>Add, rename, reorder, archive</small>') + menu('#/admin/hospitals', 'cross', 'Verified hospitals') + menu('#/admin/packages', 'tag', 'Packages') + menu('#/admin/promos', 'grid', 'Advertisements', '<small>1000 × 400 banners on Home and ad pages</small>') + menu('#/admin/headlines', 'bell', 'Home headlines') + menu('#/admin/announcements', 'chat', 'Announcements') + menu('#/admin/faqs', 'help', 'FAQs') + menu('#/admin/settings', 'shield', 'Settings', '<small>Support contacts, photo limit, privacy policy</small>'));
}

async function adminList(kind) {
  bar({ ads: 'Ads', stores: 'Stores', engineers: 'Engineers', users: 'Users', reports: 'Reported ads', appeals: 'Complaints & Appeals', departments: 'Departments', hospitals: 'Verified hospitals', packages: 'Packages', faqs: 'FAQs', headlines: 'Home headlines', promos: 'Advertisements', announcements: 'Announcements', settings: 'Settings', subscriptions: 'Package subscriptions', referrals: 'Referrals', export: 'Export data' }[kind], true);
  if (!need()) return;
  view(LOADING);
  const seg = (k, o) => `<div class="chips" style="padding-bottom:12px">${Object.entries(o).map(([v, t]) => `<button class="chip ${AF[k] === v ? 'on' : ''}" onclick="AF.${k}='${v}';route()">${t}</button>`).join('')}</div>`;
  const btn = (label, code, cls = '') => `<button class="mini ${cls}" onclick="${code}">${label}</button>`;
  const why = (heading, path) => `ask('${heading}',r=>act('${path}',{reason:r}))`;
  const set = (heading, path, key, value) => `ask('${heading}',r=>act('${path}',{${key}:r}),'${js(value)}')`;
  let html = '';
  if (kind === 'ads') {
    const l = (await api('/admin/ads?status=' + AF.ads)).data;
    html = seg('ads', { review: 'To review', published: 'Published', rejected: 'Rejected', banned: 'Banned', '': 'All' }) + (l.map(a => `<div class="item col"><a class="item in" href="#/ad/${a.id}">${thumb(a)}<div><b>${esc(a.title)}</b><small>${esc(a.store ? a.store.name : '')} · ${priceOf(a)}</small><small class="st ${a.status}">${STATUS[a.status]}${a.is_offer ? ' · Offer' : ''}</small></div>${ic('chev')}</a><div class="acts">${a.status === 'review' ? btn('Approve', `act('/admin/ads/${a.id}/approve')`, 'ok') : ''}${['review', 'published'].includes(a.status) ? btn('Reject', why('Reason for rejecting (sent to the user)', `/admin/ads/${a.id}/reject`), 'bad') : ''}${a.status === 'published' ? btn(a.is_offer ? 'Remove offer' : 'Mark as offer', `act('/admin/ads/${a.id}/offer')`) + btn('Priority: ' + a.priority, set('Priority 0-999, higher shows first', `/admin/ads/${a.id}/priority`, 'priority', a.priority)) : ''}${a.status === 'banned' ? btn('Unban', `act('/admin/ads/${a.id}/unban')`) : btn('Ban', why('Ban ad', `/admin/ads/${a.id}/ban`), 'bad')}</div></div>`).join('') || EMPTY('Nothing here.'));
  } else if (kind === 'stores') {
    const l = await api('/admin/stores?status=' + AF.stores);
    html = seg('stores', { pending: 'To review', approved: 'Approved', rejected: 'Rejected', banned: 'Banned', '': 'All' }) + (l.map(s => `<div class="item col"><div class="item in">${avatar(s)}<div><b>${esc(s.name)} ${s.is_verified ? VERIFIED : ''}</b><small>${esc(s.owner_name)} · ${esc(s.city)}</small><small>${esc(s.whatsapp)} · ${esc(s.user ? s.user.email : '')}</small><small class="st ${s.status}">${s.status === 'pending' ? 'Under review' : s.status}${s.hide_contact ? ' · contact hidden' : ''}${s.is_banner ? ' · on home banner' : ''}</small></div></div><div class="acts">${btn('Documents', `idCards(${s.id})`)}${s.status !== 'approved' ? btn('Approve', `act('/admin/stores/${s.id}/approve')`, 'ok') : btn(s.is_verified ? 'Remove verified' : 'Mark verified', `act('/admin/stores/${s.id}/verify')`) + btn('Ad slots: ' + s.ad_slots, set('Ad slots', `/admin/stores/${s.id}/slots`, 'slots', s.ad_slots)) + btn(s.is_banner ? 'Remove from banner' : 'Show on banner', `act('/admin/stores/${s.id}/banner')`) + btn(s.hide_contact ? 'Show contact' : 'Hide contact', `act('/admin/stores/${s.id}/contact')`) + btn('Ban', why('Ban store', `/admin/stores/${s.id}/ban`), 'bad')}${['pending', 'approved'].includes(s.status) ? btn('Reject', why('Reason for rejecting (sent to the user)', `/admin/stores/${s.id}/reject`), 'bad') : ''}</div></div>`).join('') || EMPTY('Nothing here.'));
  } else if (kind === 'engineers') {
    const l = await api('/admin/engineers?status=' + AF.engineers);
    html = seg('engineers', { pending: 'To review', approved: 'Approved', rejected: 'Rejected', '': 'All' }) + (l.map(e => `<div class="item col"><div class="item in">${avatar(e)}<div><b>${esc(e.name)} ${e.is_verified ? VERIFIED : ''}</b><small>${esc(e.speciality)} · ${esc(e.city)} · ${e.experience_years} yr</small><small>${esc(e.user ? e.user.email : '')} · ${esc(e.whatsapp)}</small>${e.services ? `<small>${esc(e.services)}</small>` : ''}<small class="st ${e.status}">${e.status}${e.rejection_reason ? ': ' + esc(e.rejection_reason) : ''}</small></div></div><div class="acts">${e.status !== 'approved' ? btn('Approve', `act('/admin/engineers/${e.id}/approve')`, 'ok') : ''}${e.status !== 'rejected' ? btn('Reject', why('Reject engineer', `/admin/engineers/${e.id}/reject`), 'bad') : ''}${btn(e.is_verified ? 'Remove verified' : 'Mark verified', `act('/admin/engineers/${e.id}/verify')`)}${btn('ID card', `idCards(${e.id},'engineers')`)}</div></div>`).join('') || EMPTY('Nothing here.'));
  } else if (kind === 'appeals') {
    AF.appeals = AF.appeals ?? 'open';
    const l = await api('/admin/complaints?status=' + AF.appeals);
    html = seg('appeals', { open: 'Open', resolved: 'Resolved', '': 'All' }) + (l.map(c => `<div class="item col"><div class="item in"><span class="av">${ic(c.type === 'appeal' ? 'chat' : 'flag')}</span><div><b>${esc(c.subject)}</b><small class="st ${c.type === 'appeal' ? 'pending' : 'rejected'}">${c.type}</small><small>${esc(c.user ? c.user.name + ' · ' + c.user.email : '')} · ${ago(c.created_at)}</small><p class="txt">${esc(c.message)}</p>${c.admin_reply ? `<small class="st approved">Reply: ${esc(c.admin_reply)}</small>` : ''}</div></div><div class="acts">${btn(c.admin_reply ? 'Reply again' : 'Reply and resolve', `ask('Reply (sent to the user)',r=>act('/admin/complaints/${c.id}/reply',{reply:r}))`, 'ok')}</div></div>`).join('') || EMPTY('Nothing here.'));
  } else if (kind === 'subscriptions') {
    AF.subs = AF.subs || 'active';
    const SEGS = seg('subs', { payments: 'Payments', active: 'Active', expiring: 'Expiring in 7 days', expired: 'Expired', '': 'All' });
    if (AF.subs === 'payments') {
      const pl = await api('/admin/package-payments');
      view(SEGS + (pl.map(p => `<div class="item col"><div class="item in"><span class="av">${ic('tag')}</span><div><b>${esc(p.user ? p.user.name : 'Deleted user')}</b><small>${esc(p.user ? p.user.email + (p.user.phone ? ' · ' + p.user.phone : '') : '')}</small><small>${esc(p.package_name)}${p.package_price ? ' · ' + esc(p.package_price) : ''}</small><small>Transaction ID: <b>${esc(p.transaction_id)}</b></small>${p.details ? `<p class="txt">${esc(p.details)}</p>` : ''}<small class="st ${p.status === 'pending' ? 'pending' : p.status}">${p.status === 'pending' ? 'Waiting for check' : p.status} · ${ago(p.created_at)}</small></div></div>${p.status === 'pending' && p.user ? `<div class="acts">${btn('Activate package', `pkgForm(${p.user_id},'${js(p.user.name)}',${p.package_id},${p.id})`, 'ok')}${btn('Reject', why('Reason (sent to the user)', `/admin/package-payments/${p.id}/reject`), 'bad')}</div>` : ''}</div>`).join('') || EMPTY('No payments yet.')));
      return;
    }
    const l = await api('/admin/user-packages?status=' + AF.subs);
    html = SEGS + `<section class="pad" style="padding-top:0"><small>Give a package from Users > Package. Renewals start after the current one ends.</small></section>` + (l.map(p => `<div class="item col"><div class="item in"><span class="av">${ic('tag')}</span><div><b>${esc(p.user ? p.user.name : 'Deleted user')}</b><small>${esc(p.user ? p.user.email : '')}</small><small>${esc(p.package_name)} · ${p.starts_on} to ${p.ends_on}${p.amount ? ' · ' + esc(p.amount) : ''}</small>${p.note ? `<small>${esc(p.note)}</small>` : ''}<small class="st ${p.is_active ? 'approved' : 'rejected'}">${p.is_active ? 'Active' : 'Expired'}</small></div></div><div class="acts">${btn('Delete', `act('/admin/user-packages/${p.id}',null,'Deleted','DELETE')`, 'bad')}</div></div>`).join('') || EMPTY('Nothing here.'));
  } else if (kind === 'referrals') {
    const l = await api('/admin/referrals');
    html = l.map((u, i) => `<details class="item col"><summary class="item in"><span class="av">${i + 1}</span><div><b>${esc(u.name)}</b><small>${esc(u.email)} · code ${esc(u.referral_code || '-')}</small><small class="st approved">${u.referrals_count} joined · ${u.referred_sellers_count} became sellers</small></div></summary>${u.referrals.map(r => `<small class="pad" style="padding:4px 14px">${esc(r.name)} · ${esc(r.email)} · ${ago(r.created_at)}</small>`).join('')}</details>`).join('') || EMPTY('No referrals yet.');
  } else if (kind === 'export') {
    html = `<section class="pad"><small>Downloads a CSV file that opens in Excel or Google Sheets.</small><button class="btn" style="margin-top:10px" onclick="exportCsv('all',this)">${ic('list')}Export all (ZIP of every CSV)</button>${[['users', 'Users'], ['stores', 'Stores'], ['ads', 'Ads'], ['engineers', 'Engineers'], ['requests', 'Buyer requests'], ['referrals', 'Referrals'], ['packages', 'Package subscriptions'], ['complaints', 'Complaints & appeals'], ['payments', 'Package payments']].map(([k, l]) => `<button class="btn ghost" style="margin-top:10px" onclick="exportCsv('${k}',this)">${ic('list')}Export ${l}</button>`).join('')}</section>`;
  } else if (kind === 'users') {
    const l = (await api('/admin/users?q=' + encodeURIComponent(AF.q))).data;
    html = `<div class="search" style="margin-bottom:12px">${ic('search')}<input placeholder="Search by name, email or phone" value="${esc(AF.q)}" oninput="if(!this.value.trim()&&AF.q){AF.q='';route()}" onkeydown="if(event.key==='Enter'){AF.q=this.value.trim();route()}"></div>` + (l.map(u => `<div class="item col"><div class="item in"><span class="av">${esc(u.name[0].toUpperCase())}</span><div><b>${esc(u.name)}${u.is_admin ? ' · Admin' : ''}</b><small>${esc(u.email)}</small><small class="st ${u.banned_at ? 'banned' : 'approved'}">${u.banned_at ? 'Banned' : 'Active'} · ${u.ads_count} ads${u.referral_code ? ` · code ${esc(u.referral_code)} (${u.referrals_count} referred)` : ''}</small>${u.current_package ? `<small class="st approved">${esc(u.current_package.package_name)} until ${u.current_package.ends_on}</small>` : ''}</div></div><div class="acts">${u.banned_at ? btn('Unban', `act('/admin/users/${u.id}/unban')`) : u.is_admin ? '' : btn('Ban', why('Ban user', `/admin/users/${u.id}/ban`), 'bad')}${btn(u.is_admin ? 'Remove admin' : 'Make admin', `act('/admin/users/${u.id}/admin')`)}${btn('Referral code', set('Referral code', `/admin/users/${u.id}/referral`, 'code', u.referral_code))}${btn('Package', `pkgForm(${u.id},'${js(u.name)}')`)}${btn('Message', `msgUser(${u.id},'${js(u.name)}')`)}</div></div>`).join('') || EMPTY('No users found.'));
  } else if (kind === 'reports') {
    const l = await api('/admin/reports');
    html = l.map(r => `<div class="item col"><a class="item in" href="#/ad/${r.ad_id}"><span class="av">${ic('flag')}</span><div><b>${REASONS[r.reason]}</b><small>${esc(r.description || '')}</small><small>Ad: ${esc(r.ad ? r.ad.title : '')} · by ${esc(r.user ? r.user.name : '')}</small><small class="st ${r.status === 'open' ? 'review' : 'approved'}">${r.status}</small></div>${ic('chev')}</a>${r.status === 'open' ? `<div class="acts">${btn('Mark resolved', `act('/admin/reports/${r.id}/resolve')`, 'ok')}${btn('Ban ad', why('Ban ad', `/admin/ads/${r.ad_id}/ban`), 'bad')}</div>` : ''}</div>`).join('') || EMPTY('No complaints.');
  } else if (kind === 'departments') {
    const l = await api('/departments');
    S.deps = [];
    html = `<form class="pad two add" onsubmit="return send(event,'/admin/departments','Department added',route)"><input name="name" placeholder="New department name" maxlength="100" required><button class="btn">Add</button></form>` + DRAG + '<div id="sortbox">' + l.map(d => `<div class="item col" data-id="${d.id}"><div class="item in"><span class="grip">${GRIP}</span><span class="av">${ic('box')}</span><div><b>${esc(d.name)}</b>${d.is_archived ? '<small class="st rejected">Archived, hidden from users</small>' : ''}</div></div><div class="acts">${btn('Rename', set('Rename department', `/admin/departments/${d.id}`, 'name', d.name))}${btn(d.is_archived ? 'Unarchive' : 'Archive', `act('/admin/departments/${d.id}/archive')`)}${btn('Delete', `act('/admin/departments/${d.id}',null,'Deleted','DELETE')`, 'bad')}</div></div>`).join('') + '</div>';
  } else if (kind === 'settings') {
    settings.data = null;
    const s = await settings(), v = k => esc(s[k] ?? '');
    html = `<section class="pad"><form onsubmit="return send(event,'/admin/settings','Settings saved',()=>{settings.data=null})">
      <label>Support email<input name="support_email" type="email" value="${v('support_email')}"></label>
      <label>Support phone<input name="support_phone" value="${v('support_phone')}" inputmode="tel"></label>
      <label>WhatsApp number<input name="support_whatsapp" value="${v('support_whatsapp')}" inputmode="tel"></label>
      <label>Max photos per ad (1-5)<input name="max_ad_images" type="number" min="1" max="5" value="${v('max_ad_images') || 5}"></label>
      <label>Web app link<small>Added to the message when users share their referral code</small><input name="app_download_link" type="url" value="${v('app_download_link')}" placeholder="https://…"></label>
      <div class="two"><label>Share button on ads<select name="share_ads">${opts([[0, 'Off'], [1, 'On']], isOn(s.share_ads) ? 1 : 0)}</select></label><label>Share button on stores<select name="share_stores">${opts([[0, 'Off'], [1, 'On']], isOn(s.share_stores) ? 1 : 0)}</select></label></div>
      <label>Advertisement change time (seconds)<input name="promo_seconds" type="number" min="1" max="120" value="${v('promo_seconds') || 5}"></label>
      <label>Home headline change time (seconds)<small>Type how many seconds each headline stays before the next one</small><input name="headline_seconds" type="number" min="1" max="120" value="${v('headline_seconds') || 4}"></label>
      <label>Home banner slide time (seconds)<input name="banner_seconds" type="number" min="2" max="60" value="${v('banner_seconds') || 4}"></label>
      <label>Buyer requests stay for<small>After this time a request is deleted automatically</small><select name="request_days">${opts([[1, '1 day'], [2, '2 days'], [3, '3 days'], [7, '1 week'], [14, '2 weeks'], [30, '1 month']], s.request_days || 7)}</select></label>
      <label class="up">${ic('camera')}<span>Payment QR code image${s.payment_qr ? ' (replace)' : ''}</span><input type="file" name="payment_qr" accept="image/*" onchange="this.previousElementSibling.textContent=this.files[0]?this.files[0].name:'Payment QR code image'"></label>${s.payment_qr ? `<img class="idc" style="max-width:200px" src="${esc(s.payment_qr)}">` : ''}<small>Users see this QR code when they tap Subscribe on a package.</small>
      <label>Privacy policy<textarea name="privacy_policy" rows="8">${v('privacy_policy')}</textarea></label>
      <button class="btn">Save settings</button></form></section>`;
  } else {
    const [label, row] = CRUD[kind];
    adminList.rows = await api('/' + kind);
    html = `<section class="pad"><button class="btn" onclick="crudForm('${kind}')">${ic('plus')}Add ${label.toLowerCase()}</button>${kind === 'announcements' ? '<small style="margin-top:8px">A new announcement is sent to every user as a notification.</small>' : ''}${kind === 'headlines' ? '<small style="margin-top:8px">Headlines rotate in the strip at the top of the Home screen.</small>' : ''}</section>` + (adminList.rows.length && ['hospitals', 'packages', 'faqs', 'headlines', 'promos'].includes(kind) ? DRAG : '') + '<div id="sortbox">' + (adminList.rows.map(x => { const [a, b] = row(x); return `<div class="item" data-id="${x.id}">${['hospitals', 'packages', 'faqs', 'headlines', 'promos'].includes(kind) ? `<span class="grip">${GRIP}</span>` : ''}${kind === 'hospitals' ? avatar(x) : ''}${kind === 'promos' && x.logo_url ? `<img class="pthumb" src="${esc(x.logo_url)}">` : ''}<div><b>${esc(a)}</b><small>${esc(b)}</small></div>${btn('Edit', `crudForm('${kind}',${x.id})`)}${btn('Delete', `act('/admin/${kind}/${x.id}',null,'Deleted','DELETE')`, 'bad')}</div>`; }).join('') || EMPTY('Nothing here yet. Add one to get started.')) + '</div>';
  }
  view(html);
  if (['departments', 'hospitals', 'packages', 'faqs', 'headlines', 'promos'].includes(kind) && $('#sortbox')) sortable($('#sortbox'), kind);
}

const GRIP = '<svg viewBox="0 0 24 24" fill="currentColor"><circle cx="9" cy="6" r="1.6"/><circle cx="15" cy="6" r="1.6"/><circle cx="9" cy="12" r="1.6"/><circle cx="15" cy="12" r="1.6"/><circle cx="9" cy="18" r="1.6"/><circle cx="15" cy="18" r="1.6"/></svg>';
const DRAG = '<section class="pad" style="padding-bottom:0"><small>Hold ⋮⋮ and drag up or down to change the order.</small></section>';

function sortable(box, kind) {
  let drag = null;
  box.addEventListener('pointerdown', e => {
    const g = e.target.closest('.grip');
    if (!g) return;
    e.preventDefault();
    drag = g.closest('[data-id]');
    drag.classList.add('drag');
    g.setPointerCapture(e.pointerId);
  });
  box.addEventListener('pointermove', e => {
    if (!drag) return;
    if (e.clientY < 90) scrollBy(0, -12); else if (e.clientY > innerHeight - 90) scrollBy(0, 12);
    const over = [...box.children].find(el => { const r = el.getBoundingClientRect(); return el !== drag && e.clientY > r.top && e.clientY < r.bottom; });
    if (over) { const r = over.getBoundingClientRect(); box.insertBefore(drag, e.clientY > r.top + r.height / 2 ? over.nextSibling : over); }
  });
  const end = () => {
    if (!drag) return;
    drag.classList.remove('drag');
    drag = null;
    run(async () => { await api('/admin/reorder/' + kind, { method: 'POST', body: { ids: [...box.children].map(el => +el.dataset.id) } }); toast('Order saved'); if (kind === 'departments') S.deps = []; });
  };
  box.addEventListener('pointerup', end);
  box.addEventListener('pointercancel', end);
}

function crudForm(kind, id) {
  const [label, , fields] = CRUD[kind], o = id ? adminList.rows.find(x => x.id === id) : {};
  const input = ([k, l, req, type]) => {
    const v = esc(o[k] ?? ''), r = req ? 'required' : '';
    if (type === 'file') return `<label class="up">${ic('camera')}<span>${l}</span><input type="file" name="${k}" accept="image/*" onchange="this.previousElementSibling.textContent=this.files[0]?this.files[0].name:'${l}'"></label>`;
    if (type === 'city') return `<label>${l}<select name="${k}" ${r}>${opts([['', 'Select city'], ...CITIES], o[k])}</select></label>`;
    if (type === 'place') return `<label>${l}<select name="${k}">${opts([['home', 'Home page, after filters'], ['ad', 'Every ad, before description']], o[k])}</select></label>`;
    if (type === 'bool') return `<label>${l}<select name="${k}">${opts([[0, 'No'], [1, 'Yes']], (o[k] ?? k === 'is_subscribable') ? 1 : 0)}</select></label>`;
    if (type === 'area') return `<label>${l}<textarea name="${k}" ${r}>${v}</textarea></label>`;
    return `<label>${l}<input name="${k}" type="${type || 'text'}" value="${v}" ${r}></label>`;
  };
  sheet(`<h3>${id ? 'Edit' : 'Add'} ${label.toLowerCase()}</h3><form onsubmit="return send(event,'/admin/${kind}${id ? '/' + id : ''}','Saved',route)">${fields.map(input).join('')}<button class="btn">Save</button></form>`);
}

const BN = { list: [], i: 0, x: 0 };

function drawBanner() {
  const el = $('#banners'), s = BN.list[BN.i];
  if (!el || !s) return clearInterval(BN.timer);
  el.innerHTML = `<div class="ban" ontouchstart="BN.x=event.touches[0].clientX" ontouchend="swipeBanner(event)"><a class="bh" href="#/store/${s.id}">${avatar(s)}<div><b>${esc(s.name)} ${s.is_verified ? VERIFIED : ''}</b><small>${ic('pin')}${esc(s.city)}</small></div><small>${s.ads_count} ads</small></a>${s.ads.length ? `<div class="bp">${s.ads.map(a => `<a href="#/ad/${a.id}">${pic(a) ? `<img src="${esc(pic(a))}">` : ''}<span>${esc(a.title)}</span></a>`).join('')}</div>` : ''}${BN.list.length > 1 ? `<div class="dots">${BN.list.map((x, i) => `<i class="${i === BN.i ? 'on' : ''}" onclick="slideBanner(${i - BN.i})"></i>`).join('')}</div>` : ''}</div>`;
}

function slideBanner(step) {
  BN.i = (BN.i + step + BN.list.length) % BN.list.length;
  clearInterval(BN.timer);
  if (BN.list.length > 1) BN.timer = setInterval(() => slideBanner(1), BN.ms || 4000);
  drawBanner();
}

function swipeBanner(e) {
  const d = e.changedTouches[0].clientX - BN.x;
  if (Math.abs(d) > 40) slideBanner(d < 0 ? 1 : -1);
}

function msgUser(id, name) {
  sheet(`<h3>Message to ${esc(name)}</h3><small>Goes to this user's notifications only.</small><form onsubmit="return send(event,'/admin/users/${id}/notify','Message sent')"><label>Title<input name="title" maxlength="150" required></label><label>Message<textarea name="body" rows="5" maxlength="2000" required></textarea></label><button class="btn">Send</button></form>`);
}

function exportCsv(type, b) {
  run(async () => { location.href = (await api('/admin/export/' + type, { method: 'POST' })).url; }, b);
}

const day = n => new Date(Date.now() + n * 864e5).toISOString().slice(0, 10);

async function pkgForm(id, name, pkgId, payId) {
  const l = await api('/packages');
  sheet(`<h3>Give package to ${esc(name)}</h3><form onsubmit="return send(event,'/admin/users/${id}/package','Package added',route)"><label>Package<select name="package_id" required>${opts([['', 'Select package'], ...l.map(p => [p.id, p.name + ' · ' + p.price])], pkgId)}</select></label>${payId ? `<input type="hidden" name="payment_id" value="${payId}">` : ''}<div class="two"><label>From<input type="date" name="starts_on" value="${day(0)}" required></label><label>To<input type="date" name="ends_on" value="${day(364)}" required></label></div><label>Amount paid<input name="amount" maxlength="60" placeholder="e.g. PKR 30,000"></label><label>Note<input name="note" maxlength="255" placeholder="Payment ref, discount…"></label><button class="btn">Add package</button></form>`);
}

async function complaints() {
  bar('Complaints & Appeals', true);
  if (!need()) return;
  view(LOADING);
  const l = await api('/me/complaints');
  view(`<section class="pad"><form onsubmit="return send(event,'/complaints','Sent to admin',route)">
    <label>Type <i class="req">*</i><select name="type" required>${opts([['complaint', 'Complaint'], ['appeal', 'Appeal']])}</select></label>
    <label>Subject <i class="req">*</i><input name="subject" maxlength="150" placeholder="e.g. My ad was rejected" required></label>
    <label>Details <i class="req">*</i><textarea name="message" rows="5" maxlength="3000" required></textarea></label>
    <button class="btn">Send</button></form>
    ${l.length ? '<h4>Sent by you</h4>' : ''}${l.map(c => `<div class="faq"><b>${esc(c.subject)}</b><small><span class="st ${c.status === 'resolved' ? 'approved' : 'pending'}">${c.type} · ${c.status === 'resolved' ? 'Answered' : 'Waiting for reply'}</span> · ${ago(c.created_at)}</small><p class="txt">${esc(c.message)}</p>${c.admin_reply ? `<div class="note approved" style="margin:8px 0 0"><b>Admin reply</b><br>${esc(c.admin_reply)}</div>` : ''}</div>`).join('')}</section>`);
}

async function myReferrals() {
  const l = await api('/me/referrals');
  sheet(`<h3>People who joined with your code</h3>${l.map(r => `<div class="item"><span class="av">${esc(r.name[0].toUpperCase())}</span><div><b>${esc(r.name)}</b><small>Joined ${ago(r.created_at)}</small></div></div>`).join('') || '<p class="txt">No one has joined with your code yet.</p>'}`);
}

function idCards(id, kind = 'stores') {
  sheet('<h3>Documents</h3>' + LOADING);
  run(async () => {
    const docs = [['front', 'ID card front'], ['back', 'ID card back'], kind === 'stores' ? ['business', 'Business card'] : ['qualification', 'Qualification document']];
    const urls = await Promise.all(docs.map(([side]) => api(`/admin/${kind}/${id}/id-card/${side}`, { blob: true }).then(b => URL.createObjectURL(b), () => null)));
    sheet('<h3>Documents</h3>' + docs.map(([, l], i) => `<h4>${l}</h4>` + (urls[i] ? `<img class="idc" src="${urls[i]}">` : '<small>Not uploaded yet.</small>')).join(''));
  });
}

const routes = [
  [/^\/$/, home], [/^\/ad\/(\d+)$/, adDetail], [/^\/stores$/, stores], [/^\/store\/(\d+)$/, storeDetail],
  [/^\/favorites$/, favorites], [/^\/notifications$/, notifications], [/^\/account$/, account],
  [/^\/my-store$/, myStore], [/^\/my-ads$/, myAds], [/^\/ad-form(?:\/(\d+))?$/, adForm],
  [/^\/hospitals$/, hospitals], [/^\/engineers$/, engineers], [/^\/my-engineer$/, myEngineer], [/^\/requests$/, requests], [/^\/my-requests$/, myRequests], [/^\/request-form(?:\/(.+))?$/, requestForm], [/^\/categories$/, () => categories()], [/^\/offers$/, offers], [/^\/packages$/, packages], [/^\/help$/, help], [/^\/privacy$/, privacy],
  [/^\/complaints$/, complaints], [/^\/admin$/, admin], [/^\/admin\/(ads|stores|engineers|appeals|subscriptions|referrals|export|users|reports|departments|hospitals|packages|faqs|headlines|promos|announcements|settings)$/, adminList],
];

async function route() {
  const path = location.hash.slice(1) || '/';
  for (const [re, fn] of routes) {
    const m = path.match(re);
    if (!m) continue;
    sheet();
    tabs(path);
    window.scrollTo(0, 0);
    try { await fn(...m.slice(1)); } catch (e) { view(EMPTY(esc(e.message))); }
    return;
  }
  location.hash = '/';
}

document.body.insertAdjacentHTML('beforeend', `<button id="totop" aria-label="Scroll to top" onclick="window.scrollTo({top:0,behavior:'smooth'})">${ic('up')}</button>`);
// Scroll-to-top only on Home and the privacy policy, once the user has scrolled down.
const TOTOP = /^#\/(|privacy)$/;
window.addEventListener('scroll', () => $('#totop').classList.toggle('show', TOTOP.test(location.hash || '#/') && window.scrollY > 500), { passive: true });
window.addEventListener('hashchange', () => $('#totop').classList.remove('show'));
window.addEventListener('hashchange', route);
loadMe().then(route);
