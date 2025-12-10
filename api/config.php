<?php
// api/config.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Evitar que se procesen requests OPTIONS
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Tu configuración de Supabase (la que ya tienes)
define('SUPABASE_URL', 'https://nzivxplcmbswmdcvtxha.supabase.co');
define('SUPABASE_KEY', 'eyJhbGci...'); // Tu key

function supabase($method, $table, $data = null, $filters = '') {
    // Tu función existente - NO CAMBIES
    $url = SUPABASE_URL . '/rest/v1/' . $table . $filters;
    // ... (tu código actual)
}

function validarToken($token) {
    // Verificar si el token existe y no ha expirado
    $result = supabase('GET', 'password_resets', null, 
        "?token=eq.$token&expiracion=gt.now()&select=email"
    );
    
    return ($result['success'] && !empty($result['data'])) 
        ? $result['data'][0]['email'] 
        : false;
}
?>