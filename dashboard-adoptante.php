<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Adoptante - PetConnect</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    :root {
      --primary: #3B82F6;
      --secondary: #10B981;
      --accent: #8B5CF6;
      --light: #F8FAFC;
      --dark: #1E293B;
    }
    
    body {
      font-family: 'Inter', sans-serif;
      color: #334155;
      background-color: #ffffff;
    }
    
    .gradient-bg {
      background: linear-gradient(135deg, #3B82F6 0%, #8B5CF6 50%, #10B981 100%);
    }
    
    .card {
      transition: all 0.3s ease;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
      border: 1px solid #E2E8F0;
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .pet-image {
      height: 200px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    
    .card:hover .pet-image {
      transform: scale(1.05);
    }
    
    .btn-primary {
      background: var(--primary);
      color: white;
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      background: #2563EB;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
    }
    
    .tag {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 600;
      margin-right: 8px;
      margin-bottom: 8px;
    }
    
    .tag-dog {
      background-color: rgba(59, 130, 246, 0.1);
      color: var(--primary);
    }
    
    .tag-cat {
      background-color: rgba(139, 92, 246, 0.1);
      color: var(--accent);
    }
    
    .tag-other {
      background-color: rgba(16, 185, 129, 0.1);
      color: var(--secondary);
    }
    
    .nav-link {
      position: relative;
      transition: color 0.3s ease;
    }
    
    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--primary);
      transition: width 0.3s ease;
    }
    
    .nav-link:hover::after {
      width: 100%;
    }
    
    .filter-btn.active {
      background: var(--primary);
      color: white;
    }
    
    .loader {
      border: 5px solid #f3f4f6;
      border-top: 5px solid #3B82F6;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      animation: spin 1s linear infinite;
      margin: 0 auto;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    /* Estilos para el modal */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 1000;
      overflow-y: auto;
    }
    
    .modal-content {
      background-color: white;
      margin: 2% auto;
      border-radius: 12px;
      width: 90%;
      max-width: 800px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      animation: modalFadeIn 0.3s;
    }
    
    @keyframes modalFadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .modal-header {
      padding: 20px;
      border-bottom: 1px solid #E2E8F0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .modal-body {
      padding: 20px;
    }
    
    .close-modal {
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: #64748B;
    }
    
    .close-modal:hover {
      color: #334155;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: #374151;
    }
    
    .form-input {
      width: 100%;
      padding: 12px;
      border: 1px solid #D1D5DB;
      border-radius: 8px;
      font-size: 16px;
    }
    
    .form-input:focus {
      outline: none;
      border-color: #3B82F6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-textarea {
      min-height: 100px;
      resize: vertical;
    }
    
    .pet-details-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-bottom: 20px;
    }
    
    @media (max-width: 768px) {
      .pet-details-grid {
        grid-template-columns: 1fr;
      }
    }
    
    .pet-image-large {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 12px;
    }
    
    .pet-info {
      padding: 20px;
      background-color: #F8FAFC;
      border-radius: 12px;
    }
    
    .info-item {
      display: flex;
      justify-content: space-between;
      padding: 8px 0;
      border-bottom: 1px solid #E2E8F0;
    }
    
    .info-item:last-child {
      border-bottom: none;
    }
    
    .info-label {
      font-weight: 500;
      color: #64748B;
    }
    
    .info-value {
      color: #334155;
    }
    
    .adoption-steps {
      background-color: #F0F9FF;
      border-radius: 12px;
      padding: 20px;
      margin-top: 20px;
    }
    
    .step {
      display: flex;
      align-items: flex-start;
      margin-bottom: 15px;
    }
    
    .step-number {
      background-color: #3B82F6;
      color: white;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      margin-right: 10px;
      flex-shrink: 0;
    }
    
    .step-content {
      flex: 1;
    }
    
    /* Estilos para notificaciones */
    .notification {
      position: fixed;
      top: 100px;
      right: 20px;
      padding: 15px 20px;
      border-radius: 8px;
      color: white;
      font-weight: 500;
      z-index: 1001;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
      transform: translateX(120%);
      transition: transform 0.3s ease;
    }
    
    .notification.show {
      transform: translateX(0);
    }
    
    .notification.success {
      background-color: #10B981;
    }
    
    .notification.error {
      background-color: #EF4444;
    }
    
    .notification.info {
      background-color: #3B82F6;
    }
    
    /* Estilos para favoritos */
    .favorite-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      background: rgba(255, 255, 255, 0.8);
      border: none;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .favorite-btn:hover {
      background: white;
      transform: scale(1.1);
    }
    
    .favorite-btn.active {
      color: #EF4444;
    }
    
    /* Estilos para paginación */
    .pagination {
      display: flex;
      justify-content: center;
      margin-top: 30px;
      gap: 10px;
    }
    
    .page-btn {
      padding: 8px 16px;
      border: 1px solid #E2E8F0;
      border-radius: 6px;
      background: white;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    
    .page-btn:hover {
      background: #F1F5F9;
    }
    
    .page-btn.active {
      background: #3B82F6;
      color: white;
      border-color: #3B82F6;
    }
    
    .page-btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }
    
    /* Estilos para estadísticas */
    .stats-card {
      background: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
      text-align: center;
    }
    
    .stats-number {
      font-size: 2rem;
      font-weight: bold;
      margin-bottom: 5px;
    }
    
    .stats-label {
      font-size: 0.875rem;
      color: #64748B;
    }
    
    /* Estilos para logros */
    .achievement {
      display: flex;
      align-items: center;
      padding: 15px;
      background: white;
      border-radius: 12px;
      margin-bottom: 10px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    
    .achievement-icon {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      font-size: 1.5rem;
    }
    
    .achievement-info {
      flex: 1;
    }
    
    .achievement-name {
      font-weight: 600;
      margin-bottom: 5px;
    }
    
    .achievement-desc {
      font-size: 0.875rem;
      color: #64748B;
    }
    
    .achievement-points {
      font-weight: 600;
      color: #F59E0B;
    }
    
    /* Estilos para fundaciones */
    .foundation-card {
      background: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
      margin-bottom: 20px;
    }
    
    .foundation-header {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }
    
    .foundation-logo {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 15px;
    }
    
    .foundation-info {
      flex: 1;
    }
    
    .foundation-name {
      font-weight: 600;
      font-size: 1.125rem;
      margin-bottom: 5px;
    }
    
    .foundation-location {
      display: flex;
      align-items: center;
      color: #64748B;
      font-size: 0.875rem;
    }
    
    .foundation-distance {
      margin-left: 10px;
      padding: 2px 8px;
      background: #F1F5F9;
      border-radius: 12px;
      font-size: 0.75rem;
    }
    
    /* Estilos para match */
    .match-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      background: #10B981;
      color: white;
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 0.75rem;
      font-weight: 600;
    }
    
    .match-score {
      display: inline-block;
      padding: 2px 8px;
      background: #10B981;
      color: white;
      border-radius: 12px;
      font-size: 0.75rem;
      margin-left: 5px;
    }
    
    /* Estilos para modo oscuro */
    .dark-mode {
      background-color: #1E293B;
      color: #F1F5F9;
    }
    
    .dark-mode .card {
      background-color: #334155;
      border-color: #475569;
    }
    
    .dark-mode .stats-card {
      background-color: #334155;
    }
    
    .dark-mode .form-input {
      background-color: #334155;
      border-color: #475569;
      color: #F1F5F9;
    }
    
    .dark-mode .form-input:focus {
      border-color: #3B82F6;
    }
  </style>
</head>

<body class="min-h-screen">

  <!-- Notificación -->
  <div id="notification" class="notification">
    <span id="notificationText"></span>
  </div>

  <!-- HEADER -->
  <header class="bg-white shadow-sm sticky top-0 z-50 dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center dark:bg-indigo-900">
          <span class="text-indigo-600 text-xl dark:text-indigo-300"><i class="fas fa-paw"></i></span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">PetConnect</h1>
      </div>

      <nav class="hidden md:flex gap-8">
        <a href="#" class="nav-link font-medium text-gray-700 dark:text-gray-300">Inicio</a>
        <a href="adoptar.html" class="nav-link font-medium text-gray-700 dark:text-gray-300">Adoptar</a>
        <a href="#marketplace" class="nav-link font-medium text-gray-700 dark:text-gray-300">Marketplace</a>
        <a href="#fundaciones" class="nav-link font-medium text-gray-700 dark:text-gray-300">Fundaciones</a>
        <a href="#" class="nav-link font-medium text-gray-700 dark:text-gray-300">Blog</a>
      </nav>

      <div class="flex items-center gap-4">
        <button id="darkModeToggle" class="p-2 rounded-lg bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-gray-300">
          <i class="fas fa-moon"></i>
        </button>
        <button class="md:hidden text-gray-700 dark:text-gray-300">
          <i class="fas fa-bars text-xl"></i>
        </button>
        <button id="logoutBtn" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
          Cerrar sesión
        </button>
      </div>
    </div>
  </header>

  <!-- CONTENIDO -->
  <div class="max-w-7xl mx-auto mt-10 px-4">

    <!-- SALUDO -->
    <h2 id="welcomeTitle" class="text-3xl font-bold text-gray-800 dark:text-white mb-6">
      Hola 👋
    </h2>

    <!-- ESTADÍSTICAS DE IMPACTO -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-slate-800 dark:to-slate-700 rounded-2xl p-6 mb-12">
      <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Tu Impacto 🐾</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="text-center">
          <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400" id="statsFavoritos">0</div>
          <div class="text-sm text-gray-600 dark:text-gray-400">Favoritos</div>
        </div>
        <div class="text-center">
          <div class="text-2xl font-bold text-green-600 dark:text-green-400" id="statsSolicitudes">0</div>
          <div class="text-sm text-gray-600 dark:text-gray-400">Solicitudes</div>
        </div>
        <div class="text-center">
          <div class="text-2xl font-bold text-purple-600 dark:text-purple-400" id="statsVisitas">0</div>
          <div class="text-sm text-gray-600 dark:text-gray-400">Mascotas Visitadas</div>
        </div>
        <div class="text-center">
          <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400" id="statsPuntos">0</div>
          <div class="text-sm text-gray-600 dark:text-gray-400">Puntos</div>
        </div>
      </div>
    </div>

    <!-- ACCIONES RÁPIDAS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">

      <a href="adoptar.html"
        class="p-6 bg-white shadow-md rounded-xl hover:shadow-lg transition block text-center dark:bg-slate-800 dark:text-white">
        <i class="fas fa-paw text-4xl text-indigo-600 mb-3 dark:text-indigo-400"></i>
        <h3 class="font-semibold text-lg">Explorar Mascotas</h3>
      </a>

      <a href="#" id="favoritesLink" class="p-6 bg-white shadow-md rounded-xl hover:shadow-lg transition block text-center dark:bg-slate-800 dark:text-white">
        <i class="fas fa-heart text-4xl text-pink-500 mb-3 dark:text-pink-400"></i>
        <h3 class="font-semibold text-lg">Mis Favoritos</h3>
        <span id="favoritesCount" class="text-xs text-gray-500 dark:text-gray-400 mt-1">0 mascotas</span>
      </a>

      <a href="#" class="p-6 bg-white shadow-md rounded-xl hover:shadow-lg transition block text-center dark:bg-slate-800 dark:text-white">
        <i class="fas fa-clipboard-list text-4xl text-green-500 mb-3 dark:text-green-400"></i>
        <h3 class="font-semibold text-lg">Mis Solicitudes</h3>
        <span id="requestsCount" class="text-xs text-gray-500 dark:text-gray-400 mt-1">0 solicitudes</span>
      </a>

    </div>

    <!-- LOGROS -->
    <div class="mb-12">
      <h3 class="text-2xl font-bold mb-4 dark:text-white">Tus Logros 🏆</h3>
      <div id="achievementsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Logros se cargan dinámicamente -->
      </div>
    </div>

    <!-- MASCOTAS RECOMENDADAS -->
    <h3 class="text-2xl font-bold mb-4 dark:text-white">Recomendado para ti 🐾</h3>
    <div id="recommendedSection" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12"> 
      <!-- Aquí se generan automáticamente -->
    </div>

  </div>

  <!-- BÚSQUEDA Y FILTROS -->
  <section class="bg-white py-8 border-b dark:bg-slate-800 dark:border-slate-700">
    <div class="max-w-7xl mx-auto px-4">
      <!-- Barra de búsqueda -->
      <div class="mb-6">
        <div class="relative">
          <input type="text" id="searchInput" placeholder="Buscar por nombre, raza, descripción..." 
                 class="w-full p-4 pl-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-slate-700 dark:border-slate-600 dark:text-white">
          <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        </div>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Filtro por especie -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2 dark:text-gray-300">Especie</label>
          <select id="filtroEspecie" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-slate-700 dark:border-slate-600 dark:text-white">
            <option value="">Todas las especies</option>
            <option value="perro">Perros</option>
            <option value="gato">Gatos</option>
            <option value="otro">Otros</option>
          </select>
        </div>
        
        <!-- Filtro por tamaño -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2 dark:text-gray-300">Tamaño</label>
          <select id="filtroTamaño" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-slate-700 dark:border-slate-600 dark:text-white">
            <option value="">Cualquier tamaño</option>
            <option value="pequeño">Pequeño</option>
            <option value="mediano">Mediano</option>
            <option value="grande">Grande</option>
          </select>
        </div>
        
        <!-- Filtro por edad -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2 dark:text-gray-300">Edad</label>
          <select id="filtroEdad" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-slate-700 dark:border-slate-600 dark:text-white">
            <option value="">Cualquier edad</option>
            <option value="cachorro">Cachorro</option>
            <option value="joven">Joven</option>
            <option value="adulto">Adulto</option>
            <option value="senior">Senior</option>
          </select>
        </div>
        
        <!-- Filtro por género -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2 dark:text-gray-300">Género</label>
          <select id="filtroGenero" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-slate-700 dark:border-slate-600 dark:text-white">
            <option value="">Cualquier género</option>
            <option value="macho">Macho</option>
            <option value="hembra">Hembra</option>
          </select>
        </div>
      </div>
      
      <div class="flex justify-between items-center mt-6">
        <button id="aplicarFiltros" class="btn-primary px-6 py-3 rounded-lg font-medium">Aplicar filtros</button>
        <button id="limpiarFiltros" class="px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors dark:text-gray-400 dark:hover:text-gray-200">Limpiar filtros</button>
      </div>
    </div>
  </section>

  <!-- MASCOTAS DISPONIBLES -->
  <section id="mascotas" class="py-16 bg-gray-50 dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">Mascotas disponibles para adopción</h2>
      <p class="text-gray-600 dark:text-gray-400 mb-8">Conoce a estos increíbles compañeros que buscan un hogar lleno de amor</p>

      <!-- CONTENEDOR MASCOTAS -->
      <div id="loaderMascotas" class="text-center py-10">
        <div class="loader mx-auto"></div>
        <p class="mt-4 text-gray-600 dark:text-gray-400">Cargando mascotas disponibles...</p>
      </div>
      
      <div id="listaMascotas" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 hidden">
        <!-- Mascotas se cargan dinámicamente -->
      </div>
      
      <!-- Paginación -->
      <div id="paginationContainer" class="pagination hidden">
        <button id="prevPage" class="page-btn dark:bg-slate-700 dark:text-white dark:border-slate-600">
          <i class="fas fa-chevron-left"></i>
        </button>
        <div id="pageNumbers" class="flex gap-2">
          <!-- Números de página se generan dinámicamente -->
        </div>
        <button id="nextPage" class="page-btn dark:bg-slate-700 dark:text-white dark:border-slate-600">
          <i class="fas fa-chevron-right"></i>
        </button>
      </div>
      
      <div id="noResultsMascotas" class="text-center py-10 hidden">
        <div class="max-w-md mx-auto">
          <i class="fas fa-search text-gray-300 text-6xl mb-4 dark:text-slate-600"></i>
          <h3 class="text-xl font-semibold text-gray-700 dark:text-gray-300 mb-2">No se encontraron mascotas</h3>
          <p class="text-gray-600 dark:text-gray-400 mb-6">Intenta ajustar los filtros o <a href="#" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">contacta a las fundaciones</a> directamente.</p>
          <button id="resetBusqueda" class="btn-primary px-6 py-3 rounded-lg font-medium">Ver todas las mascotas</button>
        </div>
      </div>
    </div>
  </section>

  <!-- FUNDACIONES CERCANAS -->
  <section id="fundacionesCercanas" class="py-16 bg-white dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">Fundaciones cerca de ti 📍</h2>
      <p class="text-gray-600 dark:text-gray-400 mb-8">Conoce las organizaciones de rescate animal en tu área</p>
      
      <div id="mapaFundaciones" class="bg-gray-100 rounded-xl shadow-md p-6 h-64 mb-8 flex items-center justify-center dark:bg-slate-700">
        <div class="text-center text-gray-500 dark:text-gray-400">
          <i class="fas fa-map-marker-alt text-4xl mb-4"></i>
          <p>Mapa de fundaciones se cargará aquí</p>
        </div>
      </div>
      
      <div id="listaFundaciones" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Fundaciones se cargan dinámicamente -->
      </div>
    </div>
  </section>

  <!-- CÓMO ADOPTAR -->
  <section id="como-adoptar" class="py-16 bg-gray-50 dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-center text-gray-800 dark:text-white mb-2">¿Cómo adoptar en PetConnect?</h2>
      <p class="text-gray-600 dark:text-gray-400 text-center mb-12 max-w-2xl mx-auto">Sigue estos simples pasos para darle un hogar a una mascota necesitada</p>
      
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div class="text-center p-6">
          <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center mx-auto mb-4 dark:bg-indigo-900">
            <span class="text-indigo-600 font-bold text-xl dark:text-indigo-300">1</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-3">Encuentra</h3>
          <p class="text-gray-600 dark:text-gray-400">Busca entre nuestras mascotas disponibles y encuentra a tu compañero ideal.</p>
        </div>
        
        <div class="text-center p-6">
          <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4 dark:bg-green-900">
            <span class="text-green-600 font-bold text-xl dark:text-green-300">2</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-3">Solicita</h3>
          <p class="text-gray-600 dark:text-gray-400">Completa el formulario de adopción y espera la confirmación de la fundación.</p>
        </div>
        
        <div class="text-center p-6">
          <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center mx-auto mb-4 dark:bg-purple-900">
            <span class="text-purple-600 font-bold text-xl dark:text-purple-300">3</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-3">Conoce</h3>
          <p class="text-gray-600 dark:text-gray-400">Coordina una visita para conocer a la mascota y asegurarte de que es compatible.</p>
        </div>
        
        <div class="text-center p-6">
          <div class="w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center mx-auto mb-4 dark:bg-yellow-900">
            <span class="text-yellow-600 font-bold text-xl dark:text-yellow-300">4</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-3">Lleva a casa</h3>
          <p class="text-gray-600 dark:text-gray-400">Firma el contrato de adopción y lleva a tu nuevo compañero a casa.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-gray-800 text-white py-12 dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center">
              <span class="text-white text-lg"><i class="fas fa-paw"></i></span>
            </div>
            <h2 class="text-xl font-bold">PetConnect</h2>
          </div>
          <p class="text-gray-400 mb-4">Conectando mascotas con familias amorosas y facilitando el acceso a productos de calidad.</p>
          <div class="flex gap-4">
            <a href="#" class="text-gray-400 hover:text-white transition-colors">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition-colors">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition-colors">
              <i class="fab fa-twitter"></i>
            </a>
          </div>
        </div>
        
        <div>
          <h3 class="font-semibold text-lg mb-4">Enlaces rápidos</h3>
          <ul class="space-y-2">
            <li><a href="index.html" class="text-gray-400 hover:text-white transition-colors">Inicio</a></li>
            <li><a href="adopta.html" class="text-gray-400 hover:text-white transition-colors">Adoptar</a></li>
            <li><a href="marketplace.html" class="text-gray-400 hover:text-white transition-colors">Marketplace</a></li>
            <li><a href="fundaciones.html" class="text-gray-400 hover:text-white transition-colors">Fundaciones</a></li>
          </ul>
        </div>
        
        <div>
          <h3 class="font-semibold text-lg mb-4">Recursos</h3>
          <ul class="space-y-2">
            <li><a href="blog.html" class="text-gray-400 hover:text-white transition-colors">Blog</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Preguntas frecuentes</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Guía de adopción</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Cuidado de mascotas</a></li>
          </ul>
        </div>
        
        <div>
          <h3 class="font-semibold text-lg mb-4">Contacto</h3>
          <ul class="space-y-2 text-gray-400">
            <li class="flex items-center">
              <i class="fas fa-map-marker-alt mr-2"></i>
              Calle Ficticia 123, Ciudad
            </li>
            <li class="flex items-center">
              <i class="fas fa-phone mr-2"></i>
              +1 234 567 890
            </li>
            <li class="flex items-center">
              <i class="fas fa-envelope mr-2"></i>
              info@petconnect.org
            </li>
          </ul>
        </div>
      </div>
      
      <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
        <p>© 2023 PetConnect. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>

  <!-- MODAL DE DETALLES DE MASCOTA -->
  <div id="modalMascota" class="modal">
    <div class="modal-content dark:bg-slate-800 dark:text-white">
      <div class="modal-header dark:border-slate-700">
        <h2 id="modalTitulo" class="text-2xl font-bold text-gray-800 dark:text-white">Detalles de la Mascota</h2>
        <button class="close-modal dark:text-gray-400">&times;</button>
      </div>
      <div class="modal-body">
        <div id="modalContenido">
          <!-- Contenido se llena dinámicamente con JavaScript -->
        </div>
      </div>
    </div>
  </div>

  <script>

    const SUPABASE_URL = "https://nzivxplcmbswmdcvtxha.supabase.co";
    const SUPABASE_ANON_KEY = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o";

    const supabaseClient = supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);

    let currentUser = null;
    let allMascotas = [];
    let filteredMascotas = [];
    let currentPage = 1;
    const itemsPerPage = 8;
    let userFavorites = [];
    let userStats = {
      favoritos: 0,
      solicitudes: 0,
      visitas: 0,
      puntos: 0
    };
    let userAchievements = [];

    
    function showNotification(message, type = 'info') {
      const notification = document.getElementById('notification');
      const notificationText = document.getElementById('notificationText');
      
      notificationText.textContent = message;
      notification.className = `notification ${type}`;
      notification.classList.add('show');
      
      setTimeout(() => {
        notification.classList.remove('show');
      }, 4000);
    }

    function capitalizeFirst(str) {
      return str.charAt(0).toUpperCase() + str.slice(1);
    }

    function getAgeText(edadMeses) {
      if (edadMeses < 12) {
        return `${edadMeses} ${edadMeses === 1 ? 'mes' : 'meses'}`;
      } else {
        const years = Math.floor(edadMeses / 12);
        const months = edadMeses % 12;
        if (months === 0) {
          return `${years} ${years === 1 ? 'año' : 'años'}`;
        } else {
          return `${years} ${years === 1 ? 'año' : 'años'} y ${months} ${months === 1 ? 'mes' : 'meses'}`;
        }
      }
    }

    function debounce(func, wait) {
      let timeout;
      return function executedFunction(...args) {
        const later = () => {
          clearTimeout(timeout);
          func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
      };
    }

    function guardarDatosLocalmente() {
      localStorage.setItem('mascotasCache', JSON.stringify(allMascotas));
      localStorage.setItem('favoritosCache', JSON.stringify(userFavorites));
      localStorage.setItem('userStats', JSON.stringify(userStats));
      localStorage.setItem('cacheTimestamp', new Date().getTime().toString());
    }

    function cargarDesdeCache() {
      const cacheTimestamp = localStorage.getItem('cacheTimestamp');
      const ahora = new Date().getTime();
      const maxAge = 30 * 60 * 1000; 
      
      if (cacheTimestamp && (ahora - parseInt(cacheTimestamp)) < maxAge) {
        const mascotasCache = localStorage.getItem('mascotasCache');
        const favoritosCache = localStorage.getItem('favoritosCache');
        const statsCache = localStorage.getItem('userStats');
        
        if (mascotasCache) {
          allMascotas = JSON.parse(mascotasCache);
          filteredMascotas = [...allMascotas];
          mostrarMascotasPagina(1);
        }
        
        if (favoritosCache) {
          userFavorites = JSON.parse(favoritosCache);
          actualizarContadores();
        }
        
        if (statsCache) {
          userStats = JSON.parse(statsCache);
          actualizarEstadisticas();
        }
        
        return true;
      }
      
      return false;
    }

    function inicializarModoOscuro() {
      const darkModeToggle = document.getElementById('darkModeToggle');
      const isDarkMode = localStorage.getItem('darkMode') === 'true';
      
      if (isDarkMode) {
        document.body.classList.add('dark-mode');
        darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
      }
      
      darkModeToggle.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        const isDark = document.body.classList.contains('dark-mode');
        localStorage.setItem('darkMode', isDark);
        darkModeToggle.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
      });
    }


    async function cargarMascotas() {
      try {
        if (cargarDesdeCache()) {
          document.getElementById('loaderMascotas').classList.add('hidden');
          document.getElementById('listaMascotas').classList.remove('hidden');
          showNotification('Datos cargados desde caché', 'info');
          return;
        }
        
        const { data, error } = await supabaseClient
          .from('mascotas')
          .select('*')
          .eq('estado', 'disponible');

        if (error) throw error;

        allMascotas = data || [];
        filteredMascotas = [...allMascotas];
        mostrarMascotasPagina(1);
        
        guardarDatosLocalmente();
        
        document.getElementById('loaderMascotas').classList.add('hidden');
        document.getElementById('listaMascotas').classList.remove('hidden');
        
        actualizarContadores();
        
      } catch (error) {
        console.error('Error cargando mascotas:', error);
        showNotification('Error al cargar las mascotas', 'error');
        
        cargarMascotasEjemplo();
      }
    }

    function cargarMascotasEjemplo() {
      allMascotas = [
        {
          id: 1,
          nombre: "Luna",
          especie: "gato",
          raza: "Siamés",
          edad_meses: 24,
          genero: "hembra",
          tamaño: "pequeño",
          descripcion: "Luna es una gata tranquila y cariñosa que adora las siestas en el sofá. Se lleva bien con niños y otras mascotas.",
          imagen_url: "https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
          fundacion: "Patitas Felices",
          salud: "Vacunada y desparasitada",
          personalidad: ["Tranquila", "Cariñosa", "Juguetóna"],
          requisitos: ["Hogar con espacio interior", "Compromiso de esterilización"]
        },
        {
          id: 2,
          nombre: "Max",
          especie: "perro",
          raza: "Labrador",
          edad_meses: 36,
          genero: "macho",
          tamaño: "grande",
          descripcion: "Max es un perro energético y juguetón, perfecto para familias activas. Le encanta correr en el parque y nadar.",
          imagen_url: "https://images.unsplash.com/photo-1552053831-71594a27632d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
          fundacion: "Amigos Peludos",
          salud: "Vacunado, desparasitado y esterilizado",
          personalidad: ["Energético", "Inteligente", "Leal"],
          requisitos: ["Casa con patio", "Familia activa", "Compromiso de paseos diarios"]
        },
        {
          id: 3,
          nombre: "Simba",
          especie: "gato",
          raza: "Mestizo",
          edad_meses: 12,
          genero: "macho",
          tamaño: "mediano",
          descripcion: "Simba es un gato curioso y aventurero al que le encanta explorar. Es muy independiente pero también disfruta de la compañía humana.",
          imagen_url: "https://images.unsplash.com/photo-1533738363-b7f9aef128ce?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
          fundacion: "Hogar Animal",
          salud: "Vacunado y desparasitado",
          personalidad: ["Curioso", "Independiente", "Aventurero"],
          requisitos: ["Hogar con espacios elevados", "Juguetes interactivos"]
        },
        {
          id: 4,
          nombre: "Bella",
          especie: "perro",
          raza: "Golden Retriever",
          edad_meses: 48,
          genero: "hembra",
          tamaño: "grande",
          descripcion: "Bella es una perra dulce y paciente, ideal para hogares con niños. Tiene un temperamento calmado y es muy obediente.",
          imagen_url: "https://images.unsplash.com/photo-1587300003388-59208cc962cb?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
          fundacion: "Patitas Felices",
          salud: "Vacunada, desparasitada y esterilizada",
          personalidad: ["Dulce", "Paciente", "Obediente"],
          requisitos: ["Hogar con espacio", "Familia con tiempo para dedicarle"]
        },
        {
          id: 5,
          nombre: "Rocky",
          especie: "perro",
          raza: "Bulldog",
          edad_meses: 24,
          genero: "macho",
          tamaño: "mediano",
          descripcion: "Rocky es un perro leal y protector que se lleva bien con otros animales. Aunque tiene apariencia robusta, es muy cariñoso con su familia.",
          imagen_url: "https://images.unsplash.com/photo-1525253013412-55c1a69a5738?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
          fundacion: "Amigos Peludos",
          salud: "Vacunado, desparasitado y esterilizado",
          personalidad: ["Leal", "Protector", "Cariñoso"],
          requisitos: ["Clima fresco", "Ejercicio moderado"]
        },
        {
          id: 6,
          nombre: "Milo",
          especie: "gato",
          raza: "Mestizo",
          edad_meses: 36,
          genero: "macho",
          tamaño: "pequeño",
          descripcion: "Milo es un gato juguetón al que le encanta perseguir juguetes. Es muy sociable y se adapta fácilmente a nuevos entornos.",
          imagen_url: "https://images.unsplash.com/photo-1574145113615-0d4e8484d0e8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
          fundacion: "Hogar Animal",
          salud: "Vacunado y desparasitado",
          personalidad: ["Juguetón", "Sociable", "Adaptable"],
          requisitos: ["Rascador", "Juguetes variados"]
        },
        {
          id: 7,
          nombre: "Daisy",
          especie: "perro",
          raza: "Beagle",
          edad_meses: 12,
          genero: "hembra",
          tamaño: "mediano",
          descripcion: "Daisy es una perrita curiosa y amigable que adora los paseos. Tiene un excelente olfato y le encanta seguir rastros.",
          imagen_url: "https://images.unsplash.com/photo-1554692918-08fa0fdc9db3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
          fundacion: "Patitas Felices",
          salud: "Vacunada, desparasitada y esterilizada",
          personalidad: ["Curiosa", "Amigable", "Cariñosa"],
          requisitos: ["Paseos diarios", "Espacio seguro para explorar"]
        },
        {
          id: 8,
          nombre: "Nala",
          especie: "gato",
          raza: "Persa",
          edad_meses: 60,
          genero: "hembra",
          tamaño: "pequeño",
          descripcion: "Nala es una gata tranquila que prefiere los ambientes calmados. Tiene un pelaje largo que requiere cepillado regular.",
          imagen_url: "https://images.unsplash.com/photo-1592194996308-7b43878e84a6?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
          fundacion: "Amigos Peludos",
          salud: "Vacunada y desparasitada",
          personalidad: ["Tranquila", "Elegante", "Reservada"],
          requisitos: ["Cepillado regular", "Ambiente calmado"]
        }
      ];
      
      filteredMascotas = [...allMascotas];
      mostrarMascotasPagina(1);
      
      document.getElementById('loaderMascotas').classList.add('hidden');
      document.getElementById('listaMascotas').classList.remove('hidden');
      actualizarContadores();
      
      showNotification('Usando datos de ejemplo', 'info');
    }

    // Mostrar mascotas con paginación
    function mostrarMascotasPagina(page) {
      currentPage = page;
      const startIndex = (page - 1) * itemsPerPage;
      const endIndex = startIndex + itemsPerPage;
      const mascotasPagina = filteredMascotas.slice(startIndex, endIndex);
      
      mostrarMascotas(mascotasPagina);
      actualizarPaginacion();
    }

    // Mostrar mascotas en la interfaz
    function mostrarMascotas(mascotasFiltradas) {
      const contenedor = document.getElementById('listaMascotas');
      
      if (mascotasFiltradas.length === 0) {
        document.getElementById('noResultsMascotas').classList.remove('hidden');
        contenedor.classList.add('hidden');
        document.getElementById('paginationContainer').classList.add('hidden');
        return;
      }
      
      document.getElementById('noResultsMascotas').classList.add('hidden');
      contenedor.classList.remove('hidden');
      document.getElementById('paginationContainer').classList.remove('hidden');
      
      contenedor.innerHTML = mascotasFiltradas.map(mascota => {
        const isFavorite = userFavorites.includes(mascota.id);
        const edadTexto = getAgeText(mascota.edad_meses);
        const matchScore = calcularMatchScore(mascota);
        
        return `
          <div class="card bg-white dark:bg-slate-800">
            <div class="relative overflow-hidden">
              <img src="${mascota.imagen_url}" 
                   alt="${mascota.nombre}" 
                   class="pet-image w-full">
              <span class="tag ${mascota.especie === 'perro' ? 'tag-dog' : mascota.especie === 'gato' ? 'tag-cat' : 'tag-other'} absolute top-3 left-3">
                ${mascota.especie}
              </span>
              ${matchScore > 70 ? `<span class="match-badge">Match ${matchScore}%</span>` : ''}
              <button class="favorite-btn ${isFavorite ? 'active' : ''}" 
                      onclick="toggleFavorite(${mascota.id}, this)">
                <i class="fas fa-heart"></i>
              </button>
            </div>
            <div class="p-5">
              <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">${mascota.nombre}</h3>
              <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400 mb-3">
                <span>${mascota.raza || 'Mestizo'}</span>
                <span>${edadTexto}</span>
              </div>
              <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">${mascota.descripcion || 'Sin descripción disponible.'}</p>
              <div class="flex justify-between items-center">
                <span class="text-sm font-semibold ${mascota.genero === 'macho' ? 'text-blue-600 dark:text-blue-400' : 'text-pink-600 dark:text-pink-400'}">
                  ${mascota.genero === 'macho' ? '♂' : '♀'} ${mascota.tamaño || ''}
                </span>
                <button class="btn-primary px-4 py-2 rounded-lg text-sm font-medium" onclick="verMascota(${mascota.id})">
                  Conocer más
                </button>
              </div>
              <div class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                <i class="fas fa-home mr-1"></i> ${mascota.fundacion}
              </div>
            </div>
          </div>
        `;
      }).join('');
    }

    // Calcular score de match para una mascota
    function calcularMatchScore(mascota) {
      // En una implementación real, esto se basaría en las preferencias del usuario
      // Por ahora, generamos un score aleatorio para demostración
      return Math.floor(Math.random() * 30) + 70; // Entre 70 y 100
    }

    // Actualizar paginación
    function actualizarPaginacion() {
      const totalPages = Math.ceil(filteredMascotas.length / itemsPerPage);
      const pageNumbersContainer = document.getElementById('pageNumbers');
      const prevBtn = document.getElementById('prevPage');
      const nextBtn = document.getElementById('nextPage');
      
      // Actualizar botones anterior/siguiente
      prevBtn.disabled = currentPage === 1;
      nextBtn.disabled = currentPage === totalPages;
      
      // Generar números de página
      pageNumbersContainer.innerHTML = '';
      
      // Mostrar máximo 5 páginas alrededor de la actual
      let startPage = Math.max(1, currentPage - 2);
      let endPage = Math.min(totalPages, startPage + 4);
      
      // Ajustar si estamos cerca del final
      if (endPage - startPage < 4) {
        startPage = Math.max(1, endPage - 4);
      }
      
      for (let i = startPage; i <= endPage; i++) {
        const pageBtn = document.createElement('button');
        pageBtn.className = `page-btn ${i === currentPage ? 'active' : ''} dark:bg-slate-700 dark:text-white dark:border-slate-600`;
        pageBtn.textContent = i;
        pageBtn.addEventListener('click', () => mostrarMascotasPagina(i));
        pageNumbersContainer.appendChild(pageBtn);
      }
    }

    // Filtrar mascotas
    function filtrarMascotas() {
      const especie = document.getElementById('filtroEspecie').value;
      const tamaño = document.getElementById('filtroTamaño').value;
      const edad = document.getElementById('filtroEdad').value;
      const genero = document.getElementById('filtroGenero').value;
      const searchTerm = document.getElementById('searchInput').value.toLowerCase();
      
      filteredMascotas = allMascotas.filter(mascota => {
        // Filtro por especie
        if (especie && mascota.especie !== especie) return false;
        
        // Filtro por tamaño
        if (tamaño && mascota.tamaño !== tamaño) return false;
        
        // Filtro por género
        if (genero && mascota.genero !== genero) return false;
        
        // Filtro por búsqueda
        if (searchTerm) {
          const searchFields = [
            mascota.nombre,
            mascota.raza,
            mascota.descripcion,
            mascota.fundacion
          ].join(' ').toLowerCase();
          
          if (!searchFields.includes(searchTerm)) return false;
        }
        
        // Filtro por edad
        if (edad) {
          const edadMeses = mascota.edad_meses;
          if (edad === 'cachorro' && edadMeses >= 12) return false;
          if (edad === 'joven' && (edadMeses < 12 || edadMeses >= 36)) return false;
          if (edad === 'adulto' && (edadMeses < 36 || edadMeses >= 84)) return false;
          if (edad === 'senior' && edadMeses < 84) return false;
        }
        
        return true;
      });
      
      mostrarMascotasPagina(1);
    }


        async function cargarFavoritos() {
      if (!currentUser) return;
      
      try {
        const { data, error } = await supabaseClient
          .from('favoritos')
          .select('mascota_id')
          .eq('usuario_id', currentUser.id);
          
        if (error) throw error;
        
        userFavorites = data.map(item => item.mascota_id);
        actualizarContadores();
      } catch (error) {
        console.error('Error cargando favoritos:', error);
      }
    }

    async function toggleFavorite(mascotaId, button) {
      if (!currentUser) {
        showNotification('Debes iniciar sesión para guardar favoritos', 'error');
        return;
      }
      
      const isFavorite = userFavorites.includes(mascotaId);
      
      try {
        if (isFavorite) {
          const { error } = await supabaseClient
            .from('favoritos')
            .delete()
            .eq('usuario_id', currentUser.id)
            .eq('mascota_id', mascotaId);
            
          if (error) throw error;
          
          userFavorites = userFavorites.filter(id => id !== mascotaId);
          button.classList.remove('active');
          showNotification('Mascota eliminada de favoritos');
          
          // Actualizar estadísticas
          userStats.favoritos--;
          actualizarEstadisticas();
        } else {
          // Agregar a favoritos
          const { error } = await supabaseClient
            .from('favoritos')
            .insert({
              usuario_id: currentUser.id,
              mascota_id: mascotaId
            });
            
          if (error) throw error;
          
          userFavorites.push(mascotaId);
          button.classList.add('active');
          showNotification('Mascota agregada a favoritos', 'success');
          
          // Actualizar estadísticas
          userStats.favoritos++;
          actualizarEstadisticas();
          
          // Verificar logro
          verificarLogro('primer_favorito');
        }
        
        actualizarContadores();
        guardarDatosLocalmente();
      } catch (error) {
        console.error('Error actualizando favoritos:', error);
        showNotification('Error al actualizar favoritos', 'error');
      }
    }

    // Actualizar contadores en la interfaz
    function actualizarContadores() {
      document.getElementById('favoritesCount').textContent = `${userFavorites.length} mascotas`;
      document.getElementById('requestsCount').textContent = `${filteredMascotas.length} disponibles`;
    }

    // Actualizar estadísticas
    function actualizarEstadisticas() {
      document.getElementById('statsFavoritos').textContent = userStats.favoritos;
      document.getElementById('statsSolicitudes').textContent = userStats.solicitudes;
      document.getElementById('statsVisitas').textContent = userStats.visitas;
      document.getElementById('statsPuntos').textContent = userStats.puntos;
    }

    /************************************
     *  SISTEMA DE LOGROS
     ************************************/
    
    const logros = {
      primer_visita: { 
        nombre: 'Primera Visita', 
        descripcion: 'Completaste tu primer registro en PetConnect', 
        puntos: 10,
        icono: 'fas fa-door-open',
        color: 'bg-blue-500'
      },
      primer_favorito: { 
        nombre: 'Amor a Primera Vista', 
        descripcion: 'Agregaste tu primera mascota a favoritos', 
        puntos: 15,
        icono: 'fas fa-heart',
        color: 'bg-pink-500'
      },
      primera_solicitud: { 
        nombre: 'Héroe en Proceso', 
        descripcion: 'Completaste tu primera solicitud de adopción', 
        puntos: 25,
        icono: 'fas fa-clipboard-check',
        color: 'bg-green-500'
      },
      perfil_completo: { 
        nombre: 'Perfil Completo', 
        descripcion: 'Completaste el 100% de tu perfil', 
        puntos: 20,
        icono: 'fas fa-user-check',
        color: 'bg-purple-500'
      },
      compartir_perfil: { 
        nombre: 'Compartir es Cuidar', 
        descripcion: 'Compartiste una mascota en redes sociales', 
        puntos: 5,
        icono: 'fas fa-share-alt',
        color: 'bg-yellow-500'
      }
    };

    // Cargar logros del usuario
    function cargarLogrosUsuario() {
      // En una implementación real, esto vendría de Supabase
      // Por ahora, simulamos algunos logros desbloqueados
      userAchievements = [
        'primer_visita',
        'primer_favorito'
      ];
      
      mostrarLogros();
    }

    // Mostrar logros en la interfaz
    function mostrarLogros() {
      const container = document.getElementById('achievementsContainer');
      container.innerHTML = '';
      
      Object.entries(logros).forEach(([key, logro]) => {
        const isUnlocked = userAchievements.includes(key);
        
        const achievementElement = document.createElement('div');
        achievementElement.className = `achievement ${!isUnlocked ? 'opacity-50' : ''}`;
        achievementElement.innerHTML = `
          <div class="achievement-icon ${logro.color} text-white">
            <i class="${logro.icono}"></i>
          </div>
          <div class="achievement-info">
            <div class="achievement-name">${logro.nombre}</div>
            <div class="achievement-desc">${logro.descripcion}</div>
          </div>
          <div class="achievement-points">+${logro.puntos}</div>
        `;
        
        container.appendChild(achievementElement);
      });
    }

    // Verificar y otorgar logro
    function verificarLogro(logroKey) {
      if (!currentUser || userAchievements.includes(logroKey)) return;
      
      const logro = logros[logroKey];
      if (!logro) return;
      
      userAchievements.push(logroKey);
      userStats.puntos += logro.puntos;
      
      mostrarLogros();
      actualizarEstadisticas();
      showNotification(`¡Logro desbloqueado! ${logro.nombre} - +${logro.puntos} puntos`, 'success');
    }

    /************************************
     *  FUNCIONES DE GESTIÓN DE USUARIO
     ************************************/
    
    // Cargar datos del usuario
    async function cargarUsuario() {
      try {
        const { data: sessionData, error: sessionError } = await supabaseClient.auth.getUser();

        if (sessionError) throw sessionError;

        if (!sessionData.user) {
          window.location.href = "login.html";
          return;
        }

        currentUser = sessionData.user;

        // Traer datos reales desde la tabla usuarios
        const { data: usuario, error: userError } = await supabaseClient
          .from("usuarios")
          .select("*")
          .eq("id", currentUser.id)
          .single();

        if (userError) throw userError;

        if (usuario) {
          document.getElementById("welcomeTitle").textContent =
            `Hola ${usuario.nombre} 👋`;
        }

        // Cargar favoritos del usuario
        await cargarFavoritos();
        
        // Cargar logros
        cargarLogrosUsuario();
        
        // Cargar mascotas
        await cargarMascotas();
        
        // Cargar fundaciones cercanas
        cargarFundacionesCercanas();
        
        // Verificar logro de primera visita
        verificarLogro('primer_visita');
        
      } catch (error) {
        console.error('Error cargando usuario:', error);
        window.location.href = "login.html";
      }
    }

    /************************************
     *  FUNCIONES DE FUNDACIONES
     ************************************/
    
    // Cargar fundaciones cercanas
    function cargarFundacionesCercanas() {
      // En una implementación real, esto vendría de Supabase con geolocalización
      const fundaciones = [
        {
          id: 1,
          nombre: "Patitas Felices",
          direccion: "Av. Principal 123, Tu Ciudad",
          telefono: "+1 234 567 890",
          email: "info@patitasfelices.org",
          imagen: "https://images.unsplash.com/photo-1559136558-0d1a6d2b8b6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
          distancia: "2.3 km"
        },
        {
          id: 2,
          nombre: "Amigos Peludos",
          direccion: "Calle Secundaria 456, Tu Ciudad",
          telefono: "+1 234 567 891",
          email: "contacto@amigospeludos.org",
          imagen: "https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
          distancia: "3.7 km"
        },
        {
          id: 3,
          nombre: "Hogar Animal",
          direccion: "Boulevard Central 789, Tu Ciudad",
          telefono: "+1 234 567 892",
          email: "adopciones@hogaranimal.org",
          imagen: "https://images.unsplash.com/photo-1548199973-03cce0bbc87b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
          distancia: "5.2 km"
        }
      ];
      
      const container = document.getElementById('listaFundaciones');
      container.innerHTML = fundaciones.map(fundacion => `
        <div class="foundation-card dark:bg-slate-700">
          <div class="foundation-header">
            <img src="${fundacion.imagen}" alt="${fundacion.nombre}" class="foundation-logo">
            <div class="foundation-info">
              <div class="foundation-name dark:text-white">${fundacion.nombre}</div>
              <div class="foundation-location">
                <i class="fas fa-map-marker-alt mr-1"></i>
                ${fundacion.direccion}
                <span class="foundation-distance">${fundacion.distancia}</span>
              </div>
            </div>
          </div>
          <div class="flex justify-between items-center mt-4">
            <a href="tel:${fundacion.telefono}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">
              <i class="fas fa-phone mr-1"></i> Llamar
            </a>
            <a href="mailto:${fundacion.email}" class="text-gray-600 hover:text-gray-800 dark:text-gray-400">
              <i class="fas fa-envelope mr-1"></i> Email
            </a>
            <button class="text-green-600 hover:text-green-800 dark:text-green-400">
              <i class="fas fa-directions mr-1"></i> Cómo llegar
            </button>
          </div>
        </div>
      `).join('');
    }

    /************************************
     *  FUNCIONES DE MODAL Y FORMULARIOS
     ************************************/
    
    // Mostrar detalles de mascota en modal
    async function verMascota(id) {
      const mascota = allMascotas.find(m => m.id === id);
      if (!mascota) return;
      
      // Actualizar estadística de visitas
      userStats.visitas++;
      actualizarEstadisticas();
      
      // Actualizar título del modal
      document.getElementById('modalTitulo').textContent = `Adoptar a ${mascota.nombre}`;
      
      // Construir contenido del modal
      const modalContenido = document.getElementById('modalContenido');
      const edadTexto = getAgeText(mascota.edad_meses);
      const matchScore = calcularMatchScore(mascota);
      
      modalContenido.innerHTML = `
        <div class="pet-details-grid">
          <div>
            <img src="${mascota.imagen_url}" alt="${mascota.nombre}" class="pet-image-large">
          </div>
          <div class="pet-info dark:bg-slate-700">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Información de ${mascota.nombre}</h3>
            
            <div class="info-item dark:border-slate-600">
              <span class="info-label dark:text-gray-400">Especie:</span>
              <span class="info-value dark:text-white">${capitalizeFirst(mascota.especie)}</span>
            </div>
            
            <div class="info-item dark:border-slate-600">
              <span class="info-label dark:text-gray-400">Raza:</span>
              <span class="info-value dark:text-white">${mascota.raza || 'Mestizo'}</span>
            </div>
            
            <div class="info-item dark:border-slate-600">
              <span class="info-label dark:text-gray-400">Edad:</span>
              <span class="info-value dark:text-white">${edadTexto}</span>
            </div>
            
            <div class="info-item dark:border-slate-600">
              <span class="info-label dark:text-gray-400">Género:</span>
              <span class="info-value dark:text-white">${capitalizeFirst(mascota.genero)}</span>
            </div>
            
            <div class="info-item dark:border-slate-600">
              <span class="info-label dark:text-gray-400">Tamaño:</span>
              <span class="info-value dark:text-white">${capitalizeFirst(mascota.tamaño)}</span>
            </div>
            
            <div class="info-item dark:border-slate-600">
              <span class="info-label dark:text-gray-400">Fundación:</span>
              <span class="info-value dark:text-white">${mascota.fundacion}</span>
            </div>
            
            <div class="info-item dark:border-slate-600">
              <span class="info-label dark:text-gray-400">Estado de salud:</span>
              <span class="info-value dark:text-white">${mascota.salud || 'No especificado'}</span>
            </div>
            
            <div class="info-item dark:border-slate-600">
              <span class="info-label dark:text-gray-400">Compatibilidad:</span>
              <span class="info-value dark:text-white">
                ${matchScore}% 
                <span class="match-score">Excelente match</span>
              </span>
            </div>
          </div>
        </div>
        
        <div class="mb-6">
          <h4 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Descripción</h4>
          <p class="text-gray-600 dark:text-gray-400">${mascota.descripcion || 'No hay descripción disponible.'}</p>
        </div>
        
        ${mascota.personalidad && mascota.personalidad.length > 0 ? `
        <div class="mb-6">
          <h4 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Personalidad</h4>
          <div class="flex flex-wrap gap-2">
            ${mascota.personalidad.map(tag => `<span class="tag ${mascota.especie === 'perro' ? 'tag-dog' : mascota.especie === 'gato' ? 'tag-cat' : 'tag-other'}">${tag}</span>`).join('')}
          </div>
        </div>
        ` : ''}
        
        ${mascota.requisitos && mascota.requisitos.length > 0 ? `
        <div class="mb-6">
          <h4 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Requisitos de adopción</h4>
          <ul class="list-disc list-inside text-gray-600 dark:text-gray-400">
            ${mascota.requisitos.map(req => `<li>${req}</li>`).join('')}
          </ul>
        </div>
        ` : ''}
        
        <div class="flex gap-4 mb-6">
          <button class="flex-1 py-3 bg-indigo-100 text-indigo-700 rounded-lg font-medium hover:bg-indigo-200 transition-colors dark:bg-indigo-900 dark:text-indigo-300" onclick="compartirMascota(${mascota.id})">
            <i class="fas fa-share-alt mr-2"></i> Compartir
          </button>
          <button class="flex-1 py-3 bg-pink-100 text-pink-700 rounded-lg font-medium hover:bg-pink-200 transition-colors dark:bg-pink-900 dark:text-pink-300" onclick="toggleFavorite(${mascota.id})">
            <i class="fas fa-heart mr-2"></i> Favorito
          </button>
        </div>
        
        <div class="adoption-steps dark:bg-slate-700">
          <h4 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Proceso de adopción</h4>
          
          <div class="step">
            <div class="step-number">1</div>
            <div class="step-content">
              <p class="font-medium text-gray-800 dark:text-white">Completa el formulario</p>
              <p class="text-sm text-gray-600 dark:text-gray-400">Proporciona información sobre tu hogar y experiencia con mascotas</p>
            </div>
          </div>
          
          <div class="step">
            <div class="step-number">2</div>
            <div class="step-content">
              <p class="font-medium text-gray-800 dark:text-white">Entrevista con la fundación</p>
              <p class="text-sm text-gray-600 dark:text-gray-400">La fundación se pondrá en contacto para una entrevista telefónica o presencial</p>
            </div>
          </div>
          
          <div class="step">
            <div class="step-number">3</div>
            <div class="step-content">
              <p class="font-medium text-gray-800 dark:text-white">Visita de seguimiento</p>
              <p class="text-sm text-gray-600 dark:text-gray-400">En algunos casos, se realiza una visita a tu hogar para verificar las condiciones</p>
            </div>
          </div>
          
          <div class="step">
            <div class="step-number">4</div>
            <div class="step-content">
              <p class="font-medium text-gray-800 dark:text-white">Firma de contrato</p>
              <p class="text-sm text-gray-600 dark:text-gray-400">Firmas el contrato de adopción y te llevas a tu nuevo compañero a casa</p>
            </div>
          </div>
        </div>
        
        <div class="mt-8">
          <h4 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Solicitar adopción</h4>
          <form id="formAdopcion" class="space-y-4">
            <div class="form-group">
              <label class="form-label dark:text-gray-300" for="nombreSolicitante">Nombre completo</label>
              <input type="text" id="nombreSolicitante" class="form-input dark:bg-slate-700 dark:border-slate-600 dark:text-white" required>
            </div>
            
            <div class="form-group">
              <label class="form-label dark:text-gray-300" for="emailSolicitante">Correo electrónico</label>
              <input type="email" id="emailSolicitante" class="form-input dark:bg-slate-700 dark:border-slate-600 dark:text-white" required>
            </div>
            
            <div class="form-group">
              <label class="form-label dark:text-gray-300" for="telefonoSolicitante">Teléfono</label>
              <input type="tel" id="telefonoSolicitante" class="form-input dark:bg-slate-700 dark:border-slate-600 dark:text-white" required>
            </div>
            
            <div class="form-group">
              <label class="form-label dark:text-gray-300" for="direccionSolicitante">Dirección</label>
              <input type="text" id="direccionSolicitante" class="form-input dark:bg-slate-700 dark:border-slate-600 dark:text-white" required>
            </div>
            
            <div class="form-group">
              <label class="form-label dark:text-gray-300" for="experienciaMascotas">Experiencia previa con mascotas</label>
              <textarea id="experienciaMascotas" class="form-input form-textarea dark:bg-slate-700 dark:border-slate-600 dark:text-white" placeholder="Describe tu experiencia con mascotas, si has tenido antes, etc."></textarea>
            </div>
            
            <div class="form-group">
              <label class="form-label dark:text-gray-300" for="motivoAdopcion">¿Por qué quieres adoptar a ${mascota.nombre}?</label>
              <textarea id="motivoAdopcion" class="form-input form-textarea dark:bg-slate-700 dark:border-slate-600 dark:text-white" required placeholder="Explica por qué ${mascota.nombre} sería una buena adición a tu familia"></textarea>
            </div>
            
            <div class="flex justify-end gap-4 mt-6">
              <button type="button" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors dark:border-slate-600 dark:text-gray-300 dark:hover:bg-slate-700" onclick="cerrarModal()">Cancelar</button>
              <button type="submit" class="btn-primary px-6 py-3 rounded-lg font-medium">Enviar solicitud</button>
            </div>
          </form>
        </div>
      `;
      
      // Configurar el envío del formulario
      document.getElementById('formAdopcion').addEventListener('submit', function(e) {
        e.preventDefault();
        enviarSolicitudAdopcion(mascota.id);
      });
      
      // Mostrar el modal
      document.getElementById('modalMascota').style.display = 'block';
    }

    // Enviar solicitud de adopción
    async function enviarSolicitudAdopcion(mascotaId) {
      const mascota = allMascotas.find(m => m.id === mascotaId);
      const formData = {
        nombre: document.getElementById('nombreSolicitante').value,
        email: document.getElementById('emailSolicitante').value,
        telefono: document.getElementById('telefonoSolicitante').value,
        direccion: document.getElementById('direccionSolicitante').value,
        experiencia: document.getElementById('experienciaMascotas').value,
        motivo: document.getElementById('motivoAdopcion').value
      };
      
      try {
        // Enviar solicitud a Supabase
        const { data, error } = await supabaseClient
          .from('solicitudes_adopcion')
          .insert({
            mascota_id: mascotaId,
            usuario_id: currentUser.id,
            nombre_solicitante: formData.nombre,
            email_solicitante: formData.email,
            telefono_solicitante: formData.telefono,
            direccion_solicitante: formData.direccion,
            experiencia_mascotas: formData.experiencia,
            motivo_adopcion: formData.motivo,
            estado: 'pendiente'
          });
          
        if (error) throw error;
        
        // Actualizar estadísticas
        userStats.solicitudes++;
        actualizarEstadisticas();
        
        // Verificar logro
        verificarLogro('primera_solicitud');
        
        showNotification(`¡Solicitud enviada con éxito! La fundación ${mascota.fundacion} se pondrá en contacto contigo pronto.`, 'success');
        cerrarModal();
      } catch (error) {
        console.error('Error enviando solicitud:', error);
        showNotification('Error al enviar la solicitud. Inténtalo de nuevo.', 'error');
      }
    }

    // Compartir mascota
    function compartirMascota(mascotaId) {
      const mascota = allMascotas.find(m => m.id === mascotaId);
      if (!mascota) return;
      
      const texto = `¡Mira a ${mascota.nombre} en PetConnect! ${mascota.descripcion.substring(0, 100)}...`;
      const url = `${window.location.origin}/mascota.html?id=${mascotaId}`;
      
      // Opciones de compartir
      if (navigator.share) {
        navigator.share({
          title: `Adopta a ${mascota.nombre}`,
          text: texto,
          url: url
        }).then(() => {
          // Verificar logro después de compartir
          verificarLogro('compartir_perfil');
        });
      } else {
        // Fallback: copiar al portapapeles
        navigator.clipboard.writeText(url).then(() => {
          showNotification('Enlace copiado al portapapeles');
          // Verificar logro después de compartir
          verificarLogro('compartir_perfil');
        });
      }
    }

    // Cerrar modal
    function cerrarModal() {
      document.getElementById('modalMascota').style.display = 'none';
    }

    /************************************
     *  INICIALIZACIÓN Y EVENT LISTENERS
     ************************************/
    
    document.addEventListener('DOMContentLoaded', () => {
      // Inicializar modo oscuro
      inicializarModoOscuro();
      
      // Cargar usuario y datos
      cargarUsuario();
      
      // Configurar eventos de filtros
      document.getElementById('aplicarFiltros').addEventListener('click', filtrarMascotas);
      document.getElementById('limpiarFiltros').addEventListener('click', () => {
        document.getElementById('filtroEspecie').value = '';
        document.getElementById('filtroTamaño').value = '';
        document.getElementById('filtroEdad').value = '';
        document.getElementById('filtroGenero').value = '';
        document.getElementById('searchInput').value = '';
        filteredMascotas = [...allMascotas];
        mostrarMascotasPagina(1);
      });
      
      document.getElementById('resetBusqueda').addEventListener('click', () => {
        document.getElementById('filtroEspecie').value = '';
        document.getElementById('filtroTamaño').value = '';
        document.getElementById('filtroEdad').value = '';
        document.getElementById('filtroGenero').value = '';
        document.getElementById('searchInput').value = '';
        filteredMascotas = [...allMascotas];
        mostrarMascotasPagina(1);
      });
      
      // Búsqueda en tiempo real con debounce
      document.getElementById('searchInput').addEventListener('input', debounce(filtrarMascotas, 300));
      
      // Configurar paginación
      document.getElementById('prevPage').addEventListener('click', () => {
        if (currentPage > 1) mostrarMascotasPagina(currentPage - 1);
      });
      
      document.getElementById('nextPage').addEventListener('click', () => {
        const totalPages = Math.ceil(filteredMascotas.length / itemsPerPage);
        if (currentPage < totalPages) mostrarMascotasPagina(currentPage + 1);
      });
      
      // Configurar cierre del modal
      document.querySelector('.close-modal').addEventListener('click', cerrarModal);
      
      // Cerrar modal al hacer clic fuera de él
      window.addEventListener('click', (e) => {
        if (e.target === document.getElementById('modalMascota')) {
          cerrarModal();
        }
      });
      
      // Configurar enlace de favoritos
      document.getElementById('favoritesLink').addEventListener('click', (e) => {
        e.preventDefault();
        document.getElementById('filtroEspecie').value = '';
        document.getElementById('filtroTamaño').value = '';
        document.getElementById('filtroEdad').value = '';
        document.getElementById('filtroGenero').value = '';
        document.getElementById('searchInput').value = '';
        
        // Filtrar solo mascotas favoritas
        filteredMascotas = allMascotas.filter(m => userFavorites.includes(m.id));
        mostrarMascotasPagina(1);
        
        if (filteredMascotas.length === 0) {
          showNotification('No tienes mascotas en favoritos', 'info');
        }
      });
    });

    /************************************
     *  LOGOUT
     ************************************/
    document.getElementById("logoutBtn").addEventListener("click", async () => {
      await supabaseClient.auth.signOut();
      window.location.href = "login.html";
    });
  </script>

</body>
</html>