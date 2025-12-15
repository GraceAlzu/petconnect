<?php
$email = $_GET['email'] ?? '';
$correoError = isset($_GET['correo']) && $_GET['correo'] === 'error';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Exitoso - PetConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-md p-8">
        <div class="text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-green-600 text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">¡Registro Exitoso!</h1>
            
            <?php if (!$correoError): ?>
                <p class="text-gray-600 mb-4">
                    Hemos enviado un enlace de verificación a <strong><?php echo htmlspecialchars($email); ?></strong>
                </p>
                <p class="text-sm text-gray-500 mb-6">
                    Por favor revisa tu bandeja de entrada y haz clic en el enlace para activar tu cuenta.
                </p>
            <?php else: ?>
                <p class="text-gray-600 mb-4">
                    Tu cuenta ha sido creada, pero hubo un problema al enviar el correo de verificación.
                </p>
                <p class="text-sm text-gray-500 mb-6">
                    Por favor contacta al soporte para activar tu cuenta.
                </p>
            <?php endif; ?>
            
            <div class="space-y-3">
                <a href="login.php" 
                   class="w-full bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700 transition-colors block text-center">
                    Ir al Inicio de Sesión
                </a>
                <a href="index.php" 
                   class="w-full bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors block text-center">
                    Volver al Inicio
                </a>
            </div>
        </div>
    </div>
</body>
</html>