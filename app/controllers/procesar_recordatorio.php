<?php
header('Content-Type: application/json');
include "../../config/conexion.php";
$conn = obtenerConexion();

$accion = $_GET['accion'] ?? '';

// AGREGAR RECORDATORIO
if ($accion === 'agregar') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['descripcion']) || !isset($data['fecha']) || !isset($data['hora']) || !isset($data['estado'])) {
        echo json_encode(['éxito' => false, 'mensaje' => 'Campos requeridos incompletos']);
        exit;
    }

    $descripcion = trim($data['descripcion']);
    $fecha = trim($data['fecha']);
    $hora = trim($data['hora']);
    $estado = trim($data['estado']);

    if (empty($descripcion) || empty($fecha) || empty($hora) || empty($estado)) {
        echo json_encode(['éxito' => false, 'mensaje' => 'Por favor completa todos los campos']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO recordatorios (Descripción, Fecha, Hora, Estado) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        echo json_encode(['éxito' => false, 'mensaje' => 'Error en la preparación: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("ssss", $descripcion, $fecha, $hora, $estado);

    if ($stmt->execute()) {
        $nuevoId = $conn->insert_id;
        echo json_encode([
            'éxito' => true,
            'mensaje' => 'Recordatorio agregado correctamente',
            'id' => $nuevoId,
            'descripcion' => $descripcion,
            'fecha' => $fecha,
            'hora' => $hora,
            'estado' => $estado
        ]);
    } else {
        echo json_encode(['éxito' => false, 'mensaje' => 'Error al agregar recordatorio: ' . $stmt->error]);
    }
    $stmt->close();
}

// EDITAR RECORDATORIO
elseif ($accion === 'editar') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['id']) || !isset($data['descripcion']) || !isset($data['fecha']) || !isset($data['hora']) || !isset($data['estado'])) {
        echo json_encode(['éxito' => false, 'mensaje' => 'Campos requeridos incompletos']);
        exit;
    }

    $id = intval($data['id']);
    $descripcion = trim($data['descripcion']);
    $fecha = trim($data['fecha']);
    $hora = trim($data['hora']);
    $estado = trim($data['estado']);

    if (empty($descripcion) || empty($fecha) || empty($hora) || empty($estado)) {
        echo json_encode(['éxito' => false, 'mensaje' => 'Por favor completa todos los campos']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE recordatorios SET Descripción = ?, Fecha = ?, Hora = ?, Estado = ? WHERE ID = ?");
    if (!$stmt) {
        echo json_encode(['éxito' => false, 'mensaje' => 'Error en la preparación: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("ssssi", $descripcion, $fecha, $hora, $estado, $id);

    if ($stmt->execute()) {
        echo json_encode([
            'éxito' => true,
            'mensaje' => 'Recordatorio actualizado correctamente',
            'id' => $id,
            'descripcion' => $descripcion,
            'fecha' => $fecha,
            'hora' => $hora,
            'estado' => $estado
        ]);
    } else {
        echo json_encode(['éxito' => false, 'mensaje' => 'Error al actualizar recordatorio: ' . $stmt->error]);
    }
    $stmt->close();
}

// ELIMINAR RECORDATORIO
elseif ($accion === 'eliminar') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['id'])) {
        echo json_encode(['éxito' => false, 'mensaje' => 'ID requerido']);
        exit;
    }

    $id = intval($data['id']);

    $stmt = $conn->prepare("DELETE FROM recordatorios WHERE ID = ?");
    if (!$stmt) {
        echo json_encode(['éxito' => false, 'mensaje' => 'Error en la preparación: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['éxito' => true, 'mensaje' => 'Recordatorio eliminado correctamente']);
    } else {
        echo json_encode(['éxito' => false, 'mensaje' => 'Error al eliminar recordatorio: ' . $stmt->error]);
    }
    $stmt->close();
}

else {
    echo json_encode(['éxito' => false, 'mensaje' => 'Acción no reconocida']);
}

$conn->close();
?>
