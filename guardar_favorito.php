<?php
session_start();
require_once 'db_config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'No autenticado']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$usuario_id = $_SESSION['user_id'];
$mascota_id = $data['mascota_id'];
$tipo = $data['tipo'];

try {
    // Verificar si ya existe
    $check_stmt = $pdo->prepare("SELECT id FROM favoritos WHERE usuario_id = ? AND mascota_id = ? AND tipo = ?");
    $check_stmt->execute([$usuario_id, $mascota_id, $tipo]);
    
    if ($check_stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Ya existe']);
        exit;
    }

    // Insertar nuevo favorito
    $stmt = $pdo->prepare("INSERT INTO favoritos (usuario_id, mascota_id, tipo) VALUES (?, ?, ?)");
    $stmt->execute([$usuario_id, $mascota_id, $tipo]);
    
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>