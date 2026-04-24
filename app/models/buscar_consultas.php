<?php
session_start();
include '../../config/conexion.php';
$conn = obtenerConexion();

$nutricionista = $_POST['nutricionista'] ?? '';
$usuario_id = $_POST['usuario_id'] ?? '';
$especialidad = $_POST['especialidad'] ?? '';
$fecha = $_POST['fecha'] ?? '';

$user_id_sesion = $_SESSION['user_id'] ?? 0;
$rol_sesion = $_SESSION['rol'] ?? 'Usuario';
$nombre_sesion = $_SESSION['usuario'] ?? '';

if ($rol_sesion === 'Nutricionista') {
    $sql = "SELECT c.ID, c.Usuario_ID, u.Nombre as Nombre_Usuario, c.Nutricionista, c.Especialidad, c.Fecha_Disponible, c.Horario, c.Link_Sesion, c.Estado 
            FROM consulta_nutricionales c 
            LEFT JOIN usuarios u ON c.Usuario_ID = u.ID 
            WHERE c.Nutricionista = '$nombre_sesion'";
} else {
    $sql = "SELECT c.ID, c.Usuario_ID, c.Nutricionista, c.Especialidad, c.Fecha_Disponible, c.Horario, c.Link_Sesion, c.Estado 
            FROM consulta_nutricionales c 
            WHERE c.Usuario_ID = '$user_id_sesion'";
}

if(!empty($nutricionista)) {
    $sql .= " AND c.Nutricionista LIKE '%" . $conn->real_escape_string($nutricionista) . "%'";
}
if(!empty($usuario_id)) {
    $sql .= " AND c.Usuario_ID = " . intval($usuario_id);
}
if(!empty($especialidad)) {
    $sql .= " AND c.Especialidad LIKE '%" . $conn->real_escape_string($especialidad) . "%'";
}
if(!empty($fecha)) {
    $sql .= " AND c.Fecha_Disponible = '" . $conn->real_escape_string($fecha) . "'";
}

$sql .= " ORDER BY c.ID";

$result = $conn->query($sql);
$consultas = [];

if ($result) {
    while($row = $result->fetch_assoc()){
        $consultas[] = [
            'id' => $row['ID'],
            'usuario_id' => $row['Usuario_ID'] ?? null,
            'nombre_usuario' => $row['Nombre_Usuario'] ?? 'Sin asignar',
            'nutricionista' => $row['Nutricionista'],
            'especialidad' => $row['Especialidad'],
            'fecha' => $row['Fecha_Disponible'],
            'horario' => $row['Horario'],
            'link_sesion' => $row['Link_Sesion'],
            'estado' => $row['Estado']
        ];
    }
}

echo json_encode(['success' => true, 'consultas' => $consultas]);
$conn->close();
?>
