<?php
require_once 'config.php';

$input = json_decode(file_get_contents("php://input"), true);
$response = ['success' => false, 'message' => ''];

if (empty($input['email'])) {
    $response['message'] = 'Email requerido';
    echo json_encode($response);
    exit;
}

$email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);

// 1. Verificar si el usuario existe
$result = supabase('GET', 'usuarios', null, "?email=eq.$email&select=id,nombre");
if (!$result['success'] || empty($result['data'])) {
    // Por seguridad, damos la misma respuesta
    $response['success'] = true;
    $response['message'] = 'Si el email existe, recibirás instrucciones';
    echo json_encode($response);
    exit;
}

$usuario = $result['data'][0];

// 2. Generar token único
$token = bin2hex(random_bytes(32));
$expiracion = date('Y-m-d H:i:s', strtotime('+1 hour'));

// 3. Guardar/actualizar token en Supabase
$tokenData = [
    'email' => $email,
    'token' => $token,
    'expiracion' => $expiracion
];

// Verificar si ya existe
$check = supabase('GET', 'password_resets', null, "?email=eq.$email");
if ($check['success'] && !empty($check['data'])) {
    supabase('PATCH', 'password_resets', $tokenData, "?email=eq.$email");
} else {
    supabase('POST', 'password_resets', $tokenData);
}

// 4. Enviar email (usa tu función existente o esta simplificada)
$enlace = "https://tuapp.com/restablecer?token=$token"; // Cambia por tu URL de Flutter
$asunto = "Recupera tu contraseña";
$mensaje = "Hola {$usuario['nombre']},\n\nUsa este enlace para recuperar tu contraseña:\n$enlace\n\nVálido por 1 hora.";

if (mail($email, $asunto, $mensaje)) {
    $response['success'] = true;
    $response['message'] = 'Email enviado correctamente';
} else {
    $response['message'] = 'Error enviando email';
}

echo json_encode($response);
?>