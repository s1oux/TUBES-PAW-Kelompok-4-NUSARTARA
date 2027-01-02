/* ==========================================================================
   katalog.js — Katalog Menu & Kalkulator Pax (Vanilla JS, tanpa library)
   Data   : GET /api/menu  (PublicMenuController@api)  -> kategori, menu, min_porsi_per_kategori
   Aturan : minimal pesanan per kategori = config/catering.php (cek ulang di server)
   Keranjang disimpan di localStorage 'cbs.cart.v1' lalu dibaca halaman
   "Buat Pesanan" (resources/views/pesanan/create.blade.php).
   ========================================================================== */
const root = document.getElementById('cbsKatalog');
const $ = (sel, scope = root) => scope.querySelector(sel);

const STORAGE_KEY = 'cbs.cart.v1';
const GLYPH_SVG = {
  'nasi-box': '<svg width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="rgba(41,43,39,.45)" stroke-width="1.5"><rect x="3" y="7" width="18" height="12" rx="2"/><path stroke-linecap="round" d="M3 12h18M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>',
  'prasmanan': '<svg width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="rgba(41,43,39,.45)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 13h16M5 13a7 7 0 0 1 14 0M3 17h18M9 6h6"/></svg>',
  'snack-box': '<svg width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="rgba(41,43,39,.45)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 9h14l-1.5 10h-11L5 9ZM9 9V6a3 3 0 0 1 6 0v3"/></svg>',
  'tumpeng': '<svg width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="rgba(41,43,39,.45)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4 5 18h14L12 4ZM3 18h18"/></svg>',
};
const DEFAULT_GLYPH_SVG = '<svg width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="rgba(41,43,39,.45)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 11h16M5 11a7 7 0 0 1 14 0M3 15h18M6 19h12"/></svg>';
const glyphOf = (slug) => GLYPH_SVG[slug] || DEFAULT_GLYPH_SVG;

/* ---------- State ---------- */
let MENU = [];
let KATEGORI = [];
let MIN_PORSI = 20;
let MIN_PER_KATEGORI = {};
const state = { kategori: 'semua', keyword: '', items: {} };

/* ---------- Util ---------- */
const rupiah = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const byId = (id) => MENU.find((m) => m.id === Number(id));
const debounce = (fn, ms = 200) => { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; };
const katInfo = (slug) => KATEGORI.find((k) => k.id === slug);
const minOf = (slug) => Number(MIN_PER_KATEGORI[slug] ?? MIN_PORSI);
const satuanOf = (slug) => katInfo(slug)?.satuan || (slug === 'tumpeng' ? 'paket' : 'porsi');

function loadCart() {
  try {
    const raw = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
    const clean = {};
    for (const [id, q] of Object.entries(raw)) {
      const m = byId(id); const qty = Number.parseInt(q, 10);
      if (m && m.tersedia && qty > 0 && m.stok > 0) clean[id] = Math.min(qty, m.stok);
    }
    return clean;
  } catch { return {}; }
}
function saveCart() {
  try { localStorage.setItem(STORAGE_KEY, JSON.stringify(state.items)); } catch { /* mode privat: abaikan */ }
}

/* ---------- Logika bisnis ---------- */
function clampQty(raw, stok) {
  const n = Number.parseInt(raw, 10);
  if (Number.isNaN(n) || n < 0) return 0;
  return Math.min(n, stok);
}
function hitungTotal(items) {
  let porsi = 0, harga = 0;
  const perKategori = {};
  for (const [id, qty] of Object.entries(items)) {
    const m = byId(id); if (!m || qty <= 0) continue;
    porsi += qty;
    harga += m.harga * qty;
    perKategori[m.kategori] = (perKategori[m.kategori] || 0) + qty;
  }
  return { porsi, harga, perKategori };
}
function validasiMinimal(items) {
  const { porsi, perKategori } = hitungTotal(items);
  if (porsi === 0) return { ok: false, pesan: '', progress: 0, text: '0 item dipilih', hint: 'Pilih kategori di katalog' };

  const kurang = [];
  for (const [slug, qty] of Object.entries(perKategori)) {
    const min = minOf(slug);
    if (qty < min) {
      const nama = katInfo(slug)?.nama || slug;
      const satuan = satuanOf(slug);
      kurang.push({ slug, nama, qty, min, satuan, sisa: min - qty });
    }
  }

  if (kurang.length > 0) {
    const k = kurang[0];
    const pesan = kurang
      .map((x) => `Minimal ${x.nama} ${x.min} ${x.satuan}. Tambah ${x.sisa} ${x.satuan} lagi.`)
      .join(' ');
    return {
      ok: false,
      pesan,
      progress: Math.min(k.qty / k.min, 1),
      text: `${k.qty} / ${k.min} ${k.satuan} (${k.nama})`,
      hint: `Minimal ${k.min} ${k.satuan}`,
    };
  }

  return {
    ok: true,
    pesan: '',
    progress: 1,
    text: `${porsi} item dipilih`,
    hint: 'Minimal terpenuhi',
  };
}

/* ---------- Render ---------- */
function renderChips() {
  const all = [{ id: 'semua', nama: 'Semua' }, ...KATEGORI];
  $('#filterKategori').innerHTML = all.map((k) =>
    `<button type="button" class="chip" data-kat="${esc(k.id)}" aria-pressed="${k.id === state.kategori}">${esc(k.nama)}</button>`).join('');
}

function filtered() {
  const kw = state.keyword.trim().toLowerCase();
  return MENU.filter((m) =>
    (state.kategori === 'semua' || m.kategori === state.kategori) &&
    (!kw || m.nama.toLowerCase().includes(kw) || (m.deskripsi || '').toLowerCase().includes(kw)));
}

function cardHTML(m) {
  const kat = katInfo(m.kategori);
  const qty = state.items[m.id] || 0;
  const habis = !m.tersedia || m.stok === 0;
  const low = m.stok > 0 && m.stok <= 30;
  const media = m.foto_url ? `<img src="${esc(m.foto_url)}" alt="" loading="lazy">` : glyphOf(m.kategori);
  return `
  <article class="card is-enter ${qty ? 'is-selected' : ''} ${habis ? 'is-soldout' : ''}" data-id="${m.id}">
    <div class="card__media" data-kat="${esc(m.kategori)}" aria-hidden="true"><span class="card__tag">${esc(kat ? kat.nama : '')}</span>${media}</div>
    <div class="card__body">
      <h3 class="card__title">${esc(m.nama)}</h3>
      <p class="card__desc">${esc(m.deskripsi)}</p>
      <p class="card__price">${rupiah(m.harga)} <small>/ ${esc(m.satuan)}</small></p>
      <p class="card__stock ${low ? 'is-low' : ''}">${habis ? 'Stok habis' : `Stok ${m.stok} ${esc(m.satuan)}`}</p>
      <div class="qty" role="group" aria-label="Jumlah ${esc(m.nama)}">
        <button type="button" class="qty__btn" data-act="dec" aria-label="Kurangi" ${qty === 0 ? 'disabled' : ''}>−</button>
        <input class="qty__input" type="number" inputmode="numeric" min="0" max="${m.stok}" value="${qty}" aria-label="Jumlah ${esc(m.satuan)}" ${habis ? 'disabled' : ''}>
        <button type="button" class="qty__btn" data-act="inc" aria-label="Tambah" ${habis || qty >= m.stok ? 'disabled' : ''}>+</button>
      </div>
    </div>
  </article>`;
}

function renderGrid() {
  const list = filtered();
  const grid = $('#menuGrid');
  grid.removeAttribute('aria-busy');
  grid.innerHTML = list.map(cardHTML).join('');
  $('#emptyState').hidden = list.length > 0;
  $('#resultCount').textContent = `${list.length} paket ditampilkan`;
}

function renderSummary() {
  const { porsi, harga } = hitungTotal(state.items);
  const v = validasiMinimal(state.items);
  const entries = Object.entries(state.items).filter(([, q]) => q > 0);
  const canOrder = root.dataset.canOrder === '1';

  $('#summaryList').innerHTML = entries.map(([id, q]) => {
    const m = byId(id);
    return `<li class="summary__item"><b>${esc(m.nama)}</b><span>${rupiah(m.harga * q)}</span><small>${q} ${esc(m.satuan)} × ${rupiah(m.harga)}</small></li>`;
  }).join('');
  $('#summaryEmpty').hidden = entries.length > 0;

  $('#totalPorsi').textContent = porsi;
  $('#totalHarga').textContent = rupiah(harga);
  $('#paxText').textContent = v.text;
  $('#paxHint').textContent = v.hint;

  const bar = $('#paxBar');
  bar.style.transform = `scaleX(${v.progress})`;   // hanya transform
  bar.classList.toggle('is-met', v.ok);

  const err = $('#orderError');
  err.hidden = !v.pesan; err.textContent = v.pesan;
  $('#checkoutBtn').disabled = !v.ok || !canOrder;
  $('#clearBtn').hidden = porsi === 0;

  $('#mobilePax').textContent = porsi;
  $('#mobileTotal').textContent = rupiah(harga);
}

/* ---------- Ubah qty ---------- */
function setQty(id, qty) {
  const m = byId(id);
  qty = clampQty(qty, m.stok);
  if (qty > 0) state.items[id] = qty; else delete state.items[id];
  saveCart();
  syncCard(id);
  renderSummary();
}
/* Perbarui satu kartu tanpa render ulang grid (tidak re-animasi, fokus tidak hilang) */
function syncCard(id) {
  const card = $(`.card[data-id="${id}"]`);
  if (!card) return;
  const m = byId(id), qty = state.items[id] || 0;
  $('.qty__input', card).value = qty;
  $('[data-act="dec"]', card).disabled = qty === 0;
  $('[data-act="inc"]', card).disabled = qty >= m.stok;
  card.classList.toggle('is-selected', qty > 0);
}

/* ---------- Event ---------- */
function bindEvents() {
  $('#filterKategori').addEventListener('click', (e) => {
    const b = e.target.closest('.chip'); if (!b) return;
    state.kategori = b.dataset.kat; renderChips(); renderGrid();
  });
  $('#searchInput').addEventListener('input', debounce((e) => { state.keyword = e.target.value; renderGrid(); }));
  $('#resetFilter').addEventListener('click', () => {
    state.kategori = 'semua'; state.keyword = ''; $('#searchInput').value = ''; renderChips(); renderGrid();
  });

  const grid = $('#menuGrid');
  grid.addEventListener('click', (e) => {
    const btn = e.target.closest('.qty__btn'); if (!btn) return;
    const id = btn.closest('.card').dataset.id;
    setQty(id, (state.items[id] || 0) + (btn.dataset.act === 'inc' ? 1 : -1));
  });
  grid.addEventListener('change', (e) => {
    const input = e.target.closest('.qty__input'); if (!input) return;
    const id = input.closest('.card').dataset.id, m = byId(id);
    const typed = Number.parseInt(input.value, 10);
    if (Number.isNaN(typed) || typed < 0 || typed > m.stok) toast(`Jumlah harus 0–${m.stok} ${m.satuan} untuk ${m.nama}`);
    setQty(id, input.value);
  });

  $('#checkoutBtn').addEventListener('click', () => {
    const v = validasiMinimal(state.items);
    if (!v.ok) { toast(v.pesan || 'Pilih menu terlebih dahulu'); return; }
    window.location.href = root.dataset.checkoutUrl;   // guest otomatis diarahkan ke login oleh middleware auth
  });
  $('#clearBtn').addEventListener('click', () => {
    state.items = {}; saveCart(); renderGrid(); renderSummary(); toast('Pilihan dikosongkan');
  });
  const open = (v) => {
    $('#summary').classList.toggle('is-open', v);
    $('#scrim').hidden = !v;
    $('#mobileBar').setAttribute('aria-expanded', String(v));
  };
  $('#mobileBar').addEventListener('click', () => open(true));
  $('#summaryClose').addEventListener('click', () => open(false));
  $('#scrim').addEventListener('click', () => open(false));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') open(false); });
}

let toastTimer;
function toast(msg) {
  const t = $('#toast'); t.textContent = msg; t.classList.add('is-show');
  clearTimeout(toastTimer); toastTimer = setTimeout(() => t.classList.remove('is-show'), 2600);
}

/* ---------- Animasi scroll (IntersectionObserver: opacity + transform) ---------- */
function initReveal() {
  const els = root.querySelectorAll('.reveal');
  if (!('IntersectionObserver' in window)) { els.forEach((el) => el.classList.add('is-visible')); return; }
  const io = new IntersectionObserver((entries) => {
    entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); } });
  }, { threshold: .15 });
  els.forEach((el) => io.observe(el));
}

/* ---------- Muat data dari API ---------- */
async function loadData() {
  const res = await fetch(root.dataset.api, { headers: { Accept: 'application/json' } });
  if (!res.ok) throw new Error('HTTP ' + res.status);
  const data = await res.json();
  MENU = data.menu;
  KATEGORI = data.kategori;
  MIN_PORSI = data.min_porsi;
  MIN_PER_KATEGORI = data.min_porsi_per_kategori || {};
}

let bound = false;
async function init() {
  $('#errorState').hidden = true;
  $('#menuGrid').setAttribute('aria-busy', 'true');
  $('#menuGrid').innerHTML = '<p class="muted grid__status">Memuat menu...</p>';
  try {
    await loadData();
  } catch (err) {
    $('#menuGrid').innerHTML = '';
    $('#errorState').hidden = false;
    return;
  }
  state.items = loadCart();
  renderChips(); renderGrid(); renderSummary();
  if (!bound) { bindEvents(); bound = true; }
}

initReveal();
$('#retryBtn').addEventListener('click', init);
init();
