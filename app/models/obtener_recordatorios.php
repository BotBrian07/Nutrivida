<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

try {
    session_start();
    $rol = isset($_SESSION['rol']) ? strtolower($_SESSION['rol']) : null;
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;

    if ($rol === 'usuario' && $user_id) {
        $query = "SELECT r.ID, r.Fecha, r.Hora, r.Descripcion, r.Estado, r.Usuario_ID, u.Nombre as Nombre_Usuario 
                  FROM recordatorios r 
                  LEFT JOIN usuarios u ON r.Usuario_ID = u.ID 
                  WHERE r.Usuario_ID = $user_id ORDER BY r.Fecha DESC, r.Hora DESC";
    } else {
        $query = "SELECT r.ID, r.Fecha, r.Hora, r.Descripcion, r.Estado, r.Usuario_ID, u.Nombre as Nombre_Usuario 
                  FROM recordatorios r 
                  LEFT JOIN usuarios u ON r.Usuario_ID = u.ID 
                  ORDER BY r.Fecha DESC, r.Hora DESC";
    }
    $result = $conn->query($query);
    
    $recordatorios = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $recordatorios[] = [
                'id' => $row['ID'],
                'fecha' => $row['Fecha'],
                'hora' => $row['Hora'],
                'descripcion' => $row['Descripcion'],
                'estado' => $row['Estado'],
                'usuario_id' => $row['Usuario_ID'],
                'nombre_usuario' => $row['Nombre_Usuario'] ?? 'Sin asignar'
            ];
        }
    }
    
    echo json_encode(['success' => true, 'recordatorios' => $recordatorios]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error al obtener recordatorios: ' . $e->getMessage()]);
}

$conn->close();
?>
