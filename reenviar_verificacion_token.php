<?php
// reenviar_verificacion_token.php
require_once 'db_config.php';
require_once 'email_functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

$token = $_GET['token'] ?? '';

if (empty($token)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Token no proporcionado']);
    exit;
}

try {
    // Buscar usuario por token
    $url = $supabase_url . '/rest/v1/usuarios?verification_token=eq.' . $token . '&select=*';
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
        throw new Exception('Token inválido');
    }
    
    $usuario = $usuarios[0];
    
    if ($usuario['is_verified']) {
        echo json_encode([
            'success' => true,
            'already_verified' => true,
            'message' => 'Tu cuenta ya está verificada'
        ]);
        exit;
    }
    
    // Generar nuevo token
    $newToken = bin2hex(random_bytes(32));
    $tokenExpiry = date('c', strtotime('+24 hours'));
    
    // Actualizar en BD
    $updateData = [
        'verification_token' => $newToken,
        'token_expires_at' => $tokenExpiry
    ];
    
    $result = supabaseRequest('PATCH', 'usuarios?id=eq.' . $usuario['id'], $updateData);
    
    if ($result['code'] !== 200 && $result['code'] !== 204) {
        throw new Exception('Error al actualizar token');
    }
    
    // Enviar correo
    $verificationLink = "https://" . $_SERVER['HTTP_HOST'] . "/verificar.php?token=" . $newToken;
    $emailData = [
        'to' => $usuario['email'],
        'subject' => 'Nuevo enlace de verificación - PetConnect',
        'nombre' => $usuario['nombre'],
        'verification_link' => $verificationLink
    ];
    
    $emailSent = sendVerificationEmail($emailData);
    
    if (!$emailSent) {
        throw new Exception('Error al enviar el correo');
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Se ha enviado un nuevo correo de verificación a ' . $usuario['email']
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>