<?php
session_start();
require_once "db_config.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Pago Pendiente - PetConnect</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body { font-family: 'Poppins', sans-serif; }
</style>
</head>

<body class="bg-yellow-50">

<div class="max-w-xl mx-auto mt-20 bg-white p-10 rounded-2xl shadow-xl text-center">
    <img src="https://cdn-icons-png.flaticon.com/512/3500/3500833.png" class="w-24 mx-auto mb-4">

    <h1 class="text-3xl font-bold text-yellow-600 mb-3">Pago Pendiente ⚠️</h1>

    <p class="text-gray-700 text-lg">Tu pago está en proceso de verificación por MercadoPago.</p>

    <p class="mt-4 text-gray-600">
        Te notificaremos cuando se confirme tu compra.
    </p>

    <a href="marketplace.php"
       class="mt-6 inline-block bg-yellow-600 text-white px-6 py-3 rounded-lg text-lg font-semibold hover:bg-yellow-700 transition">
       Volver al Marketplace
    </a>
</div>

</body>
</html>
