<?php
session_start();
require_once 'db_config.php';

$usuarioId = $_SESSION['user_id'] ?? 'no-session';

// URL directa de Supabase
$url = "https://nzivxplcmbswmdcvtxha.supabase.co/rest/v1/usuarios?id=eq.$usuarioId&select=*";

// Headers
$headers = [
    'apikey: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o',
    'Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o',
    'Content-Type: application/json'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "<h1>Test Usuario</h1>";
echo "<p>Usuario ID: $usuarioId</p>";
echo "<p>HTTP Code: $http_code</p>";
echo "<p>Response: <pre>" . htmlspecialchars($response) . "</pre></p>";

// También verificar en la base de datos local
try {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$usuarioId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<h2>Base de datos local:</h2>";
    if ($user) {
        echo "<pre>" . print_r($user, true) . "</pre>";
    } else {
        echo "<p>Usuario no encontrado en DB local</p>";
    }
} catch (PDOException $e) {
    echo "<p>Error DB local: " . $e->getMessage() . "</p>";
}
?>