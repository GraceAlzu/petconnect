<?php
// reenviar_verificacion.php - VERSIÓN MEJORADA
error_reporting(0);
ini_set('display_errors', 0);

require_once 'db_config.php';
require_once 'email_functions.php';

ob_start();
header('Content-Type: application/json');

error_log("=== INICIO REENVÍO VERIFICACIÓN ===");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    ob_end_flush();
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    error_log("Datos recibidos: " . print_r($input, true));
    
    $user_id = $input['user_id'] ?? null;
    
    if (!$user_id) {
        throw new Exception('ID de usuario no proporcionado');
    }

    error_log("Buscando usuario: " . $user_id);
    
    // Buscar usuario en la base de datos
    $url = $supabase_url . '/rest/v1/usuarios?id=eq.' . $user_id . '&select=*';
    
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
        throw new Exception('Usuario no encontrado');
    }
    
    $usuario = $usuarios[0];
    error_log("Usuario encontrado: " . $usuario['email']);
    
    // Si ya está verificado
    if ($usuario['is_verified']) {
        ob_clean();
        echo json_encode([
            'success' => true,
            'message' => 'Tu cuenta ya está verificada. Puedes iniciar sesión.'
        ]);
        ob_end_flush();
        exit;
    }
    
    // Generar nuevo token
    $newToken = bin2hex(random_bytes(32));
    $tokenExpiry = date('c', strtotime('+24 hours'));
    
    error_log("Nuevo token generado: " . $newToken);
    
    // Actualizar en la base de datos
    $updateData = [
        'verification_token' => $newToken,
        'token_expires_at' => $tokenExpiry
    ];
    
    $result = supabaseRequest('PATCH', 'usuarios?id=eq.' . $user_id, $updateData);
    
    // VERIFICAR QUE SE GUARDÓ CORRECTAMENTE
    error_log("Resultado de actualización: " . print_r($result, true));
    
    if ($result['code'] !== 200 && $result['code'] !== 204) {
        error_log("ERROR actualizando token: " . print_r($result, true));
        throw new Exception('Error al actualizar token de verificación');
    }
    
    error_log("✅ Token actualizado correctamente en la BD");
    
    // Generar enlace de verificación CORREGIDO
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    
    // AJUSTA ESTA RUTA SEGÚN TU ESTRUCTURA:
    $verificationLink = "https://grang.cl/petconnect/verificar.php?token=" . urlencode($newToken);
    
    error_log("Enlace de verificación generado: " . $verificationLink);
    
    $emailData = [
        'to' => $usuario['email'],
        'subject' => 'Nuevo enlace de verificación - PetConnect',
        'nombre' => $usuario['nombre'],
        'verification_link' => $verificationLink
    ];
    
    error_log("Preparando envío de correo a: " . $usuario['email']);
    
    $emailSent = sendVerificationEmail($emailData);
    
    error_log("Resultado del envío: " . ($emailSent ? 'ÉXITO' : 'FALLO'));
    
    if (!$emailSent) {
        throw new Exception('Error al enviar el correo de verificación. Intenta más tarde.');
    }
    
    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Se ha enviado un nuevo correo de verificación a ' . $usuario['email']
    ]);
    
} catch (Exception $e) {
    error_log("ERROR en reenviar_verificacion: " . $e->getMessage());
    ob_clean();
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

ob_end_flush();
?>