<?php
// procesar_login_google.php
session_start();

header('Content-Type: application/json');

// Permitir CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    $access_token = $input['access_token'] ?? '';
    $user_id = $input['user_id'] ?? '';
    $email = $input['email'] ?? '';
    $name = $input['name'] ?? '';

    if (!$access_token || !$user_id || !$email) {
        throw new Exception('Datos de autenticación incompletos.');
    }

    // 1) VERIFICAR EL TOKEN CON SUPABASE
    $verifyUrl = "https://nzivxplcmbswmdcvtxha.supabase.co/auth/v1/user";
    
    $headers = [
        "Authorization: Bearer $access_token",
        "apikey: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o"
    ];

    $ch = curl_init($verifyUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 10
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        throw new Exception("Token de autenticación inválido o expirado.");
    }

    $user_data = json_decode($response, true);
    
    // 2) CREAR O ACTUALIZAR USUARIO EN LA BASE DE DATOS
    // Primero, verificar conexión a la base de datos
    try {
        require_once 'db_config.php';
        
        // Verificar si el usuario ya existe
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            // Crear nuevo usuario
            $nombreParts = explode(' ', $name, 2);
            $nombre = $nombreParts[0] ?? explode('@', $email)[0];
            $apellido = $nombreParts[1] ?? '';
            
            $stmt = $conn->prepare("INSERT INTO usuarios (id, email, nombre, apellido, tipo_usuario, created_at) VALUES (?, ?, ?, ?, 'adoptante', NOW())");
            $stmt->bind_param("ssss", $user_id, $email, $nombre, $apellido);
            
            if (!$stmt->execute()) {
                error_log("Error al crear usuario: " . $stmt->error);
                // Continuar de todos modos
            }
        }
        
        // Obtener datos del usuario
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $usuario = $result->fetch_assoc();
        
    } catch (Exception $dbError) {
        error_log("Error de base de datos: " . $dbError->getMessage());
        // Continuar con datos básicos si falla la BD
        $usuario = [
            'email' => $email,
            'nombre' => explode(' ', $name)[0] ?? explode('@', $email)[0],
            'apellido' => '',
            'tipo_usuario' => 'adoptante'
        ];
    }

    // 3) GUARDAR SESIÓN PHP
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_email'] = $usuario['email'] ?? $email;
    $_SESSION['user_name'] = trim(($usuario['nombre'] ?? explode(' ', $name)[0] ?? explode('@', $email)[0]) . ' ' . ($usuario['apellido'] ?? ''));
    $_SESSION['user_type'] = $usuario['tipo_usuario'] ?? 'adoptante';
    $_SESSION['supabase_token'] = $access_token;
    $_SESSION['login_method'] = 'google';

    // 4) REDIRIGIR
    $redirect = ($usuario['tipo_usuario'] ?? 'adoptante') === 'fundacion'
        ? 'dashboard_fundacion.php'
        : 'dashboard.php';

    echo json_encode([
        "success" => true,
        "message" => "Inicio de sesión con Google exitoso.",
        "redirect" => $redirect,
        "user" => [
            "id" => $user_id,
            "email" => $email,
            "name" => $_SESSION['user_name']
        ]
    ]);

} catch (Exception $e) {
    error_log("Error en procesar_login_google: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>