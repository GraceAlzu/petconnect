<?php
// Configuración básica de la aplicación
session_start();

// Configuración de la base de datos (si la implementas posteriormente)
define('DB_HOST', 'localhost');
define('DB_NAME', 'petconnect');
define('DB_USER', 'root');
define('DB_PASS', '');

// Otras configuraciones
define('SITE_NAME', 'PetConnect');
define('SITE_URL', 'http://localhost/petconnect');

// Función para redireccionar
function redirect($url) {
    header("Location: $url");
    exit();
}
?>