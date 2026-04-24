<?php
session_start();
include '../../config/conexion.php';
$conn = obtenerConexion();

header('Content-Type: application/json');

$action = isset($_POST['action']) ? $_POST['action'] : null;
$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$tipo = isset($_POST['tipo']) ? trim($_POST['tipo']) : '';
$descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
$ingredientes = isset($_POST['ingredientes']) ? trim($_POST['ingredientes']) : '';
$preparacion = isset($_POST['preparacion']) ? trim($_POST['preparacion']) : '';
$tiempo = isset($_POST['tiempo']) ? trim($_POST['tiempo']) : '';
$usuario_id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : (isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null);

if (!$usuario_id) {
    echo json_encode(['success' => false, 'message' => 'Usuario no válido']);
    exit;
}

switch ($action) {
    case 'agregar':
        $stmt = $conn->prepare("INSERT INTO recetas_saludables (Nombre, Tipo, Descripcion, Usuario_ID, Ingredientes, Preparacion, Tiempo) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssisss', $nombre, $tipo, $descripcion, $usuario_id, $ingredientes, $preparacion, $tiempo);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Receta agregada correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al agregar receta']);
        }
        $stmt->close();
        break;
    case 'editar':
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $stmt = $conn->prepare("UPDATE recetas_saludables SET Nombre=?, Tipo=?, Descripcion=?, Usuario_ID=?, Ingredientes=?, Preparacion=?, Tiempo=? WHERE ID=?");
        $stmt->bind_param('sssisssi', $nombre, $tipo, $descripcion, $usuario_id, $ingredientes, $preparacion, $tiempo, $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Receta actualizada correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar receta']);
        }
        $stmt->close();
        break;
    case 'eliminar':
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $stmt = $conn->prepare("DELETE FROM recetas_saludables WHERE ID=?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Receta eliminada correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar receta']);
        }
        $stmt->close();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
}
$conn->close();
