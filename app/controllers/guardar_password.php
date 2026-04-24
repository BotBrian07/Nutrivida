<?php

include "../../config/conexion.php";
$conexion = obtenerConexion();

$token = $_POST["token"];
$password = $_POST["password"];

// Validar que la contraseña sea segura
if(strlen($password) < 6){
    header("Location: ../../nueva_password.php?token=$token&error=corta");
    exit();
}

// Hash de la contraseña
$password_hash = password_hash($password, PASSWORD_BCRYPT);

$sql = "UPDATE usuarios SET Contraseña=?, token=NULL WHERE token=?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $password_hash, $token);

if($stmt->execute()){

    header("Location: ../../views/Login.php?mensaje=clave_actualizada");
    exit();

}else{

    echo "Error al actualizar contraseña.";

}

$stmt->close();
$conexion->close();

?>