<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Agregar receta
    if ($action === 'agregar') {
        $nombre = trim($_POST['nombre']);
        $tipo = trim($_POST['tipo']);
        $tiempo = trim($_POST['tiempo'] ?? '15 min');
        $descripcion = trim($_POST['descripcion']);
        $imagen = trim($_POST['imagen'] ?? '../public/img/receta_default.jpg');
        
        // Validaciones
        if (empty($nombre) || empty($tipo) || empty($descripcion)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            exit;
        }
        
        $stmt = $conn->prepare("INSERT INTO recetas (nombre, categoria, tiempo, ingredientes, preparacion, imagen) VALUES (?, ?, ?, '', ?, ?)");
        $stmt->bind_param("sssss", $nombre, $tipo, $tiempo, $descripcion, $imagen);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Receta agregada exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al agregar receta']);
        }
        $stmt->close();
    }
    
    // Editar receta
    elseif ($action === 'editar') {
        $id = intval($_POST['id']);
        $nombre = trim($_POST['nombre']);
        $tipo = trim($_POST['tipo']);
        $tiempo = trim($_POST['tiempo'] ?? '15 min');
        $descripcion = trim($_POST['descripcion']);
        $imagen = trim($_POST['imagen'] ?? '../public/img/receta_default.jpg');
        
        if (empty($nombre) || empty($tipo) || empty($descripcion)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            exit;
        }
        
        $stmt = $conn->prepare("UPDATE recetas SET nombre = ?, categoria = ?, tiempo = ?, preparacion = ?, imagen = ? WHERE ID = ?");
        $stmt->bind_param("sssssi", $nombre, $tipo, $tiempo, $descripcion, $imagen, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Receta actualizada exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar receta']);
        }
        $stmt->close();
    }
    
    // Eliminar receta
    elseif ($action === 'eliminar') {
        $id = intval($_POST['id']);
        
        $stmt = $conn->prepare("DELETE FROM recetas WHERE ID = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Receta eliminada exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar receta']);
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
