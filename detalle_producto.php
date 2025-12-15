<?php
session_start();
require_once "db_config.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Producto no encontrado");
}

$producto = supabaseRequest(
    "GET",
    "productos?id=eq.$id&select=*,usuarios(nombre,apellido,tipo_usuario,nombre_organizacion)"
);

if (!$producto) {
    die("No existe el producto");
}

$p = $producto[0];

$vendedor = ($p['usuarios']['tipo_usuario'] === 'fundacion')
    ? $p['usuarios']['nombre_organizacion']
    : $p['usuarios']['nombre'] . " " . $p['usuarios']['apellido'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title><?= $p['titulo'] ?></title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-8">

<div class="max-w-3xl mx-auto bg-white shadow-xl rounded-xl p-6">

    <img src="<?= $p['imagen_url'] ?: 'https://placehold.co/600x400' ?>" 
         class="w-full h-80 object-cover rounded-xl mb-6">

    <h1 class="text-3xl font-bold text-purple-700 mb-2"><?= $p['titulo'] ?></h1>

    <p class="text-gray-600 mb-2 text-lg">Precio: 
        <span class="text-purple-600 font-extrabold">$<?= $p['precio'] ?></span>
    </p>

    <p class="text-gray-600 mb-4">Vendedor: <strong><?= $vendedor ?></strong></p>

    <p class="text-gray-800 leading-relaxed"><?= $p['descripcion'] ?></p>

    <a href="marketplace.php" class="block mt-6 text-purple-600 hover:underline">
        ← Volver al Marketplace
    </a>

</div>

</body>
</html>
