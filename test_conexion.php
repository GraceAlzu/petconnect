<?php
// test_conexion_completo.php
echo "<h3>Verificación de Conexión a Supabase</h3>";

// 1. Verificar extensiones
echo "<h4>1. Extensiones de PostgreSQL:</h4>";
$extensiones = ['pdo_pgsql', 'pgsql'];
foreach ($extensiones as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext: CARGADA<br>";
    } else {
        echo "❌ $ext: NO CARGADA<br>";
    }
}

// 2. Verificar conexión
echo "<h4>2. Prueba de conexión:</h4>";
try {
    $host = 'db.nzivxplcmbswmdcvtxha.supabase.co';
    $dbname = 'postgres';
    $port = '5432';
    $username = 'postgres';
    $password = 'TU_PASSWORD_AQUI'; // Pón tu password aquí
    
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
    
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ CONEXIÓN EXITOSA<br>";
    
    // Probar consulta
    $stmt = $pdo->query("SELECT NOW() as hora_servidor");
    $result = $stmt->fetch();
    echo "✅ Hora del servidor: " . $result['hora_servidor'];
    
} catch (PDOException $e) {
    echo "❌ Error de conexión: " . $e->getMessage();
}
?>