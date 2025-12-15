<?php
session_start();

// DESACTIVAR CACHÉ
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// BLOQUEAR ACCESO SIN LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// DEFINIR DASHBOARD LINK SEGÚN TIPO DE USUARIO
$dashboardLink = ($_SESSION['tipo_usuario'] === 'fundacion')
    ? 'dashboard_fundacion.php'
    : 'dashboard.php';

require_once "db_config.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Tienda PetConnect</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    min-height: 100vh;
}

/* TARJETAS MEJORADAS */
.card {
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 20px;
    overflow: hidden;
    background: white;
    border: 1px solid #f3e8ff;
    position: relative;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 50px rgba(124, 58, 237, 0.15);
    border-color: #c4b5fd;
}

.card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #7c3aed, #a78bfa);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.card:hover::before {
    opacity: 1;
}

.product-img {
    background: linear-gradient(135deg, #f3e8ff, #ede9fe);
    height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.product-img img {
    transition: transform 0.7s ease;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.card:hover .product-img img {
    transform: scale(1.05);
}

/* ETIQUETAS MEJORADAS */
.tag-user {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    color: #1e40af;
    font-size: 0.75rem;
    padding: 4px 12px;
    border-radius: 16px;
    border: 1px solid #dbeafe;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-bottom: 8px;
    font-weight: 500;
}

.tag-user i {
    font-size: 0.65rem;
}

/* BUSCADOR MEJORADO */
.search-box {
    position: relative;
}
.search-box i {
    position: absolute;
    top: 50%; 
    left: 18px;
    transform: translateY(-50%);
    color: #7c3aed;
    z-index: 10;
}
.search-box input {
    padding-left: 48px;
    border: 2px solid #e2e8f0;
    background: white;
    border-radius: 14px;
    font-size: 16px;
    height: 56px;
    transition: all 0.3s ease;
}
.search-box input:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
    outline: none;
}

/* SELECTS MEJORADOS */
.select-modern {
    border: 2px solid #e2e8f0;
    background: white;
    border-radius: 14px;
    padding: 14px 16px;
    font-size: 15px;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%237c3aed'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    background-size: 18px;
    transition: all 0.3s ease;
}

.select-modern:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
    outline: none;
}

/* BOTONES MEJORADOS */
.btn-primary {
    background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);
    color: white;
    font-weight: 600;
    padding: 14px 28px;
    border-radius: 14px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
    position: relative;
    overflow: hidden;
    border: none;
    cursor: pointer;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(124, 58, 237, 0.4);
}

.btn-primary::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.6s ease;
}

.btn-primary:hover::before {
    left: 100%;
}

.btn-secondary {
    background: linear-gradient(135deg, #f3e8ff 0%, #ede9fe 100%);
    color: #7c3aed;
    border: 2px solid #ddd6fe;
    font-weight: 600;
    padding: 14px 28px;
    border-radius: 14px;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #ede9fe 0%, #e9d5ff 100%);
    border-color: #7c3aed;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.15);
}

/* HERO MEJORADO */
.hero-section {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.9) 0%, rgba(139, 92, 246, 0.85) 100%);
    border-radius: 24px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(124, 58, 237, 0.3);
    padding: 32px 40px;
    margin-bottom: 32px;
}

.hero-section::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.hero-content {
    position: relative;
    z-index: 2;
}

.modal-header {
    padding: 24px;
    border-bottom: 1px solid #E2E8F0;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}

/* FILTERS CONTAINER */
.filters-container {
    background: white;
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid #f1f5f9;
    margin-bottom: 32px;
}

/* PRICE STYLING */
.price-tag {
    font-size: 1.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #7c3aed, #a78bfa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* BADGE PARA OFERTAS */
.product-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    z-index: 2;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

/* BOTÓN VER PRODUCTO MEJORADO */
.view-product-btn {
    background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);
    color: white;
    padding: 12px 20px;
    border-radius: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 6px 15px rgba(124, 58, 237, 0.3);
    text-decoration: none;
}

.view-product-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(124, 58, 237, 0.4);
    color: white;
}

/* ACTION BUTTONS */
.action-buttons-container {
    display: flex;
    gap: 16px;
    margin-bottom: 32px;
    flex-wrap: wrap;
}

.action-btn {
    padding: 14px 24px;
    border-radius: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.action-btn-primary {
    background: linear-gradient(135deg, #7c3aed, #5b21b6);
    color: white;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
}

.action-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(124, 58, 237, 0.4);
    color: white;
}

.action-btn-secondary {
    background: linear-gradient(135deg, #ec4899, #db2777);
    color: white;
    box-shadow: 0 8px 20px rgba(236, 72, 153, 0.3);
}

.action-btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(236, 72, 153, 0.4);
    color: white;
}

/* LOADING STATE */
.loading-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    text-align: center;
}

.loading-spinner {
    border: 4px solid #f3f4f6;
    border-top: 4px solid #7c3aed;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
    margin-bottom: 16px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* ESTILOS DEL HEADER ORIGINAL */
.header-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.nav-link {
    position: relative;
    transition: color 0.3s ease;
    font-weight: 500;
}
  
.nav-link::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    transition: width 0.3s ease;
    border-radius: 2px;
}
  
.nav-link:hover::after {
    width: 100%;
}

/* ANIMACIONES PARA EL MENÚ */
@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-slide-down {
    animation: slideDown 0.25s ease-out;
}

@keyframes fade {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade {
    animation: fade .2s ease-out;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .product-img {
        height: 180px;
    }
    
    .hero-section {
        padding: 24px;
        text-align: center;
    }
    
    .action-buttons-container {
        flex-direction: column;
    }
    
    .action-btn {
        justify-content: center;
    }
}
</style>
</head>

<body class="bg-gradient-to-br from-purple-50 to-blue-50">

<!-- HEADER DEL PRIMER CÓDIGO (DASHBOARD) -->
<!-- HEADER DEL PRIMER CÓDIGO (DASHBOARD) -->
<header class="header-gradient shadow-lg sticky top-0 z-50 backdrop-blur-xl">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center relative">

    <!-- LOGO -->
    <div class="flex items-center gap-3">
      <div class="w-12 h-12 rounded-full bg-white/30 flex items-center justify-center backdrop-blur-md">
        <img src="logo3.png" alt="Logo" class="w-10 h-10">
      </div>
      <h1 class="text-2xl font-extrabold text-white drop-shadow-sm">PetConnect</h1>
    </div>

    <!-- NAV DESKTOP (centrada) -->
    <nav class="hidden md:flex gap-10 items-center absolute left-1/2 transform -translate-x-1/2">
      <a href="<?php echo $dashboardLink; ?>" class="nav-link text-white/90 hover:text-white transition font-medium">Inicio</a>
      <a href="<?php echo $dashboardLink; ?>#mascotas" class="nav-link text-white/90 hover:text-white transition font-medium">Adoptar</a>
      <a href="marketplace.php" class="nav-link text-white/90 hover:text-white transition font-medium">Marketplace</a>
      
    </nav>

    <!-- MENÚ DERECHA (desktop) -->
    <div class="hidden md:flex items-center gap-4">
      <a href="mensajes.php" class="relative flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 text-white shadow-sm border border-white/30 transition-all">
        <i class="fas fa-comments"></i> Mis Mensajes
        <span id="unreadBadge" class="notification-badge hidden">0</span>
      </a>

      <!-- PERFIL -->
      <div class="relative">
        <button id="perfilBtn" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white shadow-sm border border-white/20 transition-all">
          <i class="fas fa-user"></i> Perfil
          <i class="fas fa-chevron-down text-xs"></i>
        </button>

        <div id="perfilMenu" class="absolute right-0 mt-12 w-52 bg-white rounded-xl shadow-2xl p-2 hidden animate-fade z-50">
          <a href="perfil.php" class="px-3 py-2 rounded-lg text-gray-700 hover:bg-purple-50 flex items-center gap-2">
            <i class="fas fa-user-circle"></i> Ver Perfil
          </a>
          <button id="logoutBtn" class="px-3 py-2 rounded-lg text-red-500 hover:bg-red-50 flex items-center gap-2 border-t border-gray-100 mt-1 pt-2">
            <i class="fas fa-sign-out-alt"></i> Cerrar sesión
          </button>
        </div>
      </div>
    </div>

    <!-- BOTÓN MENU MOBILE -->
    <button id="mobileMenuBtn" class="md:hidden text-white">
      <i class="fas fa-bars text-2xl"></i>
    </button>
  </div>

  <!-- MENU MOBILE DESPLEGABLE -->
  <nav id="mobileMenu" class="md:hidden hidden flex flex-col bg-white/10 backdrop-blur-xl border-t border-white/20 py-4 px-6 space-y-4 animate-slide-down">

    <a href="<?php echo $dashboardLink; ?>" class="text-white font-medium">
      <i class="fas fa-home mr-2"></i>Inicio
    </a>

    <a href="<?php echo $dashboardLink; ?>#mascotas" class="text-white font-medium">
      <i class="fas fa-paw mr-2"></i>Adoptar
    </a>

    <a href="marketplace.php" class="text-white font-medium">
      <i class="fas fa-shopping-cart mr-2"></i>Marketplace
    </a>

    <a href="<?php echo $dashboardLink; ?>#fundacionesCercanas" class="text-white font-medium">
      <i class="fas fa-hands-helping mr-2"></i>Fundaciones
    </a>

    <a href="mensajes.php" class="text-white font-medium">
      <i class="fas fa-comments mr-2"></i>Mis Mensajes
    </a>

    <a href="perfil.php" class="text-white font-medium">
      <i class="fas fa-user-circle mr-2"></i>Perfil
    </a>

    <button id="logoutBtnMobile" class="text-red-300 font-medium text-left">
      <i class="fas fa-sign-out-alt mr-2"></i>Cerrar sesión
    </button>
  </nav>
</header>

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HERO SECTION MEJORADA -->
    <div class="hero-section">
        <div class="hero-content">
            <div class="flex items-center gap-3 mb-4">
                <div class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full">
                    <span class="text-sm font-semibold text-white">🏪 MARKETPLACE PETCONNECT</span>
                </div>
            </div>
            
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-3">
                Todo para tu mascota
            </h1>
            
            <p class="text-lg text-white/90 mb-6">
                Encuentra productos increíbles, alimentos premium y accesorios 
                seleccionados para el bienestar de tu compañero peludo 💜
            </p>
        </div>
    </div>

    <!-- BOTONES DE ACCIÓN MEJORADOS -->
    <div class="action-buttons-container">
        <a href="publicar_producto.php" class="action-btn action-btn-primary">
            <i class="fa-solid fa-plus"></i>
            Publicar Producto
        </a>

        <a href="mis_publicaciones.php" class="action-btn action-btn-secondary">
            <i class="fa-solid fa-box-open"></i>
            Mis Publicaciones
        </a>
    </div>

    <!-- BUSCADOR + FILTROS MEJORADOS -->
    <div class="filters-container">

        <div class="search-box mb-6">
            <i class="fa fa-search"></i>
            <input id="searchInput" type="text"
                placeholder="Buscar productos por nombre o descripción..."
                class="w-full">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

            <select id="filterCategory" class="select-modern">
                <option value="">🐾 Todas las categorías</option>
                <option value="1">🍖 Alimentos</option>
                <option value="2">🎾 Juguetes</option>
                <option value="3">🛍️ Accesorios</option>
                <option value="4">👕 Ropa</option>
                <option value="5">🏥 Salud</option>
            </select>

            <select id="filterPrice" class="select-modern">
                <option value="">💰 Cualquier precio</option>
                <option value="1">💸 Menos de $5.000</option>
                <option value="2">💵 $5.000 - $10.000</option>
                <option value="3">💰 $10.000 - $20.000</option>
                <option value="4">💎 Más de $20.000</option>
            </select>

            <select id="sortBy" class="select-modern">
                <option value="newest">🆕 Más recientes</option>
                <option value="price_asc">⬆️ Menor precio</option>
                <option value="price_desc">⬇️ Mayor precio</option>
                <option value="name_asc">🔤 Nombre A-Z</option>
                <option value="name_desc">🔤 Nombre Z-A</option>
            </select>

        </div>

        <button onclick="aplicarFiltros()" 
            class="btn-primary w-full sm:w-auto">
            <i class="fa-solid fa-filter mr-2"></i>
            Aplicar filtros
        </button>

    </div>

    <!-- GRID DE PRODUCTOS -->
    <div id="gridProductos" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <!-- Loading state -->
        <div class="col-span-full loading-state">
            <div class="loading-spinner"></div>
            <p class="text-gray-500 font-medium">Cargando productos...</p>
            <p class="text-gray-400 text-sm mt-2">Buscando lo mejor para tu mascota</p>
        </div>
    </div>

</div>

<script>
// FUNCIONALIDAD DEL HEADER (del primer código)
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ DOM completamente cargado');
    
    // Configurar dropdown del perfil
    const perfilBtn = document.getElementById('perfilBtn');
    const perfilMenu = document.getElementById('perfilMenu');
    const logoutBtn = document.getElementById('logoutBtn');
    const logoutBtnMobile = document.getElementById('logoutBtnMobile');
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    if (perfilBtn && perfilMenu) {
        console.log('✅ Elementos del dropdown encontrados');
        
        perfilBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            perfilMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!perfilBtn.contains(e.target) && !perfilMenu.contains(e.target)) {
                perfilMenu.classList.add('hidden');
            }
        });

        perfilMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        if (logoutBtn) {
            logoutBtn.addEventListener('click', function() {
                window.location.href = 'logout.php';
            });
        }
    }
    
    // Configurar menú móvil
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener("click", () => {
            if (mobileMenu.classList.contains("hidden")) {
                // Mostrar menú
                mobileMenu.classList.remove("hidden");

                // Reiniciar animación para que SÍ se ejecute
                mobileMenu.classList.remove("animate-slide-down");
                void mobileMenu.offsetWidth; // <- magia: fuerza un reflow
                mobileMenu.classList.add("animate-slide-down");
            } else {
                // Ocultar menú
                mobileMenu.classList.add("hidden");
            }
        });
    }

    if (logoutBtnMobile) {
        logoutBtnMobile.addEventListener("click", function() {
            window.location.href = 'logout.php';
        });
    }
});

// FUNCIONALIDAD DEL MARKETPLACE (del segundo código)
const supabaseClient = supabase.createClient(
    "https://nzivxplcmbswmdcvtxha.supabase.co",
    "<?= $supabase_key ?>"
);

let todos = [];
let usuariosCache = {};

async function cargarUsuario(id) {
    if (usuariosCache[id]) return usuariosCache[id];

    const { data } = await supabaseClient
        .from("usuarios")
        .select("nombre")
        .eq("id", id)
        .single();

    usuariosCache[id] = data?.nombre || "Usuario";
    return usuariosCache[id];
}

async function cargarProductos() {
    const { data } = await supabaseClient
        .from("productos")
        .select("*")
        .eq("estado", "activo")
        .order("id", { ascending: false });

    todos = data;
    await renderProductos(todos);
}

async function aplicarFiltros() {
    let filtrados = [...todos];

    const search = document.getElementById("searchInput").value.toLowerCase();
    const cat = document.getElementById("filterCategory").value;
    const price = document.getElementById("filterPrice").value;
    const sort = document.getElementById("sortBy").value;

    if (search) {
        filtrados = filtrados.filter(p =>
            p.nombre.toLowerCase().includes(search) ||
            (p.descripcion || "").toLowerCase().includes(search)
        );
    }

    if (cat) filtrados = filtrados.filter(p => p.categoria_id == cat);

    filtrados = filtrados.filter(p => {
        let precio = Number(p.precio);
        if (price == "1") return precio < 5000;
        if (price == "2") return precio >= 5000 && precio <= 10000;
        if (price == "3") return precio >= 10000 && precio <= 20000;
        if (price == "4") return precio > 20000;
        return true;
    });

    if (sort == "price_asc") filtrados.sort((a, b) => a.precio - b.precio);
    if (sort == "price_desc") filtrados.sort((a, b) => b.precio - a.precio);
    if (sort == "name_asc") filtrados.sort((a, b) => a.nombre.localeCompare(b.nombre));
    if (sort == "name_desc") filtrados.sort((a, b) => b.nombre.localeCompare(a.nombre));

    await renderProductos(filtrados);
}

async function renderProductos(lista) {
    const grid = document.getElementById("gridProductos");
    
    if (!lista || lista.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full loading-state">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-100 to-pink-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-search text-2xl text-purple-500"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">No se encontraron productos</h3>
                <p class="text-gray-600 mb-4">Intenta con otros filtros o términos de búsqueda</p>
                <button onclick="resetFilters()" class="btn-primary">
                    <i class="fa-solid fa-rotate-left mr-2"></i>
                    Ver todos los productos
                </button>
            </div>
        `;
        return;
    }

    let html = "";

    for (const p of lista) {
        const vendedor = await cargarUsuario(p.usuario_id);

        let ruta = p.imagen_url || "";
        if (ruta && !ruta.startsWith("/")) ruta = "/" + ruta;

        const url = ruta
            ? `https://nzivxplcmbswmdcvtxha.supabase.co/storage/v1/object/public/productos-photos${ruta}`
            : "https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80";

        // Determinar badge según precio
        let badge = "";
        if (p.precio < 5000) {
            badge = '<span class="product-badge">🔥 OFERTA</span>';
        }

        html += `
        <div class="card">
            <div class="product-img">
                ${badge}
                <img src="${url}" class="w-full h-full object-cover"
                    onerror="this.src='https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'">
            </div>

            <div class="p-5">

                <div class="tag-user">
                    <i class="fa-solid fa-store"></i>
                    Publicado por <b>${vendedor}</b>
                </div>

                <h2 class="font-bold text-gray-800 mb-2 line-clamp-1">${p.nombre}</h2>

                <p class="text-gray-600 text-sm mb-4 line-clamp-2 min-h-[2.5rem]">
                    ${p.descripcion || "Producto de calidad para tu mascota"}
                </p>

                <div class="flex items-center justify-between">
                    <div>
                        <div class="price-tag">$${Number(p.precio).toLocaleString()}</div>
                        <span class="text-gray-500 text-xs">CLP</span>
                    </div>
                    
                    <a href="producto.php?id=${p.id}" class="view-product-btn">
                        <i class="fa-solid fa-cart-plus"></i>
                        Ver
                    </a>
                </div>
            </div>
        </div>`;
    }

    grid.innerHTML = html;
}

// Función para resetear filtros
function resetFilters() {
    document.getElementById("searchInput").value = "";
    document.getElementById("filterCategory").value = "";
    document.getElementById("filterPrice").value = "";
    document.getElementById("sortBy").value = "newest";
    renderProductos(todos);
}

// Cargar productos al inicio
cargarProductos();

// Event listeners para búsqueda en tiempo real
document.getElementById('searchInput').addEventListener('input', function() {
    if (this.value.length >= 3 || this.value.length === 0) {
        aplicarFiltros();
    }
});

// Event listeners para cambios en selects
document.getElementById('filterCategory').addEventListener('change', aplicarFiltros);
document.getElementById('filterPrice').addEventListener('change', aplicarFiltros);
document.getElementById('sortBy').addEventListener('change', aplicarFiltros);
</script>

</body>
</html>