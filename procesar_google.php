<?php
// procesar_google.php
session_start();

header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('No se recibieron datos');
    }
    
    $user_id = $input['user_id'] ?? '';
    $email = $input['email'] ?? '';
    $name = $input['name'] ?? '';
    
    if (!$user_id || !$email) {
        throw new Exception('Datos incompletos');
    }
    
    // Crear sesión
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_type'] = 'adoptante';
    $_SESSION['login_method'] = 'google';
    
    // Registrar en log
    error_log("Usuario de Google logueado: $email - " . date('Y-m-d H:i:s'));
    
    echo json_encode([
        "success" => true,
        "message" => "Sesión creada",
        "redirect" => "dashboard.php"
    ]);
    
} catch (Exception $e) {
    error_log("Error en procesar_google.php: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>