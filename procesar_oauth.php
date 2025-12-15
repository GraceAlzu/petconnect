<?php
session_start();
require_once "db_config.php";

// Inicializar Supabase
$supabaseUrl = 'https://nzivxplcmbswmdcvtxha.supabase.co';
$supabaseKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o';

// Configurar CORS si es necesario
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Verificar si tenemos un código de autorización
if (isset($_GET['code'])) {
    $authCode = $_GET['code'];
    
    // Intercambiar código por token
    $tokenUrl = 'https://nzivxplcmbswmdcvtxha.supabase.co/auth/v1/token';
    $redirectUri = 'https://grang.cl/petconnect/procesar_oauth.php';
    
    $tokenData = [
        'grant_type' => 'authorization_code',
        'code' => $authCode,
        'redirect_uri' => $redirectUri,
        'client_id' => $supabaseKey
    ];
    
    $ch = curl_init($tokenUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($tokenData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'apikey: ' . $supabaseKey
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response && $httpCode === 200) {
        $tokenData = json_decode($response, true);
        
        if (isset($tokenData['access_token'])) {
            // Guardar en sesión
            $_SESSION['supabase_access_token'] = $tokenData['access_token'];
            $_SESSION['supabase_refresh_token'] = $tokenData['refresh_token'];
            
            // Redirigir al dashboard
            header('Location: dashboard.php');
            exit;
        } else {
            echo "Error: No se pudo obtener access_token";
            print_r($tokenData);
        }
    } else {
        echo "Error en la solicitud de token. HTTP Code: " . $httpCode;
        echo "Response: " . $response;
    }
} else {
    echo "No se recibió código de autorización.";
    print_r($_GET);
}
?>