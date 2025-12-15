<?php
// procesar_registro.php - VERSIÓN MEJORADA CON DEBUG
error_reporting(E_ALL);
ini_set('display_errors', 0); // IMPORTANTE: Desactivar salida de errores en producción

require_once 'email_functions.php';
header('Content-Type: application/json');

// Buffer de salida para capturar cualquier output no deseado
ob_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    ob_end_flush();
    exit;
}

require_once 'db_config.php';

try {
    // Obtener datos JSON del cuerpo de la petición
    $json = file_get_contents('php://input');
    
    if (empty($json)) {
        throw new Exception('No se recibieron datos JSON');
    }
    
    $input = json_decode($json, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON inválido: ' . json_last_error_msg());
    }
    
    if (!$input) {
        throw new Exception('No se pudieron decodificar los datos');
    }

    // Validaciones
    $required = ['email', 'nombre', 'apellido', 'comuna', 'tipo_usuario', 'password'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            throw new Exception("El campo $field es obligatorio");
        }
    }
    
    // Validar términos
    if (!isset($input['terminos']) || !$input['terminos']) {
        throw new Exception("Debes aceptar los términos y condiciones");
    }

    if ($input['password'] !== $input['confirmPassword']) {
        throw new Exception("Las contraseñas no coinciden");
    }

    if (strlen($input['password']) < 6) {
        throw new Exception("La contraseña debe tener al menos 6 caracteres");
    }

    if ($input['tipo_usuario'] === 'fundacion') {
        if (empty($input['nombre_organizacion']) || empty($input['tipo_organizacion'])) {
            throw new Exception("Por favor, completa la información de la fundación");
        }
    }

    // Generar token de verificación
    $verificationToken = bin2hex(random_bytes(32));
    $tokenExpiry = date('c', strtotime('+24 hours'));

    // Preparar datos para Supabase
    $userData = [
        'email' => trim($input['email']),
        'nombre' => trim($input['nombre']),
        'apellido' => trim($input['apellido']),
        'telefono' => !empty($input['telefono']) ? trim($input['telefono']) : null,
        'comuna' => trim($input['comuna']),
        'region' => !empty($input['region']) ? trim($input['region']) : null,
        'tipo_usuario' => $input['tipo_usuario'],
        'password_hash' => password_hash(trim($input['password']), PASSWORD_DEFAULT),
        'estado' => 'activo',
        'fecha_registro' => date('c'),
        'ultima_actividad' => date('c'),
        'is_verified' => false,
        'verification_token' => $verificationToken,
        'token_expires_at' => $tokenExpiry
    ];

    // Campos adicionales para fundaciones
    if ($input['tipo_usuario'] === 'fundacion') {
        $userData['nombre_organizacion'] = trim($input['nombre_organizacion']);
        $userData['tipo_organizacion'] = trim($input['tipo_organizacion']);
        $userData['descripcion'] = '';
    }

    // Insertar en Supabase
    $result = supabaseRequest('POST', 'usuarios', $userData);
    
    // Verificar respuesta
    if ($result['code'] >= 400) {
        $errorMsg = 'Error en el servidor';
        if (isset($result['data']['message'])) {
            $errorMsg = $result['data']['message'];
        } elseif (isset($result['data'][0]['message'])) {
            $errorMsg = $result['data'][0]['message'];
        }
        
        if (strpos($errorMsg, 'duplicate') !== false || $result['code'] === 409) {
            throw new Exception('Este correo electrónico ya está registrado');
        }
        
        throw new Exception($errorMsg);
    }

    // Enviar correo de verificación
    $verificationLink = "https://" . $_SERVER['HTTP_HOST'] . "/petconnect/verificar.php?token=" . urlencode($verificationToken);

    
    $emailData = [
        'to' => $input['email'],
        'subject' => 'Verifica tu cuenta - PetConnect',
        'nombre' => $input['nombre'],
        'verification_link' => $verificationLink
    ];
    
    $emailSent = sendVerificationEmail($emailData);
    
    // Limpiar buffer de salida antes de enviar JSON
    ob_clean();
    
    // Éxito
    echo json_encode([
        'success' => true,
        'message' => '¡Cuenta creada exitosamente! ' . 
                    ($emailSent ? 
                     'Te hemos enviado un correo de verificación. Por favor, verifica tu email antes de iniciar sesión.' : 
                     'Por favor, contacta al soporte para verificar tu cuenta.')
    ]);

} catch (Exception $e) {
    // Limpiar buffer de salida antes de enviar error
    ob_clean();
    
    error_log("Error en registro: " . $e->getMessage());
    
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

// Limpiar y desactivar buffer
ob_end_flush();
?>