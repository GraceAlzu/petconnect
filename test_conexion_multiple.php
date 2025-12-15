<?php
// test_conexion_multiple.php
echo "<h3>Verificación de Conexión a Supabase - Múltiples Opciones</h3>";

$host = 'db.nzivxplcmbswmdcvtxha.supabase.co';
$dbname = 'postgres';
$username = 'postgres';
$password = 'Admin.2025***/'; // Pón tu password aquí

$configs = [
    ['puerto' => 5432, 'ssl' => 'require'],
    ['puerto' => 5432, 'ssl' => 'disable'],
    ['puerto' => 6543, 'ssl' => 'require'],
    ['puerto' => 6543, 'ssl' => 'disable']
];

foreach ($configs as $config) {
    $puerto = $config['puerto'];
    $ssl = $config['ssl'];
    $dsn = "pgsql:host=$host;port=$puerto;dbname=$dbname;sslmode=$ssl";
    
    echo "<h4>Probando: Puerto $puerto, SSL: $ssl</h4>";
    
    try {
        $pdo = new PDO($dsn, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->query("SELECT NOW() as hora_servidor");
        $result = $stmt->fetch();
        echo "✅ CONEXIÓN EXITOSA - Hora del servidor: " . $result['hora_servidor'];
        
    } catch (PDOException $e) {
        echo "❌ Error: " . $e->getMessage();
    }
    echo "<br>";
}
?>