<?php
session_start();
header('Content-Type: application/json');
ini_set('display_errors', 0);
error_reporting(0);
include '../../config/conexion.php';
$conn = obtenerConexion();

// Asegúrate de que el usuario esté autenticado
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autenticado']);
    exit;
}

$id = $_SESSION['user_id'];
$nombre = $_POST['nombre'] ?? '';
$correo = $_POST['correo'] ?? '';
$peso = $_POST['peso'] ?? null;
$altura = $_POST['talla'] ?? null;
$objetivo = $_POST['objetivo'] ?? '';
$genero = $_POST['genero'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$direccion = $_POST['direccion'] ?? '';
$fechaNacimiento = $_POST['fechaNacimiento'] ?? null;
$especialidad = $_POST['especialidad'] ?? null;
$enfermedades = $_POST['enfermedades'] ?? null;
$estado = $_POST['estado'] ?? 'Libre';

if (!$nombre || !$correo) {
    echo json_encode(['success' => false, 'message' => 'Nombre y correo son obligatorios']);
    exit;
}


// Actualizar solo nombre y correo en usuarios
$sql = "UPDATE usuarios SET Nombre=?, Correo=? WHERE ID=?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Error en la preparación: ' . $conn->error]);
    exit;
}
$stmt->bind_param('ssi', $nombre, $correo, $id);
$stmt->execute();
$stmt->close();

// Insertar o actualizar en perfil_usuario
$sqlCheck = "SELECT id FROM perfil_usuario WHERE usuario_id=?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param('i', $id);
$stmtCheck->execute();
$stmtCheck->store_result();

if ($stmtCheck->num_rows > 0) {
    // Actualizar (Corregido 'objetivo' de 'i' a 's')
    $sqlPerfil = "UPDATE perfil_usuario SET fecha_nacimiento=?, genero=?, telefono=?, direccion=?, altura=?, peso=?, objetivo=?, Especialidad=?, Enfermedades=?, Estado=? WHERE usuario_id=?";
    $stmtPerfil = $conn->prepare($sqlPerfil);
    $stmtPerfil->bind_param('ssssddssssi', $fechaNacimiento, $genero, $telefono, $direccion, $altura, $peso, $objetivo, $especialidad, $enfermedades, $estado, $id);
    $ok = $stmtPerfil->execute();
    $stmtPerfil->close();
} else {
    // Insertar (Corregido 'objetivo' de 'i' a 's')
    $sqlPerfil = "INSERT INTO perfil_usuario (usuario_id, fecha_nacimiento, genero, telefono, direccion, altura, peso, objetivo, Especialidad, Enfermedades, Estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtPerfil = $conn->prepare($sqlPerfil);
    $stmtPerfil->bind_param('issssddssss', $id, $fechaNacimiento, $genero, $telefono, $direccion, $altura, $peso, $objetivo, $especialidad, $enfermedades, $estado);
    $ok = $stmtPerfil->execute();
    $stmtPerfil->close();
}
$stmtCheck->close();
$conn->close();

echo json_encode(['success' => true, 'message' => 'Perfil actualizado correctamente']);
