<?php
// Mantener la lógica PHP original
require_once __DIR__ . '/../php/verificar_admin.php';
requireAdmin();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Elite Admin | Natasha Models</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@200;300;400;500;600;700&display=swap"/>

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- AOS Animations -->
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css"/>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <!-- Favicon -->
  <link rel="icon" href="../icon2.png" type="image/x-icon"/>

  <style>
    :root { 
      --gold: #D4AF37; 
      --dark-gold: #B8860B;
      --soft-gold: #f1d592;
      --bg-dark: #080808;
      --panel-dark: #121212;
    }

    html { scroll-behavior: smooth; }
    
    body { 
      font-family: 'Montserrat', sans-serif; 
      background-color: var(--bg-dark); 
      color: #fff; 
      min-height: 100vh;
      overflow-x: hidden;
    }

    h1, h2, h3, .font-serif { font-family: 'Playfair Display', serif; }

    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: var(--bg-dark); }
    ::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 10px; }

    /* Glass Effects */
    .glass-panel {
      background: rgba(255, 255, 255, 0.03);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.06);
    }

    .gold-gradient { 
      background: linear-gradient(135deg, var(--dark-gold), var(--gold), var(--soft-gold));
      background-size: 200% 200%;
      animation: gradientMove 5s ease infinite;
    }

    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .text-gold { color: var(--gold); }
    
    .btn-primary-gold {
      background: linear-gradient(135deg, var(--dark-gold), var(--gold));
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: 0 10px 20px -10px rgba(212, 175, 55, 0.3);
      cursor: pointer;
    }
    .btn-primary-gold:hover {
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 15px 25px -5px rgba(212, 175, 55, 0.4);
    }

    /* Input & Select Styling */
    input, select, textarea {
      background: rgba(255, 255, 255, 0.03) !important;
      border: 1px solid rgba(255, 255, 255, 0.1) !important;
      color: white !important;
      outline: none;
      transition: all 0.3s ease;
      appearance: none;
    }
    
    select {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23D4AF37' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
      background-position: right 1rem center;
      background-repeat: no-repeat;
      background-size: 1.5em 1.5em;
      padding-right: 2.5rem !important;
    }

    option {
      background-color: #121212 !important;
      color: white !important;
      padding: 12px;
    }

    input:focus, select:focus, textarea:focus {
      border-color: var(--gold) !important;
      background: rgba(255, 255, 255, 0.07) !important;
      box-shadow: 0 0 15px rgba(212, 175, 55, 0.1);
    }

    /* Admin Cards */
    .admin-card {
      background: rgba(18, 18, 18, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.05);
      border-radius: 24px;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
    }
    .admin-card:hover {
      border-color: rgba(212, 175, 55, 0.3);
      transform: translateY(-5px);
      background: rgba(255, 255, 255, 0.02);
    }

    /* Modal Overlay */
    .modal-overlay {
      display: none;
      position: fixed; inset: 0;
      background: rgba(0, 0, 0, 0.9);
      backdrop-filter: blur(15px);
      z-index: 9999;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
    }
    .modal-overlay.active { display: flex; }
    .modal-content {
      background: #0d0d0d;
      border: 1px solid rgba(212, 175, 55, 0.15);
      border-radius: 32px;
      width: 100%;
      max-width: 650px;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 50px 100px -20px rgba(0, 0, 0, 0.8);
      transform: translateY(20px);
      opacity: 0;
      transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .modal-overlay.active .modal-content { transform: translateY(0); opacity: 1; }

    /* Video Container */
    .video-container {
      position: relative; padding-bottom: 56.25%; height: 0;
      overflow: hidden; border-radius: 20px;
      background: #000; border: 1px solid rgba(255, 255, 255, 0.05);
    }
    .video-container iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }

    /* Toasts */
    .toast-container {
      position: fixed; right: 24px; bottom: 24px;
      display: flex; flex-direction: column; gap: 12px;
      z-index: 10050; max-width: 380px;
    }
    .toast {
      background: rgba(20, 20, 20, 0.95);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-left: 4px solid var(--gold);
      border-radius: 16px; padding: 16px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.5);
      backdrop-filter: blur(10px);
      transform: translateX(50px); opacity: 0;
      transition: all 0.4s ease;
    }
    .toast.show { transform: translateX(0); opacity: 1; }

    /* Sidebar Navigation */
    .sidebar {
      width: 280px;
      height: 100vh;
      position: fixed;
      left: 0; top: 0;
      background: #0a0a0a;
      border-right: 1px solid rgba(255, 255, 255, 0.05);
      z-index: 100;
      transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .nav-link {
      display: flex; align-items: center; gap: 12px;
      padding: 14px 24px; border-radius: 12px;
      color: rgba(255, 255, 255, 0.5);
      font-size: 13px; font-weight: 500;
      transition: all 0.3s ease;
      margin: 4px 16px;
    }
    .nav-link:hover, .nav-link.active {
      background: rgba(212, 175, 55, 0.08);
      color: var(--gold);
    }
    .nav-link.active {
      border-right: 3px solid var(--gold);
    }

    /* Sidebar Mobile Overlay */
    .sidebar-overlay {
      display: none;
      position: fixed; inset: 0;
      background: rgba(0, 0, 0, 0.6);
      backdrop-filter: blur(4px);
      z-index: 90;
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    .sidebar-overlay.active { display: block; opacity: 1; }

    @media (max-width: 1024px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.open { transform: translateX(0); box-shadow: 20px 0 50px rgba(0,0,0,0.5); }
      .main-content { margin-left: 0 !important; }
    }
    
    body.aos-disabled [data-aos] {
      opacity: 1 !important;
      transform: none !important;
      transition: none !important;
    }
  </style>
</head>

<body class="pb-32 aos-disabled"> 

  <!-- Sidebar Overlay (Mobile only) -->
  <div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleSidebar(false)"></div>

  <!-- Sidebar -->
  <aside id="sidebar" class="sidebar">
    <button onclick="toggleSidebar(false)" class="lg:hidden absolute top-6 right-6 w-10 h-10 rounded-full flex items-center justify-center bg-white/5 text-white/40 hover:text-white transition">
      <i data-lucide="x" class="w-5 h-5"></i>
    </button>

    <div class="p-8 mb-4">
      <div class="flex items-center gap-3">
        <img src="../icon2.png" alt="Natasha Models" class="h-10">
        <div>
          <h1 class="font-serif text-lg leading-none">Natasha</h1>
          <p class="text-[9px] uppercase tracking-[0.2em] text-gold mt-1">Admin Elite</p>
        </div>
      </div>
    </div>

    <nav class="space-y-1">
      <p class="px-8 text-[10px] uppercase tracking-widest text-white/20 mb-4 font-bold">Menú Principal</p>
      <a href="#staff-section" class="nav-link active" onclick="toggleSidebar(false)">
        <i data-lucide="users" class="w-4 h-4"></i> Gestión de Staff
      </a>
      <a href="#catalog-section" class="nav-link" onclick="toggleSidebar(false)">
        <i data-lucide="play-circle" class="w-4 h-4"></i> Catálogo Clases
      </a>
      <a href="#home-section" class="nav-link" onclick="toggleSidebar(false)">
        <i data-lucide="layout" class="w-4 h-4"></i> Home & Cursos
      </a>
      <a href="#models-section" class="nav-link" onclick="toggleSidebar(false)">
        <i data-lucide="user-square-2" class="w-4 h-4"></i> Catálogo de Modelos
      </a>
      <a href="#bookings-section" class="nav-link" onclick="toggleSidebar(false)">
        <i data-lucide="mail" class="w-4 h-4"></i> Solicitudes de Contratación
      </a>
      <div class="pt-8">
        <p class="px-8 text-[10px] uppercase tracking-widest text-white/20 mb-4 font-bold">Accesos Rápidos</p>
        <a href="micurso.html" target="_blank" class="nav-link">
          <i data-lucide="external-link" class="w-4 h-4"></i> Vista Usuario
        </a>
        <button id="btnLogoutSidebar" class="nav-link text-red-400/70 hover:text-red-400 w-[calc(100%-32px)] text-left">
          <i data-lucide="log-out" class="w-4 h-4"></i> Cerrar Sesión
        </button>
      </div>
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="main-content lg:ml-[280px] min-h-screen transition-all">
    
    <!-- Top Bar -->
    <header class="sticky top-0 z-40 bg-black/40 backdrop-blur-xl border-b border-white/5 py-6 px-8 flex justify-between items-center">
      <div class="flex items-center gap-4">
        <button onclick="toggleSidebar(true)" class="lg:hidden p-2 text-white/60 hover:text-gold transition">
          <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
        <h2 id="page-title" class="text-xl font-serif">Panel de Control</h2>
      </div>
      <div class="flex items-center gap-4">
        <div class="hidden md:flex flex-col items-end">
          <span class="text-xs font-semibold">Administrador</span>
          <span class="text-[9px] text-gold uppercase tracking-widest">Conectado</span>
        </div>
        <div class="w-10 h-10 rounded-full gold-gradient p-[1px]">
          <div class="w-full h-full rounded-full bg-black flex items-center justify-center">
            <i data-lucide="user" class="w-5 h-5 text-gold"></i>
          </div>
        </div>
      </div>
    </header>

    <div class="max-w-7xl mx-auto p-8 space-y-20">
      
      <!-- Summary Stats -->
      <section class="grid grid-cols-1 md:grid-cols-4 gap-6" data-aos="fade-up">
        <div class="glass-panel p-6 rounded-3xl flex items-center gap-5">
          <div class="w-12 h-12 rounded-2xl bg-gold/10 flex items-center justify-center text-gold">
            <i data-lucide="users" class="w-6 h-6"></i>
          </div>
          <div>
            <p class="text-[10px] uppercase tracking-widest text-white/40 font-bold">Profesores</p>
            <h3 id="stat-staff" class="text-2xl font-serif">0</h3>
          </div>
        </div>
        <div class="glass-panel p-6 rounded-3xl flex items-center gap-5">
          <div class="w-12 h-12 rounded-2xl bg-gold/10 flex items-center justify-center text-gold">
            <i data-lucide="clapperboard" class="w-6 h-6"></i>
          </div>
          <div>
            <p class="text-[10px] uppercase tracking-widest text-white/40 font-bold">Videos</p>
            <h3 id="stat-catalog" class="text-2xl font-serif">0</h3>
          </div>
        </div>
        <div class="glass-panel p-6 rounded-3xl flex items-center gap-5">
          <div class="w-12 h-12 rounded-2xl bg-gold/10 flex items-center justify-center text-gold">
            <i data-lucide="award" class="w-6 h-6"></i>
          </div>
          <div>
            <p class="text-[10px] uppercase tracking-widest text-white/40 font-bold">Programas</p>
            <h3 id="stat-courses" class="text-2xl font-serif">3</h3>
          </div>
        </div>
        <div class="glass-panel p-6 rounded-3xl flex items-center gap-5">
          <div class="w-12 h-12 rounded-2xl bg-gold/10 flex items-center justify-center text-gold">
            <i data-lucide="user-check" class="w-6 h-6"></i>
          </div>
          <div>
            <p class="text-[10px] uppercase tracking-widest text-white/40 font-bold">Modelos</p>
            <h3 id="stat-models" class="text-2xl font-serif">0</h3>
          </div>
        </div>
      </section>

      <!-- Staff Section -->
      <section id="staff-section" data-aos="fade-up">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
          <div>
            <h2 class="text-4xl font-serif mb-2">Staff & Instructores</h2>
            <p class="text-white/40 text-[11px] uppercase tracking-[0.2em]">Gestión de talentos y profesionales</p>
          </div>
          <button onclick="openStaffModal()" class="btn-primary-gold px-8 py-4 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] flex items-center gap-2 text-black">
            <i data-lucide="user-plus" class="w-4 h-4"></i> Añadir Instructor
          </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6" id="staffList"></div>
      </section>

      <!-- Catalog Section -->
      <section id="catalog-section" data-aos="fade-up">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
          <div>
            <h2 class="text-4xl font-serif mb-2">Catálogo Visual</h2>
            <p class="text-white/40 text-[11px] uppercase tracking-[0.2em]">Cátedras y contenidos de muestra</p>
          </div>
          <button onclick="openCatalogModal()" class="glass-panel hover:bg-white/5 transition px-8 py-4 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] flex items-center gap-2 border border-gold/30 text-gold">
            <i data-lucide="video" class="w-4 h-4"></i> Subir Video
          </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8" id="catalogList"></div>
      </section>

      <!-- Home Courses Section -->
      <section id="home-section" data-aos="fade-up">
        <div class="mb-10">
          <h2 class="text-4xl font-serif mb-2">Formación Profesional</h2>
          <p class="text-white/40 text-[11px] uppercase tracking-[0.2em]">Personalización del Home Page</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="homeCoursesList"></div>
      </section>

      <!-- Models Section -->
      <section id="models-section" data-aos="fade-up">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
          <div>
            <h2 class="text-4xl font-serif mb-2">Catálogo de Modelos</h2>
            <p class="text-white/40 text-[11px] uppercase tracking-[0.2em]">Administración de perfiles, fotos y disponibilidad</p>
          </div>
          <div class="flex gap-3 flex-wrap">
            <button onclick="openModelModal()" class="btn-primary-gold px-8 py-4 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] flex items-center gap-2 text-black">
              <i data-lucide="plus" class="w-4 h-4"></i> Añadir Modelo
            </button>
            <button onclick="refreshModels()" class="glass-panel hover:bg-white/5 transition px-8 py-4 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] flex items-center gap-2 border border-white/10 text-white/80">
              <i data-lucide="refresh-ccw" class="w-4 h-4"></i> Actualizar
            </button>
          </div>
        </div>

        <div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between mb-8">
          <div class="flex flex-wrap gap-3 items-center w-full">
            <input id="modelSearch" type="text" class="w-full md:w-[360px] p-4 rounded-2xl text-sm" placeholder="Buscar por nombre, categoría o ciudad...">
            <select id="modelAvailFilter" class="p-4 rounded-2xl text-xs font-bold uppercase tracking-widest cursor-pointer">
              <option value="">Disponibilidad (todas)</option>
              <option value="disponible">Disponible</option>
              <option value="en_campania">En campaña</option>
              <option value="no_disponible">No disponible</option>
            </select>
            <!-- FIX: Orden reordenado para que 'Todos' sea el primero y no haya confusión -->
            <select id="modelActiveFilter" class="p-4 rounded-2xl text-xs font-bold uppercase tracking-widest cursor-pointer">
              <option value="">Estado: Todos</option>
              <option value="1">Solo Activos</option>
              <option value="0">Solo Inactivos</option>
            </select>
            <button onclick="toggleFeaturedFilter()" id="btnFeaturedFilter" class="glass-panel hover:bg-white/5 transition px-6 py-4 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] flex items-center gap-2 border border-gold/20 text-gold">
              <i data-lucide="star" class="w-4 h-4"></i> Destacados
            </button>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6" id="modelsList"></div>
      </section>

      <!-- Bookings Section -->
      <section id="bookings-section" data-aos="fade-up">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
          <div>
            <h2 class="text-4xl font-serif mb-2">Solicitudes de Contratación</h2>
            <p class="text-white/40 text-[11px] uppercase tracking-[0.2em]">Consultas recibidas desde el perfil de cada modelo</p>
          </div>
          <button onclick="refreshBookings()" class="glass-panel hover:bg-white/5 transition px-8 py-4 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] flex items-center gap-2 border border-white/10 text-white/80">
            <i data-lucide="refresh-ccw" class="w-4 h-4"></i> Actualizar
          </button>
        </div>

        <div class="admin-card p-6">
          <div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between mb-6">
            <input id="bookingSearch" type="text" class="w-full md:w-[420px] p-4 rounded-2xl text-sm" placeholder="Buscar por nombre, email, modelo o tipo de trabajo...">
            <select id="bookingJobFilter" class="p-4 rounded-2xl text-xs font-bold uppercase tracking-widest cursor-pointer">
              <option value="">Tipo (todos)</option>
              <option>Campaña</option>
              <option>Desfile</option>
              <option>Producción</option>
              <option>Otro</option>
            </select>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-sm">
              <thead class="text-[10px] uppercase tracking-widest text-white/30">
                <tr>
                  <th class="text-left py-3 pr-4">Fecha</th>
                  <th class="text-left py-3 pr-4">Modelo</th>
                  <th class="text-left py-3 pr-4">Cliente</th>
                  <th class="text-left py-3 pr-4">Contacto</th>
                  <th class="text-left py-3 pr-4">Tipo</th>
                  <th class="text-left py-3 pr-4">Mensaje</th>
                </tr>
              </thead>
              <tbody id="bookingsTbody" class="text-white/70"></tbody>
            </table>
          </div>

          <div id="bookingsEmpty" class="hidden py-10 text-center text-white/30 uppercase tracking-widest text-[10px]">Sin solicitudes aún</div>
        </div>
      </section>

    </div>
  </main>

  <!-- Modals (Staff, Catalog, Home Courses) -->
  <div id="staffModal" class="modal-overlay" onclick="closeModal(event, 'staffModal')">
    <div class="modal-content p-10" onclick="event.stopPropagation()">
      <div class="flex justify-between items-center mb-10">
        <div>
          <h3 class="text-3xl font-serif text-gold" id="staffModalTitle">Nuevo Profesor</h3>
          <p class="text-[9px] uppercase tracking-widest text-white/30 mt-1 italic">Configure el perfil del instructor</p>
        </div>
        <button onclick="document.getElementById('staffModal').classList.remove('active')" class="w-12 h-12 rounded-full flex items-center justify-center bg-white/5 text-white/30 hover:text-white transition">
          <i data-lucide="x" class="w-6 h-6"></i>
        </button>
      </div>

      <form id="staffForm" class="space-y-8">
        <input type="hidden" id="staffId">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div class="space-y-3">
            <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Nombre Completo</label>
            <input type="text" id="staffName" class="w-full p-4 rounded-2xl text-sm" placeholder="Ej. Veronica Basso">
          </div>
          <div class="space-y-3">
            <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Especialidad</label>
            <input type="text" id="staffRole" class="w-full p-4 rounded-2xl text-sm" placeholder="Ej. Pasarela & Fotopose">
          </div>
        </div>

        <div class="space-y-3">
          <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Categoría del Filtro</label>
          <select id="staffCategory" class="w-full p-4 rounded-2xl text-xs font-bold uppercase tracking-widest cursor-pointer">
            <option value="veronica">Veronica (Pasarela + Redes)</option>
            <option value="foto">Fotografía</option>
            <option value="maquillaje">Maquillaje</option>
            <option value="nutricion">Nutrición</option>
          </select>
        </div>

        <div class="space-y-3">
          <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Fotografía del Perfil</label>
          <div class="flex flex-col md:flex-row gap-8 items-center">
            <div class="relative w-full md:w-1/2 aspect-[4/5] rounded-3xl overflow-hidden glass-panel group">
              <img id="staffPreview" src="../icon2.png" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
              <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                <i data-lucide="camera" class="text-white w-8 h-8"></i>
              </div>
              <input type="file" id="staffFile" accept="image/*" onchange="handleFileSelect(event)" class="absolute inset-0 opacity-0 cursor-pointer">
            </div>
            <div class="md:w-1/2 space-y-4">
              <p class="text-[10px] text-white/40 leading-relaxed italic">Recomendado: 800x1000px.</p>
              <p id="fileName" class="text-[10px] text-gold font-bold uppercase"></p>
            </div>
          </div>
        </div>

        <div class="pt-8 flex gap-4">
          <button type="button" onclick="saveStaff()" class="btn-primary-gold flex-1 py-5 rounded-2xl text-black font-bold uppercase text-[10px] tracking-widest">Guardar Cambios</button>
          <button type="button" onclick="document.getElementById('staffModal').classList.remove('active')" class="flex-1 bg-white/5 py-5 rounded-2xl font-bold uppercase text-[10px] tracking-widest border border-white/10 hover:bg-white/10 transition">Cancelar</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Catálogo -->
  <div id="catalogModal" class="modal-overlay" onclick="closeModal(event, 'catalogModal')">
    <div class="modal-content p-10" onclick="event.stopPropagation()">
      <div class="flex justify-between items-center mb-10">
        <div>
          <h3 class="text-3xl font-serif text-gold" id="catalogModalTitle">Añadir Video</h3>
          <p class="text-[9px] uppercase tracking-widest text-white/30 mt-1 italic">Gestión de contenido audiovisual</p>
        </div>
        <button onclick="document.getElementById('catalogModal').classList.remove('active')" class="w-12 h-12 rounded-full flex items-center justify-center bg-white/5 text-white/30 hover:text-white transition">
          <i data-lucide="x" class="w-6 h-6"></i>
        </button>
      </div>

      <form id="catalogForm" class="space-y-8">
        <input type="hidden" id="catalogId">
        
        <div class="space-y-3">
          <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Título de la Clase</label>
          <input type="text" id="catTitle" class="w-full p-4 rounded-2xl text-sm" placeholder="Ej. Técnica de Pasarela Avanzada">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div class="space-y-3">
            <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Categoría</label>
            <select id="catCategory" class="w-full p-4 rounded-2xl text-[10px] font-bold uppercase tracking-widest cursor-pointer">
              <option value="pasarela">Pasarela</option>
              <option value="redes">Redes Sociales</option>
              <option value="foto">Fotografía</option>
              <option value="maquillaje">Maquillaje</option>
              <option value="nutricion">Nutrición</option>
            </select>
          </div>
          <div class="space-y-3">
            <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Subtítulo</label>
            <input type="text" id="catSubtitle" class="w-full p-4 rounded-2xl text-xs" placeholder="Cátedra Natasha Models">
          </div>
        </div>

        <div class="space-y-3">
          <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">URL de YouTube</label>
          <input type="text" id="catVideo" class="w-full p-4 rounded-2xl text-[11px] text-white/60" placeholder="https://www.youtube.com/watch?v=..." onchange="updateVideoPreview(this.value)">
          <div class="mt-6 video-container shadow-2xl overflow-hidden">
            <iframe id="catVideoPreview" src="" class="w-full h-full" title="Preview"></iframe>
          </div>
        </div>

        <div class="pt-8 flex gap-4">
          <button type="button" onclick="saveCatalog()" class="btn-primary-gold flex-1 py-5 rounded-2xl text-black font-bold uppercase text-[10px] tracking-widest">Publicar Video</button>
          <button type="button" onclick="document.getElementById('catalogModal').classList.remove('active')" class="flex-1 bg-white/5 py-5 rounded-2xl font-bold uppercase text-[10px] tracking-widest border border-white/10 hover:bg-white/10 transition">Descartar</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Home Courses -->
  <div id="homeCoursesModal" class="modal-overlay" onclick="closeModal(event, 'homeCoursesModal')">
    <div class="modal-content p-10 max-w-[800px]" onclick="event.stopPropagation()">
      <div class="flex justify-between items-center mb-10">
        <div>
          <h3 class="text-3xl font-serif text-gold" id="homeCoursesModalTitle">Personalizar Curso</h3>
          <p class="text-[9px] uppercase tracking-widest text-white/30 mt-1 italic">Edición de tarjetas informativas del Home</p>
        </div>
        <button onclick="document.getElementById('homeCoursesModal').classList.remove('active')" class="w-12 h-12 rounded-full flex items-center justify-center bg-white/5 text-white/30 hover:text-white transition">
          <i data-lucide="x" class="w-6 h-6"></i>
        </button>
      </div>

      <form id="homeCoursesForm" class="space-y-6">
        <input type="hidden" id="hcId">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="space-y-2">
            <label class="text-[9px] uppercase tracking-widest text-gold font-bold">Key Identificador</label>
            <select id="hcKey" class="w-full p-3 rounded-xl text-xs font-bold uppercase tracking-widest cursor-pointer" disabled>
              <option value="pasarela">pasarela</option>
              <option value="fotopose">fotopose</option>
              <option value="marca">marca</option>
            </select>
          </div>
          <div class="space-y-2">
            <label class="text-[9px] uppercase tracking-widest text-gold font-bold">Título de la Card</label>
            <input type="text" id="hcCardTitle" class="w-full p-3 rounded-xl text-sm" placeholder="Ej. Pasarela Pro">
          </div>
        </div>

        <div class="space-y-2">
          <label class="text-[9px] uppercase tracking-widest text-gold font-bold">Descripción Corta (Home)</label>
          <textarea id="hcCardDesc" class="w-full p-3 rounded-xl text-sm" rows="2"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="space-y-2">
            <label class="text-[9px] uppercase tracking-widest text-gold font-bold">Subtítulo (Detalle)</label>
            <input type="text" id="hcSubtitle" class="w-full p-3 rounded-xl text-sm">
          </div>
          <div class="space-y-2">
            <label class="text-[9px] uppercase tracking-widest text-gold font-bold">Título Principal (Detalle)</label>
            <input type="text" id="hcModalTitle" class="w-full p-3 rounded-xl text-sm">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="space-y-2">
            <label class="text-[9px] uppercase tracking-widest text-gold font-bold">Video URL (mp4 o YT)</label>
            <input type="text" id="hcVideo" class="w-full p-3 rounded-xl text-[10px] text-white/60">
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
              <label class="text-[9px] uppercase tracking-widest text-gold font-bold">Duración</label>
              <input type="text" id="hcDuration" class="w-full p-3 rounded-xl text-sm" placeholder="3 Meses">
            </div>
            <div class="space-y-2">
              <label class="text-[9px] uppercase tracking-widest text-gold font-bold">Modalidad</label>
              <input type="text" id="hcModality" class="w-full p-3 rounded-xl text-sm" placeholder="Presencial">
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="space-y-2">
            <label class="text-[9px] uppercase tracking-widest text-gold font-bold">Temario (1 por línea)</label>
            <textarea id="hcModules" class="w-full p-3 rounded-xl text-xs leading-relaxed" rows="5"></textarea>
          </div>
          <div class="space-y-2">
            <label class="text-[9px] uppercase tracking-widest text-gold font-bold">Beneficios (1 por línea)</label>
            <textarea id="hcBenefits" class="w-full p-3 rounded-xl text-xs leading-relaxed" rows="5"></textarea>
          </div>
        </div>

        <div class="pt-8 flex gap-4">
          <button type="button" onclick="saveHomeCourse()" class="btn-primary-gold flex-1 py-4 rounded-xl text-black font-bold uppercase text-[10px] tracking-widest">Actualizar Programa</button>
          <button type="button" onclick="document.getElementById('homeCoursesModal').classList.remove('active')" class="flex-1 bg-white/5 py-4 rounded-xl font-bold uppercase text-[10px] tracking-widest border border-white/10 hover:bg-white/10 transition">Cerrar</button>
        </div>
      </form>
    </div>
  </div>


  <!-- Models Modal -->
  <div id="modelModal" class="modal-overlay" onclick="closeModal(event, 'modelModal')">
    <div class="modal-content p-10" onclick="event.stopPropagation()">
      <div class="flex justify-between items-center mb-10">
        <div>
          <h3 class="text-3xl font-serif text-gold" id="modelModalTitle">Nuevo Modelo</h3>
          <p class="text-[9px] uppercase tracking-widest text-white/30 mt-1 italic">Complete la ficha del perfil</p>
        </div>
        <button onclick="document.getElementById('modelModal').classList.remove('active')" class="w-12 h-12 rounded-full flex items-center justify-center bg-white/5 text-white/30 hover:text-white transition">
          <i data-lucide="x" class="w-6 h-6"></i>
        </button>
      </div>

      <form id="modelForm" class="space-y-8">
        <input type="hidden" id="modelId">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div class="space-y-3">
            <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Nombre Artístico *</label>
            <input id="mStageName" type="text" class="w-full p-4 rounded-2xl text-sm" placeholder="Ej. Sol Martínez" required>
          </div>
          <div class="space-y-3">
            <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Slug (URL) *</label>
            <input id="mSlug" type="text" class="w-full p-4 rounded-2xl text-sm" placeholder="ej. sol-martinez" required>
            <p class="text-[10px] text-white/35">Se usa para la URL: /modelo.php?slug=...</p>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div class="space-y-3">
            <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Categoría *</label>
            <input id="mCategory" type="text" class="w-full p-4 rounded-2xl text-sm" placeholder="Ej. Comercial / Pasarela / Inclusivo" required>
          </div>
          <div class="space-y-3">
            <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Disponibilidad</label>
            <select id="mAvailability" class="w-full p-4 rounded-2xl text-xs font-bold uppercase tracking-widest cursor-pointer">
              <option value="disponible">Disponible</option>
              <option value="en_campania">En campaña</option>
              <option value="no_disponible">No disponible</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div class="space-y-3">
            <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Altura (cm)</label>
            <input id="mHeight" type="number" class="w-full p-4 rounded-2xl text-sm" placeholder="170">
          </div>
          <div class="space-y-3">
            <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Ciudad</label>
            <input id="mCity" type="text" class="w-full p-4 rounded-2xl text-sm" placeholder="San Juan">
          </div>
        </div>

        <div class="space-y-3">
          <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Tags (separadas por coma)</label>
          <input id="mTags" type="text" class="w-full p-4 rounded-2xl text-sm" placeholder="Pasarela, Foto pose, Comercial">
        </div>

        <div class="space-y-3">
          <label class="text-[10px] uppercase tracking-widest text-gold font-bold ml-1">Bio *</label>
          <textarea id="mBio" class="w-full p-4 rounded-2xl text-sm leading-relaxed" rows="6" placeholder="Descripción del perfil..." required></textarea>
        </div>

        <div class="flex flex-wrap gap-4">
          <label class="flex items-center gap-3 text-white/70 text-sm cursor-pointer">
            <input id="mFeatured" type="checkbox" class="w-5 h-5 rounded-md">
            Destacado
          </label>
          <label class="flex items-center gap-3 text-white/70 text-sm cursor-pointer">
            <input id="mActive" type="checkbox" class="w-5 h-5 rounded-md" checked>
            Activo
          </label>
        </div>

        <div class="pt-8 flex gap-4">
          <button type="submit" class="btn-primary-gold flex-1 py-4 rounded-xl text-black font-bold uppercase text-[10px] tracking-widest">Guardar</button>
          <button type="button" onclick="document.getElementById('modelModal').classList.remove('active')" class="flex-1 bg-white/5 py-4 rounded-xl font-bold uppercase text-[10px] tracking-widest border border-white/10 hover:bg-white/10 transition">Cerrar</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Photos Modal -->
  <div id="photosModal" class="modal-overlay" onclick="closeModal(event, 'photosModal')">
    <div class="modal-content p-10" onclick="event.stopPropagation()">
      <div class="flex justify-between items-center mb-10">
        <div>
          <h3 class="text-3xl font-serif text-gold">Fotos del Modelo</h3>
          <p id="photosSub" class="text-[9px] uppercase tracking-widest text-white/30 mt-1 italic">Gestión de galería</p>
        </div>
        <button onclick="document.getElementById('photosModal').classList.remove('active')" class="w-12 h-12 rounded-full flex items-center justify-center bg-white/5 text-white/30 hover:text-white transition">
          <i data-lucide="x" class="w-6 h-6"></i>
        </button>
      </div>

      <input type="hidden" id="photosModelId">
      <div class="flex flex-col md:flex-row gap-4 md:items-center md:justify-between mb-8">
        <div class="flex gap-3 items-center">
          <input id="photosFile" type="file" accept="image/png,image/jpeg,image/webp" class="w-full md:w-[380px] p-4 rounded-2xl text-xs">
          <button onclick="uploadModelPhoto()" class="btn-primary-gold px-8 py-4 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] flex items-center gap-2 text-black">
            <i data-lucide="upload" class="w-4 h-4"></i> Subir Foto
          </button>
        </div>
        <p class="text-[10px] text-white/35">La foto marcada como primaria será la portada del catálogo.</p>
      </div>

      <div id="photosGrid" class="grid grid-cols-2 md:grid-cols-3 gap-4"></div>
      <div id="photosEmpty" class="hidden py-10 text-center text-white/30 uppercase tracking-widest text-[10px]">Aún no hay fotos</div>
    </div>
  </div>


  <!-- UI Components -->
  <div id="toastContainer" class="toast-container" aria-live="polite"></div>

  <div id="confirmOverlay" class="modal-overlay" style="z-index: 10051;">
    <div class="modal-content p-8 max-w-[400px] text-center">
      <div class="w-20 h-20 rounded-full bg-red-500/10 flex items-center justify-center text-red-500 mx-auto mb-6 border border-red-500/20">
        <i data-lucide="alert-triangle" class="w-10 h-10"></i>
      </div>
      <h3 id="confirmTitle" class="text-2xl font-serif mb-2">¿Estás seguro?</h3>
      <p id="confirmMsg" class="text-sm text-white/40 mb-10 leading-relaxed"></p>
      <div class="flex gap-4">
        <button id="confirmOk" class="flex-1 bg-red-500 hover:bg-red-600 py-4 rounded-2xl font-bold uppercase text-[10px] tracking-widest transition">Eliminar</button>
        <button id="confirmCancel" class="flex-1 bg-white/5 py-4 rounded-2xl font-bold uppercase text-[10px] tracking-widest border border-white/10 hover:bg-white/10 transition">Cancelar</button>
      </div>
    </div>
  </div>

  <script>
    // Sidebar Control Logic
    function toggleSidebar(show) {
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('sidebarOverlay');
      if (show) {
        sidebar.classList.add('open');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
      } else {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
      }
    }

    // API CONFIG & HELPERS
    const API_BASE = (location.hostname === 'localhost' || location.hostname === '127.0.0.1') ? '/NatashaModels/api' : '/api';
    const SITE_BASE = (location.hostname === 'localhost' || location.hostname === '127.0.0.1') ? '/NatashaModels' : '';
    const ADMIN_KEY = 'NatashaModels_2025_ADMIN_KEY_7F9a1cB3zX';

    // State
    let localStaff = [];
    let localCatalog = [];
    let localHomeCourses = [];
    let selectedStaffFile = null;
    let localModels = [];
    let localBookings = [];
    let featuredOnly = false;

    // Toast Function
    function toast(message, { type = 'info', duration = 3500 } = {}) {
      const container = document.getElementById('toastContainer');
      const el = document.createElement('div');
      el.className = `toast`;
      if(type === 'success') el.style.borderLeftColor = '#10b981';
      if(type === 'error') el.style.borderLeftColor = '#ef4444';
      if(type === 'warning') el.style.borderLeftColor = '#f59e0b';

      el.innerHTML = `
        <div class="flex items-start gap-4">
          <div class="text-gold"><i data-lucide="bell" class="w-5 h-5"></i></div>
          <div class="flex-1"><p class="text-[11px] font-medium leading-relaxed">${message}</p></div>
        </div>
      `;
      container.appendChild(el);
      lucide.createIcons();
      setTimeout(() => el.classList.add('show'), 100);
      setTimeout(() => {
        el.classList.remove('show');
        setTimeout(() => el.remove(), 400);
      }, duration);
    }

    // Confirm Dialog
    function confirmDialog(message) {
      return new Promise((resolve) => {
        const overlay = document.getElementById('confirmOverlay');
        const msgEl = document.getElementById('confirmMsg');
        const okBtn = document.getElementById('confirmOk');
        const cancelBtn = document.getElementById('confirmCancel');
        msgEl.textContent = message;
        overlay.classList.add('active');
        const cleanup = (res) => { overlay.classList.remove('active'); resolve(res); };
        okBtn.onclick = () => cleanup(true);
        cancelBtn.onclick = () => cleanup(false);
      });
    }

    // API Call Wrappers
    async function apiGet(endpoint){
      const r = await fetch(`${API_BASE}/${endpoint}`);
      const j = await r.json();
      if(!j.ok) throw new Error(j.error || 'API error');
      return j.data;
    }

    async function apiGetAdmin(endpoint){
      const r = await fetch(`${API_BASE}/${endpoint}`, { headers: { 'X-Admin-Key': ADMIN_KEY } });
      const j = await r.json();
      if(!j.ok) throw new Error(j.error || "API error");
      return j.data;
    }

    async function apiJson(method, endpoint, body){
      const r = await fetch(`${API_BASE}/${endpoint}`, {
        method,
        headers: { 'Content-Type': 'application/json', 'X-Admin-Key': ADMIN_KEY },
        body: JSON.stringify(body || {})
      });
      const j = await r.json();
      if(!j.ok) throw new Error(j.error || 'API error');
      return j;
    }

    async function apiUpload(file){
      const fd = new FormData();
      fd.append('file', file);
      const r = await fetch(`${API_BASE}/upload.php`, {
        method: 'POST',
        headers: { 'X-Admin-Key': ADMIN_KEY },
        body: fd
      });
      const j = await r.json();
      if(!j.ok) throw new Error(j.error || 'Upload error');
      return j.path;
    }

    async function apiUploadModel(file){
      const fd = new FormData();
      fd.append('file', file);
      const r = await fetch(`${API_BASE}/upload_model.php`, {
        method: 'POST',
        headers: { 'X-Admin-Key': ADMIN_KEY },
        body: fd
      });
      const j = await r.json();
      if(!j.ok) throw new Error(j.error || 'Upload error');
      return j.path;
    }

    // Resolve Image Path Logic
    function resolveImgPath(p){
      if(!p) return `${SITE_BASE}/icon2.png`;
      if(/^https?:\/\//i.test(p) || /^data:/i.test(p)) return p;
      
      // Limpieza básica
      let cleanP = p.startsWith('/') ? p.substring(1) : p;
      if(cleanP.startsWith('NatashaModels/')) cleanP = cleanP.replace('NatashaModels/', '');
      
      return `${SITE_BASE}/${cleanP}`;
    }

    // Render Logic
    function renderStaff() {
      const container = document.getElementById('staffList');
      document.getElementById('stat-staff').textContent = localStaff.length;
      if (!localStaff.length) {
        container.innerHTML = `<div class="col-span-full glass-panel p-12 text-center rounded-3xl"><p class="text-white/20 italic uppercase tracking-widest text-[10px]">No hay profesores registrados</p></div>`;
      } else {
        container.innerHTML = localStaff.map(t => `
          <div class="admin-card p-6 flex items-center gap-6" data-aos="fade-up">
            <div class="w-24 h-24 rounded-2xl overflow-hidden bg-white/5 shrink-0 border border-white/5 shadow-2xl">
              <img src="${resolveImgPath(t.img)}" class="w-full h-full object-cover" onerror="this.src='../icon2.png'">
            </div>
            <div class="flex-1 overflow-hidden">
              <span class="text-[8px] uppercase font-black text-gold tracking-[0.2em] block mb-1">${escapeHtml(t.category)}</span>
              <h4 class="text-xl font-serif text-white truncate mb-4">${escapeHtml(t.name)}</h4>
              <div class="flex gap-3">
                <button onclick="openStaffModal('${t.id}')" class="p-2.5 rounded-xl bg-white/5 hover:bg-gold hover:text-black transition-all border border-white/5"><i data-lucide="edit-3" class="w-4 h-4"></i></button>
                <button onclick="handleDelete('staff', '${t.id}')" class="p-2.5 rounded-xl bg-white/5 hover:bg-red-500 hover:text-white transition-all border border-white/5"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </div>
          </div>
        `).join('');
      }
      lucide.createIcons();
      setTimeout(() => AOS.refresh(), 100); 
    }

    function renderCatalog() {
      const container = document.getElementById('catalogList');
      document.getElementById('stat-catalog').textContent = localCatalog.length;
      if (!localCatalog.length) {
        container.innerHTML = `<div class="col-span-full glass-panel p-12 text-center rounded-3xl"><p class="text-white/20 italic uppercase tracking-widest text-[10px]">Catálogo vacío</p></div>`;
      } else {
        container.innerHTML = localCatalog.map(item => {
          const ytId = getYoutubeId(item.videoUrl);
          const thumb = ytId ? `https://img.youtube.com/vi/${ytId}/mqdefault.jpg` : '../icon2.png';
          return `
            <div class="admin-card p-5 flex gap-6 items-center" data-aos="fade-up">
              <div class="w-40 aspect-video bg-black rounded-2xl overflow-hidden shrink-0 border border-white/5 relative group">
                <img src="${thumb}" class="w-full h-full object-cover opacity-60 transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 flex items-center justify-center">
                  <div class="w-10 h-10 rounded-full bg-gold/20 backdrop-blur flex items-center justify-center border border-gold/30"><i data-lucide="play" class="w-4 h-4 text-gold fill-gold"></i></div>
                </div>
              </div>
              <div class="flex-1 overflow-hidden">
                <span class="text-[8px] uppercase font-bold text-gold/60 tracking-widest block mb-1">${escapeHtml(item.category)}</span>
                <h4 class="text-lg font-serif text-white truncate mb-4">${escapeHtml(item.title)}</h4>
                <div class="flex gap-2">
                  <button onclick="openCatalogModal('${item.id}')" class="text-[9px] uppercase font-bold tracking-widest bg-white/5 hover:bg-white/10 px-4 py-2 rounded-lg border border-white/5 transition"><i data-lucide="edit-3" class="w-4 h-4"></i></button>
                  <button onclick="handleDelete('catalog', '${item.id}')" class="text-[9px] uppercase font-bold tracking-widest text-red-400 hover:text-red-300 px-4 py-2 transition"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                </div>
              </div>
            </div>
          `;
        }).join('');
      }
      lucide.createIcons();
      setTimeout(() => AOS.refresh(), 100);
    }

    function renderHomeCourses() {
      const c = document.getElementById('homeCoursesList');
      c.innerHTML = localHomeCourses.map(x => `
        <div class="admin-card p-8 group">
          <div class="flex justify-between items-start mb-6">
            <span class="w-12 h-12 rounded-2xl bg-gold/10 flex items-center justify-center text-gold border border-gold/20"><i data-lucide="layout-template" class="w-5 h-5"></i></span>
            <span class="text-[8px] uppercase font-black text-white/20 tracking-[0.3em]">${x.courseKey}</span>
          </div>
          <h4 class="text-2xl font-serif text-white mb-3 group-hover:text-gold transition-colors">${escapeHtml(x.cardTitle)}</h4>
          <p class="text-white/40 text-xs leading-relaxed line-clamp-2 mb-8">${escapeHtml(x.cardDesc)}</p>
          <button onclick="openHomeCourseModal('${x.id}')" class="w-full py-4 rounded-xl bg-white/5 border border-white/10 text-[10px] font-bold uppercase tracking-widest hover:bg-gold hover:text-black transition-all">Configurar Programa</button>
        </div>
      `).join('');
      lucide.createIcons();
      setTimeout(() => AOS.refresh(), 100);
    }

    // Modal & Action Handlers
    window.handleFileSelect = (e) => {
      const file = e.target.files[0];
      if (!file) return;
      selectedStaffFile = file;
      document.getElementById('fileName').innerText = `LISTO: ${file.name}`;
      const reader = new FileReader();
      reader.onload = (ev) => document.getElementById('staffPreview').src = ev.target.result;
      reader.readAsDataURL(file);
    };

    window.openStaffModal = (id = null) => {
      selectedStaffFile = null;
      document.getElementById('staffForm').reset();
      document.getElementById('staffPreview').src = '../icon2.png';
      document.getElementById('fileName').innerText = '';
      if (id) {
        const item = localStaff.find(s => String(s.id) === String(id));
        if (item) {
          document.getElementById('staffId').value = id;
          document.getElementById('staffName').value = item.name;
          document.getElementById('staffRole').value = item.role;
          document.getElementById('staffCategory').value = item.category;
          document.getElementById('staffPreview').src = resolveImgPath(item.img);
          document.getElementById('staffModalTitle').innerText = 'Editar Perfil';
        }
      } else {
        document.getElementById('staffId').value = '';
        document.getElementById('staffModalTitle').innerText = 'Nuevo Instructor';
      }
      document.getElementById('staffModal').classList.add('active');
      lucide.createIcons();
    };

    window.saveStaff = async () => {
      try {
        const id = document.getElementById('staffId').value;
        const name = document.getElementById('staffName').value.trim();
        const role = document.getElementById('staffRole').value.trim();
        const category = document.getElementById('staffCategory').value;
        if (!name || !role) return toast('Nombre y especialidad requeridos.', { type: 'warning' });
        let imgPath = id ? localStaff.find(s => String(s.id) === String(id))?.img : '';
        if (selectedStaffFile) imgPath = await apiUpload(selectedStaffFile);
        if (id) await apiJson('PUT', `staff.php?id=${id}`, { name, role, category, img: imgPath });
        else await apiJson('POST', 'staff.php', { name, role, category, img: imgPath });
        localStaff = await apiGet('staff.php');
        renderStaff();
        document.getElementById('staffModal').classList.remove('active');
        toast('Personal actualizado correctamente.', { type: 'success' });
      } catch (e) { toast('Error al guardar: ' + e.message, { type: 'error' }); }
    };

    window.openCatalogModal = (id = null) => {
      const modal = document.getElementById('catalogModal');
      const form = document.getElementById('catalogForm');
      form.reset();
      document.getElementById('catVideoPreview').src = '';
      if (id) {
        const item = localCatalog.find(c => String(c.id) === String(id));
        if (item) {
          document.getElementById('catalogId').value = id;
          document.getElementById('catTitle').value = item.title;
          document.getElementById('catSubtitle').value = item.subtitle;
          document.getElementById('catCategory').value = item.category;
          document.getElementById('catVideo').value = item.videoUrl;
          updateVideoPreview(item.videoUrl);
          document.getElementById('catalogModalTitle').innerText = 'Editar Video';
        }
      } else {
        document.getElementById('catalogId').value = '';
        document.getElementById('catalogModalTitle').innerText = 'Añadir Video';
      }
      modal.classList.add('active');
      lucide.createIcons();
    };

    window.saveCatalog = async () => {
      try {
        const id = document.getElementById('catalogId').value;
        const title = document.getElementById('catTitle').value.trim();
        const subtitle = (document.getElementById('catSubtitle').value || 'Cátedra Natasha Models').trim();
        const category = document.getElementById('catCategory').value;
        const videoUrl = document.getElementById('catVideo').value.trim();
        if (!title || !videoUrl) return toast('Título y URL son obligatorios.', { type: 'warning' });
        if (id) await apiJson('PUT', `catalog.php?id=${id}`, { title, subtitle, category, videoUrl });
        else await apiJson('POST', 'catalog.php', { title, subtitle, category, videoUrl });
        localCatalog = await apiGet('catalog.php');
        renderCatalog();
        document.getElementById('catalogModal').classList.remove('active');
        toast(id ? 'Video actualizado.' : 'Video agregado.', { type: 'success' });
      } catch (e) { toast('Error guardando catálogo: ' + e.message, { type: 'error' }); }
    };

    window.openHomeCourseModal = (id) => {
      const item = localHomeCourses.find(s => String(s.id) === String(id));
      if(!item) return;
      document.getElementById('hcId').value = item.id;
      document.getElementById('hcKey').value = item.courseKey;
      document.getElementById('hcCardTitle').value = item.cardTitle;
      document.getElementById('hcCardDesc').value = item.cardDesc;
      document.getElementById('hcSubtitle').value = item.subtitle;
      document.getElementById('hcModalTitle').value = item.modalTitle;
      document.getElementById('hcDuration').value = item.duration;
      document.getElementById('hcModality').value = item.modality;
      document.getElementById('hcVideo').value = item.videoUrl;
      document.getElementById('hcModules').value = (item.modules || []).join('\n');
      document.getElementById('hcBenefits').value = (item.benefits || []).join('\n');
      document.getElementById('homeCoursesModal').classList.add('active');
      lucide.createIcons();
    };

    window.saveHomeCourse = async () => {
      try {
        const id = document.getElementById('hcId').value;
        const payload = {
          courseKey: document.getElementById('hcKey').value.trim(),
          cardTitle: document.getElementById('hcCardTitle').value.trim(),
          cardDesc: document.getElementById('hcCardDesc').value.trim(),
          subtitle: document.getElementById('hcSubtitle').value.trim(),
          modalTitle: document.getElementById('hcModalTitle').value.trim(),
          duration: document.getElementById('hcDuration').value.trim() || '3 Meses',
          modality: document.getElementById('hcModality').value.trim() || 'Presencial',
          videoUrl: document.getElementById('hcVideo').value.trim(),
          modules: document.getElementById('hcModules').value.split('\n').map(s=>s.trim()).filter(Boolean),
          benefits: document.getElementById('hcBenefits').value.split('\n').map(s=>s.trim()).filter(Boolean),
        };
        if(!payload.cardTitle || !payload.videoUrl) return toast('Completa los campos obligatorios.', { type: 'warning' });
        await apiJson('PUT', `home_courses.php?id=${id}`, payload);
        localHomeCourses = await apiGet('home_courses.php');
        renderHomeCourses();
        document.getElementById('homeCoursesModal').classList.remove('active');
        toast('Programa actualizado.', { type: 'success' });
      } catch(e){ toast('Error guardando programa: ' + e.message, { type: 'error' }); }
    };


    // ===== MODELS (Talent) =====
    function availabilityText(v){
      return ({disponible:'Disponible', en_campania:'En campaña', no_disponible:'No disponible'})[v] || 'Disponible';
    }

    function parseTags(str){
      const s = String(str||'').trim();
      if(!s) return [];
      return s.split(',').map(x=>x.trim()).filter(Boolean);
    }

    function modelMatchesFilters(m){
      const s = (document.getElementById('modelSearch')?.value || '').toLowerCase().trim();
      const av = (document.getElementById('modelAvailFilter')?.value || '').trim();
      const actElement = document.getElementById('modelActiveFilter');
      const act = actElement ? actElement.value : ''; // Si value es "" muestra todos
      const featured = featuredOnly;

      if (s){
        const hay = `${m.stage_name||''} ${m.category||''} ${m.city||''} ${m.slug||''}`.toLowerCase();
        if(!hay.includes(s)) return false;
      }
      if (av && String(m.availability||'') !== av) return false;
      
      // FIX CRITICO: Normalización de is_active a string "0" o "1" para comparación segura
      // Se asume que en DB 1 es activo, 0 es inactivo.
      const modelActive = (m.is_active == 1 || m.is_active == '1' || m.is_active === true) ? '1' : '0';

      if (act !== '' && modelActive !== act) return false;
      
      // Filtro destacados
      if (featured && (m.is_featured != 1 && m.is_featured != '1' && m.is_featured !== true)) return false;

      return true;
    }

    function renderModels(){
      const container = document.getElementById('modelsList');
      const list = (localModels || []).filter(modelMatchesFilters);
      document.getElementById('stat-models').textContent = (localModels || []).filter(x => (x.is_active == 1 || x.is_active == '1')).length;

      if(!list.length){
        container.innerHTML = `<div class="col-span-full glass-panel p-12 text-center rounded-3xl"><p class="text-white/20 italic uppercase tracking-widest text-[10px]">No hay modelos para mostrar</p></div>`;
        lucide.createIcons();
        return;
      }

      container.innerHTML = list.map(m => {
        const cover = resolveImgPath(m.cover_img || '/img/placeholder-model.jpg');
        // Normalización para visualización
        const isFeatured = (m.is_featured == 1 || m.is_featured == '1');
        const isActive = (m.is_active == 1 || m.is_active == '1');

        const badge = isFeatured ? `<span class="text-[9px] uppercase tracking-widest px-3 py-1 rounded-full bg-gold/10 text-gold border border-gold/20">Destacado</span>` : '';
        
        return `
          <div class="admin-card p-6 flex gap-6 items-center" data-aos="fade-up">
            <div class="w-24 h-24 rounded-2xl overflow-hidden bg-white/5 shrink-0 border border-white/5 shadow-2xl">
              <img src="${cover}" class="w-full h-full object-cover" onerror="this.src='../icon2.png'">
            </div>
            <div class="flex-1 overflow-hidden">
              <div class="flex items-center gap-2 mb-2">
                <span class="text-[8px] uppercase font-black text-gold tracking-[0.2em]">${escapeHtml(m.category||'')}</span>
                <span class="text-[9px] text-white/40">· ${availabilityText(m.availability)}</span>
                ${badge}
              </div>
              <h4 class="text-xl font-serif text-white truncate">${escapeHtml(m.stage_name||'')}</h4>
              <p class="text-[11px] text-white/35 mt-1 truncate">/${escapeHtml(m.slug||'')}</p>

              <div class="mt-4 flex flex-wrap gap-2 items-center">
                <button onclick="openModelModal('${m.id}')" class="p-2.5 rounded-xl bg-white/5 hover:bg-gold hover:text-black transition-all border border-white/5" title="Editar"><i data-lucide="edit-3" class="w-4 h-4"></i></button>
                <button onclick="openPhotosModal('${m.id}', '${escapeHtml(m.stage_name||'')}')" class="p-2.5 rounded-xl bg-white/5 hover:bg-white/10 transition-all border border-white/5" title="Fotos"><i data-lucide="image" class="w-4 h-4"></i></button>
                <a href="${SITE_BASE}/modelo.php?slug=${encodeURIComponent(m.slug)}" target="_blank" class="p-2.5 rounded-xl bg-white/5 hover:bg-white/10 transition-all border border-white/5" title="Ver público"><i data-lucide="external-link" class="w-4 h-4"></i></a>
                <button onclick="deleteModel('${m.id}')" class="p-2.5 rounded-xl bg-white/5 hover:bg-red-500 hover:text-white transition-all border border-white/5" title="Eliminar"><i data-lucide="trash-2" class="w-4 h-4"></i></button>

                <span class="ml-auto text-[10px] uppercase tracking-widest ${isActive?'text-emerald-400/80':'text-red-400/60'}">
                  ${isActive?'Activo':'Inactivo'}
                </span>
              </div>
            </div>
          </div>
        `;
      }).join('');

      lucide.createIcons();
      setTimeout(() => AOS.refresh(), 100);
    }

    window.toggleFeaturedFilter = () => {
      featuredOnly = !featuredOnly;
      const btn = document.getElementById('btnFeaturedFilter');
      if(btn) btn.classList.toggle('bg-white/5', featuredOnly);
      renderModels();
    };

    window.refreshModels = async () => {
      try {
        localModels = await apiGetAdmin('models.php?all=1');
        renderModels();
        toast('Modelos actualizados.', { type: 'success' });
      } catch(e){
        toast('Error cargando modelos: ' + e.message, { type: 'error' });
      }
    };

    window.openModelModal = (id = '') => {
      document.getElementById('modelForm').reset();
      document.getElementById('mActive').checked = true;
      document.getElementById('mFeatured').checked = false;

      const title = document.getElementById('modelModalTitle');

      if(id){
        const m = (localModels||[]).find(x => String(x.id) === String(id));
        if(!m) return toast('Modelo no encontrado.', { type:'warning' });
        title.textContent = 'Editar Modelo';
        document.getElementById('modelId').value = m.id;
        document.getElementById('mStageName').value = m.stage_name || '';
        document.getElementById('mSlug').value = m.slug || '';
        document.getElementById('mCategory').value = m.category || '';
        document.getElementById('mAvailability').value = m.availability || 'disponible';
        document.getElementById('mHeight').value = m.height_cm || '';
        document.getElementById('mCity').value = m.city || '';
        try{
          const tags = JSON.parse(m.tags_json || '[]');
          document.getElementById('mTags').value = Array.isArray(tags) ? tags.join(', ') : '';
        }catch(e){ document.getElementById('mTags').value = ''; }
        document.getElementById('mBio').value = m.bio || '';
        // Normalización para los checkbox
        document.getElementById('mFeatured').checked = (m.is_featured == 1 || m.is_featured == '1');
        document.getElementById('mActive').checked = (m.is_active == 1 || m.is_active == '1');
      } else {
        title.textContent = 'Nuevo Modelo';
        document.getElementById('modelId').value = '';
      }

      document.getElementById('modelModal').classList.add('active');
      lucide.createIcons();
    };

    // Auto-slug: cuando escribís el nombre artístico
    document.getElementById('mStageName')?.addEventListener('input', (e)=>{
      const slugEl = document.getElementById('mSlug');
      if(!slugEl || slugEl.value.trim()) return;
      const v = String(e.target.value||'').trim().toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g,'')
        .replace(/[^a-z0-9\s-]/g,'')
        .replace(/\s+/g,'-').replace(/-+/g,'-');
      slugEl.value = v;
    });

    document.getElementById('modelForm')?.addEventListener('submit', async (e)=>{
      e.preventDefault();
      try{
        const id = document.getElementById('modelId').value;
        const payload = {
          slug: document.getElementById('mSlug').value.trim(),
          stage_name: document.getElementById('mStageName').value.trim(),
          category: document.getElementById('mCategory').value.trim(),
          availability: document.getElementById('mAvailability').value,
          height_cm: document.getElementById('mHeight').value ? Number(document.getElementById('mHeight').value) : null,
          city: document.getElementById('mCity').value.trim(),
          tags: parseTags(document.getElementById('mTags').value),
          bio: document.getElementById('mBio').value.trim(),
          is_featured: document.getElementById('mFeatured').checked ? 1 : 0,
          is_active: document.getElementById('mActive').checked ? 1 : 0,
        };

        if(!payload.slug || !payload.stage_name || !payload.category || !payload.bio){
          return toast('Completa los campos obligatorios.', { type:'warning' });
        }

        if(id){
          await apiJson('PUT', `models.php?id=${id}`, payload);
          toast('Modelo actualizado.', { type:'success' });
        } else {
          await apiJson('POST', 'models.php', payload);
          toast('Modelo creado.', { type:'success' });
        }

        localModels = await apiGetAdmin('models.php?all=1');
        renderModels();
        document.getElementById('modelModal').classList.remove('active');
      }catch(err){
        toast('Error guardando modelo: ' + err.message, { type:'error' });
      }
    });

    window.deleteModel = async (id) => {
      const ok = await confirmDialog('¿Eliminar este modelo? También se eliminarán sus fotos asociadas.');
      if(!ok) return;
      try{
        await apiJson('DELETE', `models.php?id=${id}`);
        localModels = await apiGetAdmin('models.php?all=1');
        renderModels();
        toast('Modelo eliminado.', { type:'success' });
      }catch(e){
        toast('Error al eliminar modelo: ' + e.message, { type:'error' });
      }
    };

    // Photos
    window.openPhotosModal = async (modelId, modelName='') => {
      document.getElementById('photosModelId').value = modelId;
      document.getElementById('photosSub').textContent = `Modelo: ${modelName}`;
      document.getElementById('photosFile').value = '';
      document.getElementById('photosModal').classList.add('active');
      await refreshPhotos();
    };

    async function refreshPhotos(){
      const modelId = document.getElementById('photosModelId').value;
      try{
        const photos = await apiGet(`model_photos.php?model_id=${modelId}`);
        renderPhotos(photos);
      }catch(e){
        toast('Error cargando fotos: ' + e.message, { type:'error' });
      }
    }

    function renderPhotos(photos){
      const grid = document.getElementById('photosGrid');
      const empty = document.getElementById('photosEmpty');
      grid.innerHTML = '';
      const list = Array.isArray(photos) ? photos : [];

      if(!list.length){
        empty.classList.remove('hidden');
        return;
      }
      empty.classList.add('hidden');

      list.forEach(p=>{
        const src = resolveImgPath(p.img_path);
        const primary = Number(p.is_primary)===1;
        grid.insertAdjacentHTML('beforeend', `
          <div class="relative rounded-2xl overflow-hidden border ${primary?'border-gold/50':'border-white/10'} bg-white/5">
            <div class="aspect-[4/5]">
              <img src="${src}" class="w-full h-full object-cover" onerror="this.src='../icon2.png'">
            </div>
            <div class="absolute inset-x-0 bottom-0 p-3 bg-black/70 backdrop-blur flex gap-2 justify-between items-center">
              <button onclick="setPrimaryPhoto('${p.id}')" class="text-[9px] uppercase font-bold tracking-widest px-3 py-2 rounded-xl ${primary?'bg-gold text-black':'bg-white/5 text-white/70 hover:bg-white/10'} border border-white/10">
                ${primary?'Portada':'Hacer portada'}
              </button>
              <button onclick="deletePhoto('${p.id}')" class="p-2 rounded-xl bg-white/5 hover:bg-red-500 hover:text-white transition border border-white/10">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
              </button>
            </div>
          </div>
        `);
      });

      lucide.createIcons();
    }

    window.uploadModelPhoto = async () => {
      const modelId = document.getElementById('photosModelId').value;
      const fileEl = document.getElementById('photosFile');
      const file = fileEl?.files?.[0];
      if(!file) return toast('Selecciona una imagen.', { type:'warning' });

      try{
        const img_path = await apiUploadModel(file);
        await apiJson('POST', 'model_photos.php', { model_id: Number(modelId), img_path, is_primary: 0, sort_order: 0 });
        toast('Foto subida.', { type:'success' });
        fileEl.value = '';
        await refreshPhotos();
        // refrescar modelos para actualizar cover
        localModels = await apiGetAdmin('models.php?all=1');
        renderModels();
      }catch(e){
        toast('Error subiendo foto: ' + e.message, { type:'error' });
      }
    };

    window.setPrimaryPhoto = async (photoId) => {
      try{
        await apiJson('POST', 'model_photos.php', { action:'set_primary', photo_id: Number(photoId) });
        toast('Portada actualizada.', { type:'success' });
        await refreshPhotos();
        localModels = await apiGetAdmin('models.php?all=1');
        renderModels();
      }catch(e){
        toast('Error cambiando portada: ' + e.message, { type:'error' });
      }
    };

    window.deletePhoto = async (photoId) => {
      const ok = await confirmDialog('¿Eliminar esta foto?');
      if(!ok) return;
      try{
        await apiJson('DELETE', `model_photos.php?id=${photoId}`);
        toast('Foto eliminada.', { type:'success' });
        await refreshPhotos();
        localModels = await apiGetAdmin('models.php?all=1');
        renderModels();
      }catch(e){
        toast('Error eliminando foto: ' + e.message, { type:'error' });
      }
    };

    // Filters events
    document.getElementById('modelSearch')?.addEventListener('input', ()=>renderModels());
    document.getElementById('modelAvailFilter')?.addEventListener('change', ()=>renderModels());
    document.getElementById('modelActiveFilter')?.addEventListener('change', ()=>renderModels());

    // ===== BOOKINGS =====
    function bookingMatchesFilters(b){
      const s = (document.getElementById('bookingSearch')?.value || '').toLowerCase().trim();
      const jt = (document.getElementById('bookingJobFilter')?.value || '').trim();
      if(jt && String(b.job_type||'') !== jt) return false;
      if(s){
        const hay = `${b.name||''} ${b.email||''} ${b.phone||''} ${b.stage_name||''} ${b.job_type||''}`.toLowerCase();
        if(!hay.includes(s)) return false;
      }
      return true;
    }

    function renderBookings(){
      const tbody = document.getElementById('bookingsTbody');
      const empty = document.getElementById('bookingsEmpty');
      tbody.innerHTML = '';

      const list = (localBookings||[]).filter(bookingMatchesFilters);
      if(!list.length){
        empty.classList.remove('hidden');
        return;
      }
      empty.classList.add('hidden');

      list.forEach(r=>{
        const dt = r.created_at ? new Date(r.created_at.replace(' ', 'T')) : null;
        const when = dt && !isNaN(dt) ? dt.toLocaleString() : (r.created_at || '');
        const model = r.stage_name ? r.stage_name : (r.model_id ? `ID ${r.model_id}` : '—');
        const contact = `${escapeHtml(r.email||'')}${r.phone?`<div class="text-[11px] text-white/35">${escapeHtml(r.phone)}</div>`:''}`;
        const msg = escapeHtml(String(r.message||'')).slice(0,160) + (String(r.message||'').length>160?'…':'');
        tbody.insertAdjacentHTML('beforeend', `
          <tr class="border-t border-white/5 align-top">
            <td class="py-4 pr-4 text-white/40 text-[11px] whitespace-nowrap">${when}</td>
            <td class="py-4 pr-4"><span class="text-white/80 font-medium">${escapeHtml(model)}</span></td>
            <td class="py-4 pr-4">${escapeHtml(r.name||'')}</td>
            <td class="py-4 pr-4">${contact}</td>
            <td class="py-4 pr-4">${escapeHtml(r.job_type||'')}</td>
            <td class="py-4 pr-4 text-white/60">${msg}</td>
          </tr>
        `);
      });
    }

    window.refreshBookings = async () => {
      try{
        localBookings = await apiGetAdmin('booking_requests.php');
        renderBookings();
        toast('Solicitudes actualizadas.', { type:'success' });
      }catch(e){
        toast('Error cargando solicitudes: ' + e.message, { type:'error' });
      }
    };

    document.getElementById('bookingSearch')?.addEventListener('input', ()=>renderBookings());
    document.getElementById('bookingJobFilter')?.addEventListener('change', ()=>renderBookings());
    window.handleDelete = async (type, id) => {
      const ok = await confirmDialog('¿Estás seguro de que deseas eliminar este registro?');
      if (!ok) return;
      try {
        await apiJson('DELETE', `${type}.php?id=${id}`);
        if (type === 'staff') localStaff = await apiGet('staff.php');
        else localCatalog = await apiGet('catalog.php');
        type === 'staff' ? renderStaff() : renderCatalog();
        toast('Registro eliminado.', { type: 'success' });
      } catch (e) { toast('Error al eliminar: ' + e.message, { type: 'error' }); }
    };

    // Logout
    document.getElementById('btnLogoutSidebar')?.addEventListener('click', async () => {
      await fetch(`${SITE_BASE}/api/auth/logout.php`, { method: "POST" }).catch(() => {});
      window.location.href = "index.html";
    });

    // Helpers
    function getYoutubeId(url) {
      const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
      const match = String(url || '').match(regExp);
      return (match && match[2] && match[2].length === 11) ? match[2] : null;
    }
    function updateVideoPreview(val) {
      const id = getYoutubeId(val);
      document.getElementById('catVideoPreview').src = id ? `https://www.youtube.com/embed/${id}` : '';
    }
    function escapeHtml(str) { return String(str ?? '').replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;','\'':'&#039;'}[s])); }
    function closeModal(e, id) { if (e.target.id === id) document.getElementById(id).classList.remove('active'); }

    // Init
    window.addEventListener('load', async () => {
      // Intentar inicializar AOS
      try {
        if (window.AOS) {
          AOS.init({ duration: 800, once: true, easing: 'ease-out-quad', offset: 50 });
          document.body.classList.remove('aos-disabled');
        }
      } catch(e) { /* fallback */ }

      // Cargar datos (tolerante a fallos)
      try {
        try { localStaff = await apiGet('staff.php'); } catch(e) { localStaff = []; }
        try { localCatalog = await apiGet('catalog.php'); } catch(e) { localCatalog = []; }
        try { localHomeCourses = await apiGet('home_courses.php'); } catch(e) { localHomeCourses = []; }
        try { localModels = await apiGetAdmin('models.php?all=1'); } catch(e) { localModels = []; }
        renderStaff();
        renderCatalog();
        renderHomeCourses();
        renderModels();

        // Solicitudes
        try { localBookings = await apiGetAdmin('booking_requests.php'); } catch(e) { localBookings = []; }
        renderBookings();

        // Refresh AOS
        try { if (window.AOS) AOS.refresh(); } catch(e) {}

        lucide.createIcons();
        toast('Elite Admin Conectado', { type: 'success' });
      } catch (e) {
        try { lucide.createIcons(); } catch(_) {}
        toast('Error de conexión con el servidor', { type: 'error' });
      }
    });

    // Sidebar highlight
    window.addEventListener('scroll', () => {
      const sections = ['staff-section', 'catalog-section', 'home-section', 'models-section', 'bookings-section'];
      let current = '';

      if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 50) {
        current = sections[sections.length - 1];
      } else {
        sections.forEach(s => {
          const el = document.getElementById(s);
          if (el && window.scrollY >= (el.offsetTop - 300)) { 
            current = s;
          }
        });
      }

      document.querySelectorAll('.nav-link').forEach(l => {
        l.classList.remove('active');
        if (l.getAttribute('href') === `#${current}`) {
          l.classList.add('active');
        }
      });
    });
  </script>
</body>
</html>