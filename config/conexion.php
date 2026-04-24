<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'nutrivida'); // Cambiar por el nombre real de la BD

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_errno) {
    error_log('Error de conexión MySQL: ' . $conn->connect_error);
    die('Error de conexión a la base de datos. Por favor contacte al administrador.');
}

$conn->set_charset('utf8mb4');

function obtenerConexion()
{
    global $conn;
    return $conn;
}

?>
