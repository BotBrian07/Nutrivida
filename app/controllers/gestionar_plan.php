<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Agregar plan
    if ($action === 'agregar') {

        $tipo_de_plan = trim($_POST['tipo_de_plan']);
        $duracion = trim($_POST['duracion']);
        $descripcion = trim($_POST['descripcion']);
        $precio = isset($_POST['precio']) ? intval($_POST['precio']) : null;
        $precio = isset($_POST['precio']) ? intval($_POST['precio']) : null;
        $nutricionista_id = isset($_POST['nutricionista_id']) ? intval($_POST['nutricionista_id']) : null;
        $usuario_id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : null;

        // Validaciones
        if (empty($tipo_de_plan) || empty($duracion) || empty($descripcion) || empty($nutricionista_id) || empty($usuario_id) || empty($precio)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO planes_alimentacion (Tipo_de_Plan, Precio, Duración, Descripción, Nutricionista_ID, Usuario_ID) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissii", $tipo_de_plan, $precio, $duracion, $descripcion, $nutricionista_id, $usuario_id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Plan agregado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al agregar plan: ' . $stmt->error]);
        }
        $stmt->close();
    }

    // Editar plan
    elseif ($action === 'editar') {
        $id = intval($_POST['id']);
        $nombre = trim($_POST['nombre']);
        $objetivo = trim($_POST['objetivo']);
        $duracion = trim($_POST['duracion']);
        $descripcion = trim($_POST['descripcion']);

        if (empty($nombre) || empty($objetivo) || empty($duracion) || empty($descripcion)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            exit;
        }

        $stmt = $conn->prepare("UPDATE planes_alimentacion SET Tipo_de_Plan = ?, Objetivo = ?, Duración = ?, Descripción = ? WHERE ID = ?");
        $stmt->bind_param("ssssi", $nombre, $objetivo, $duracion, $descripcion, $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Plan actualizado exitosamente']);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar plan']);
        }
        $stmt->close();
    }

    // Eliminar plan
    elseif ($action === 'eliminar') {
        $id = intval($_POST['id']);

        $stmt = $conn->prepare("DELETE FROM planes_alimentacion WHERE ID = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Plan eliminado exitosamente']);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar plan']);
        }
        $stmt->close();
    }

    else {
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
    }
}
else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}

$conn->close();
?>
