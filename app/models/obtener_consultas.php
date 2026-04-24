<?php
session_start();
include '../../config/conexion.php';

$conn = obtenerConexion();

try {
    $user_id_sesion = $_SESSION['user_id'] ?? 0;
    $rol_sesion = $_SESSION['rol'] ?? 'Usuario';
    $nombre_sesion = $_SESSION['usuario'] ?? '';

    if ($rol_sesion === 'Nutricionista') {
        $query = "SELECT c.ID, c.Usuario_ID, u.Nombre as Nombre_Usuario, c.Nutricionista, c.Especialidad, c.Fecha_Disponible, c.Horario, c.Link_Sesion, c.Estado 
                  FROM consulta_nutricionales c 
                  LEFT JOIN usuarios u ON c.Usuario_ID = u.ID 
                  WHERE c.Nutricionista = '$nombre_sesion' 
                  ORDER BY c.ID";
    } else {
        $query = "SELECT c.ID, c.Usuario_ID, c.Nutricionista, c.Especialidad, c.Fecha_Disponible, c.Horario, c.Link_Sesion, c.Estado 
                  FROM consulta_nutricionales c 
                  WHERE c.Usuario_ID = '$user_id_sesion' 
                  ORDER BY c.ID";
    }

    $result = $conn->query($query);
    
    $consultas = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $consultas[] = [
                'id' => $row['ID'],
                'usuario_id' => $row['Usuario_ID'] ?? null,
                'nombre_usuario' => $row['Nombre_Usuario'] ?? 'Sin asignar',
                'nutricionista' => $row['Nutricionista'],
                'especialidad' => $row['Especialidad'],
                'fecha' => $row['Fecha_Disponible'],
                'horario' => $row['Horario'],
                'link_sesion' => $row['Link_Sesion'],
                'estado' => $row['Estado']
            ];
        }
    }
    
    echo json_encode(['success' => true, 'consultas' => $consultas]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error al obtener consultas: ' . $e->getMessage()]);
}

$conn->close();
?>
