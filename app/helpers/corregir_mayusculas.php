<?php
// Script para corregir mayúsculas en usuarios y roles existentes
include '../../config/conexion.php';
$conn = obtenerConexion();

// Corregir nombres
$conn->query("UPDATE usuarios SET Nombre = CONCAT(UPPER(LEFT(Nombre,1)), LOWER(SUBSTRING(Nombre,2)))");
// Corregir roles
$conn->query("UPDATE usuarios SET Rol = CONCAT(UPPER(LEFT(Rol,1)), LOWER(SUBSTRING(Rol,2)))");

echo "Usuarios y roles corregidos exitosamente.";
$conn->close();
?>
