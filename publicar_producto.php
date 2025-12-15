<?php
session_start();
require_once "db_config.php";
include "includes/header.php"; 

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
<title>Publicar Producto</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body { 
    background: linear-gradient(135deg, #f7f2ff, #efe9ff);
    font-family: 'Poppins', sans-serif; 
}

.card {
    background: rgba(255,255,255,0.75);
    backdrop-filter: blur(12px);
    padding: 34px;
    border-radius: 26px;
    box-shadow: 0 15px 45px rgba(123, 58, 237, 0.15);
    animation: fadeInDown .6s ease-out;
}

label {
    color: #6b21a8;
    font-weight: 600;
}

.input {
    width: 100%;
    border: 2px solid #e9ddff;
    background: #f8f5ff;
    padding: 12px 15px;
    border-radius: 12px;
    transition: .2s;
}
.input:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 8px rgba(124,58,237,0.3);
}

.upload {
    border: 2px dashed #bda4ff;
    border-radius: 16px;
    padding: 35px;
    background: #faf6ff;
    text-align: center;
    cursor: pointer;
    transition: .25s;
}
.upload:hover {
    background: #f0e6ff;
    border-color: #7c3aed;
}

.preview-img {
    width: 100%;
    max-height: 260px;
    object-fit: cover;
    border-radius: 16px;
    margin-top: 15px;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.25);
    animation: fadeIn .4s ease;
}

.btn-main {
    background: linear-gradient(135deg, #7c3aed, #9b4dff);
    padding: 14px;
    border-radius: 14px;
    color: white;
    font-weight: 600;
    width: 100%;
    transition: .25s;
    box-shadow: 0 8px 22px rgba(124, 58, 237, 0.35);
}
.btn-main:hover {
    transform: translateY(-2px);
    filter: brightness(1.1);
}

.toast {
    position: fixed;
    bottom: 25px; right: 25px;
    background: #7c3aed;
    color: white;
    padding: 14px 22px;
    border-radius: 14px;
    font-weight: 600;
    display: none;
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}
.toast.show { display: block; animation: fadeIn .4s ease; }

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

</head>
<body>

<div class="max-w-xl mx-auto mt-12 card">

    <h1 class="text-4xl font-bold text-purple-700 mb-6 text-center">
        Publicar Producto
    </h1>

    <form id="productoForm" class="space-y-6">
        <input type="hidden" id="usuarioId" value="<?= $usuarioId ?>">

        <div>
            <label>Nombre del producto</label>
            <input id="nombre" class="input" required>
        </div>

        <div>
            <label>Descripción</label>
            <textarea id="descripcion" class="input h-28"></textarea>
        </div>

        <div>
            <label>Precio (CLP)</label>
            <input type="number" id="precio" class="input" required>
        </div>

        <div>
            <label>Stock disponible</label>
            <input type="number" id="stock" min="1" class="input" required>
        </div>

        <label>Imagen del producto</label>
        <div id="uploadBox" class="upload">
            <p class="text-gray-600">Haz clic o arrastra una imagen aquí</p>
        </div>

        <input type="file" id="imagen" accept="image/*" class="hidden">
        <img id="preview" class="preview-img hidden">

        <button class="btn-main">
            Publicar Producto
        </button>
    </form>

</div>

<div id="toast" class="toast"></div>

<script>
const supabaseClient = supabase.createClient(
    "https://nzivxplcmbswmdcvtxha.supabase.co",
    "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o"
);


function toast(msg, type="success") {
    const box = document.getElementById("toast");
    box.innerText = msg;
    box.style.background = type === "success" ? "#7c3aed" : "#dc2626";
    box.classList.add("show");
    setTimeout(() => box.classList.remove("show"), 3000);
}

document.getElementById("uploadBox").addEventListener("click", () => {
    document.getElementById("imagen").click();
});

document.getElementById("imagen").addEventListener("change", e => {
    const file = e.target.files[0];
    if (!file) return;

    const preview = document.getElementById("preview");
    preview.src = URL.createObjectURL(file);
    preview.classList.remove("hidden");
});

document.getElementById("productoForm").addEventListener("submit", async(e) => {
    e.preventDefault();

    const nombre = document.getElementById("nombre").value;
    const descripcion = document.getElementById("descripcion").value;
    const precio = parseFloat(document.getElementById("precio").value);
    const stock = parseInt(document.getElementById("stock").value);
    const usuario_id = document.getElementById("usuarioId").value;
    const file = document.getElementById("imagen").files[0];

    let imagenPath = null;

    if (file) {
        const path = `${usuario_id}/${Date.now()}_${file.name}`;

        const { error: uploadError } = await supabaseClient
            .storage
            .from("productos-photos")
            .upload(path, file);

        if (uploadError) {
            toast("Error al subir imagen", "error");
            return;
        }

        imagenPath = path;
    }

    const { error } = await supabaseClient
        .from("productos")
        .insert({
            nombre,
            descripcion,
            precio,
            stock,
            usuario_id,
            imagen_url: imagenPath,
            estado: "activo"
        });

    if (error) {
        toast("Error al guardar producto: " + error.message, "error");
        return;
    }

    toast("Producto publicado correctamente ✔️");

    document.getElementById("productoForm").reset();
    document.getElementById("preview").classList.add("hidden");
});
</script>

</body>
</html>
