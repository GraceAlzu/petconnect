<?php
// verificar_estado.php
session_start();
require_once 'db_config.php';

header('Content-Type: application/json');

$user_id = $_GET['user_id'] ?? $_SESSION['user_id'] ?? '';

if (empty($user_id)) {
    echo json_encode(['verified' => false]);
    exit;
}

try {
    // Buscar usuario en la base de datos
    $url = $supabase_url . '/rest/v1/usuarios?id=eq.' . $user_id . '&select=is_verified';
    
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
    
    if (!empty($usuarios)) {
        $usuario = $usuarios[0];
        echo json_encode(['verified' => (bool)$usuario['is_verified']]);
        
        // Actualizar la sesión si está verificado
        if ($usuario['is_verified']) {
            $_SESSION['user_verified'] = true;
        }
    } else {
        echo json_encode(['verified' => false]);
    }
    
} catch (Exception $e) {
    echo json_encode(['verified' => false]);
}
?>