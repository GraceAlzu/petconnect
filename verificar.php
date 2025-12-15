<?php
// verificar.php - VERIFICAR CUENTA AL RECIBIR TOKEN
require_once 'db_config.php';
require_once 'email_functions.php';

// TEMPORARY ERROR REPORTING
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$token = $_GET['token'] ?? '';

if (empty($token)) {
    die('Token de verificación no proporcionado');
}

// PRIMERO: Intentar verificar la cuenta con el token
$cuentaVerificada = false;
$mensaje = '';
$email = '';

try {
    // Buscar usuario por token de verificación
    $url = $supabase_url . '/rest/v1/usuarios?verification_token=eq.' . $token . '&select=id,email,is_verified,token_expires_at,nombre';
    $headers = [
        'apikey: ' . $supabase_key,
        'Authorization: Bearer ' . $supabase_key,
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $usuarios = json_decode($response, true);

    if (empty($usuarios)) {
        $mensaje = "Token inválido o ya utilizado.";
        $mostrarReenvio = false;
    } else {
        $usuario = $usuarios[0];
        $email = $usuario['email'];
        
        // Verificar si ya está verificado
        if ($usuario['is_verified']) {
            $cuentaVerificada = true;
            $mensaje = "Tu cuenta ya está verificada. Puedes iniciar sesión.";
            $mostrarReenvio = false;
        } 
        // Verificar si el token expiró
        else if (strtotime($usuario['token_expires_at']) < time()) {
            $mensaje = "El enlace de verificación ha expirado. Te hemos enviado un nuevo correo.";
            $mostrarReenvio = true;
            
            // Generar y enviar nuevo token automáticamente
            $newToken = bin2hex(random_bytes(32));
            $tokenExpiry = date('c', strtotime('+24 hours'));
            
            $updateData = [
                'verification_token' => $newToken,
                'token_expires_at' => $tokenExpiry
            ];
            
            $result = supabaseRequest('PATCH', 'usuarios?id=eq.' . $usuario['id'], $updateData);
            
            if ($result['code'] === 200 || $result['code'] === 204) {
                // Enviar nuevo correo
                $verificationLink = "https://grang.cl/petconnect/verificar.php?token=" . $newToken;

$emailData = [
    'to' => $usuario['email'],
    'subject' => 'Nuevo enlace de verificación - PetConnect',
    'nombre' => $usuario['nombre'],
    'verification_link' => $verificationLink
];

sendVerificationEmail($emailData);

            }
        }
        // Token válido - VERIFICAR LA CUENTA
        else {
            // Marcar como verificado
            $updateData = [
                'is_verified' => true,
                'verification_token' => null,
                'token_expires_at' => null
            ];
            
            $result = supabaseRequest('PATCH', 'usuarios?id=eq.' . $usuario['id'], $updateData);
            
            if ($result['code'] === 200 || $result['code'] === 204) {
                $cuentaVerificada = true;
                $mensaje = "¡Cuenta verificada exitosamente! Ya puedes iniciar sesión.";
                $mostrarReenvio = false;
            } else {
                $mensaje = "Error al verificar la cuenta. Por favor, intenta nuevamente.";
                $mostrarReenvio = true;
            }
        }
    }
} catch (Exception $e) {
    $mensaje = "Error: " . $e->getMessage();
    $mostrarReenvio = true;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Email - PetConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <?php if ($cuentaVerificada): ?>
<script>
    // Redirigir automáticamente después de 5 segundos
    setTimeout(() => {
        window.location.href = "login.php";
    }, 3000);
</script>
<?php endif; ?>

</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md max-w-md w-full">
        <div class="text-center mb-6">
            <?php if ($cuentaVerificada): ?>
                <i class="fas fa-check-circle text-green-500 text-5xl mb-4"></i>
                <h1 class="text-2xl font-bold text-gray-800">¡Verificación Exitosa!</h1>
            <?php else: ?>
                <i class="fas fa-envelope text-blue-500 text-5xl mb-4"></i>
                <h1 class="text-2xl font-bold text-gray-800">Verifica tu email</h1>
            <?php endif; ?>
        </div>
        
        <div class="mb-6 p-4 <?php echo $cuentaVerificada ? 'bg-green-50 border border-green-200' : 'bg-blue-50 border border-blue-200'; ?> rounded-lg">
            <p class="<?php echo $cuentaVerificada ? 'text-green-700' : 'text-blue-700'; ?> text-center">
                <?php echo $mensaje; ?>
                <?php if (!$cuentaVerificada && !empty($email)): ?>
                    <br><strong><?php echo htmlspecialchars($email); ?></strong>
                <?php endif; ?>
            </p>
        </div>

        <?php if ($mostrarReenvio && !empty($email)): ?>
        <div class="text-center">
            <button 
                onclick="reenviarVerificacion()" 
                class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center mx-auto"
                id="btnReenviar"
            >
                <i class="fas fa-paper-plane mr-2"></i>
                Reenviar verificación
            </button>
            
            <div id="mensajeReenvio" class="mt-2 text-sm hidden"></div>
        </div>
        <?php endif; ?>

        <div class="mt-6 text-center">
            <a href="login.php" class="text-blue-500 hover:text-blue-600 text-sm">
                ← Volver al inicio de sesión
            </a>
        </div>
    </div>

    <?php if ($mostrarReenvio): ?>
    <script>
    async function reenviarVerificacion() {
        const boton = document.getElementById('btnReenviar');
        const mensajeDiv = document.getElementById('mensajeReenvio');
        
        // Guardar estado original
        const textoOriginal = boton.innerHTML;
        
        boton.disabled = true;
        boton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enviando...';
        mensajeDiv.classList.add('hidden');
        
        try {
            const response = await fetch('reenviar_verificacion_token.php?token=<?php echo $token; ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            });

            if (!response.ok) {
                throw new Error('Error del servidor: ' + response.status);
            }

            const result = await response.json();
            
            if (result.success) {
                mensajeDiv.className = 'mt-2 text-sm text-green-600 text-center';
                mensajeDiv.innerHTML = '<i class="fas fa-check-circle mr-1"></i>' + result.message;
                
                if (result.already_verified) {
                    setTimeout(() => {
                        window.location.href = 'login.php?verified=1';
                    }, 2000);
                }
            } else {
                throw new Error(result.error || 'Error desconocido');
            }
        } catch (error) {
            console.error('Error completo:', error);
            mensajeDiv.className = 'mt-2 text-sm text-red-600 text-center';
            mensajeDiv.innerHTML = '<i class="fas fa-exclamation-circle mr-1"></i>' + error.message;
        } finally {
            boton.disabled = false;
            boton.innerHTML = textoOriginal;
            mensajeDiv.classList.remove('hidden');
        }
    }
    </script>
    <?php endif; ?>
</body>
</html>