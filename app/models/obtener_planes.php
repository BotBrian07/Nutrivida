<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

try {
    $query = "SELECT ID, Tipo_de_Plan, Objetivo, Duración, Descripción FROM planes_alimentacion ORDER BY ID";
    $result = $conn->query($query);
    
    $planes = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $planes[] = [
                'id' => $row['ID'],
                'nombre' => $row['Tipo_de_Plan'],
                'objetivo' => $row['Objetivo'],
                'duracion' => $row['Duración'],
                'descripcion' => $row['Descripción']
            ];
        }
    }
    
    echo json_encode(['success' => true, 'planes' => $planes]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error al obtener planes: ' . $e->getMessage()]);
}

$conn->close();
?>
