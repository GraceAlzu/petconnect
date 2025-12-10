<?php
require_once 'config.php';

$input = json_decode(file_get_contents("php://input"), true);
$response = ['success' => false, 'message' => ''];

// Validar datos requeridos
if (empty($input['token']) || empty($input['password'])) {
    $response['message'] = 'Token y contraseña requeridos';
    echo json_encode($response);
    exit;
}

$token = $input['token'];
$password = $input['password'];

// 1. Validar token
$email = validarToken($token);
if (!$email) {
    $response['message'] = 'Token inválido o expirado';
    echo json_encode($response);
    exit;
}

// 2. Validar fortaleza de contraseña
if (strlen($password) < 8) {
    $response['message'] = 'La contraseña debe tener al menos 8 caracteres';
    echo json_encode($response);
    exit;
}

// 3. Hashear nueva contraseña
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// 4. Actualizar en la tabla usuarios
$updateResult = supabase('PATCH', 'usuarios', 
    ['password' => $password_hash], 
    "?email=eq.$email"
);

if ($updateResult['success']) {
    // 5. Eliminar token usado
    supabase('DELETE', 'password_resets', null, "?token=eq.$token");
    
    $response['success'] = true;
    $response['message'] = 'Contraseña actualizada correctamente';
} else {
    $response['message'] = 'Error actualizando contraseña';
}

echo json_encode($response);
?>