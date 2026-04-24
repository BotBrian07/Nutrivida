<?php
header('Content-Type: application/json');
include "../../config/conexion.php";
$conn = obtenerConexion();

$query = "SELECT ID, Tipo_de_Plan as nombre, Precio as precio, Duración as duracion, Descripción as descripcion 
            FROM planes_alimentacion 
            WHERE activo = 1 
            AND (Nutricionista_ID IS NULL OR Nutricionista_ID = 0) 
            AND (Usuario_ID IS NULL OR Usuario_ID = 0)
            ORDER BY ID ASC";

$res = $conn->query($query);
$planes = [];
while ($row = $res->fetch_assoc()) {
    // Convertir descripción (separada por comas) en array de características
    $row['caracteristicas'] = array_map('trim', explode(',', $row['descripcion']));
    $row['precio'] = (float) $row['precio'];
    $planes[] = $row;
}

echo json_encode(["success" => true, "planes" => $planes]);
$conn->close();
