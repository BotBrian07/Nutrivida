<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

$query = "SELECT ID, Nombre FROM usuarios WHERE Rol = 'Nutricionista' ORDER BY Nombre";
$result = $conn->query($query);

$nutricionistas = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $nutricionistas[] = [
            'id' => $row['ID'],
            'nombre' => $row['Nombre']
        ];
    }
}

echo json_encode([
    'success' => true,
    'nutricionistas' => $nutricionistas
]);

$conn->close();
?>
