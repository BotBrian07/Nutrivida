<?php
session_start();
include '../../config/conexion.php';
$conn = obtenerConexion();

if (!isset($_SESSION['user_id'])) {
    header('Location: perfiluser.php');
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $fileTmp = $_FILES['avatar']['tmp_name'];
    $fileName = basename($_FILES['avatar']['name']);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($fileExt, $allowed)) {
        header('Location: perfiluser.php?error=tipo');
        exit;
    }

    $newName = 'avatar_' . $user_id . '_' . time() . '.' . $fileExt;
    $destPath = 'uploads/' . $newName;
    $fullPath = __DIR__ . '/../../public/uploads/' . $newName;

    if (!is_dir(__DIR__ . '/../../public/uploads')) {
        mkdir(__DIR__ . '/../../public/uploads', 0777, true);
    }

    if (move_uploaded_file($fileTmp, $fullPath)) {
        // Guardar ruta relativa en la base de datos (UPSERT)
        // Intentamos insertar, si ya existe actualizamos el avatar
        $stmt = $conn->prepare("INSERT INTO perfil_usuario (usuario_id, avatar) VALUES (?, ?) ON DUPLICATE KEY UPDATE avatar = VALUES(avatar)");
        $stmt->bind_param('is', $user_id, $destPath);
        $stmt->execute();
        $stmt->close();
        $conn->close();
        header('Location: ../../views/perfiluser.php?avatar=ok');
        exit;
    } else {
        header('Location: ../../perfiluser.php?error=subida');
        exit;
    }
} else {
    header('Location: ../../views/perfiluser.php?error=archivo');
    exit;
}
