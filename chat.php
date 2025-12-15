<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$usuarioId = $_SESSION['user_id'];
$mensajeId = $_GET['msg'] ?? null;
$tipoConversacion = $_GET['tipo'] ?? 'adopcion';

$usuarioId_js = json_encode($usuarioId);
$tipoConversacion_js = json_encode($tipoConversacion);
$mensajeId_js = json_encode($mensajeId);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Chat - PetConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #8B5CF6;
            --secondary: #10B981;
            --accent: #F59E0B;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
        }
        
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
        
        .notification-badge {
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            background: linear-gradient(135deg, #EF4444, #DC2626);
            position: absolute;
            top: -8px;
            right: -8px;
            animation: pulse 2s infinite;
        }
        
        .chat-bubble {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 18px;
            margin-bottom: 10px;
            animation: fadeIn 0.25s ease;
        }
        
        .chat-user {
            background: linear-gradient(135deg, #8B5CF6, #6D28D9);
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 5px;
        }
        
        .chat-other {
            background: #f1f5f9;
            color: #334155;
            margin-right: auto;
            border-bottom-left-radius: 5px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .loading-skeleton {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
<!-- HEADER -->
<header class="header-gradient shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center relative">
        <!-- LOGO -->
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-white/30 flex items-center justify-center backdrop-blur-md">
                <img src="logo3.png" alt="Logo" class="w-10 h-10">
            </div>
            <h1 class="text-2xl font-extrabold text-white drop-shadow-sm">PetConnect</h1>
        </div>

        <!-- NAV CENTRADO -->
        <nav class="hidden md:flex gap-10 items-center absolute left-1/2 transform -translate-x-1/2">
            <a href="dashboard.php" class="nav-link text-white/90 hover:text-white transition font-medium">Inicio</a>
            <a href="dashboard.php#mascotas" class="nav-link text-white/90 hover:text-white transition font-medium">Adoptar</a>
            <a href="marketplace.php" class="nav-link text-white/90 hover:text-white transition font-medium">Marketplace</a>
            <a href="dashboard.php#fundacionesCercanas" class="nav-link text-white/90 hover:text-white transition font-medium">Fundaciones</a>
        </nav>

        <!-- MENÚ DERECHA -->
        <div class="flex items-center gap-4">
            <!-- MIS MENSAJES (Activo) -->
            <a href="mensajes.php" class="relative hidden md:flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 text-white shadow-sm border border-white/30 transition-all">
                <i class="fas fa-comments"></i>
                Mis Mensajes
                <span id="unreadBadge" class="notification-badge hidden">0</span>
            </a>

            <!-- PERFIL DROPDOWN -->
            <div class="relative hidden md:flex">
                <button id="perfilBtn" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white shadow-sm border border-white/20 transition-all">
                    <i class="fas fa-user"></i>
                    Perfil
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>
                <div id="perfilMenu" class="absolute right-0 mt-12 w-52 bg-white backdrop-blur-xl border border-white/30 rounded-xl shadow-2xl p-2 hidden animate-fade z-50">
                    <a href="perfil.php" class="w-full text-left px-3 py-2 rounded-lg text-gray-700 hover:bg-purple-50 flex items-center gap-2">
                        <i class="fas fa-user-circle"></i> Ver Perfil
                    </a>
                    <button id="logoutBtn" class="w-full text-left px-3 py-2 rounded-lg text-red-500 hover:bg-red-50 flex items-center gap-2 border-t border-gray-100 mt-1 pt-2">
                        <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                    </button>
                </div>
            </div>

            <button class="md:hidden text-white">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </div>
</header>

<div class="max-w-4xl mx-auto mt-6 px-4 pb-20">
    <!-- CARD DE INFORMACIÓN DEL CHAT -->
    <div id="infoChat" class="bg-white rounded-2xl shadow-lg p-6 mb-6">
        <div class="flex items-center gap-5">
            <!-- IMAGEN O REFERENCIA -->
            <div id="chatImagen" class="w-24 h-24 bg-gray-200 rounded-xl shadow-md overflow-hidden flex items-center justify-center">
                <i class="fas fa-comments text-3xl text-gray-400"></i>
            </div>
            <!-- Nombre + Detalles -->
            <div class="flex-1">
                <h2 id="chatNombre" class="text-xl font-bold text-gray-800 mb-1">Cargando conversación...</h2>
                <p id="chatDetalles" class="text-gray-500">Cargando detalles...</p>
            </div>
        </div>
        <!-- INFO EXTRA (mascota/producto) -->
        <div id="chatInfoExtra" class="grid grid-cols-2 gap-4 mt-5 hidden"></div>
    </div>

    <!-- CONTENEDOR PRINCIPAL DEL CHAT -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200">
        <!-- CABECERA DEL CHAT -->
        <div class="flex items-center gap-3 p-4 border-b border-gray-200 bg-gray-50">
            <div id="userAvatar" class="w-10 h-10 bg-gray-300 rounded-full"></div>
            <div>
                <p id="userName" class="font-semibold text-gray-700">Cargando...</p>
                <p id="userStatus" class="text-xs text-gray-500">En línea</p>
            </div>
            <!-- BOTÓN RECARGAR -->
            <button onclick="recargarChat()" class="ml-auto p-2 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-redo text-gray-600"></i>
            </button>
        </div>

        <!-- LISTA DE MENSAJES -->
        <div class="h-[500px] overflow-y-auto p-4 space-y-4" id="chatBox">
            <div class="text-center text-gray-400 mt-10">
                <i class="fas fa-comments text-3xl opacity-50"></i>
                <p class="mt-2">Cargando mensajes...</p>
            </div>
        </div>

        <!-- INPUT DE MENSAJE -->
        <div class="p-4 border-t border-gray-200 bg-gray-50">
            <div class="flex items-end gap-3">
                <!-- Caja de texto -->
                <div class="flex-1 relative">
                    <textarea id="inputMsg" rows="2"
                        class="w-full border border-gray-300 rounded-xl p-3 pr-12 focus:ring-2 focus:ring-purple-600 focus:border-transparent resize-none"
                        placeholder="Escribe tu mensaje..."
                        onkeydown="manejarTeclado(event)"></textarea>
                    <!-- Emojis -->
                    <button onclick="insertarEmoji('😺')" class="absolute right-3 bottom-3 text-gray-400 hover:text-gray-600">
                        <i class="far fa-smile"></i>
                    </button>
                </div>
                <!-- Botón enviar -->
                <button id="btnEnviar" onclick="enviarMensaje()"
                    class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-6 py-3 rounded-xl shadow-lg font-medium transition flex items-center gap-2 disabled:opacity-50">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
            <!-- MENSAJES RÁPIDOS -->
            <div id="mensajesRapidos" class="flex gap-2 overflow-x-auto mt-4 pb-2"></div>
        </div>
    </div>
</div>

<script>
const SUPABASE_URL = "https://nzivxplcmbswmdcvtxha.supabase.co";
const SUPABASE_KEY = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3MjU2NzQ0NDcsImV4cCI6MjA0MTI1MDQ0N30.9n4F4itMymDq1--Xw3gUAFfd5O7rE6aAKnZ2tYoa1yI";
const supabaseClient = supabase.createClient(SUPABASE_URL, SUPABASE_KEY);

const usuarioId = <?= $usuarioId_js ?>;
const tipoConversacion = <?= $tipoConversacion_js ?>;
const mensajeId = <?= $mensajeId_js ?>;

let otroUsuarioId = null;
let mascotaId = null;
let productoId = null;
let tipoConversacionDB = tipoConversacion === 'marketplace' ? 'producto' : 'adopcion';
let otroUsuarioInfo = null;
let referenciaInfo = null;
let intervaloChat = null;


async function cargarChat() {
    try {
        console.log('🔍 Iniciando carga de chat:', { usuarioId, tipoConversacion, mensajeId });
        
        if (!mensajeId || mensajeId === 'null') {
            mostrarError('No se pudo cargar la conversación. Falta el ID del mensaje.');
            return;
        }

        await obtenerInfoDesdeMensaje();
        
        if (!otroUsuarioId) {
            mostrarError('No se pudo identificar al usuario con quien chatear.');
            return;
        }

        console.log('✅ Datos obtenidos:', { otroUsuarioId, mascotaId, productoId, tipoConversacionDB });

       
        await cargarInfoOtroUsuario();
        
       
        if (tipoConversacionDB === 'adopcion' && mascotaId) {
            await cargarInfoMascota();
        } else if (tipoConversacionDB === 'producto' && productoId) {
            await cargarInfoProducto();
        }
        
      
        actualizarInterfaz();
        
      
        await cargarMensajes();
     
        await marcarComoLeidos();
        
  
        if (!intervaloChat) {
            intervaloChat = setInterval(cargarMensajes, 3000);
        }
        
    } catch (error) {
        console.error('❌ Error en cargarChat:', error);
        mostrarError('Error al cargar el chat: ' + error.message);
    }
}

async function obtenerInfoDesdeMensaje() {
    try {
        console.log('📨 Obteniendo información del mensaje:', mensajeId);
        
        const { data: mensaje, error } = await supabaseClient
            .from('mensajes')
            .select('*')
            .eq('id', mensajeId)
            .single();
            
        if (error) {
            console.error('❌ Error obteniendo mensaje:', error);
            throw error;
        }
        
        console.log('✅ Mensaje encontrado:', mensaje);
        

        if (mensaje.remitente_id === usuarioId) {
            otroUsuarioId = mensaje.destinatario_id;
        } else {
            otroUsuarioId = mensaje.remitente_id;
        }
        
        tipoConversacionDB = mensaje.tipo_conversacion;
        

        if (tipoConversacionDB === 'adopcion') {
            mascotaId = mensaje.referencia_id;
        } else if (tipoConversacionDB === 'producto') {
            productoId = mensaje.referencia_id;
        }
        
    } catch (error) {
        console.error('❌ Error obteniendo información del mensaje:', error);
        throw error;
    }
}

async function cargarInfoOtroUsuario() {
    try {
        const { data: usuario, error } = await supabaseClient
            .from('usuarios')
            .select('nombre, apellido, nombre_organizacion, tipo_usuario, foto_perfil')
            .eq('id', otroUsuarioId)
            .single();
            
        if (error) throw error;
        
        otroUsuarioInfo = usuario;
        
    } catch (error) {
        console.error('❌ Error cargando info del usuario:', error);
        otroUsuarioInfo = {
            nombre: 'Usuario',
            apellido: '',
            nombre_organizacion: 'Usuario',
            tipo_usuario: 'usuario'
        };
    }
}

async function cargarInfoMascota() {
    try {
        const { data: mascota, error } = await supabaseClient
            .from('mascotas')
            .select('nombre, imagen_url, especie, raza, edad_meses, tamaño')
            .eq('id', mascotaId)
            .single();
            
        if (error) throw error;
        
        referenciaInfo = { ...mascota, tipo: 'mascota' };
        
    } catch (error) {
        console.error('❌ Error cargando info de mascota:', error);
        referenciaInfo = {
            nombre: 'Mascota',
            imagen_url: null,
            tipo: 'mascota'
        };
    }
}

async function cargarInfoProducto() {
    try {
        const { data: producto, error } = await supabaseClient
            .from('productos')
            .select('nombre, imagen, precio, descripcion, categoria')
            .eq('id', productoId)
            .single();
            
        if (error) throw error;
        
        referenciaInfo = { ...producto, tipo: 'producto' };
        
    } catch (error) {
        console.error('❌ Error cargando info de producto:', error);
        referenciaInfo = {
            nombre: 'Producto',
            imagen: null,
            tipo: 'producto'
        };
    }
}

function actualizarInterfaz() {
    if (!otroUsuarioInfo) {
        console.warn('⚠️ No hay info del usuario');
        return;
    }
    
    const nombreUsuario = otroUsuarioInfo.tipo_usuario === 'fundacion' 
        ? otroUsuarioInfo.nombre_organizacion 
        : `${otroUsuarioInfo.nombre} ${otroUsuarioInfo.apellido}`;
    
    const userAvatar = document.getElementById('userAvatar');
    const userName = document.getElementById('userName');
    const userStatus = document.getElementById('userStatus');
    
    userAvatar.innerHTML = otroUsuarioInfo.foto_perfil 
        ? `<img src="${otroUsuarioInfo.foto_perfil}" class="w-10 h-10 rounded-full object-cover">`
        : `<div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold">${nombreUsuario.charAt(0)}</div>`;
    
    userName.textContent = nombreUsuario;
    userStatus.textContent = otroUsuarioInfo.tipo_usuario === 'fundacion' ? 'Fundación' : 'Usuario';
    
  
    if (referenciaInfo) {
        actualizarInfoReferencia();
    } else {
        const chatImagen = document.getElementById('chatImagen');
        const chatNombre = document.getElementById('chatNombre');
        const chatDetalles = document.getElementById('chatDetalles');
        
        chatImagen.innerHTML = otroUsuarioInfo.foto_perfil 
            ? `<img src="${otroUsuarioInfo.foto_perfil}" class="w-20 h-20 rounded-xl object-cover">`
            : `<div class="w-20 h-20 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white text-2xl font-bold">${nombreUsuario.charAt(0)}</div>`;
        
        chatNombre.textContent = nombreUsuario;
        chatDetalles.textContent = otroUsuarioInfo.tipo_usuario === 'fundacion' ? 'Fundación de rescate' : 'Usuario';
    }
    
    actualizarMensajesRapidos();
}

function actualizarInfoReferencia() {
    const chatImagen = document.getElementById('chatImagen');
    const chatNombre = document.getElementById('chatNombre');
    const chatDetalles = document.getElementById('chatDetalles');
    const chatInfoExtra = document.getElementById('chatInfoExtra');
    
    if (referenciaInfo.tipo === 'mascota') {
        chatImagen.innerHTML = referenciaInfo.imagen_url 
            ? `<img src="${referenciaInfo.imagen_url}" class="w-20 h-20 rounded-xl object-cover">`
            : `<div class="w-20 h-20 rounded-xl bg-gradient-to-r from-green-500 to-blue-500 flex items-center justify-center text-white text-2xl"><i class="fas fa-paw"></i></div>`;
        
        chatNombre.textContent = referenciaInfo.nombre || 'Mascota';
        chatDetalles.textContent = `${referenciaInfo.especie || ''} • ${referenciaInfo.raza || 'Mestizo'}`;
        
        chatInfoExtra.classList.remove('hidden');
        chatInfoExtra.innerHTML = `
            <div class="text-center p-3 bg-gray-50 rounded-lg">
                <div class="text-sm text-gray-600 mb-1">Edad</div>
                <div class="font-semibold">${referenciaInfo.edad_meses || 'N/A'} meses</div>
            </div>
            <div class="text-center p-3 bg-gray-50 rounded-lg">
                <div class="text-sm text-gray-600 mb-1">Tamaño</div>
                <div class="font-semibold">${referenciaInfo.tamaño || 'N/A'}</div>
            </div>
        `;
    } else if (referenciaInfo.tipo === 'producto') {
        chatImagen.innerHTML = referenciaInfo.imagen 
            ? `<img src="${referenciaInfo.imagen}" class="w-20 h-20 rounded-xl object-cover">`
            : `<div class="w-20 h-20 rounded-xl bg-gradient-to-r from-yellow-500 to-orange-500 flex items-center justify-center text-white text-2xl"><i class="fas fa-shopping-bag"></i></div>`;
        
        chatNombre.textContent = referenciaInfo.nombre || 'Producto';
        
        const precio = referenciaInfo.precio 
            ? new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP' }).format(referenciaInfo.precio)
            : 'Consultar precio';
        
        chatDetalles.textContent = `${referenciaInfo.categoria || 'Producto'} • ${precio}`;
    }
}

function actualizarMensajesRapidos() {
    const mensajesRapidos = document.getElementById('mensajesRapidos');
    
    if (tipoConversacion === 'adopcion') {
        mensajesRapidos.innerHTML = `
            <button onclick="enviarMensajeRapido('Hola, ¿podrían darme más información sobre la mascota?')" 
                    class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full whitespace-nowrap transition-colors">
                👋 Más información
            </button>
            <button onclick="enviarMensajeRapido('Me gustaría coordinar una visita para conocer a la mascota.')" 
                    class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full whitespace-nowrap transition-colors">
                📅 Coordinar visita
            </button>
            <button onclick="enviarMensajeRapido('¿Cuáles son los requisitos para adoptar?')" 
                    class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full whitespace-nowrap transition-colors">
                ❓ Requisitos
            </button>
        `;
    } else if (tipoConversacion === 'marketplace') {
        mensajesRapidos.innerHTML = `
            <button onclick="enviarMensajeRapido('Hola, ¿podrían darme más información sobre el producto?')" 
                    class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full whitespace-nowrap transition-colors">
                👋 Más información
            </button>
            <button onclick="enviarMensajeRapido('¿Tienes disponibilidad inmediata?')" 
                    class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full whitespace-nowrap transition-colors">
                📦 Disponibilidad
            </button>
            <button onclick="enviarMensajeRapido('¿Hacen envíos a mi comuna?')" 
                    class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-full whitespace-nowrap transition-colors">
                🚚 Envíos
            </button>
        `;
    }
}

async function cargarMensajes() {
    try {
        const referenciaId = tipoConversacionDB === 'adopcion' ? mascotaId : productoId;
        
        let query = supabaseClient
            .from('mensajes')
            .select('*')
            .eq('tipo_conversacion', tipoConversacionDB)
            .or(`and(remitente_id.eq.${usuarioId},destinatario_id.eq.${otroUsuarioId}),and(remitente_id.eq.${otroUsuarioId},destinatario_id.eq.${usuarioId})`)
            .order('creado_en', { ascending: true });

        if (referenciaId) {
            query = query.eq('referencia_id', referenciaId);
        }

        const { data: mensajes, error } = await query;

        if (error) throw error;

        const chatBox = document.getElementById('chatBox');
        
        if (!mensajes || mensajes.length === 0) {
            chatBox.innerHTML = `
                <div class="text-center py-12 text-gray-500">
                    <i class="fas fa-comments text-4xl mb-4 opacity-30"></i>
                    <p class="text-lg font-medium text-gray-700">Aún no hay mensajes</p>
                    <p class="text-sm text-gray-500 mt-2">Envía el primer mensaje para iniciar la conversación</p>
                </div>
            `;
            return;
        }

        let mensajesHTML = '';
        let fechaAnterior = null;
        
        mensajes.forEach(mensaje => {
            const fechaMensaje = new Date(mensaje.creado_en);
            const fechaStr = fechaMensaje.toLocaleDateString('es-CL');
            
            if (fechaStr !== fechaAnterior) {
                mensajesHTML += `
                    <div class="text-center my-4">
                        <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            ${fechaStr === new Date().toLocaleDateString('es-CL') ? 'Hoy' : fechaStr}
                        </span>
                    </div>
                `;
                fechaAnterior = fechaStr;
            }
            
            const esUsuario = mensaje.remitente_id === usuarioId;
            const hora = fechaMensaje.toLocaleTimeString('es-CL', {
                hour: '2-digit',
                minute: '2-digit'
            });
            
            mensajesHTML += `
                <div class="flex ${esUsuario ? 'justify-end' : 'justify-start'}">
                    <div class="chat-bubble ${esUsuario ? 'chat-user' : 'chat-other'}">
                        <div class="mb-1 whitespace-pre-wrap">${mensaje.contenido}</div>
                        <div class="text-xs opacity-70 text-right">
                            <span>${hora}</span>
                            ${esUsuario && mensaje.leido ? '<i class="fas fa-check ml-2 text-xs"></i>' : ''}
                        </div>
                    </div>
                </div>
            `;
        });

        chatBox.innerHTML = mensajesHTML;
        chatBox.scrollTop = chatBox.scrollHeight;
        
    } catch (error) {
        console.error('❌ Error al cargar mensajes:', error);
    }
}

async function enviarMensaje() {
    const input = document.getElementById('inputMsg');
    const mensaje = input.value.trim();
    
    if (!mensaje) {
        mostrarError('Por favor escribe un mensaje');
        return;
    }

    const btnEnviar = document.getElementById('btnEnviar');
    btnEnviar.disabled = true;
    
    try {
        const referenciaId = tipoConversacionDB === 'adopcion' ? mascotaId : productoId;
        
        const mensajeData = {
            remitente_id: usuarioId,
            destinatario_id: otroUsuarioId,
            contenido: mensaje,
            tipo_conversacion: tipoConversacionDB,
            leido: false,
            creado_en: new Date().toISOString()
        };

        if (referenciaId) {
            mensajeData.referencia_id = referenciaId;
        }

        const { error } = await supabaseClient
            .from('mensajes')
            .insert(mensajeData);

        if (error) throw error;

        input.value = '';
        btnEnviar.disabled = false;
        
        await cargarMensajes();
        input.focus();
        
    } catch (error) {
        console.error('❌ Error al enviar mensaje:', error);
        mostrarError('Error al enviar mensaje');
        btnEnviar.disabled = false;
    }
}

async function enviarMensajeRapido(texto) {
    const input = document.getElementById('inputMsg');
    input.value = texto;
    await enviarMensaje();
}

async function marcarComoLeidos() {
    try {
        const referenciaId = tipoConversacionDB === 'adopcion' ? mascotaId : productoId;
        
        let query = supabaseClient
            .from('mensajes')
            .update({ leido: true })
            .eq('destinatario_id', usuarioId)
            .eq('remitente_id', otroUsuarioId)
            .eq('tipo_conversacion', tipoConversacionDB)
            .eq('leido', false);

        if (referenciaId) {
            query = query.eq('referencia_id', referenciaId);
        }

        await query;

    } catch (error) {
        console.warn('⚠️ Error marcando mensajes como leídos:', error);
    }
}

/****************************************
 * FUNCIONES AUXILIARES
 ****************************************/
function manejarTeclado(event) {
    if (event.key === 'Enter' && !event.shiftKey && !event.ctrlKey) {
        event.preventDefault();
        enviarMensaje();
    }
    if (event.key === 'Enter' && event.ctrlKey) {
        event.preventDefault();
        const input = document.getElementById('inputMsg');
        const cursorPos = input.selectionStart;
        const textBefore = input.value.substring(0, cursorPos);
        const textAfter = input.value.substring(cursorPos);
        input.value = textBefore + '\n' + textAfter;
        input.selectionStart = input.selectionEnd = cursorPos + 1;
    }
}

function insertarEmoji(emoji) {
    const input = document.getElementById('inputMsg');
    const cursorPos = input.selectionStart;
    const textBefore = input.value.substring(0, cursorPos);
    const textAfter = input.value.substring(cursorPos);
    input.value = textBefore + emoji + textAfter;
    input.selectionStart = input.selectionEnd = cursorPos + emoji.length;
    input.focus();
}

function recargarChat() {
    clearInterval(intervaloChat);
    intervaloChat = null;
    cargarChat();
}

function mostrarError(mensaje) {
    alert(mensaje);
}

/****************************************
 * INICIALIZACIÓN
 ****************************************/
document.addEventListener('DOMContentLoaded', () => {
    cargarChat();
    
    setTimeout(() => {
        const input = document.getElementById('inputMsg');
        if (input) input.focus();
    }, 500);
    
    window.addEventListener('beforeunload', () => {
        clearInterval(intervaloChat);
    });
});
</script>
</body>
</html>