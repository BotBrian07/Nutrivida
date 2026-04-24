<?php
session_start();
include '../../config/conexion.php';
$conn = obtenerConexion();
header('Content-Type: application/json');

$rol = isset($_SESSION['rol']) ? strtolower($_SESSION['rol']) : null;
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;

if ($rol === 'usuario' && $user_id) {
  $query = "SELECT ID, Nombre, Tipo, Descripcion, Usuario_ID, Ingredientes, Preparacion, Tiempo FROM recetas_saludables WHERE Usuario_ID = $user_id ORDER BY ID";
} else if ($rol === 'nutricionista' && isset($_GET['usuario_id'])) {
  $usuario_id = intval($_GET['usuario_id']);
  $query = "SELECT ID, Nombre, Tipo, Descripcion, Usuario_ID, Ingredientes, Preparacion, Tiempo FROM recetas_saludables WHERE Usuario_ID = $usuario_id ORDER BY ID";
} else {
  $query = "SELECT ID, Nombre, Tipo, Descripcion, Usuario_ID, Ingredientes, Preparacion, Tiempo FROM recetas_saludables ORDER BY ID";
}

$result = $conn->query($query);
$recetas = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $recetas[] = [
      'id' => $row['ID'],
      'nombre' => $row['Nombre'],
      'tipo' => $row['Tipo'],
      'descripcion' => $row['Descripcion'],
      'usuario_id' => isset($row['Usuario_ID']) ? $row['Usuario_ID'] : null,
      'ingredientes' => isset($row['Ingredientes']) ? $row['Ingredientes'] : '',
      'preparacion' => isset($row['Preparacion']) ? $row['Preparacion'] : '',
      'tiempo' => isset($row['Tiempo']) ? $row['Tiempo'] : ''
    ];
  }
}
echo json_encode($recetas);
$conn->close();
