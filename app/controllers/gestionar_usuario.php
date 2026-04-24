<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Agregar usuario
    if ($action === 'agregar') {
        $nombre = trim($_POST['nombre']);
        $correo = trim($_POST['correo']);
        $rol = trim($_POST['rol']);
        
        // Validaciones
        if (empty($nombre) || empty($correo) || empty($rol)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            exit;
        }
        
        // Verificar si el correo ya existe
        $stmt = $conn->prepare("SELECT ID FROM usuarios WHERE Correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'El correo ya está registrado']);
            $stmt->close();
            exit;
        }
        $stmt->close();
        
        // Insertar usuario (sin contraseña por defecto, o puedes generar una)
        $password_default = password_hash('12345678', PASSWORD_BCRYPT); // Contraseña por defecto
        $stmt = $conn->prepare("INSERT INTO usuarios (Nombre, Correo, Contraseña, Rol) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $correo, $password_default, $rol);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Usuario agregado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al agregar usuario']);
        }
        $stmt->close();
    }
    
    // Editar usuario
    elseif ($action === 'editar') {
        $id = intval($_POST['id']);
        $nombre = trim($_POST['nombre']);
        $correo = trim($_POST['correo']);
        $rol = trim($_POST['rol']);
        
        if (empty($nombre) || empty($correo) || empty($rol)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            exit;
        }
        
        // Verificar si el correo ya existe en otro usuario
        $stmt = $conn->prepare("SELECT ID FROM usuarios WHERE Correo = ? AND ID != ?");
        $stmt->bind_param("si", $correo, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'El correo ya está en uso por otro usuario']);
            $stmt->close();
            exit;
        }
        $stmt->close();
        
        $stmt = $conn->prepare("UPDATE usuarios SET Nombre = ?, Correo = ?, Rol = ? WHERE ID = ?");
        $stmt->bind_param("sssi", $nombre, $correo, $rol, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Usuario actualizado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar usuario']);
        }
        $stmt->close();
    }
    
    // Eliminar usuario
    elseif ($action === 'eliminar') {
        $id = intval($_POST['id']);
        
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE ID = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Usuario eliminado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar usuario']);
        }
        $stmt->close();
    }
    
    else {
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
    }
}

$conn->close();
?>
