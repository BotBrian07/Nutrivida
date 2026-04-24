<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

try {
    session_start();
    $rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : null;
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;

    if (strtolower($rol) === 'usuario' && $user_id) {
        $query = "SELECT seguimiento_nutricional.ID, Fecha, Peso, IMC, Grasa_Corporal, Observaciones, Usuario_ID, usuarios.Nombre as Nombre_Usuario 
                  FROM seguimiento_nutricional 
                  LEFT JOIN usuarios ON seguimiento_nutricional.Usuario_ID = usuarios.ID 
                  WHERE Usuario_ID = $user_id ORDER BY Fecha DESC";
    } else {
        $query = "SELECT seguimiento_nutricional.ID, Fecha, Peso, IMC, Grasa_Corporal, Observaciones, Usuario_ID, usuarios.Nombre as Nombre_Usuario 
                  FROM seguimiento_nutricional 
                  LEFT JOIN usuarios ON seguimiento_nutricional.Usuario_ID = usuarios.ID 
                  ORDER BY Fecha DESC";
    }
    $result = $conn->query($query);

    $seguimientos = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $seguimientos[] = [
                'id' => $row['ID'],
                'fecha' => $row['Fecha'],
                'peso' => $row['Peso'],
                'imc' => $row['IMC'],
                'grasa' => $row['Grasa_Corporal'],
                'observaciones' => $row['Observaciones'],
                'usuario_id' => isset($row['Usuario_ID']) ? $row['Usuario_ID'] : null,
                'nombre_usuario' => isset($row['Nombre_Usuario']) ? $row['Nombre_Usuario'] : 'Desconocido'
            ];
        }
    }

    echo json_encode(['success' => true, 'seguimientos' => $seguimientos]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error al obtener seguimientos: ' . $e->getMessage()]);
}

$conn->close();
?>
