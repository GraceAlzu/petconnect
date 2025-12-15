<?php
// diagnostico_completo.php
echo "<h3>Diagnóstico Completo de Conexión</h3>";

// 1. Verificar conectividad de red
echo "<h4>1. Verificación de Red:</h4>";
$hosts = [
    'db.nzivxplcmbswmdcvtxha.supabase.co',
    'aws-0-cluster-1.pooler.supabase.com',
    'google.com'
];

foreach ($hosts as $test_host) {
    $ip = gethostbyname($test_host);
    if ($ip !== $test_host) {
        echo "✅ $test_host → $ip<br>";
    } else {
        echo "❌ $test_host → NO RESUELVE<br>";
    }
}

// 2. Probar diferentes configuraciones
echo "<h4>2. Probando Configuraciones:</h4>";

$configs = [
    [
        'name' => 'Pooler Supabase (Recomendado)',
        'host' => 'aws-0-cluster-1.pooler.supabase.com',
        'port' => '6543',
        'user' => 'postgres',
        'pass' => 'TU_PASSWORD_AQUI', // PON TU PASSWORD AQUÍ
        'db' => 'postgres'
    ]
];

foreach ($configs as $config) {
    echo "<b>Probando: {$config['name']}</b><br>";
    
    try {
        $dsn = "pgsql:host={$config['host']};port={$config['port']};dbname={$config['db']};sslmode=require";
        $pdo = new PDO($dsn, $config['user'], $config['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->query("SELECT NOW() as hora");
        $result = $stmt->fetch();
        
        echo "✅ CONEXIÓN EXITOSA - Hora: {$result['hora']}<br>";
        
    } catch (PDOException $e) {
        echo "❌ Error: {$e->getMessage()}<br>";
    }
    echo "<hr>";
}
?>