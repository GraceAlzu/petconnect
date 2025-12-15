<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$usuarioId = $_SESSION['user_id'];
$mensajeId = $_GET['msg'] ?? null;

if (!$mensajeId) die("Chat no encontrado.");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Chat Marketplace</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
.chat-bubble {
    max-width: 70%;
    padding: 12px 16px;
    border-radius: 18px;
    margin-bottom: 10px;
    animation: fadeIn 0.25s ease;
}

.chat-user {
    background: linear-gradient(135deg, #10B981, #059669);
    color: white;
    margin-left: auto;
    border-bottom-right-radius: 5px;
}

.chat-seller {
    background: #f1f5f9;
    color: #334155;
    margin-right: auto;
    border-bottom-left-radius: 5px;
}
</style>

</head>

<body class="bg-gray-100">

<!-- HEADER -->
<header class="bg-gradient-to-r from-green-600 to-emerald-700 shadow-lg mb-6">
  <div class="max-w-5xl mx-auto px-6 py-4 flex items-center gap-4">
      <button onclick="history.back()" class="text-white text-xl">
        <i class="fas fa-arrow-left"></i>
      </button>
      <h1 class="text-2xl font-bold text-white">Chat Marketplace</h1>
  </div>
</header>

<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg p-4">

  <!-- INFO -->
  <div id="infoProducto" class="flex gap-4 items-center p-4 bg-gray-50 rounded-xl mb-4"></div>

  <!-- MENSAJES -->
  <div id="chatBox" class="h-[420px] overflow-y-auto px-2 py-4 bg-gray-50 rounded-xl mb-4"></div>

  <!-- INPUT -->
  <div class="flex gap-3">
      <textarea id="inputMsg" rows="2"
          class="flex-1 border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500"></textarea>

      <button onclick="enviarMensaje()"
          class="bg-green-600 hover:bg-green-700 text-white px-5 rounded-xl text-xl">
          <i class="fas fa-paper-plane"></i>
      </button>
  </div>

</div>

<script>
const SUPABASE_URL = "https://nzivxplcmbswmdcvtxha.supabase.co";
const SUPABASE_KEY = "<?= $supabase_key ?>";
const supabaseClient = supabase.createClient(SUPABASE_URL, SUPABASE_KEY);

const usuarioId = "<?= $usuarioId ?>";
const mensajePadreId = "<?= $mensajeId ?>";

let productoGlobal = null;

/** Cargar chat **/
async function cargarChat() {

    const { data: msg } = await supabaseClient
        .from("mensajes")
        .select(`
            *,
            producto:producto_id(nombre, imagen),
            vendedor:vendedor_id(nombre_organizacion)
        `)
        .eq("id", mensajePadreId)
        .single();

    productoGlobal = msg;

    document.getElementById("infoProducto").innerHTML = `
        <img src="${msg.producto.imagen}"
             class="w-20 h-20 rounded-xl object-cover">
        <div>
            <h3 class="font-semibold text-gray-800 text-lg">${msg.producto.nombre}</h3>
            <p class="text-sm text-gray-500">Vendedor: ${msg.vendedor.nombre_organizacion}</p>
        </div>
    `;

    await cargarMensajes();
}

/** Cargar historial **/
async function cargarMensajes() {
    const { data: mensajes } = await supabaseClient
        .from("mensajes")
        .select("*")
        .eq("mensaje_padre", mensajePadreId)
        .order("fecha", { ascending: true });

    const box = document.getElementById("chatBox");
    box.innerHTML = "";

    mensajes.forEach(m => {
        box.innerHTML += `
          <div class="chat-bubble ${m.usuario_id === usuarioId ? 'chat-user' : 'chat-seller'}">
              ${m.mensaje}
              <div class="text-xs mt-1 opacity-70">
                  ${new Date(m.fecha).toLocaleTimeString()}
              </div>
          </div>
        `;
    });

    box.scrollTop = box.scrollHeight;
}

/** Enviar mensaje **/
async function enviarMensaje() {
    const txt = document.getElementById("inputMsg");
    const mensaje = txt.value.trim();
    if (!mensaje) return;

    await supabaseClient.from("mensajes").insert({
        mensaje,
        usuario_id: usuarioId,
        origen: "marketplace",
        mensaje_padre: mensajePadreId,
        producto_id: productoGlobal.producto_id,
        vendedor_id: productoGlobal.vendedor_id,
        fecha: new Date().toISOString()
    });

    txt.value = "";
    cargarMensajes();
}

/** START **/
cargarChat();
</script>

</body>
</html>
