<?php
session_start();
require_once "db_config.php";

if (!isset($_GET['id'])) {
    header("Location: marketplace.php");
    exit;
}

$productoId = $_GET['id'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Detalle del Producto - PetConnect</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Animate.css para notificaciones -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<!-- Supabase JS -->
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f5f0ff 0%, #faf7ff 100%);
    min-height: 100vh;
}

/* HEADER */
.header-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
/* NAV LINK */
.nav-link {
    position: relative;
    transition: 0.3s ease;
    font-weight: 500;
}
.nav-link::after {
    content: "";
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 0;
    height: 3px;
    background: white;
    transition: width .3s ease;
    border-radius: 2px;
}
.nav-link:hover::after {
    width: 100%;
}

/* PRODUCT CARD */
.card {
    background: white;
    border-radius: 26px;
    padding: 40px;
    box-shadow: 0 20px 50px rgba(124, 58, 237, 0.15);
    border: 1px solid #ede9fe;
    position: relative;
    overflow: hidden;
}

.card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #7c3aed, #a78bfa);
}

/* PRODUCT IMAGE BOX */
.product-img-box {
    height: 420px;
    background: white;
    border-radius: 22px;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: inset 0 0 20px rgba(124, 58, 237, 0.08);
    border: 1px solid #f3e8ff;
    transition: transform 0.3s ease;
}
body {
    overflow-x: hidden !important;
}


.product-img-box:hover {
    transform: translateY(-5px);
}

.product-img-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 16px;
    transition: transform 0.5s ease;
}

.product-img-box img:hover {
    transform: scale(1.02);
}

/* BOTÓN PRINCIPAL */
.btn-purple {
    background: linear-gradient(135deg, #7c3aed, #6630d4);
    transition: all 0.25s ease;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.35);
    position: relative;
    overflow: hidden;
}

.btn-purple::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.btn-purple:hover::before {
    left: 100%;
}

.btn-purple:hover {
    filter: brightness(1.1);
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(124, 58, 237, 0.45);
}

/* CARRITO - CORREGIDO PARA OCULTARSE COMPLETAMENTE */
/* CARRITO - COMPLETAMENTE OCULTO POR DEFECTO */
#cartOverlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.25);
    display: none;
    z-index: 9998;
    backdrop-filter: blur(3px);
}

#cartSidebar {
    position: fixed;
    top: 0;
    right: 0;
    width: 380px;
    height: 100vh;
    background: white;
    box-shadow: -8px 0 25px rgba(0,0,0,0.25);
    transition: transform .35s ease;
    transform: translateX(100%); /* 🔥 OCULTO */
    z-index: 9999;
    padding: 25px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}


#cartSidebar::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #7c3aed, #a78bfa);
}

#cartSidebar.open {
    transform: translateX(0%); /* 🔥 MUESTRA */
}


.close-cart-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #f3e8ff;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    transition: all 0.2s ease;
    border: 1px solid #e9d5ff;
}

.close-cart-btn:hover {
    background: #e9d5ff;
    transform: rotate(90deg);
}

.cart-item {
    background: #faf5ff;
    padding: 15px;
    border-radius: 16px;
    display: flex;
    gap: 12px;
    border: 1px solid #ede9fe;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.08);
    transition: transform 0.2s ease;
    position: relative;
    min-height: 100px;
    margin-bottom: 10px;
}

.cart-item:hover {
    transform: translateX(-5px);
    border-color: #a78bfa;
}

.cart-item::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 3px;
    background: linear-gradient(to bottom, #7c3aed, #a78bfa);
    border-radius: 3px 0 0 3px;
}

/* BADGES */
.badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 500;
}

.badge-success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.badge-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.badge-info {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.badge-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

/* SEPARADORES */
.separator {
    display: flex;
    align-items: center;
    margin: 1.5rem 0;
    color: #9ca3af;
}

.separator::before,
.separator::after {
    content: "";
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent, #c7d2fe, transparent);
}

.separator span {
    padding: 0 1rem;
    font-size: 0.875rem;
}

/* ANIMACIONES */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.fade-in {
    animation: fadeIn 0.5s ease forwards;
}

.pulse-glow {
    animation: pulse-glow 2s infinite;
}

@keyframes pulse-glow {
    0%, 100% { box-shadow: 0 0 0 0 rgba(124, 58, 237, 0.4); }
    50% { box-shadow: 0 0 0 10px rgba(124, 58, 237, 0); }
}

/* PRODUCT DETAILS GRID */
.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin: 2rem 0;
}

.detail-item {
    background: #f8fafc;
    padding: 1rem;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.detail-item:hover {
    background: white;
    border-color: #c7d2fe;
    transform: translateY(-3px);
    box-shadow: 0 8px 16px rgba(124, 58, 237, 0.1);
}

.detail-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #7c3aed, #a78bfa);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.75rem;
    color: white;
}

/* FEATURE LIST */
.feature-list {
    list-style: none;
    padding: 0;
}

.feature-list li {
    padding: 0.5rem 0;
    display: flex;
    align-items: center;
    color: #4b5563;
}

.feature-list li::before {
    content: "✓";
    color: #10b981;
    font-weight: bold;
    margin-right: 0.75rem;
    background: #d1fae5;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* BACK BUTTON */
.back-button {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    background: #f3f4f6;
    border-radius: 10px;
    color: #4b5563;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
}

.back-button:hover {
    background: #e5e7eb;
    color: #374151;
    transform: translateX(-3px);
}

/* STOCK STYLES */
.stock-badge {
    font-size: 0.75rem;
    padding: 2px 8px;
    border-radius: 12px;
    font-weight: 500;
}

.stock-high {
    background: #d1fae5;
    color: #065f46;
}

.stock-medium {
    background: #fef3c7;
    color: #92400e;
}

.stock-low {
    background: #fee2e2;
    color: #991b1b;
}

/* DESCRIPTION TOGGLE */
.description-toggle {
    cursor: pointer;
    user-select: none;
}

.description-content {
    overflow: hidden;
    transition: all 0.3s ease;
}

.description-content.collapsed {
    max-height: 150px;
    -webkit-mask-image: linear-gradient(to bottom, black 50%, transparent 100%);
    mask-image: linear-gradient(to bottom, black 50%, transparent 100%);
}

.description-content.expanded {
    max-height: none;
}

/* CARRITO SCROLL AREA */
.cart-scroll-area {
    flex: 1;
    overflow-y: auto;
    max-height: calc(100vh - 300px);
    margin-bottom: 20px;
}

.cart-scroll-area::-webkit-scrollbar {
    width: 6px;
}

.cart-scroll-area::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.cart-scroll-area::-webkit-scrollbar-thumb {
    background: #c4b5fd;
    border-radius: 10px;
}

.cart-scroll-area::-webkit-scrollbar-thumb:hover {
    background: #a78bfa;
}
</style>
</head>

<body>

<!-- HEADER -->
<header class="header-gradient shadow-xl sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center relative">

        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-white/30 flex items-center justify-center backdrop-blur-md shadow">
                <img src="logo3.png" class="w-10 h-10">
            </div>
            <h1 class="text-2xl font-extrabold text-white drop-shadow">PetConnect</h1>
        </div>

        <nav class="hidden md:flex gap-10 items-center absolute left-1/2 -translate-x-1/2">
            <a href="dashboard.php" class="nav-link text-white/90 hover:text-white">Inicio</a>
            <a href="dashboard.php#mascotas" class="nav-link text-white/90 hover:text-white">Adoptar</a>
            <a href="marketplace.php" class="nav-link text-white font-bold border-b-2 border-white">Marketplace</a>
            <a href="dashboard.php#fundacionesCercanas" class="nav-link text-white/90 hover:text-white">Fundaciones</a>
        </nav>

        <div class="flex items-center gap-4">
            <button onclick="toggleCart()" class="relative px-4 py-2 rounded-xl bg-white/20 text-white border border-white/30 hover:bg-white/30 transition transform hover:scale-105">
                <i class="fa-solid fa-cart-shopping"></i>
                <span id="cartCount" class="absolute -top-1 -right-1 bg-pink-500 text-xs px-2 py-0.5 rounded-full">0</span>
            </button>
        </div>

    </div>
</header>

<!-- OVERLAY -->
<div id="cartOverlay" onclick="toggleCart()"></div>

<!-- CARRITO MEJORADO - TODO VISIBLE DE UNA -->
<div id="cartSidebar">

    <div class="close-cart-btn" onclick="toggleCart()">✖</div>

    <h2 class="text-xl font-bold mb-4 mt-8 text-purple-700 flex items-center gap-2">
        <i class="fa-solid fa-cart-shopping"></i> Tu Carrito
    </h2>

    <div class="separator">
        <span>Productos añadidos</span>
    </div>

    <!-- ÁREA DE SCROLL PARA LOS ITEMS -->
    <div id="cartItems" class="cart-scroll-area">
        <!-- Los items se cargarán aquí dinámicamente -->
        <div class="h-full flex items-center justify-center">
            <p class="text-gray-500">Carrito vacío</p>
        </div>
    </div>

    <!-- SECCIÓN FIJA EN LA PARTE INFERIOR - SIEMPRE VISIBLE -->
    <div class="border-t pt-4 border-purple-100 flex-shrink-0 bg-white">
        <div class="flex justify-between items-center mb-2">
            <span class="text-gray-600">Subtotal:</span>
            <span id="cartSubtotal" class="font-medium">$0</span>
        </div>
        <div class="flex justify-between items-center mb-4">
            <span class="text-gray-600">Envío:</span>
            <span class="font-medium text-green-600">Gratis</span>
        </div>
        
        <div class="bg-purple-50 p-3 rounded-lg mb-4">
            <p class="font-semibold text-lg text-purple-800 flex justify-between items-center">
                <span>Total:</span> 
                <span id="cartTotal" class="text-2xl">$0</span>
            </p>
            <p class="text-xs text-gray-500 mt-1">Incluye impuestos</p>
        </div>

        <a href="checkout.php"
           class="block w-full mt-4 text-center py-3 rounded-lg text-white btn-purple text-lg font-semibold transform hover:scale-[1.02] transition">
            <i class="fa-solid fa-lock mr-2"></i> Proceder al Pago
        </a>
        
        <button onclick="toggleCart()" 
                class="block w-full mt-3 text-center py-3 rounded-lg border border-purple-300 text-purple-700 hover:bg-purple-50 transition">
            Seguir Comprando
        </button>
    </div>
</div>

<!-- BREADCRUMB -->
<div class="max-w-6xl mx-auto px-4 pt-8">
    <nav class="flex items-center space-x-2 text-sm text-gray-600 mb-4">
        <a href="dashboard.php" class="hover:text-purple-700"><i class="fa-solid fa-home mr-1"></i> Inicio</a>
        <span><i class="fa-solid fa-chevron-right text-xs"></i></span>
        <a href="marketplace.php" class="hover:text-purple-700"><i class="fa-solid fa-store mr-1"></i> Marketplace</a>
        <span><i class="fa-solid fa-chevron-right text-xs"></i></span>
        <span class="text-purple-700 font-medium">Detalle del Producto</span>
    </nav>
</div>

<!-- PRODUCTO -->
<div class="max-w-6xl mx-auto px-4 py-8">
    <a href="marketplace.php" class="back-button inline-flex items-center gap-2 mb-6 fade-in">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Volver al Marketplace</span>
    </a>

    <div id="productoBox" class="card fade-in">
        <p class='text-center text-gray-500 animate-pulse flex items-center justify-center gap-2'>
            <i class="fa-solid fa-spinner fa-spin"></i>
            Cargando producto...
        </p>
    </div>

    <!-- PRODUCT DETAILS SECTION -->
    <div id="productDetails" class="mt-8 fade-in" style="display: none;">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-purple-100">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-purple-600"></i>
                Detalles del Producto
            </h3>
            
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <p class="font-semibold text-gray-800 mb-1">Envío Rápido</p>
                    <p class="text-sm text-gray-600">Entrega en 24-48 horas</p>
                </div>
                
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fa-solid fa-shield-check"></i>
                    </div>
                    <p class="font-semibold text-gray-800 mb-1">Garantía</p>
                    <p class="text-sm text-gray-600">30 días de devolución</p>
                </div>
                
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <p class="font-semibold text-gray-800 mb-1">Soporte</p>
                    <p class="text-sm text-gray-600">Atención 24/7</p>
                </div>
                
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <p class="font-semibold text-gray-800 mb-1">Stock Disponible</p>
                    <p id="stockInfo" class="text-sm text-gray-600">Cargando...</p>
                </div>
            </div>

            <div class="separator">
                <span>Características</span>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-700 mb-3">Lo que ofrece este producto:</h4>
                    <ul class="feature-list">
                        <li>Calidad premium para mascotas</li>
                        <li>Materiales seguros y no tóxicos</li>
                        <li>Fácil de limpiar y mantener</li>
                        <li>Diseño ergonómico y cómodo</li>
                        <li>Resistente y duradero</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold text-gray-700 mb-3">Beneficios:</h4>
                    <ul class="feature-list">
                        <li>Mejora la calidad de vida de tu mascota</li>
                        <li>Fabricado con amor por animales</li>
                        <li>Respaldo de PetConnect</li>
                        <li>Envío ecológico</li>
                        <li>Parte de tu compra ayuda a fundaciones</li>
                    </ul>
                </div>
            </div>

            <!-- BOTÓN PARA VER DESCRIPCIÓN COMPLETA -->
            <div class="mt-8">
                <button id="toggleDescriptionBtn" class="w-full py-3 bg-gradient-to-r from-purple-50 to-blue-50 border border-purple-200 rounded-xl text-purple-700 font-semibold hover:from-purple-100 hover:to-blue-100 transition-all duration-300 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-chevron-down"></i>
                    Ver descripción completa
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                
                <div id="fullDescription" class="description-content collapsed mt-4">
                    <!-- La descripción completa se cargará aquí -->
                    <p id="fullDescriptionText" class="text-gray-700 leading-relaxed"></p>
                </div>
            </div>
        </div>

        <!-- RELATED PRODUCTS PLACEHOLDER -->
        <div class="mt-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-paw text-purple-600"></i>
                Productos que podrían interesarte
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Placeholder para productos relacionados -->
                <div class="bg-gradient-to-br from-white to-purple-50 p-4 rounded-xl border border-purple-100 text-center animate-pulse">
                    <div class="h-40 bg-gray-200 rounded-lg mb-4"></div>
                    <div class="h-4 bg-gray-200 rounded w-3/4 mx-auto mb-2"></div>
                    <div class="h-3 bg-gray-200 rounded w-1/2 mx-auto"></div>
                </div>
                <div class="bg-gradient-to-br from-white to-purple-50 p-4 rounded-xl border border-purple-100 text-center animate-pulse">
                    <div class="h-40 bg-gray-200 rounded-lg mb-4"></div>
                    <div class="h-4 bg-gray-200 rounded w-3/4 mx-auto mb-2"></div>
                    <div class="h-3 bg-gray-200 rounded w-1/2 mx-auto"></div>
                </div>
                <div class="bg-gradient-to-br from-white to-purple-50 p-4 rounded-xl border border-purple-100 text-center animate-pulse">
                    <div class="h-40 bg-gray-200 rounded-lg mb-4"></div>
                    <div class="h-4 bg-gray-200 rounded w-3/4 mx-auto mb-2"></div>
                    <div class="h-3 bg-gray-200 rounded w-1/2 mx-auto"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="bg-gradient-to-r from-purple-900 to-indigo-900 text-white mt-12">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="grid md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                        <i class="fa-solid fa-paw"></i>
                    </div>
                    PetConnect
                </h3>
                <p class="text-purple-200">Conectando mascotas con familias amorosas y productos de calidad.</p>
            </div>
            
            <div>
                <h4 class="font-semibold mb-4">Enlaces Rápidos</h4>
                <ul class="space-y-2">
                    <li><a href="dashboard.php" class="text-purple-200 hover:text-white transition">Inicio</a></li>
                    <li><a href="marketplace.php" class="text-purple-200 hover:text-white transition">Marketplace</a></li>
                    <li><a href="dashboard.php#fundacionesCercanas" class="text-purple-200 hover:text-white transition">Fundaciones</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-semibold mb-4">Contacto</h4>
                <div class="space-y-2 text-purple-200">
                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope"></i>
                        info@petconnect.com
                    </p>
                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-phone"></i>
                        +1 234 567 890
                    </p>
                </div>
            </div>
        </div>
        
        <div class="border-t border-purple-800 mt-8 pt-6 text-center text-purple-300 text-sm">
            <p>© 2024 PetConnect. Todos los derechos reservados. Hecho con <i class="fa-solid fa-heart text-red-400"></i> para mascotas.</p>
        </div>
    </div>
</footer>

<script>
const supabaseClient = supabase.createClient(
    "https://nzivxplcmbswmdcvtxha.supabase.co",
    "<?= $supabase_key ?>"
);

// Variables globales
let productoStock = 10;
let descripcionExpandida = false;

/* ============================================= */
/* FUNCIONES PARA OBTENER DATOS REALES */
/* ============================================= */

// Función para obtener stock real
async function obtenerStockProducto(productoId) {
    try {
        const { data: producto, error } = await supabaseClient
            .from("productos")
            .select("stock")
            .eq("id", productoId)
            .single();

        if (error || !producto) {
            console.error("Error obteniendo stock:", error);
            return 10; // Valor por defecto
        }

        return producto.stock || 10;
    } catch (err) {
        console.error("Excepción en obtenerStockProducto:", err);
        return 10;
    }
}

// Función para obtener ventas reales
async function obtenerVentasProducto(productoId) {
    try {
        const { data: ventas, error } = await supabaseClient
            .from("transacciones")
            .select("cantidad")
            .eq("producto_id", productoId)
            .eq("estado", "completado");

        if (error || !ventas) {
            console.error("Error obteniendo ventas:", error);
            return 0;
        }

        const totalVentas = ventas.reduce((sum, v) => sum + (v.cantidad || 0), 0);
        return totalVentas;
    } catch (err) {
        console.error("Excepción en obtenerVentasProducto:", err);
        return 0;
    }
}

// Función para obtener ventas del vendedor
async function obtenerVentasVendedor(vendedorId) {
    if (!vendedorId) return 0;
    
    try {
        const { data: productos, error } = await supabaseClient
            .from("productos")
            .select("id")
            .eq("usuario_id", vendedorId);

        if (error || !productos || productos.length === 0) return 0;
        
        const productoIds = productos.map(p => p.id);
        
        const { data: ventas, error: errorVentas } = await supabaseClient
            .from("transacciones")
            .select("cantidad")
            .in("producto_id", productoIds)
            .eq("estado", "completado");

        if (errorVentas || !ventas) return 0;
        
        const totalVentas = ventas.reduce((sum, v) => sum + (v.cantidad || 0), 0);
        return totalVentas;
    } catch (err) {
        console.error("Excepción en obtenerVentasVendedor:", err);
        return 0;
    }
}

/* ============================================= */
/* FUNCIONES AUXILIARES DE INTERFAZ */
/* ============================================= */

function generarBadges(ventas, precio) {
    let badges = '';
    
    if (ventas > 50) {
        badges += `<span class="badge badge-success">✓ Más Vendido</span>`;
    }
    
    if (precio < 50) {
        badges += `<span class="badge badge-danger">🔥 Oferta</span>`;
    }
    
    badges += `<span class="badge badge-info">🚚 Envío Gratis</span>`;
    
    return badges || `<span class="badge badge-info">Nuevo</span>`;
}

function obtenerClaseStock(stock) {
    if (stock > 20) return "stock-high";
    if (stock > 5) return "stock-medium";
    return "stock-low";
}

function obtenerTextoStock(stock) {
    if (stock > 20) return "Alto stock";
    if (stock > 5) return "Stock limitado";
    if (stock > 0) return "Últimas unidades";
    return "Agotado";
}

// Función para alternar la descripción
function toggleDescription() {
    const descriptionContent = document.getElementById('fullDescription');
    const toggleBtn = document.getElementById('toggleDescriptionBtn');
    const icon = toggleBtn.querySelector('i');
    
    if (descripcionExpandida) {
        descriptionContent.classList.remove('expanded');
        descriptionContent.classList.add('collapsed');
        icon.className = 'fa-solid fa-chevron-down';
        toggleBtn.innerHTML = `<i class="fa-solid fa-chevron-down"></i> Ver descripción completa <i class="fa-solid fa-chevron-down"></i>`;
    } else {
        descriptionContent.classList.remove('collapsed');
        descriptionContent.classList.add('expanded');
        icon.className = 'fa-solid fa-chevron-up';
        toggleBtn.innerHTML = `<i class="fa-solid fa-chevron-up"></i> Ocultar descripción <i class="fa-solid fa-chevron-up"></i>`;
    }
    
    descripcionExpandida = !descripcionExpandida;
}

/* ============================================= */
/* CARGAR PRODUCTO CON DATOS REALES */
/* ============================================= */

async function cargarProducto() {
    const id = "<?= $productoId ?>";

    try {
        const { data: producto, error } = await supabaseClient
            .from("productos")
            .select("*")
            .eq("id", id)
            .single();

        const box = document.getElementById("productoBox");
        const detailsSection = document.getElementById("productDetails");

        if (error || !producto) {
            box.innerHTML = `
                <div class="text-center py-8">
                    <i class="fa-solid fa-circle-exclamation text-4xl text-red-500 mb-4"></i>
                    <p class='text-red-600 text-xl font-semibold'>Producto no encontrado</p>
                    <p class="text-gray-600 mt-2">El producto que buscas no existe o ha sido eliminado.</p>
                    <a href="marketplace.php" class="inline-block mt-4 px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                        Volver al Marketplace
                    </a>
                </div>
            `;
            return;
        }

        // OBTENER DATOS REALES
        const ventas = await obtenerVentasProducto(id);
        const stock = await obtenerStockProducto(id);
        productoStock = stock; // Guardar para uso global
        
        /* IMAGEN */
        let ruta = producto.imagen_url || "";
        if (ruta && !ruta.startsWith("/")) ruta = "/" + ruta;

        const url = ruta
            ? `https://nzivxplcmbswmdcvtxha.supabase.co/storage/v1/object/public/productos-photos${ruta}`
            : "https://placehold.co/600x400?text=Sin+Imagen";

        /* VENDEDOR */
        const { data: vendedor } = await supabaseClient
            .from("usuarios")
            .select("nombre, avatar_url, id")
            .eq("id", producto.usuario_id)
            .single();

        const ventasVendedor = await obtenerVentasVendedor(vendedor?.id);
        
        let avatarURL = vendedor?.avatar_url || "";
        if (avatarURL && !avatarURL.includes("http")) {
            avatarURL = `https://nzivxplcmbswmdcvtxha.supabase.co/storage/v1/object/public/usuarios-photos/${avatarURL}`;
        }

        // Determinar badges según datos reales
        const badgesHTML = generarBadges(ventas, producto.precio);
        
        // Obtener información de stock
        const claseStock = obtenerClaseStock(stock);
        const textoStock = obtenerTextoStock(stock);

        box.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                <div class="product-img-box shadow pulse-glow">
                    <img src="${url}" alt="${producto.nombre}" class="fade-in">
                    <div class="mt-2">${badgesHTML}</div>
                </div>

                <div class="flex flex-col justify-between">

                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <h2 class="text-4xl font-bold text-purple-900">${producto.nombre}</h2>
                            <button onclick="toggleFavorite()" class="text-2xl text-gray-400 hover:text-red-500 transition">
                                <i class="fa-regular fa-heart"></i>
                            </button>
                        </div>

                        <p class="text-purple-600 text-5xl font-extrabold mb-4">
                            $${Number(producto.precio).toLocaleString()}
                            <span class="text-lg text-gray-500 font-normal">CLP</span>
                        </p>

                        <div class="flex items-center gap-4 mb-6">
                            <span class="flex items-center gap-2 ${stock > 0 ? 'text-green-600' : 'text-red-600'} font-semibold">
                                <i class="fa-solid ${stock > 0 ? 'fa-check-circle' : 'fa-times-circle'}"></i>
                                ${stock > 0 ? 'Disponible' : 'Agotado'}
                            </span>
                            <span class="flex items-center gap-2 text-blue-600">
                                <i class="fa-solid fa-truck-fast"></i>
                                Envío gratis
                            </span>

                            
                        </div>

                        <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-purple-50 to-white rounded-xl border border-purple-200 shadow-sm mb-6">
                            <img src="${avatarURL}" 
                                 class="w-16 h-16 rounded-full border-3 border-purple-300 object-cover shadow-lg">

                            <div class="flex-1">
                                <p class="font-semibold text-gray-900 text-lg">
                                    ${vendedor?.nombre || "Vendedor desconocido"}
                                    <span class="text-green-600 text-sm ml-2">✓ Verificado</span>
                                </p>
                                <p class="text-gray-500">
                                    <i class="fa-solid fa-store mr-1"></i> Vendedor certificado en PetConnect
                                </p>
                                
                            </div>
                            
                            
                        </div>

                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="flex items-center bg-purple-50 rounded-lg p-2">
                                <button onclick="updateQuantity(-1)" class="w-10 h-10 flex items-center justify-center text-xl hover:bg-purple-100 rounded" ${stock <= 0 ? 'disabled' : ''}>-</button>
                                <input type="number" id="quantity" value="1" min="1" max="${Math.min(stock, 10)}" class="w-16 text-center border-0 bg-transparent text-xl font-semibold" ${stock <= 0 ? 'disabled' : ''}>
                                <button onclick="updateQuantity(1)" class="w-10 h-10 flex items-center justify-center text-xl hover:bg-purple-100 rounded" ${stock <= 0 ? 'disabled' : ''}>+</button>
                            </div>
                            
                            <div class="text-sm text-gray-600">
                                <p>
                                    <i class="fa-solid fa-box mr-1"></i> 
                                    Stock disponible: 
                                    <span class="font-semibold ${claseStock} stock-badge">
                                        ${stock} unidades
                                    </span>
                                    <span class="text-xs ml-2 ${claseStock}">(${textoStock})</span>
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row gap-4">
                            <button 
                                onclick="agregarCarrito(
                                    '${producto.id}',
                                    \`${producto.nombre.replace(/`/g,'\\`')}\`,
                                    ${producto.precio},
                                    '${url}'
                                )"
                                class="py-4 rounded-xl text-center text-white btn-purple shadow-xl text-lg font-semibold flex-1 flex items-center justify-center gap-3 ${stock <= 0 ? 'opacity-50 cursor-not-allowed' : ''}"
                                ${stock <= 0 ? 'disabled' : ''}>
                                <i class="fa-solid fa-cart-plus"></i> 
                                ${stock > 0 ? 'Agregar al Carrito' : 'Agotado'}
                            </button>
                            
                            <button class="py-4 rounded-xl text-center border-2 border-purple-600 text-purple-600 hover:bg-purple-50 text-lg font-semibold flex-1 flex items-center justify-center gap-3 ${stock <= 0 ? 'opacity-50 cursor-not-allowed' : ''}"
                                    ${stock <= 0 ? 'disabled' : ''}>
                                <i class="fa-solid fa-bolt"></i> Comprar Ahora
                            </button>
                        </div>
                        
                        <p class="text-center text-gray-500 text-sm">
                            <i class="fa-solid fa-lock mr-1"></i> Pago seguro • 
                            <i class="fa-solid fa-rotate-left ml-3 mr-1"></i> 30 días devolución
                        </p>
                    </div>

                </div>
            </div>
        `;
        
        // Actualizar información de stock en la sección de detalles
        document.getElementById('stockInfo').innerHTML = `
            <span class="${claseStock} stock-badge">${stock} unidades</span> - ${textoStock}
        `;
        
        // Cargar descripción completa (SOLO LA DEL BOTÓN)
        document.getElementById('fullDescriptionText').innerHTML = producto.descripcion || 
            "Este producto no tiene una descripción detallada disponible. Es un producto de calidad premium diseñado específicamente para el bienestar de tu mascota. Fabricado con materiales seguros y duraderos, garantiza comodidad y satisfacción para tu compañero peludo.";
        
        // Configurar botón de descripción
        document.getElementById('toggleDescriptionBtn').addEventListener('click', toggleDescription);
        
        // Mostrar sección de detalles
        detailsSection.style.display = 'block';
        
    } catch (error) {
        console.error("Error en cargarProducto:", error);
        const box = document.getElementById("productoBox");
        box.innerHTML = `
            <div class="text-center py-8">
                <i class="fa-solid fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                <p class='text-red-600 text-xl font-semibold'>Error al cargar el producto</p>
                <p class="text-gray-600 mt-2">Por favor, intenta de nuevo más tarde.</p>
            </div>
        `;
    }
}

/* ============================================= */
/* FUNCIONES AUXILIARES */
/* ============================================= */

function updateQuantity(change) {
    const input = document.getElementById('quantity');
    let value = parseInt(input.value) + change;
    
    // Validar límites
    if (value < 1) value = 1;
    if (value > productoStock) value = productoStock;
    if (value > 10) value = 10;
    
    input.value = value;
}

function toggleFavorite() {
    const heart = document.querySelector('.fa-heart');
    if (heart.classList.contains('fa-regular')) {
        heart.classList.remove('fa-regular');
        heart.classList.add('fa-solid', 'text-red-500');
        showNotification('Producto añadido a favoritos', 'success');
    } else {
        heart.classList.remove('fa-solid', 'text-red-500');
        heart.classList.add('fa-regular');
        showNotification('Producto removido de favoritos', 'info');
    }
}

function showNotification(message, type) {
    // Crear notificación
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-[10000] animate__animated animate__fadeInRight ${type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500'} text-white`;
    notification.innerHTML = `
        <div class="flex items-center gap-2">
            <i class="fa-solid ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Remover después de 3 segundos
    setTimeout(() => {
        notification.classList.add('animate__fadeOutRight');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

/* ============================================= */
/* TOGGLE CARRITO - MEJORADO */
/* ============================================= */

function toggleCart() {
    const sidebar = document.getElementById("cartSidebar");
    const overlay = document.getElementById("cartOverlay");

    if (sidebar.classList.contains("open")) {
        sidebar.classList.remove("open");
        overlay.style.display = "none";

        // 🔥 Restaurar solo scroll vertical
        document.body.style.overflowY = "auto";

    } else {
        sidebar.classList.add("open");
        overlay.style.display = "block";

        // 🔥 Bloquear solo scroll vertical (NO tocar overflow-x)
        document.body.style.overflowY = "hidden";
    }
}


/* ============================================= */
/* AGREGAR AL CARRITO SOLO EN BD */
/* ============================================= */
async function agregarCarrito(id, nombre, precio, imagen) {
    const usuario_id = "<?= $_SESSION['user_id'] ?>";
    const quantityInput = document.getElementById('quantity');
    const quantity = quantityInput ? parseInt(quantityInput.value) || 1 : 1;

    // Verificar stock
    if (quantity > productoStock) {
        showNotification(`No hay suficiente stock. Stock disponible: ${productoStock}`, 'error');
        return;
    }

    // Buscar si ya existe el producto en el carrito
    const { data: row, error: selectError } = await supabaseClient
        .from("carrito")
        .select("id, cantidad")
        .eq("usuario_id", usuario_id)
        .eq("producto_id", id)
        .maybeSingle();

    if (selectError) {
        console.error("Error SELECT carrito:", selectError);
        showNotification('Error al agregar al carrito', 'error');
        return;
    }

    if (row) {
        // Verificar stock total (lo que ya tiene + lo que quiere agregar)
        const cantidadTotal = row.cantidad + quantity;
        if (cantidadTotal > productoStock) {
            showNotification(`No puedes agregar más. Stock disponible: ${productoStock}`, 'error');
            return;
        }
        
        // Actualizar cantidad
        const { error: updateError } = await supabaseClient
            .from("carrito")
            .update({ cantidad: cantidadTotal })
            .eq("id", row.id);

        if (updateError) {
            console.error("Error UPDATE carrito:", updateError);
            showNotification('Error al actualizar carrito', 'error');
            return;
        }
    } else {
        // Insertar nuevo
        const { error: insertError } = await supabaseClient
            .from("carrito")
            .insert({
                usuario_id,
                producto_id: id,
                cantidad: quantity
            });

        if (insertError) {
            console.error("Error INSERT carrito:", insertError);
            showNotification('Error al agregar al carrito', 'error');
            return;
        }
    }

    // Recargar carrito visual
    cargarCarritoUI();
    
    // Mostrar notificación
    showNotification(`${quantity} ${quantity === 1 ? 'unidad' : 'unidades'} añadidas al carrito`, 'success');
    
    // Animación del botón del carrito
    const cartBtn = document.querySelector('[onclick="toggleCart()"]');
    cartBtn.classList.add('animate-pulse');
    setTimeout(() => cartBtn.classList.remove('animate-pulse'), 500);
    
    // Abrir el carrito automáticamente
    setTimeout(() => {
        const sidebar = document.getElementById("cartSidebar");
        if (!sidebar.classList.contains("open")) {
            toggleCart();
        }
    }, 300);
}



/* ============================================= */
/* CARGAR CARRITO DESDE LA BD */
/* ============================================= */
async function cargarCarritoUI() {
    const usuario_id = "<?= $_SESSION['user_id'] ?>";

    const { data: carrito, error } = await supabaseClient
        .from("carrito")
        .select("id, producto_id, cantidad, productos(nombre, precio, imagen_url)")
        .eq("usuario_id", usuario_id);

    if (error) {
        console.error("Error cargando carrito BD:", error);
        return;
    }

    renderCart(carrito);
}



/* ============================================= */
/* RENDER DEL CARRITO - MEJORADO */
/* ============================================= */
function renderCart(carrito) {
    const cont = document.getElementById("cartItems");
    const totalBox = document.getElementById("cartTotal");
    const subtotalBox = document.getElementById("cartSubtotal");

    if (!carrito || carrito.length === 0) {
        cont.innerHTML = `
            <div class="h-full flex flex-col items-center justify-center text-center p-4">
                <i class="fa-solid fa-cart-shopping text-5xl text-gray-300 mb-4"></i>
                <p class='text-gray-500 font-medium text-lg'>Tu carrito está vacío</p>
                <p class="text-gray-400 mt-1">Agrega productos para continuar</p>
            </div>
        `;
        totalBox.textContent = "$0";
        subtotalBox.textContent = "$0";
        document.getElementById("cartCount").textContent = "0";
        return;
    }

    let subtotal = 0;
    let totalItems = 0;

    cont.innerHTML = carrito.map(item => {
        const prod = item.productos;

        const itemTotal = prod.precio * item.cantidad;
        subtotal += itemTotal;
        totalItems += item.cantidad;

        let imgPath = prod.imagen_url || "";
        if (imgPath && !imgPath.startsWith("/")) imgPath = "/" + imgPath;

        const img = prod.imagen_url
            ? `https://nzivxplcmbswmdcvtxha.supabase.co/storage/v1/object/public/productos-photos${imgPath}`
            : "https://placehold.co/80x80?text=Producto";

        return `
            <div class="cart-item fade-in">
                <img src="${img}" class="w-16 h-16 object-contain rounded-lg border border-purple-100">
                
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800 truncate">${prod.nombre}</p>
                    <p class="text-sm text-gray-600 font-semibold">$${prod.precio.toLocaleString()}</p>
                    <p class="text-xs text-gray-500">Subtotal: $${itemTotal.toLocaleString()}</p>
                </div>

                <div class="flex flex-col items-end gap-1">
                    <div class="flex items-center gap-2">
                        <button onclick="cambiarCantidad('${item.id}', -1)" 
                                class="w-8 h-8 flex items-center justify-center bg-purple-100 hover:bg-purple-200 rounded-full transition">
                            <i class="fa-solid fa-minus text-xs"></i>
                        </button>
                        <span class="w-8 text-center font-bold text-gray-700">${item.cantidad}</span>
                        <button onclick="cambiarCantidad('${item.id}', 1)" 
                                class="w-8 h-8 flex items-center justify-center bg-purple-100 hover:bg-purple-200 rounded-full transition">
                            <i class="fa-solid fa-plus text-xs"></i>
                        </button>
                    </div>
                    <button onclick="eliminarDelCarrito('${item.id}')" 
                            class="text-xs text-red-500 hover:text-red-700 transition">
                        <i class="fa-solid fa-trash mr-1"></i> Eliminar
                    </button>
                </div>
            </div>
        `;
    }).join("");

    const total = subtotal;
    
    subtotalBox.textContent = "$" + subtotal.toLocaleString();
    totalBox.textContent = "$" + total.toLocaleString();
    document.getElementById("cartCount").textContent = totalItems;
}



/* ============================================= */
/* ELIMINAR DEL CARRITO */
/* ============================================= */
async function eliminarDelCarrito(carrito_id) {
    await supabaseClient
        .from("carrito")
        .delete()
        .eq("id", carrito_id);
    
    cargarCarritoUI();
    showNotification('Producto eliminado del carrito', 'info');
}



/* ============================================= */
/* CAMBIAR CANTIDAD SOLO EN BD */
/* ============================================= */
async function cambiarCantidad(carrito_id, delta) {
    // Obtener la fila actual
    const { data: row, error } = await supabaseClient
        .from("carrito")
        .select("cantidad, producto_id")
        .eq("id", carrito_id)
        .single();

    if (error || !row) return;

    let nuevaCantidad = row.cantidad + delta;

    if (nuevaCantidad <= 0) {
        // Eliminar fila
        await supabaseClient
            .from("carrito")
            .delete()
            .eq("id", carrito_id);
        showNotification('Producto eliminado del carrito', 'info');
    } else {
        // Verificar stock antes de actualizar
        const { data: producto } = await supabaseClient
            .from("productos")
            .select("stock")
            .eq("id", row.producto_id)
            .single();
            
        if (producto && nuevaCantidad > producto.stock) {
            showNotification(`No hay suficiente stock. Máximo: ${producto.stock}`, 'error');
            return;
        }
        
        // Actualizar cantidad
        await supabaseClient
            .from("carrito")
            .update({ cantidad: nuevaCantidad })
            .eq("id", carrito_id);
        showNotification('Cantidad actualizada', 'success');
    }

    // Recargar UI
    cargarCarritoUI();
}



/* ============================================= */
/* INICIALIZAR */
/* ============================================= */
document.addEventListener('DOMContentLoaded', function() {
    cargarProducto();
    cargarCarritoUI();
    
    // Añadir animación de entrada
    setTimeout(() => {
        document.body.classList.add('fade-in');
    }, 100);
});

</script>

</body>
</html>