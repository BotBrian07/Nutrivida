<?php
header('Content-Type: application/json');
include '../../config/conexion.php';

$conn = obtenerConexion();

try {
    $query = "SELECT ID, nombre, categoria, descripcion_corta, tiempo, ingredientes, preparacion, imagen FROM recetas ORDER BY created_at DESC";
    $result = $conn->query($query);
    
    $recetas = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Construir ruta de imagen correcta
            $imagen = $row['imagen'];
            if (empty($imagen) || $imagen === 'NULL') {
                $imagen = '../public/img/recetas.jpg';
            } elseif (!strpos($imagen, '/') && !strpos($imagen, '\\')) {
                // Si es solo un nombre, agregar la ruta
                $imagen = '../public/img/' . $imagen;
            }
            
            $recetas[] = [
                'id' => (int)$row['ID'],
                'nombre' => $row['nombre'],
                'tipo' => $row['categoria'],
                'tiempo' => $row['tiempo'],
                'descripcion' => $row['descripcion_corta'],
                'ingredientes' => $row['ingredientes'],
                'preparacion' => $row['preparacion'],
                'imagen' => $imagen
            ];
        }
    }
    
    echo json_encode($recetas);
} catch (Exception $e) {
    echo json_encode(['error' => 'Error al obtener recetas: ' . $e->getMessage()]);
}

$conn->close();
?>
