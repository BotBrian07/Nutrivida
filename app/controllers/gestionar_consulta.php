<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Agregar consulta
    if ($action === 'agregar') {
        $usuario_id = !empty($_POST['usuario_id']) ? intval($_POST['usuario_id']) : null;
        $nutricionista = trim($_POST['nutricionista']);
        $especialidad = trim($_POST['especialidad']);
        $fecha = trim($_POST['fecha']);
        $horario = trim($_POST['horario']);
        $link_sesion = trim($_POST['link_sesion'] ?? '');
        $estado = trim($_POST['estado'] ?? 'Pendiente');
        
        // Validaciones
        if (empty($nutricionista) || empty($especialidad) || empty($fecha) || empty($horario)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            exit;
        }
        
        $stmt = $conn->prepare("INSERT INTO consulta_nutricionales (Usuario_ID, Nutricionista, Especialidad, Fecha_Disponible, Horario, Link_Sesion, Estado) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $usuario_id, $nutricionista, $especialidad, $fecha, $horario, $link_sesion, $estado);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Consulta agregada exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al agregar consulta: ' . $stmt->error]);
        }
        $stmt->close();
    }
    
    // Editar consulta
    elseif ($action === 'editar') {
        $id = intval($_POST['id']);
        $usuario_id = !empty($_POST['usuario_id']) ? intval($_POST['usuario_id']) : null;
        $nutricionista = trim($_POST['nutricionista']);
        $especialidad = trim($_POST['especialidad']);
        $fecha = trim($_POST['fecha']);
        $horario = trim($_POST['horario']);
        $link_sesion = trim($_POST['link_sesion'] ?? '');
        $estado = trim($_POST['estado'] ?? 'Disponible');
        
        if (empty($nutricionista) || empty($especialidad) || empty($fecha) || empty($horario)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            exit;
        }
        
        $stmt = $conn->prepare("UPDATE consulta_nutricionales SET Usuario_ID = ?, Nutricionista = ?, Especialidad = ?, Fecha_Disponible = ?, Horario = ?, Link_Sesion = ?, Estado = ? WHERE ID = ?");
        $stmt->bind_param("issssssi", $usuario_id, $nutricionista, $especialidad, $fecha, $horario, $link_sesion, $estado, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Consulta actualizada exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar consulta']);
        }
        $stmt->close();
    }
    
    // Eliminar consulta
    elseif ($action === 'eliminar') {
        $id = intval($_POST['id']);
        
        $stmt = $conn->prepare("DELETE FROM consulta_nutricionales WHERE ID = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Consulta eliminada exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar consulta']);
        }
        $stmt->close();
    }
    
    else {
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}

$conn->close();
?>
