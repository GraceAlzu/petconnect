<?php
// debug_log.php - Para ver los logs de errores
header('Content-Type: text/plain');

// Leer el log de errores de PHP
$log_file = '/path/to/your/error_log'; // Esto depende de tu hosting
// O intenta esto:
echo "=== ÚLTIMOS ERRORES ===\n";

// Si estás en grang.cl, probablemente tengas un panel donde ver los logs
// Mientras tanto, muestra los últimos errores de forma manual

echo "Para ver los logs:\n";
echo "1. Revisa el panel de control de tu hosting\n";
echo "2. Busca 'Error Log' o 'Registros de errores'\n";
echo "3. O contacta a tu proveedor de hosting\n";

// Alternativa: crear un archivo de log manual
$manual_log = 'registro_errores.txt';
if (file_exists($manual_log)) {
    echo "\n=== LOG MANUAL ===\n";
    echo file_get_contents($manual_log);
}
?>