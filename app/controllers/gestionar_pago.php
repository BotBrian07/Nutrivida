<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Agregar pago
    if ($action === 'agregar') {
        $concepto = trim($_POST['concepto']);
        $fecha = trim($_POST['fecha']);
        $monto = floatval($_POST['monto']);
        $estado = trim($_POST['estado']);
        $usuario_id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : null;
        // Validaciones
        if (empty($concepto) || empty($fecha) || $monto <= 0 || empty($estado) || !$usuario_id) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos y el monto debe ser mayor a 0']);
            exit;
        }
        $stmt = $conn->prepare("INSERT INTO pagos (Concepto, Fecha, Monto, Estado, Usuario_ID) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsi", $concepto, $fecha, $monto, $estado, $usuario_id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Pago agregado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al agregar pago']);
        }
        $stmt->close();
    }
    
    // Editar pago
    elseif ($action === 'editar') {
        $id = intval($_POST['id']);
        $concepto = trim($_POST['concepto']);
        $fecha = trim($_POST['fecha']);
        $monto = floatval($_POST['monto']);
        $estado = trim($_POST['estado']);
        $usuario_id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : null;
        if (empty($concepto) || empty($fecha) || $monto <= 0 || empty($estado) || !$usuario_id) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos y el monto debe ser mayor a 0']);
            exit;
        }
        $stmt = $conn->prepare("UPDATE pagos SET Concepto = ?, Fecha = ?, Monto = ?, Estado = ?, Usuario_ID = ? WHERE ID = ?");
        $stmt->bind_param("ssdsii", $concepto, $fecha, $monto, $estado, $usuario_id, $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Pago actualizado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar pago']);
        }
        $stmt->close();
    }
    
    // Eliminar pago
    elseif ($action === 'eliminar') {
        $id = intval($_POST['id']);
        
        $stmt = $conn->prepare("DELETE FROM pagos WHERE ID = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Pago eliminado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar pago']);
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
