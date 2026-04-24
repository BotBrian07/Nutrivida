<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

try {
    session_start();
    $rol = isset($_SESSION['rol']) ? strtolower($_SESSION['rol']) : null;
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;

    if ($rol === 'usuario' && $user_id) {
        $query = "SELECT p.ID, p.Concepto, p.Fecha, p.Monto, p.Estado, p.Usuario_ID, u.Nombre as nombre_usuario 
                  FROM pagos p 
                  LEFT JOIN usuarios u ON p.Usuario_ID = u.ID 
                  WHERE p.Usuario_ID = $user_id ORDER BY p.Fecha DESC";
    } else {
        $query = "SELECT p.ID, p.Concepto, p.Fecha, p.Monto, p.Estado, p.Usuario_ID, u.Nombre as nombre_usuario 
                  FROM pagos p 
                  LEFT JOIN usuarios u ON p.Usuario_ID = u.ID 
                  ORDER BY p.Fecha DESC";
    }
    $result = $conn->query($query);
    
    $pagos = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pagos[] = [
                'id' => $row['ID'],
                'concepto' => $row['Concepto'],
                'fecha' => $row['Fecha'],
                'monto' => $row['Monto'],
                'estado' => $row['Estado'],
                'usuario_id' => $row['Usuario_ID'],
                'nombre_usuario' => $row['nombre_usuario'] ?? 'Sin asignar'
            ];
        }
    }
    
    echo json_encode(['success' => true, 'pagos' => $pagos]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error al obtener pagos: ' . $e->getMessage()]);
}

$conn->close();
?>
