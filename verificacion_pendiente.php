<?php
session_start();
// Si el usuario no está logueado, redirigir al login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
// Si el usuario ya está verificado, redirigir al dashboard
if ($_SESSION['user_verified']) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación Pendiente - PetConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-md p-6">
        <div class="text-center">
            <div class="text-yellow-500 text-5xl mb-4">
                <i class="fas fa-envelope-circle-check"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Verificación Pendiente</h1>
            <p class="text-gray-600 mb-4">
                Hemos enviado un enlace de verificación a tu correo electrónico. 
                Por favor, revisa tu bandeja de entrada y haz clic en el enlace para verificar tu cuenta.
            </p>
            <p class="text-gray-600 mb-6">
                Si no has recibido el correo, revisa tu carpeta de spam o 
                <a href="reenviar_verificacion.php" class="text-indigo-600 hover:text-indigo-500">solicita un nuevo enlace</a>.
            </p>
            <div class="flex justify-center space-x-4">
                <a href="logout.php" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                    Cerrar Sesión
                </a>
                <a href="index.php" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                    Ir al Inicio
                </a>
            </div>
        </div>
    </div>
</body>
</html>