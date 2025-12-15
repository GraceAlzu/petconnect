<?php
session_start();
require_once "db_config.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$usuarioId = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mis Publicaciones - PetConnect</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    min-height: 100vh;
}

/* HEADER DE PÁGINA */
.page-header {
    background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);
    border-radius: 20px;
    padding: 32px;
    margin-bottom: 32px;
    color: white;
    box-shadow: 0 15px 35px rgba(124, 58, 237, 0.25);
    position: relative;
    overflow: hidden;
}

.page-header::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.page-header-content {
    position: relative;
    z-index: 2;
}

/* TARJETAS DE PRODUCTO */
.product-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid #f3e8ff;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    position: relative;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 50px rgba(124, 58, 237, 0.15);
    border-color: #c4b5fd;
}

.product-card::before {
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

.product-card:hover::before {
    opacity: 1;
}

.product-image {
    position: relative;
    height: 200px;
    overflow: hidden;
    background: linear-gradient(135deg, #f3e8ff, #ede9fe);
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.7s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

/* BADGES */
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-top: 4px;
}

.status-active {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.status-inactive {
    background: linear-gradient(135deg, #6b7280, #4b5563);
    color: white;
}

.stock-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 16px;
    font-size: 0.875rem;
    font-weight: 500;
    background: #f0f9ff;
    color: #0369a1;
    border: 1px solid #e0f2fe;
}

.price-tag {
    font-size: 1.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #7c3aed, #a78bfa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* BOTONES */
.btn-primary {
    background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);
    color: white;
    font-weight: 600;
    padding: 12px 24px;
    border-radius: 12px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(124, 58, 237, 0.4);
    color: white;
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

.btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    font-weight: 600;
    padding: 12px 24px;
    border-radius: 12px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(239, 68, 68, 0.4);
}

.btn-danger::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.6s ease;
}

.btn-danger:hover::before {
    left: 100%;
}

.btn-view {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    font-weight: 600;
    padding: 12px 24px;
    border-radius: 12px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn-view:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(59, 130, 246, 0.4);
    color: white;
}

.btn-view::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.6s ease;
}

.btn-view:hover::before {
    left: 100%;
}

/* EMPTY STATE */
.empty-state {
    background: white;
    border-radius: 20px;
    padding: 48px 24px;
    text-align: center;
    border: 2px dashed #e5e7eb;
    margin-top: 32px;
}

.empty-state-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #f3e8ff, #ede9fe);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
}

.empty-state-icon i {
    font-size: 32px;
    color: #7c3aed;
}

/* LOADING */
.loading-spinner {
    border: 4px solid #f3f4f6;
    border-top: 4px solid #7c3aed;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
    margin: 40px auto;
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
    .page-header {
        padding: 24px;
        text-align: center;
    }
    
    .product-image {
        height: 180px;
    }
    
    .button-group {
        flex-direction: column;
        gap: 12px;
    }
}
</style>
</head>

<body class="bg-gradient-to-br from-purple-50 to-blue-50">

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
      <a href="dashboard.php" class="nav-link text-white/90 hover:text-white transition font-medium">Inicio</a>
      <a href="dashboard.php#mascotas" class="nav-link text-white/90 hover:text-white transition font-medium">Adoptar</a>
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
    <a href="dashboard.php" class="text-white font-medium">Inicio</a>
    <a href="dashboard.php#mascotas" class="text-white font-medium">Adoptar</a>
    <a href="marketplace.php" class="text-white font-medium">Marketplace</a>
    <a href="dashboard.php#fundacionesCercanas" class="text-white font-medium">Fundaciones</a>
    <a href="mensajes.php" class="text-white font-medium">Mis Mensajes</a>
    <a href="perfil.php" class="text-white font-medium">Perfil</a>
    <button id="logoutBtnMobile" class="text-red-300 font-medium text-left">Cerrar sesión</button>
  </nav>
</header>

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER DE LA PÁGINA -->
    <div class="page-header">
        <div class="page-header-content">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-14 h-14 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-box-open text-2xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold">Mis Publicaciones</h1>
                    <p class="text-white/90 mt-1">Gestiona los productos que has publicado en PetConnect</p>
                </div>
            </div>
            
            <a href="publicar_producto.php" class="btn-primary">
                <i class="fa-solid fa-plus"></i>
                Crear nueva publicación
            </a>
        </div>
    </div>

    <!-- GRID DE PRODUCTOS -->
    <div id="gridMisProductos" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <!-- Loading state -->
        <div class="col-span-full text-center py-12">
            <div class="loading-spinner mx-auto mb-4"></div>
            <p class="text-gray-500 font-medium">Cargando tus publicaciones...</p>
            <p class="text-gray-400 text-sm mt-2">Buscando en tu inventario</p>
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

async function cargarMisProductos() {
    const { data, error } = await supabaseClient
        .from("productos")
        .select("*")
        .eq("usuario_id", "<?= $usuarioId ?>")
        .order("id", { ascending: false });

    const grid = document.getElementById("gridMisProductos");

    if (!data || data.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full empty-state">
                <div class="empty-state-icon">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">No hay publicaciones</h3>
                <p class="text-gray-600 mb-6">Aún no has publicado ningún producto. ¡Comienza a vender!</p>
                <a href="publicar_producto.php" class="btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Crear primera publicación
                </a>
            </div>
        `;
        return;
    }

    let html = "";

    for (const p of data) {
        let path = p.imagen_url ? "/" + p.imagen_url : "";
        const url = path
            ? `https://nzivxplcmbswmdcvtxha.supabase.co/storage/v1/object/public/productos-photos${path}`
            : "https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80";

        html += `
        <div class="product-card">
            <div class="product-image">
                <img src="${url}" 
                     alt="${p.nombre}"
                     onerror="this.src='https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'">
            </div>

            <div class="p-5">
                <h3 class="font-bold text-gray-800 text-lg mb-2 line-clamp-1" title="${p.nombre}">
                    ${p.nombre}
                </h3>

                <div class="flex items-center justify-between mb-3">
                    <div>
                        <div class="price-tag">$${Number(p.precio).toLocaleString()}</div>
                        <span class="text-gray-500 text-xs">CLP</span>
                    </div>
                    
                    <div class="stock-badge">
                        <i class="fa-solid fa-cubes"></i>
                        <span>${p.stock} unidades</span>
                    </div>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <span class="status-badge ${p.estado === 'activo' ? 'status-active' : 'status-inactive'}">
                        <i class="fa-solid ${p.estado === 'activo' ? 'fa-check-circle' : 'fa-pause-circle'} mr-1"></i>
                        ${p.estado}
                    </span>
                    
                    <span class="text-gray-500 text-sm">
                        <i class="fa-regular fa-calendar mr-1"></i>
                        ${new Date(p.created_at).toLocaleDateString('es-ES')}
                    </span>
                </div>

                <div class="button-group flex gap-2">
                    <a href="producto.php?id=${p.id}" class="btn-view flex-1 text-center">
                        <i class="fa-solid fa-eye"></i>
                        Ver
                    </a>

                    <button onclick="eliminarProducto('${p.id}')" class="btn-danger flex-1">
                        <i class="fa-solid fa-trash"></i>
                        Eliminar
                    </button>
                </div>
            </div>
        </div>`;
    }

    grid.innerHTML = html;
}

async function eliminarProducto(id) {
    if (!confirm("¿Estás seguro de que quieres eliminar este producto?\nEsta acción no se puede deshacer.")) return;

    try {
        await supabaseClient.from("productos").delete().eq("id", id);
        
        // Mostrar notificación de éxito
        showNotification('Producto eliminado correctamente', 'success');
        
        // Recargar la lista
        setTimeout(() => {
            cargarMisProductos();
        }, 500);
        
    } catch (error) {
        console.error("Error eliminando producto:", error);
        showNotification('Error al eliminar el producto', 'error');
    }
}

// Función para mostrar notificaciones
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-[10000] animate__animated animate__fadeInRight ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
    notification.innerHTML = `
        <div class="flex items-center gap-2">
            <i class="fa-solid ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('animate__fadeOutRight');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Cargar productos al inicio
cargarMisProductos();
</script>

</body>
</html>