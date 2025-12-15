<?php
session_start();
require_once "db_config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Checkout - PetConnect</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #f0f4f8 100%);
    min-height: 100vh;
}

.card {
    background: white;
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    border: 1px solid rgba(229, 231, 235, 0.8);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
}

.header-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.badge-seguro {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    color: #0369a1;
    border: 1px solid #bae6fd;
}

.pet-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.input-field {
    transition: all 0.3s ease;
    border: 2px solid #e5e7eb;
}

.input-field:focus {
    border-color: #8b5cf6;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    outline: none;
}

.product-card {
    background: linear-gradient(135deg, #ffffff 0%, #fafafa 100%);
    border: 1px solid rgba(229, 231, 235, 0.8);
    transition: all 0.3s ease;
}

.product-card:hover {
    border-color: #8b5cf6;
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
}

.progress-bar {
    height: 4px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    border-radius: 2px;
    margin: 20px 0;
}

.pay-button {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.pay-button:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
}

.pay-button:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}
</style>
</head>

<body class="min-h-screen">

<!-- HEADER -->
<header class="header-gradient shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center relative">

        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-white/30 flex items-center justify-center backdrop-blur-sm shadow">
                <img src="logo3.png" class="w-10 h-10">
            </div>
            <h1 class="text-2xl font-extrabold text-white drop-shadow-sm">PetConnect</h1>
        </div>

        <nav class="hidden md:flex gap-10 items-center absolute left-1/2 -translate-x-1/2 font-medium">
            <a href="dashboard.php" class="nav-link text-white/90 hover:text-white transition-colors">Inicio</a>
            <a href="marketplace.php" class="nav-link text-white/90 hover:text-white transition-colors">Marketplace</a>
            <a href="checkout.php" class="nav-link text-white font-bold border-b-2 pb-1 border-white">Checkout</a>
        </nav>

        <div class="hidden md:flex items-center text-white opacity-90 text-sm bg-white/10 px-4 py-2 rounded-full">
            <i class="fa-solid fa-lock mr-2"></i> Pago 100% Seguro
        </div>

    </div>
</header>

<!-- CONTENIDO PRINCIPAL -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
    
    <!-- PROGRESO -->
    <div class="mb-10 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Finaliza tu <span class="pet-gradient">Compra</span></h2>
        <p class="text-gray-600 mb-4">Revisa tu pedido y completa los datos de envío</p>
        <div class="flex justify-center items-center space-x-8">
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold">1</div>
                <span class="text-sm font-medium text-gray-700 mt-2">Carrito</span>
            </div>
            <div class="w-24 progress-bar"></div>
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold border-2 border-purple-600">2</div>
                <span class="text-sm font-medium text-gray-700 mt-2">Envío</span>
            </div>
            <div class="w-24 bg-gray-200 h-1 rounded"></div>
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center font-bold">3</div>
                <span class="text-sm font-medium text-gray-400 mt-2">Pago</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- COLUMNA IZQUIERDA - PRODUCTOS Y TOTAL -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- TARJETA PRODUCTOS -->
            <div class="card">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 flex items-center gap-3">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-cart-shopping text-purple-600"></i>
                            </div>
                            Tu Carrito
                        </h3>
                        <p class="text-gray-500 text-sm mt-1">Productos seleccionados para comprar</p>
                    </div>
                    <span class="bg-purple-50 text-purple-700 text-sm font-medium px-4 py-2 rounded-full">
                        <span id="itemCount">0</span> productos
                    </span>
                </div>

                <div id="cartItems" class="space-y-4 max-h-[400px] overflow-y-auto pr-2">
                    <div class="flex items-center justify-center py-12">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fa-solid fa-spinner fa-spin text-purple-600 text-xl"></i>
                            </div>
                            <p class="text-gray-600">Cargando tu carrito...</p>
                        </div>
                    </div>
                </div>

                <!-- RESUMEN TOTAL -->
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <div class="bg-gradient-to-r from-purple-50 to-indigo-50 p-6 rounded-xl">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-gray-700 font-medium">Subtotal</span>
                            <span id="subtotal" class="text-gray-800 font-medium">$0</span>
                        </div>
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-gray-700 font-medium">Envío</span>
                            <span class="text-green-600 font-medium">Gratis</span>
                        </div>
                        <div class="flex justify-between items-center text-lg font-bold pt-3 border-t border-purple-100">
                            <span class="text-gray-800">Total a pagar</span>
                            <span id="total" class="text-2xl text-purple-700">$0</span>
                        </div>
                    </div>
                </div>

                <!-- SELLOS DE SEGURIDAD -->
                <div class="mt-8 grid grid-cols-2 gap-4">
                    <div class="badge-seguro px-4 py-3 rounded-xl flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-shield-halved text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-sm">Compra Protegida</p>
                            <p class="text-xs text-blue-600">Garantía de devolución</p>
                        </div>
                    </div>
                    <div class="badge-seguro px-4 py-3 rounded-xl flex items-center gap-3">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-lock text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-sm">SSL Encriptado</p>
                            <p class="text-xs text-green-600">Datos seguros</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- COLUMNA DERECHA - DATOS DE ENVÍO -->
        <div class="space-y-8">
            
            <!-- TARJETA ENVÍO -->
            <div class="card">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-600 to-pink-600 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-truck text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Datos de Envío</h3>
                        <p class="text-gray-500 text-sm">Completa tu información de entrega</p>
                    </div>
                </div>

                <form id="checkoutForm" class="space-y-5">
                    <div class="space-y-2">
                        <label class="font-semibold text-gray-700 text-sm flex items-center gap-2">
                            <i class="fa-regular fa-user text-purple-600"></i>
                            Nombre Completo
                        </label>
                        <input id="nombre" 
                               class="w-full p-3.5 border input-field rounded-xl text-gray-800 placeholder-gray-400"
                               placeholder="Ingresa tu nombre completo"
                               required>
                    </div>

                    <div class="space-y-2">
                        <label class="font-semibold text-gray-700 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-house text-purple-600"></i>
                            Dirección
                        </label>
                        <input id="direccion" 
                               class="w-full p-3.5 border input-field rounded-xl text-gray-800 placeholder-gray-400"
                               placeholder="Calle, número, departamento"
                               required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="font-semibold text-gray-700 text-sm flex items-center gap-2">
                                <i class="fa-solid fa-location-dot text-purple-600"></i>
                                Comuna
                            </label>
                            <input id="comuna" 
                                   class="w-full p-3.5 border input-field rounded-xl text-gray-800 placeholder-gray-400"
                                   placeholder="Ej: Providencia"
                                   required>
                        </div>

                        <div class="space-y-2">
                            <label class="font-semibold text-gray-700 text-sm flex items-center gap-2">
                                <i class="fa-solid fa-phone text-purple-600"></i>
                                Teléfono
                            </label>
                            <input id="telefono" 
                                   class="w-full p-3.5 border input-field rounded-xl text-gray-800 placeholder-gray-400"
                                   placeholder="+56 9 1234 5678"
                                   required>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button id="pagoBtn" 
                                type="submit" 
                                class="pay-button w-full text-white py-4 rounded-xl text-lg font-semibold transition-all duration-300">
                            <span class="flex items-center justify-center gap-3">
                                <i class="fa-solid fa-credit-card"></i>
                                Proceder al Pago
                            </span>
                        </button>
                    </div>
                </form>

                <!-- INFORMACIÓN DE SEGURIDAD -->
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <div class="flex items-start gap-3 text-gray-500 text-sm">
                        <i class="fa-solid fa-circle-info text-purple-500 mt-0.5"></i>
                        <p>Tus datos están protegidos con encriptación de alta seguridad. No almacenamos información de pago.</p>
                    </div>
                </div>
            </div>

            <!-- TARJETA AYUDA -->
            <div class="card bg-gradient-to-r from-gray-50 to-gray-100 border-gray-200">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-headset text-white"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">¿Necesitas ayuda?</h4>
                        <p class="text-gray-600 text-sm">Estamos aquí para ayudarte</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <a href="#" class="flex items-center gap-3 text-gray-700 hover:text-purple-600 transition-colors p-2 rounded-lg hover:bg-white/50">
                        <i class="fa-regular fa-envelope text-gray-400"></i>
                        <span class="text-sm">soporte@petconnect.cl</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 text-gray-700 hover:text-purple-600 transition-colors p-2 rounded-lg hover:bg-white/50">
                        <i class="fa-brands fa-whatsapp text-green-500"></i>
                        <span class="text-sm">+56 9 8765 4321</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
const supabaseClient = supabase.createClient(
    "https://nzivxplcmbswmdcvtxha.supabase.co",
    "<?= $supabase_key ?>"
);

const userId = "<?= $_SESSION['user_id'] ?>";

/* -----------------------------------------
   AUTOCARGAR DATOS DEL USUARIO
----------------------------------------- */
async function cargarDatosUsuario() {
    const { data, error } = await supabaseClient
        .from("usuarios")
        .select("nombre, direccion, comuna, telefono")
        .eq("id", userId)
        .single();

    if (error || !data) return;

    document.getElementById("nombre").value = data.nombre || "";
    document.getElementById("direccion").value = data.direccion || "";
    document.getElementById("comuna").value = data.comuna || "";
    document.getElementById("telefono").value = data.telefono || "";
}
cargarDatosUsuario();

/* -----------------------------------------
   CARGAR CARRITO
----------------------------------------- */
async function loadCart() {
    const { data, error } = await supabaseClient
    .from("carrito")
    .select(`
        id,
        cantidad,
        producto_id,
        productos ( id, nombre, precio, imagen_url )
    `)
    .eq("usuario_id", userId);

    const container = document.getElementById("cartItems");

    if (error) {
        container.innerHTML = `
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <p class="text-red-600 font-medium">Error cargando el carrito</p>
                <p class="text-gray-500 text-sm mt-2">Por favor, intenta nuevamente</p>
            </div>
        `;
        return;
    }

    if (!data.length) {
        container.innerHTML = `
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-cart-shopping text-gray-400 text-2xl"></i>
                </div>
                <p class="text-gray-600 font-medium">Tu carrito está vacío</p>
                <p class="text-gray-500 text-sm mt-2">Agrega productos para continuar</p>
                <a href="marketplace.php" class="inline-block mt-4 px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                    Ir al Marketplace
                </a>
            </div>
        `;
        document.getElementById("itemCount").textContent = "0";
        return;
    }

    let total = 0;
    let subtotal = 0;
    let itemCount = 0;

    container.innerHTML = data.map(item => {
        if (!item.productos) {
            supabaseClient.from("carrito").delete().eq("id", item.id);
            return "";
        }

        const p = item.productos;
        const itemTotal = p.precio * item.cantidad;
        total += itemTotal;
        subtotal += itemTotal;
        itemCount += item.cantidad;

        const imageUrl = p.imagen_url
            ? "https://nzivxplcmbswmdcvtxha.supabase.co/storage/v1/object/public/productos-photos/" + p.imagen_url
            : "https://placehold.co/100x80?text=Sin+Imagen";

        return `
        <div class="product-card p-4 rounded-xl">
            <div class="flex items-center gap-4">
                <img src="${imageUrl}" 
                     class="w-24 h-24 object-cover rounded-lg border border-gray-200 shadow-sm">
                
                <div class="flex-1">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold text-gray-800 text-lg">${p.nombre}</p>
                            <p class="text-purple-600 font-bold text-xl mt-1">$${p.precio.toLocaleString()}</p>
                        </div>
                        <div class="text-right">
                            <div class="flex items-center gap-2 bg-gray-50 px-3 py-1 rounded-lg">
                                <span class="text-gray-600 text-sm">Cantidad:</span>
                                <span class="font-bold text-gray-800">${item.cantidad}</span>
                            </div>
                            <p class="text-gray-800 font-medium mt-2">$${itemTotal.toLocaleString()}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;
    }).join("");

    // Actualizar contadores
    document.getElementById("itemCount").textContent = itemCount;
    document.getElementById("subtotal").textContent = "$" + subtotal.toLocaleString();
    document.getElementById("total").textContent = "$" + total.toLocaleString();
}

loadCart();

/* -----------------------------------------
   OBTENER CARRITO PARA MERCADOPAGO
----------------------------------------- */
async function obtenerCarrito() {
    const { data } = await supabaseClient
        .from("carrito")
        .select(`
            id,
            cantidad,
            productos:producto_id (id, nombre, precio)
        `)
        .eq("usuario_id", userId);

    if (!data) return [];
    return data.filter(i => i.productos !== null);
}

/* -----------------------------------------
   PROCESAR CHECKOUT
----------------------------------------- */
document.getElementById("checkoutForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const btn = document.getElementById("pagoBtn");
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `
        <span class="flex items-center justify-center gap-3">
            <i class="fa-solid fa-spinner fa-spin"></i>
            Procesando...
        </span>
    `;

    const nombre = document.getElementById("nombre").value;
    const carrito = await obtenerCarrito();

    if (!carrito.length) {
        Swal.fire({
            icon: 'warning',
            title: 'Carrito vacío',
            text: 'Agrega productos antes de continuar',
            confirmButtonColor: '#8b5cf6'
        });
        btn.disabled = false;
        btn.innerHTML = originalText;
        return;
    }

    const payer = {
        name: nombre,
        email: "<?= $_SESSION['email'] ?? 'cliente@correo.com' ?>"
    };

    const items = carrito.map(item => ({
        title: item.productos.nombre,
        quantity: item.cantidad,
        unit_price: item.productos.precio
    }));

    try {
        const res = await fetch("create_preference.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ items, payer })
        });

        const data = await res.json();

        if (data.init_point) {
            // Animación antes de redirigir
            btn.innerHTML = `
                <span class="flex items-center justify-center gap-3">
                    <i class="fa-solid fa-check"></i>
                    Redirigiendo...
                </span>
            `;
            setTimeout(() => {
                window.location.href = data.init_point;
            }, 1000);
        } else {
            throw new Error('Error en la respuesta del servidor');
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Hubo un problema creando la orden de pago',
            confirmButtonColor: '#8b5cf6'
        });
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
});
</script>

<!-- SweetAlert para mejores notificaciones -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>