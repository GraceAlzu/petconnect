<?php
session_start();
require_once 'db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    $email = trim($input['email'] ?? '');
    $password = trim($input['password'] ?? '');

    if (!$email || !$password) {
        throw new Exception('Ingresa email y contraseña.');
    }

    // 1) LOGIN EN SUPABASE AUTH
    $authUrl = $supabase_url . "/auth/v1/token?grant_type=password";

    $payload = json_encode([
        "email" => $email,
        "password" => $password
    ]);

    $headers = [
        "Content-Type: application/json",
        "apikey: $supabase_key",
        "Authorization: Bearer $supabase_key"
    ];

    $ch = curl_init($authUrl);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response, true);

    if ($httpCode !== 200 || isset($data["error"])) {
        throw new Exception("Correo o contraseña incorrectos.");
    }

    // 2) USER ID REAL
    $user_id = $data['user']['id'];

    // 3) CARGAR PERFIL DESDE TU TABLA usuarios
    $usuario = supabaseRequest(
        "GET",
        "usuarios?id=eq.$user_id&select=*"
    );

    if (empty($usuario)) {
        throw new Exception("Perfil no encontrado.");
    }

    $usuario = $usuario[0];

    // 4) GUARDAR SESIÓN
 // 4) GUARDAR SESIÓN
$_SESSION['user_id'] = $user_id;
$_SESSION['user_email'] = $usuario['email'];
$_SESSION['user_name'] = $usuario['nombre'] . ' ' . $usuario['apellido'];
$_SESSION['tipo_usuario'] = $usuario['tipo_usuario']; // <-- CORREGIDO



    // 5) REDIRIGIR SEGÚN ROL
    $redirect = $usuario['tipo_usuario'] === 'fundacion'
        ? 'dashboard_fundacion.php'
        : 'dashboard.php';

    echo json_encode([
        "success" => true,
        "message" => "Inicio de sesión exitoso.",
        "redirect" => $redirect
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>
