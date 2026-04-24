<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

$query = "SELECT ID, Nombre, Correo, Rol FROM usuarios ORDER BY ID";
$result = $conn->query($query);

$usuarios = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $usuarios[] = [
            'id' => $row['ID'],
            'nombre' => $row['Nombre'],
            'correo' => $row['Correo'],
            'rol' => $row['Rol']
        ];
    }
}

echo json_encode([
    'success' => true,
    'usuarios' => $usuarios
]);

$conn->close();
?>
