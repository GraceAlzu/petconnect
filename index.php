<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PetConnect — Conectando mascotas con familias amorosas</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
      font-family: 'Poppins', sans-serif;
      color: #334155;
      background-color: #ffffff;
    }
    
    .gradient-bg {
      background: linear-gradient(135deg, #ff98ee 0%, #8B5CF6 50%, #10B981 100%);
    }
    
    .section-title {
      position: relative;
      display: inline-block;
      margin-bottom: 1rem;
    }
    
    .section-title::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 0;
      width: 50%;
      height: 4px;
      background: linear-gradient(to right, var(--primary), var(--secondary));
      border-radius: 2px;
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
    
    .pet-image, .product-image {
      height: 200px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    
    .card:hover .pet-image,
    .card:hover .product-image {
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
    
    .btn-secondary {
      background: var(--secondary);
      color: white;
      transition: all 0.3s ease;
    }
    
    .btn-secondary:hover {
      background: #059669;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
    }
    
    .btn-accent {
      background: var(--accent);
      color: white;
      transition: all 0.3s ease;
    }
    
    .btn-accent:hover {
      background: #7C3AED;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(139, 92, 246, 0.3);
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
    
    .feature-icon {
      width: 70px;
      height: 70px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
    }
    
    .tab-active {
      background: var(--primary);
      color: white;
    }
    
    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      background: linear-gradient(to right, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .testimonial-card {
      background: #F8FAFC;
      border-radius: 12px;
      padding: 24px;
      border-left: 4px solid var(--primary);
    }
    
    .marketplace-badge {
      position: absolute;
      top: 12px;
      right: 12px;
      background: var(--secondary);
      color: white;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 600;
    }
    
    .filter-btn.active {
      background: var(--primary);
      color: white;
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

    .pet-details-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-bottom: 20px;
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

    /* Loader styles */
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

    .line-clamp-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    /* Estilos para productos del marketplace */
    .product-stock {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 2px 8px;
      border-radius: 12px;
      font-size: 0.75rem;
      font-weight: 600;
      background: #f0f9ff;
      color: #0369a1;
      border: 1px solid #e0f2fe;
    }

    .stock-low {
      background: #fef2f2;
      color: #dc2626;
      border-color: #fecaca;
    }

    .product-price {
      font-size: 1.5rem;
      font-weight: 800;
      background: linear-gradient(135deg, #7c3aed, #a78bfa);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
  </style>
</head>

<body class="min-h-screen">

  <!-- HEADER -->
  <header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center">
          <img src="logo3.png" alt="Particular" class="w-15 h-15">
        </div>
        <h1 class="text-2xl font-bold text-gray-800">PetConnect</h1>
      </div>

      <nav class="hidden md:flex gap-8">
        <a href="#" class="nav-link font-medium text-gray-700">Inicio</a>
        <a href="adoptar.php" class="nav-link font-medium text-gray-700">Adoptar</a>
        <a href="#marketplace" class="nav-link font-medium text-gray-700">Marketplace</a>
        <a href="#fundaciones" class="nav-link font-medium text-gray-700">Fundaciones</a>
        <a href="#" class="nav-link font-medium text-gray-700">Blog</a>
      </nav>

      <div class="flex items-center gap-4">
        <div class="hidden md:flex gap-4">
          <a href="login.php" class="px-4 py-2 text-gray-700 font-medium hover:text-indigo-600 transition-colors">Iniciar sesión</a>
          <a href="register.php" class="btn-primary px-4 py-2 rounded-lg font-medium">Registrarse</a>
        </div>
        <button class="md:hidden text-gray-700">
          <i class="fas fa-bars text-xl"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- HERO SECTION -->
  <section class="gradient-bg text-white py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div>
          <h1 class="text-4xl md:text-5xl font-bold mb-6">Conectamos mascotas con familias amorosas</h1>
          <p class="text-xl mb-8 opacity-90">PetConnect es la plataforma integral para la adopción de mascotas. Encuentra a tu compañero ideal, descubre productos en nuestro marketplace y apoya a fundaciones animalistas.</p>
          <div class="flex flex-wrap gap-4">
            <a href="adoptar.php" class="btn-secondary px-6 py-3 rounded-lg font-medium">Adoptar una mascota</a>
            <a href="#marketplace" class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-medium hover:bg-gray-100 transition-all">Explorar marketplace</a>
          </div>
        </div>
        <div class="relative">
          <img src="https://images.unsplash.com/photo-1450778869180-41d0601e046e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1150&q=80" 
               alt="Familia con mascota" 
               class="rounded-2xl shadow-2xl">
        </div>
      </div>
    </div>
  </section>

  <!-- STATS SECTION -->
  <section class="bg-white py-12">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        <div>
          <div class="stat-number" id="totalMascotas">0</div>
          <p class="text-gray-600">Mascotas en adopción</p>
        </div>
        <div>
          <div class="stat-number" id="totalFundaciones">120+</div>
          <p class="text-gray-600">Fundaciones aliadas</p>
        </div>
        <div>
          <div class="stat-number" id="totalProductos">0</div>
          <p class="text-gray-600">Productos en marketplace</p>
        </div>
        <div>
          <div class="stat-number">98%</div>
          <p class="text-gray-600">Tasa de adopciones exitosas</p>
        </div>
      </div>
    </div>
  </section>

  <!-- HOW IT WORKS -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-center text-gray-800 mb-2 section-title mx-auto">¿Cómo funciona PetConnect?</h2>
      <p class="text-gray-600 text-center mb-12 max-w-2xl mx-auto">Una plataforma simple e intuitiva para adoptantes, fundaciones y emprendedores del mundo mascota</p>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="text-center p-6">
          <div class="feature-icon bg-indigo-100 text-indigo-600 mx-auto">
            <i class="fas fa-search text-2xl"></i>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 mb-3">1. Encuentra</h3>
          <p class="text-gray-600">Busca entre miles de mascotas disponibles para adopción o productos en nuestro marketplace.</p>
        </div>
        
        <div class="text-center p-6">
          <div class="feature-icon bg-green-100 text-green-600 mx-auto">
            <i class="fas fa-handshake text-2xl"></i>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 mb-3">2. Conecta</h3>
          <p class="text-gray-600">Contacta directamente con fundaciones o vendedores verificados para coordinar la adopción o compra.</p>
        </div>
        
        <div class="text-center p-6">
          <div class="feature-icon bg-purple-100 text-purple-600 mx-auto">
            <i class="fas fa-home text-2xl"></i>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 mb-3">3. Disfruta</h3>
          <p class="text-gray-600">Dale un hogar a una mascota necesitada o disfruta de productos de calidad para tu compañero.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ADOPT SECTION -->
  <section id="adopta" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-gray-800 mb-2 section-title">Mascotas en adopción</h2>
      <p class="text-gray-600 mb-8">Encuentra a tu compañero ideal entre estas mascotas que buscan un hogar</p>

      <!-- FILTROS -->
      <div class="flex flex-wrap gap-4 mb-8">
        <button data-filter="todos" class="filter-btn active px-4 py-2 bg-gray-100 text-gray-700 rounded-lg transition-all">Todos</button>
        <button data-filter="perro" class="filter-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg transition-all">Perros</button>
        <button data-filter="gato" class="filter-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg transition-all">Gatos</button>
        <button data-filter="otro" class="filter-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg transition-all">Otros</button>
      </div>

      <!-- CONTENEDOR MASCOTAS -->
      <div id="loaderMascotas" class="text-center py-10">
        <div class="loader mx-auto"></div>
        <p class="mt-4 text-gray-600">Cargando mascotas disponibles...</p>
      </div>
      <div id="listaMascotas" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 hidden">
        <!-- Mascotas se cargan dinámicamente -->
      </div>
      <div id="noResultsMascotas" class="text-center py-10 hidden">
        <i class="fas fa-paw text-4xl text-gray-300 mb-3"></i>
        <p class="text-xl text-gray-600">No se encontraron mascotas con los filtros seleccionados.</p>
        <p class="text-gray-500 mt-2">Prueba con otros filtros o visita nuestra sección completa de adopción</p>
        <a href="adoptar.php" class="btn-primary px-6 py-3 rounded-lg font-medium mt-4 inline-block">Ver todas las mascotas</a>
      </div>
      
      <div class="text-center mt-10">
        <a href="adoptar.php" class="btn-primary px-6 py-3 rounded-lg font-medium">Ver todas las mascotas</a>
      </div>
    </div>
  </section>

  <!-- MARKETPLACE SECTION -->
  <section id="marketplace" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-gray-800 mb-2 section-title">Marketplace</h2>
      <p class="text-gray-600 mb-8">Descubre productos de calidad para tu mascota y apoya a emprendedores locales</p>

      <!-- CATEGORÍAS MARKETPLACE -->
      <div class="flex flex-wrap gap-4 mb-8">
        <button data-filter="" class="filter-btn active px-4 py-2 bg-gray-100 text-gray-700 rounded-lg transition-all">Todos</button>
        <button data-filter="1" class="filter-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg transition-all">Alimentos</button>
        <button data-filter="2" class="filter-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg transition-all">Juguetes</button>
        <button data-filter="3" class="filter-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg transition-all">Accesorios</button>
        <button data-filter="4" class="filter-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg transition-all">Ropa</button>
        <button data-filter="5" class="filter-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg transition-all">Salud</button>
      </div>

      <!-- CONTENEDOR PRODUCTOS -->
      <div id="loaderProductos" class="text-center py-10">
        <div class="loader mx-auto"></div>
        <p class="mt-4 text-gray-600">Cargando productos...</p>
      </div>
      <div id="listaProductos" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 hidden">
        <!-- Productos se cargan dinámicamente -->
      </div>
      <div id="noResultsProductos" class="text-center py-10 hidden">
        <p class="text-xl text-gray-600">No se encontraron productos con los filtros seleccionados.</p>
      </div>
      
      <div class="text-center mt-10">
        <a href="marketplace.php" class="btn-accent px-6 py-3 rounded-lg font-medium">Explorar marketplace completo</a>
      </div>
    </div>
  </section>

  <!-- FUNDACIONES SECTION -->
  <section id="fundaciones" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-gray-800 mb-2 section-title">Fundaciones aliadas</h2>
      <p class="text-gray-600 mb-8">Conoce y apoya a las organizaciones que trabajan incansablemente por el bienestar animal</p>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div class="card bg-white p-6 text-center">
          <div class="w-20 h-20 rounded-full bg-indigo-100 flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-heart text-indigo-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 mb-2">Patitas Felices</h3>
          <p class="text-gray-600 mb-4">Organización sin fines de lucro dedicada al rescate y rehabilitación de perros y gatos abandonados.</p>
          <a href="#" class="text-indigo-600 font-medium hover:text-indigo-800 transition-colors">Conocer más</a>
        </div>
        
        <div class="card bg-white p-6 text-center">
          <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-paw text-green-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 mb-2">Amigos Peludos</h3>
          <p class="text-gray-600 mb-4">Trabajamos para encontrar hogares responsables para mascotas en situación de calle.</p>
          <a href="#" class="text-indigo-600 font-medium hover:text-indigo-800 transition-colors">Conocer más</a>
        </div>
        
        <div class="card bg-white p-6 text-center">
          <div class="w-20 h-20 rounded-full bg-purple-100 flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-home text-purple-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 mb-2">Hogar Animal</h3>
          <p class="text-gray-600 mb-4">Refugio que brinda cuidado temporal y permanente a animales en situación de vulnerabilidad.</p>
          <a href="#" class="text-indigo-600 font-medium hover:text-indigo-800 transition-colors">Conocer más</a>
        </div>
      </div>
      
      <div class="text-center mt-10">
        <a href="#" class="btn-secondary px-6 py-3 rounded-lg font-medium">Ver todas las fundaciones</a>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-center text-gray-800 mb-2 section-title mx-auto">Historias de éxito</h2>
      <p class="text-gray-600 text-center mb-12 max-w-2xl mx-auto">Conoce las experiencias de familias que han encontrado a su compañero ideal</p>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="testimonial-card">
          <div class="flex items-center mb-4">
            <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center mr-4">
              <span class="text-indigo-600 font-semibold">ML</span>
            </div>
            <div>
              <h4 class="font-semibold text-gray-800">María López</h4>
              <p class="text-gray-500 text-sm">Adoptó a "Luna" hace 6 meses</p>
            </div>
          </div>
          <p class="text-gray-600">"El proceso de adopción fue muy sencillo y profesional. Luna llegó a nuestra familia y ha cambiado completamente nuestra vida. Es increíblemente cariñosa y se adaptó rápidamente a nuestro hogar."</p>
        </div>
        
        <div class="testimonial-card">
          <div class="flex items-center mb-4">
            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center mr-4">
              <span class="text-green-600 font-semibold">CR</span>
            </div>
            <div>
              <h4 class="font-semibold text-gray-800">Carlos Rodríguez</h4>
              <p class="text-gray-500 text-sm">Adoptó a "Max" hace 1 año</p>
            </div>
          </div>
          <p class="text-gray-600">"No podríamos estar más felices con nuestra decisión de adoptar a Max. El equipo de PetConnect nos guió en todo el proceso y nos brindó todo el apoyo necesario. Max es ahora un miembro más de nuestra familia."</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA SECTION -->
  <section class="gradient-bg py-16 text-white text-center">
    <div class="max-w-4xl mx-auto px-4">
      <h2 class="text-3xl font-bold mb-6">¿Listo para encontrar a tu compañero ideal?</h2>
      <p class="text-xl mb-8 opacity-90">Únete a nuestra comunidad y descubre cómo PetConnect puede ayudarte a adoptar, comprar productos o apoyar a fundaciones animalistas.</p>
      <div class="flex flex-wrap gap-4 justify-center">
        <a href="register.php" class="btn-primary px-6 py-3 rounded-lg font-medium bg-white text-indigo-600 hover:bg-gray-100">Crear cuenta gratuita</a>
        <a href="#fundaciones" class="bg-transparent border border-white px-6 py-3 rounded-lg font-medium hover:bg-white/10 transition-all">Conocer fundaciones</a>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-gray-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center">
              <span class="text-white text-lg">
                <img src="logo3.png" class="w-15 h-15">
              </span>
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
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Inicio</a></li>
            <li><a href="adoptar.php" class="text-gray-400 hover:text-white transition-colors">Adoptar</a></li>
            <li><a href="#marketplace" class="text-gray-400 hover:text-white transition-colors">Marketplace</a></li>
            <li><a href="#fundaciones" class="text-gray-400 hover:text-white transition-colors">Fundaciones</a></li>
          </ul>
        </div>
        
        <div>
          <h3 class="font-semibold text-lg mb-4">Recursos</h3>
          <ul class="space-y-2">
            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Blog</a></li>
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
    <div class="modal-content">
      <div class="modal-header">
        <h2 id="modalTitulo" class="text-2xl font-bold text-gray-800">Detalles de la Mascota</h2>
        <button class="close-modal">&times;</button>
      </div>
      <div class="modal-body">
        <div id="modalContenido">
          <!-- Contenido se llena dinámicamente con JavaScript -->
        </div>
      </div>
    </div>
  </div>

  <script>
    // Configuración de Supabase
    const supabaseClient = supabase.createClient(
      "https://nzivxplcmbswmdcvtxha.supabase.co",
      "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o"
    );

    // Detectar si el usuario está logueado (via PHP)
    const usuarioLogeado = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

    // Variables globales
    let mascotasData = [];
    let productosData = [];
    let isLoading = false;

    // Función para construir URL de imagen correctamente
    function construirImagenUrl(imagenUrl) {
      if (!imagenUrl) {
        return "https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80";
      }
      
      // Diferentes formatos que puede tener la URL
      // 1. Si ya es una URL completa
      if (imagenUrl.startsWith('http')) {
        return imagenUrl;
      }
      
      // 2. Si es una ruta de Supabase Storage
      // Intentar diferentes formatos comunes
      const formatos = [
        // Formato con bucket 'mascotas'
        `https://nzivxplcmbswmdcvtxha.supabase.co/storage/v1/object/public/mascotas/${imagenUrl}`,
        // Formato con bucket 'mascotas-photos'
        `https://nzivxplcmbswmdcvtxha.supabase.co/storage/v1/object/public/mascotas-photos/${imagenUrl}`,
        // Formato con bucket 'images'
        `https://nzivxplcmbswmdcvtxha.supabase.co/storage/v1/object/public/images/${imagenUrl}`,
        // Formato con bucket 'petconnect'
        `https://nzivxplcmbswmdcvtxha.supabase.co/storage/v1/object/public/petconnect/${imagenUrl}`
      ];
      
      // Devolver el primer formato como intento, el navegador mostrará el fallback si falla
      return formatos[0];
    }

    // Función para cargar mascotas desde Supabase
    async function cargarMascotasDesdeSupabase() {
      try {
        console.log("🔄 Cargando mascotas desde Supabase...");
        
        const { data: mascotas, error } = await supabaseClient
          .from("mascotas")
          .select(`
            *,
            fundacion:usuario_id (
              nombre,
              nombre_organizacion,
              email,
              telefono
            )
          `)
          .eq("estado", "disponible")
          .order("fecha_publicacion", { ascending: false })
          .limit(8);

        if (error) {
          console.error("❌ Error cargando mascotas:", error);
          mostrarMascotas([]);
          return;
        }

        console.log("✅ Mascotas cargadas:", mascotas);
        console.log("📸 Datos de imagen_url de la primera mascota:", mascotas[0]?.imagen_url);
        
        mascotasData = mascotas || [];
        
        // Actualizar contador de mascotas
        document.getElementById('totalMascotas').textContent = mascotasData.length;
        
        mostrarMascotas(mascotasData);
        
      } catch (error) {
        console.error("Error inesperado cargando mascotas:", error);
        mostrarMascotas([]);
      }
    }

    // Función para mostrar mascotas en la interfaz
    function mostrarMascotas(mascotas) {
      const contenedor = document.getElementById('listaMascotas');
      const loader = document.getElementById('loaderMascotas');
      const noResults = document.getElementById('noResultsMascotas');
      
      // Ocultar loader
      if (loader) loader.classList.add('hidden');
      
      if (!mascotas || mascotas.length === 0) {
        if (noResults) noResults.classList.remove('hidden');
        if (contenedor) contenedor.classList.add('hidden');
        return;
      }
      
      if (noResults) noResults.classList.add('hidden');
      if (contenedor) contenedor.classList.remove('hidden');
      
      contenedor.innerHTML = mascotas.map(mascota => {
        // Construir URL de imagen usando la función mejorada
        const imageUrl = construirImagenUrl(mascota.imagen_url);
        
        // Convertir edad_meses a texto
        const edadTexto = mascota.edad_meses >= 12 
          ? `${Math.floor(mascota.edad_meses / 12)} años` 
          : `${mascota.edad_meses} meses`;
        
        // Determinar especie para clase CSS
        const especie = mascota.especie?.toLowerCase() || 'otro';
        const tagClass = especie === 'perro' ? 'tag-dog' : 
                        especie === 'gato' ? 'tag-cat' : 'tag-other';
        
        // Obtener nombre de la fundación
        const fundacionNombre = mascota.fundacion?.nombre_organizacion || 
                               mascota.fundacion?.nombre || 
                               'Fundación asociada';
        
        return `
          <div class="card bg-white">
            <div class="relative overflow-hidden">
              <img src="${imageUrl}" 
                   alt="${mascota.nombre}" 
                   class="pet-image w-full"
                   loading="lazy"
                   onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'">
              <span class="tag ${tagClass} absolute top-3 left-3">
                ${mascota.especie || 'Mascota'}
              </span>
            </div>
            <div class="p-5">
              <h3 class="text-xl font-bold text-gray-800 mb-2">${mascota.nombre}</h3>
              <div class="flex justify-between text-sm text-gray-600 mb-3">
                <span>${mascota.raza || 'Sin raza específica'}</span>
                <span>${edadTexto}</span>
              </div>
              <p class="text-sm text-gray-600 mb-4 line-clamp-2">${mascota.descripcion || 'Sin descripción disponible.'}</p>
              <div class="flex justify-between items-center">
                <span class="text-sm font-semibold ${mascota.sexo === 'macho' ? 'text-blue-600' : 'text-pink-600'}">
                  ${mascota.sexo === 'macho' ? '♂ Macho' : '♀ Hembra'}
                </span>
                <button class="btn-primary px-4 py-2 rounded-lg text-sm font-medium" onclick="verMascota('${mascota.id}')">
                  Conocer más
                </button>
              </div>
              <div class="mt-3 text-xs text-gray-500">
                <i class="fas fa-home mr-1"></i> ${fundacionNombre}
              </div>
              ${mascota.ubicacion ? `
                <div class="mt-2 text-xs text-gray-500">
                  <i class="fas fa-map-marker-alt mr-1"></i> ${mascota.ubicacion}
                </div>
              ` : ''}
            </div>
          </div>
        `;
      }).join('');
    }

    // Función para filtrar mascotas por especie
    function filtrarMascotas(especie) {
      if (isLoading || !mascotasData.length) return;
      
      isLoading = true;
      
      // Actualizar botones activos
      document.querySelectorAll('#adopta .filter-btn').forEach(btn => {
        btn.classList.remove('active');
      });
      event.target.classList.add('active');
      
      setTimeout(() => {
        if (especie === 'todos') {
          mostrarMascotas(mascotasData);
        } else {
          const mascotasFiltradas = mascotasData.filter(mascota => 
            mascota.especie?.toLowerCase() === especie
          );
          mostrarMascotas(mascotasFiltradas);
        }
        
        isLoading = false;
      }, 300);
    }

    // Función para mostrar detalles de una mascota
    async function verMascota(id) {
      try {
        console.log(`🔍 Cargando detalles de mascota ID: ${id}`);
        
        const { data: mascota, error } = await supabaseClient
          .from("mascotas")
          .select(`
            *,
            fundacion:usuario_id (
              nombre,
              nombre_organizacion,
              email,
              telefono,
              comuna,
              region
            )
          `)
          .eq("id", id)
          .single();

        if (error || !mascota) {
          console.error("Error cargando mascota:", error);
          alert("No se pudo cargar la información de la mascota");
          return;
        }
        
        console.log("✅ Mascota cargada:", mascota);
        
        document.getElementById('modalTitulo').textContent = `Adoptar a ${mascota.nombre}`;
        
        // Construir URL de imagen usando la función mejorada
        const imageUrl = construirImagenUrl(mascota.imagen_url);
        
        // Convertir edad_meses a texto
        const edadTexto = mascota.edad_meses >= 12 
          ? `${Math.floor(mascota.edad_meses / 12)} años` 
          : `${mascota.edad_meses} meses`;
        
        // Convertir personalidad de string a array si es necesario
        let personalidadArray = [];
        try {
          if (mascota.personalidad) {
            personalidadArray = Array.isArray(mascota.personalidad) 
              ? mascota.personalidad 
              : JSON.parse(mascota.personalidad);
          }
        } catch (e) {
          personalidadArray = mascota.personalidad?.split(',') || [];
        }
        
        // Convertir requisitos de string a array si es necesario
        let requisitosArray = [];
        try {
          if (mascota.requisitos) {
            requisitosArray = Array.isArray(mascota.requisitos) 
              ? mascota.requisitos 
              : JSON.parse(mascota.requisitos);
          }
        } catch (e) {
          requisitosArray = mascota.requisitos?.split(',') || [];
        }
        
        // Determinar especie para clase CSS
        const especie = mascota.especie?.toLowerCase() || 'otro';
        const tagClass = especie === 'perro' ? 'tag-dog' : 
                        especie === 'gato' ? 'tag-cat' : 'tag-other';
        
        const modalContenido = document.getElementById('modalContenido');
        modalContenido.innerHTML = `
          <div class="pet-details-grid">
            <div>
              <img src="${imageUrl}" alt="${mascota.nombre}" class="pet-image-large"
                   onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'">
            </div>
            <div class="pet-info">
              <h3 class="text-xl font-bold text-gray-800 mb-4">Información de ${mascota.nombre}</h3>
              
              <div class="info-item">
                <span class="info-label">Especie:</span>
                <span class="info-value">${mascota.especie || 'No especificada'}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Raza:</span>
                <span class="info-value">${mascota.raza || 'Sin raza específica'}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Edad:</span>
                <span class="info-value">${edadTexto}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Género:</span>
                <span class="info-value">${mascota.sexo === 'macho' ? 'Macho' : 'Hembra'}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Tamaño:</span>
                <span class="info-value">${mascota.tamaño || 'No especificado'}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Fundación:</span>
                <span class="info-value">${mascota.fundacion?.nombre_organizacion || mascota.fundacion?.nombre || 'No disponible'}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Ubicación:</span>
                <span class="info-value">${mascota.ubicacion || 'No especificada'}</span>
              </div>
              
              <div class="info-item">
                <span class="info-label">Estado de salud:</span>
                <span class="info-value">${mascota.salud || 'No especificado'}</span>
              </div>
            </div>
          </div>
          
          <div class="mb-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-2">Descripción</h4>
            <p class="text-gray-600">${mascota.descripcion || 'Sin descripción disponible.'}</p>
          </div>
          
          ${personalidadArray.length > 0 ? `
            <div class="mb-6">
              <h4 class="text-lg font-semibold text-gray-800 mb-2">Personalidad</h4>
              <div class="flex flex-wrap gap-2">
                ${personalidadArray.map(tag => `<span class="tag ${tagClass}">${tag.trim()}</span>`).join('')}
              </div>
            </div>
          ` : ''}
          
          ${requisitosArray.length > 0 ? `
            <div class="mb-6">
              <h4 class="text-lg font-semibold text-gray-800 mb-2">Requisitos de adopción</h4>
              <ul class="list-disc list-inside text-gray-600">
                ${requisitosArray.map(req => `<li>${req.trim()}</li>`).join('')}
              </ul>
            </div>
          ` : ''}
          
          ${mascota.fundacion ? `
            <div class="mb-6 p-4 bg-blue-50 rounded-lg">
              <h4 class="text-lg font-semibold text-gray-800 mb-2">Información de la fundación</h4>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div class="text-sm">
                  <span class="font-medium text-gray-700">Nombre:</span>
                  <span class="text-gray-600 ml-2">${mascota.fundacion.nombre_organizacion || mascota.fundacion.nombre}</span>
                </div>
                ${mascota.fundacion.email ? `
                  <div class="text-sm">
                    <span class="font-medium text-gray-700">Email:</span>
                    <span class="text-gray-600 ml-2">${mascota.fundacion.email}</span>
                  </div>
                ` : ''}
                ${mascota.fundacion.telefono ? `
                  <div class="text-sm">
                    <span class="font-medium text-gray-700">Teléfono:</span>
                    <span class="text-gray-600 ml-2">${mascota.fundacion.telefono}</span>
                  </div>
                ` : ''}
                ${mascota.fundacion.comuna ? `
                  <div class="text-sm">
                    <span class="font-medium text-gray-700">Ubicación:</span>
                    <span class="text-gray-600 ml-2">${mascota.fundacion.comuna}${mascota.fundacion.region ? `, ${mascota.fundacion.region}` : ''}</span>
                  </div>
                ` : ''}
              </div>
            </div>
          ` : ''}
          
          <div class="adoption-steps">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Proceso de adopción</h4>
            
            <div class="step">
              <div class="step-number">1</div>
              <div class="step-content">
                <p class="font-medium text-gray-800">Regístrate o inicia sesión</p>
                <p class="text-sm text-gray-600">Crea una cuenta en PetConnect o accede a tu cuenta existente</p>
              </div>
            </div>
            
            <div class="step">
              <div class="step-number">2</div>
              <div class="step-content">
                <p class="font-medium text-gray-800">Completa el formulario</p>
                <p class="text-sm text-gray-600">Proporciona información sobre tu hogar y experiencia con mascotas</p>
              </div>
            </div>
            
            <div class="step">
              <div class="step-number">3</div>
              <div class="step-content">
                <p class="font-medium text-gray-800">Entrevista con la fundación</p>
                <p class="text-sm text-gray-600">La fundación se pondrá en contacto para una entrevista telefónica o presencial</p>
              </div>
            </div>
            
            <div class="step">
              <div class="step-number">4</div>
              <div class="step-content">
                <p class="font-medium text-gray-800">Lleva a casa a tu nuevo compañero</p>
                <p class="text-sm text-gray-600">Firma el contrato de adopción y lleva a tu nuevo compañero a casa</p>
              </div>
            </div>
          </div>
          
          <div class="mt-8 text-center bg-indigo-50 p-6 rounded-lg">
            <h4 class="text-xl font-semibold text-gray-800 mb-3">¿Te gustaría adoptar a ${mascota.nombre}?</h4>
            <p class="text-gray-600 mb-6">Regístrate o inicia sesión para comenzar el proceso de adopción</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
              ${usuarioLogeado ? `
                <a href="dashboard.php#solicitarAdopcion?mascota_id=${mascota.id}" class="btn-primary px-6 py-3 rounded-lg font-medium">
                  Solicitar adopción
                </a>
              ` : `
                <a href="register.php" class="btn-primary px-6 py-3 rounded-lg font-medium">Crear cuenta</a>
                <a href="login.php" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">Iniciar sesión</a>
              `}
            </div>
            <p class="text-sm text-gray-500 mt-4">Es rápido, fácil y completamente gratuito</p>
          </div>
        `;
        
        document.getElementById('modalMascota').style.display = 'block';
        
      } catch (error) {
        console.error("Error al mostrar mascota:", error);
        alert("Ocurrió un error al cargar la información de la mascota");
      }
    }

    // Función para cargar productos desde Supabase
    async function cargarProductosDesdeSupabase() {
      try {
        const { data, error } = await supabaseClient
          .from("productos")
          .select("*")
          .eq("estado", "activo")
          .order("created_at", { ascending: false })
          .limit(8);

        if (error) {
          console.error("Error cargando productos:", error);
          mostrarProductos([]);
          return;
        }

        productosData = data || [];
        
        // Actualizar contador de productos
        document.getElementById('totalProductos').textContent = productosData.length;
        
        mostrarProductos(productosData);
        
      } catch (error) {
        console.error("Error inesperado:", error);
        mostrarProductos([]);
      }
    }

    // Función para mostrar productos en la interfaz
    function mostrarProductos(productos) {
      const contenedor = document.getElementById('listaProductos');
      const loader = document.getElementById('loaderProductos');
      const noResults = document.getElementById('noResultsProductos');
      
      // Ocultar loader
      if (loader) loader.classList.add('hidden');
      
      if (!productos || productos.length === 0) {
        if (noResults) noResults.classList.remove('hidden');
        if (contenedor) contenedor.classList.add('hidden');
        return;
      }
      
      if (noResults) noResults.classList.add('hidden');
      if (contenedor) contenedor.classList.remove('hidden');
      
      contenedor.innerHTML = productos.map(producto => {
        // Construir URL de imagen
        let imageUrl = "https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80";
        
        if (producto.imagen_url) {
          const ruta = producto.imagen_url.startsWith("/") ? producto.imagen_url : "/" + producto.imagen_url;
          imageUrl = `https://nzivxplcmbswmdcvtxha.supabase.co/storage/v1/object/public/productos-photos${ruta}`;
        }
        
        // Determinar clase de stock
        const stockClass = producto.stock < 5 ? "stock-low" : "";
        const stockIcon = producto.stock < 5 ? "fa-exclamation-triangle" : "fa-cube";
        
        return `
          <div class="card bg-white">
            <div class="relative overflow-hidden">
              <img src="${imageUrl}" 
                   alt="${producto.nombre}" 
                   class="product-image w-full"
                   onerror="this.src='https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'">
              <span class="marketplace-badge">Marketplace</span>
            </div>
            <div class="p-5">
              <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-1" title="${producto.nombre}">${producto.nombre}</h3>
              
              <div class="flex items-center justify-between mb-2">
                <div class="product-price">$${Number(producto.precio).toLocaleString()}</div>
                <span class="product-stock ${stockClass}">
                  <i class="fas ${stockIcon} text-xs"></i>
                  ${producto.stock} ${producto.stock === 1 ? 'unidad' : 'unidades'}
                </span>
              </div>
              
              <p class="text-sm text-gray-600 mb-4 line-clamp-2">${producto.descripcion || 'Sin descripción disponible.'}</p>
              
              <div class="flex justify-between items-center">
                ${producto.marca ? `
                  <span class="text-sm text-gray-500">
                    <i class="fas fa-tag mr-1"></i>${producto.marca}
                  </span>
                ` : ''}
                
                <button class="btn-accent px-4 py-2 rounded-lg text-sm font-medium btn-comprar"
                        data-id="${producto.id}">
                  <i class="fas fa-shopping-cart mr-1"></i>Comprar
                </button>
              </div>
              
              <div class="mt-3 text-xs text-gray-500">
                <i class="fas fa-box mr-1"></i>Disponible
              </div>
            </div>
          </div>
        `;
      }).join('');
    }

    // Función para filtrar productos por categoría
    function filtrarProductos(categoriaId) {
      if (isLoading || !productosData.length) return;
      
      isLoading = true;
      
      // Actualizar botones activos
      document.querySelectorAll('#marketplace .filter-btn').forEach(btn => {
        btn.classList.remove('active');
      });
      event.target.classList.add('active');
      
      setTimeout(() => {
        if (!categoriaId) {
          mostrarProductos(productosData);
        } else {
          const productosFiltrados = productosData.filter(producto => 
            producto.categoria_id == categoriaId
          );
          mostrarProductos(productosFiltrados);
        }
        
        isLoading = false;
      }, 300);
    }

    // Función para cerrar el modal
    function cerrarModal() {
      document.getElementById('modalMascota').style.display = 'none';
    }

    // Delegación para manejar el botón Comprar
    document.addEventListener("click", function (e) {
      if (e.target.closest(".btn-comprar")) {

        if (!usuarioLogeado) {
          // Usuario NO logueado → Redirigir al login
          window.location.href = "login.php";
          return;
        }

        // Usuario logueado → procesar compra
        const id = e.target.closest(".btn-comprar").dataset.id;

        // Aquí iría tu flujo de carrito / detalle
        console.log("Comprar producto con ID:", id);
        alert("Aquí puedes abrir el detalle de compra");
      }
    });

    // Inicializar la página
    document.addEventListener('DOMContentLoaded', () => {
      // Cargar mascotas desde Supabase
      cargarMascotasDesdeSupabase();
      
      // Cargar productos desde Supabase
      cargarProductosDesdeSupabase();
      
      // Configurar cierre del modal
      document.querySelector('.close-modal').addEventListener('click', cerrarModal);
      
      // Cerrar modal al hacer clic fuera de él
      window.addEventListener('click', (e) => {
        if (e.target === document.getElementById('modalMascota')) {
          cerrarModal();
        }
      });

      // Configurar eventos de filtrado con delegación
      document.getElementById('adopta').addEventListener('click', (e) => {
        if (e.target.classList.contains('filter-btn')) {
          const especie = e.target.getAttribute('data-filter');
          filtrarMascotas(especie);
        }
      });

      document.getElementById('marketplace').addEventListener('click', (e) => {
        if (e.target.classList.contains('filter-btn')) {
          const categoria = e.target.getAttribute('data-filter');
          filtrarProductos(categoria);
        }
      });
    });
  </script>
  
</body>
</html>