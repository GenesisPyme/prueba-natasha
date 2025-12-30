<?php
// modelos.php (público) - listado
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Modelos | Natasha Models</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;600&display=swap"/>
  <style>
    body { font-family: Montserrat, sans-serif; }
    h1,h2,h3,.font-serif { font-family: "Playfair Display", serif; }
  </style>
</head>

<body class="bg-black text-white">

<header class="sticky top-0 z-50 bg-black/80 backdrop-blur border-b border-white/10">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
    <a href="/NatashaModels/index.html" class="flex items-center gap-3">
      <img src="/NatashaModels/icon2.png" class="w-8 h-8" alt="Natasha Models">
      <span class="tracking-widest text-sm">NATASHA MODELS</span>
    </a>
    <nav class="text-xs tracking-widest uppercase flex gap-6">
      <a class="hover:text-yellow-400" href="/NatashaModels1/index.html#inicio">Inicio</a>
      <a class="hover:text-yellow-400" href="/NatashaModels1/index.html#cursos">Cursos</a>
      <a class="hover:text-yellow-400" href="/NatashaModels1/index.html#eventos">Eventos</a>
      <span class="text-yellow-400">Modelos</span>
    </nav>
  </div>
</header>

<section class="max-w-7xl mx-auto px-6 py-14 md:py-18">
  <p class="text-yellow-400 tracking-[0.35em] uppercase text-[10px] mb-4">NM Talent</p>
  <h1 class="text-4xl md:text-6xl font-serif">Modelos de Natasha Models</h1>
  <p class="mt-4 text-white/70 max-w-2xl">
    Talento profesional e inclusivo disponible para campañas, desfiles y producciones.
  </p>

  <div class="mt-8 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
    <div class="flex flex-wrap gap-3 items-center">
      <input id="q" type="text" placeholder="Buscar por nombre..."
             class="w-full md:w-[320px] px-4 py-2 rounded-full bg-white/5 border border-white/10 focus:outline-none focus:border-yellow-400"/>

      <select id="category" class="px-4 py-2 rounded-full bg-white/5 border border-white/10 focus:outline-none focus:border-yellow-400">
        <option value="">Categoría (todas)</option>
        <option>Pasarela</option>
        <option>Comercial</option>
        <option>Editorial</option>
        <option>Inclusivo</option>
        <option>Kids</option>
        <option>Curvy</option>
      </select>

      <select id="availability" class="px-4 py-2 rounded-full bg-white/5 border border-white/10 focus:outline-none focus:border-yellow-400">
        <option value="">Disponibilidad (todas)</option>
        <option value="disponible">Disponible</option>
        <option value="en_campania">En campaña</option>
        <option value="no_disponible">No disponible</option>
      </select>

      <button id="chipFeatured" class="px-4 py-2 rounded-full border border-yellow-500/60 text-yellow-300 hover:bg-yellow-500/10 transition">
        Destacados
      </button>

      <button id="btnLimpiar" class="px-4 py-2 rounded-full border border-white/15 text-white/80 hover:bg-white/5 transition">
        Limpiar
      </button>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-6 pb-14">
  <div id="grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>
  <div id="empty" class="hidden mt-10 text-center text-white/60">No se encontraron modelos con esos filtros.</div>
</section>

<script>
const IS_LOCAL = (location.hostname === 'localhost' || location.hostname === '127.0.0.1');
const SITE_BASE = IS_LOCAL ? location.pathname.replace(/\/[^\/]*$/,'') : '';
const API_BASE = SITE_BASE + '/api';

const grid = document.getElementById('grid');
const empty = document.getElementById('empty');
const q = document.getElementById('q');
const category = document.getElementById('category');
const availability = document.getElementById('availability');
const btnLimpiar = document.getElementById('btnLimpiar');
const chipFeatured = document.getElementById('chipFeatured');

let featured = false;

function tagChips(tagsJson) {
  try {
    const arr = JSON.parse(tagsJson || "[]");
    return (Array.isArray(arr) ? arr : []).slice(0,3).map(t =>
      `<span class="text-[10px] px-3 py-1 rounded-full bg-white/5 border border-white/10 text-white/80">${t}</span>`
    ).join('');
  } catch(e) { return ''; }
}

function badge(av, isFeatured){
  const map = {disponible:'Disponible', en_campania:'En campaña', no_disponible:'No disponible'};
  const label = map[av] || 'Disponible';
  const extra = isFeatured ? ' · Destacado' : '';
  return `<span class="text-[10px] tracking-widest uppercase px-3 py-1 rounded-full bg-black/60 border border-yellow-500/40 text-yellow-300">${label}${extra}</span>`;
}

function card(m){
  const img = m.cover_img ? m.cover_img : `${SITE_BASE}/img/placeholder-model.jpg`;
  return `
    <a href="${SITE_BASE}/modelo.php?slug=${encodeURIComponent(m.slug)}"
       class="group relative overflow-hidden rounded-3xl border border-white/10 bg-white/5 hover:border-yellow-500/40 transition">
      <div class="aspect-[4/5] overflow-hidden">
        <img src="${img}" alt="${m.stage_name}" class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300"/>
      </div>

      <div class="absolute top-4 left-4">${badge(m.availability, Number(m.is_featured)===1)}</div>

      <div class="p-5">
        <h3 class="text-xl font-serif">${m.stage_name}</h3>
        <p class="mt-1 text-xs text-white/60 tracking-widest uppercase">${m.category || ''}</p>

        <div class="mt-3 flex flex-wrap gap-2">${tagChips(m.tags_json)}</div>

        <div class="mt-4 flex items-center justify-between">
          <span class="text-xs text-white/60">${m.height_cm ? (m.height_cm + ' cm') : ''} ${m.city ? (' · ' + m.city) : ''}</span>
          <span class="text-xs text-yellow-300 opacity-80 group-hover:opacity-100 transition">Ver perfil →</span>
        </div>
      </div>
    </a>
  `;
}


async function loadDetail(slug){
  // Ocultar filtros y listado
  document.querySelector('section')?.classList.add('hidden'); // filtros
  const h1 = document.querySelector('h1');
  if(h1) h1.textContent = 'Perfil de Modelo';

  const res = await fetch(`${API_BASE}/models.php?slug=` + encodeURIComponent(slug));
  const j = await res.json().catch(()=>null);
  if(!j || !j.ok || !j.data){
    empty.classList.remove('hidden');
    empty.textContent = 'No se encontró el modelo.';
    return;
  }
  const m = j.data;

  // Fotos
  let photos = [];
  try{
    const r2 = await fetch(`${API_BASE}/model_photos.php?model_id=` + encodeURIComponent(m.id));
    const j2 = await r2.json();
    if(j2.ok && Array.isArray(j2.data)) photos = j2.data;
  }catch(_){}

  const cover = m.cover_img ? resolveImgPath(m.cover_img) : (photos[0]?.img_path ? resolveImgPath(photos[0].img_path) : 'icon2.png');

  const tags = (()=>{ try{ const a=JSON.parse(m.tags_json||'[]'); return Array.isArray(a)?a:[]; }catch(_){ return []; } })();

  // Render detalle
  grid.className = 'grid grid-cols-1 lg:grid-cols-2 gap-10';
  grid.innerHTML = `
    <div class="rounded-3xl overflow-hidden border border-white/10 bg-white/5">
      <img src="${cover}" class="w-full h-[520px] object-cover" alt="${escapeHtml(m.stage_name||'')}">
    </div>
    <div>
      <a href="${SITE_BASE}/modelo.php" class="inline-flex items-center gap-2 text-yellow-300/80 hover:text-yellow-200 text-sm mb-6">
        <span aria-hidden="true">←</span> Volver al catálogo
      </a>

      <div class="flex flex-wrap items-center gap-3 mb-4">
        <span class="px-3 py-1 rounded-full text-[10px] uppercase tracking-widest border border-white/10 bg-white/5 text-white/80">${availabilityText(m.availability)}</span>
        ${Number(m.is_featured)===1 ? `<span class="px-3 py-1 rounded-full text-[10px] uppercase tracking-widest border border-yellow-500/30 bg-yellow-500/10 text-yellow-300">Destacado</span>` : ``}
      </div>

      <h2 class="text-4xl md:text-5xl font-serif mb-2">${escapeHtml(m.stage_name||'')}</h2>
      <p class="text-white/60 mb-6">${escapeHtml(m.category||'')}${m.height_cm?` · ${m.height_cm} cm`:''}${m.city?` · ${escapeHtml(m.city)}`:''}</p>

      <div class="flex flex-wrap gap-2 mb-8">
        ${(tags.length?tags:['sin tags']).map(t=>`<span class="text-xs px-3 py-1 rounded-full bg-white/5 border border-white/10">${escapeHtml(t)}</span>`).join('')}
      </div>

      <h3 class="text-xl font-serif mb-2">Bio</h3>
      <p class="text-white/70 leading-relaxed mb-10">${escapeHtml(m.bio||'')}</p>

      <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
        <h3 class="text-xl font-serif mb-4">Solicitar contratación</h3>
        <form id="bookingForm" class="space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input id="bName" class="px-4 py-3 rounded-2xl bg-black/30 border border-white/10 focus:outline-none focus:border-yellow-400" placeholder="Tu nombre" required>
            <input id="bEmail" type="email" class="px-4 py-3 rounded-2xl bg-black/30 border border-white/10 focus:outline-none focus:border-yellow-400" placeholder="Email" required>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input id="bPhone" class="px-4 py-3 rounded-2xl bg-black/30 border border-white/10 focus:outline-none focus:border-yellow-400" placeholder="Teléfono (opcional)">
            <select id="bJob" class="px-4 py-3 rounded-2xl bg-black/30 border border-white/10 focus:outline-none focus:border-yellow-400">
              <option>Campaña</option>
              <option>Desfile</option>
              <option>Producción</option>
              <option>Otro</option>
            </select>
          </div>
          <textarea id="bMsg" rows="4" class="w-full px-4 py-3 rounded-2xl bg-black/30 border border-white/10 focus:outline-none focus:border-yellow-400" placeholder="Contanos qué necesitás (fecha, lugar, idea, etc.)" required></textarea>
          <button class="w-full py-4 rounded-2xl bg-yellow-500 text-black font-bold uppercase tracking-widest text-[10px] hover:bg-yellow-400 transition">
            Enviar solicitud
          </button>
          <p id="bookingOk" class="hidden text-emerald-300 text-sm">Solicitud enviada. En breve nos comunicamos con vos.</p>
          <p id="bookingErr" class="hidden text-red-300 text-sm"></p>
        </form>
      </div>

      <div class="mt-10">
        <h3 class="text-2xl font-serif mb-4">Galería</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
          ${(photos.length?photos:[{img_path: cover}]).map(p=>`<div class="rounded-2xl overflow-hidden border border-white/10 bg-white/5 aspect-[4/5]"><img src="${resolveImgPath(p.img_path)}" class="w-full h-full object-cover"></div>`).join('')}
        </div>
      </div>
    </div>
  `;

  // Booking submit
  const form = document.getElementById('bookingForm');
  form?.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const okEl = document.getElementById('bookingOk');
    const errEl = document.getElementById('bookingErr');
    okEl?.classList.add('hidden');
    if(errEl){ errEl.classList.add('hidden'); errEl.textContent=''; }
    try{
      const payload = {
        model_id: Number(m.id),
        name: document.getElementById('bName').value.trim(),
        email: document.getElementById('bEmail').value.trim(),
        phone: document.getElementById('bPhone').value.trim(),
        job_type: document.getElementById('bJob').value,
        message: document.getElementById('bMsg').value.trim()
      };
      const r = await fetch(`${API_BASE}/booking_requests.php`, {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify(payload)
      });
      const jx = await r.json();
      if(!jx.ok) throw new Error(jx.error||'No se pudo enviar');
      okEl?.classList.remove('hidden');
      form.reset();
    }catch(err){
      if(errEl){ errEl.textContent = err.message; errEl.classList.remove('hidden'); }
    }
  });
}

async function load(){
  const params = new URLSearchParams();
  if (q.value.trim()) params.set('q', q.value.trim());
  if (category.value) params.set('category', category.value);
  if (availability.value) params.set('availability', availability.value);
  if (featured) params.set('featured', '1');

  const res = await fetch(`${API_BASE}/models.php?` + params.toString());
  const text = await res.text();

  // Si el endpoint devuelve HTML por error, lo vas a ver en consola
  let json;
  try { json = JSON.parse(text); }
  catch(e){
    console.error('Respuesta NO JSON desde /api/models.php:', text);
    empty.classList.remove('hidden');
    empty.textContent = 'Error en API: revisá consola (F12).';
    return;
  }

  grid.innerHTML = '';
  if (!json.ok || !Array.isArray(json.data) || json.data.length === 0) {
    empty.classList.remove('hidden');
    return;
  }
  empty.classList.add('hidden');
  json.data.forEach(m => grid.insertAdjacentHTML('beforeend', card(m)));
}

[q, category, availability].forEach(el => el.addEventListener('input', load));
btnLimpiar.addEventListener('click', () => {
  q.value = ''; category.value = ''; availability.value = '';
  featured = false; chipFeatured.classList.remove('bg-yellow-500/10');
  load();
});
chipFeatured.addEventListener('click', () => {
  featured = !featured;
  chipFeatured.classList.toggle('bg-yellow-500/10', featured);
  load();
});

const slug = new URLSearchParams(location.search).get('slug');
if(slug) loadDetail(slug);
else load();
</script>

</body>
</html>
