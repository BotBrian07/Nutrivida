<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Agregar recordatorio
    if ($action === 'agregar') {
        $fecha = trim($_POST['fecha']);
        $hora = trim($_POST['hora']);
        $descripcion = trim($_POST['descripcion']);
        $estado = trim($_POST['estado']);
        $usuario_id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : null;
        // Validaciones
        if (empty($fecha) || empty($hora) || empty($descripcion) || empty($estado) || !$usuario_id) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            exit;
        }
        $stmt = $conn->prepare("INSERT INTO recordatorios (Fecha, Hora, Descripcion, Estado, Usuario_ID) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $fecha, $hora, $descripcion, $estado, $usuario_id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Recordatorio agregado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al agregar recordatorio']);
        }
        $stmt->close();
    }
    
    // Editar recordatorio
    elseif ($action === 'editar') {
        $id = intval($_POST['id']);
        $fecha = trim($_POST['fecha']);
        $hora = trim($_POST['hora']);
        $descripcion = trim($_POST['descripcion']);
        $estado = trim($_POST['estado']);
        $usuario_id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : null;
        if (empty($fecha) || empty($hora) || empty($descripcion) || empty($estado) || !$usuario_id) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            exit;
        }
        $stmt = $conn->prepare("UPDATE recordatorios SET Fecha = ?, Hora = ?, Descripcion = ?, Estado = ?, Usuario_ID = ? WHERE ID = ?");
        $stmt->bind_param("ssssii", $fecha, $hora, $descripcion, $estado, $usuario_id, $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Recordatorio actualizado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar recordatorio']);
        }
        $stmt->close();
    }
    
    // Eliminar recordatorio
    elseif ($action === 'eliminar') {
        $id = intval($_POST['id']);
        
        $stmt = $conn->prepare("DELETE FROM recordatorios WHERE ID = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Recordatorio eliminado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar recordatorio']);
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
