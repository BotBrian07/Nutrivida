<?php
// Silenciar cualquier error HTML para que no rompa el JSON
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Limpiar el buffer de salida por si hay espacios en blanco en otros archivos
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

try {
    include_once '../../config/conexion.php';
    $conn = obtenerConexion();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }

    $action = $_POST['action'] ?? '';

    // 1. ELIMINAR SEGUIMIENTO
    if ($action === 'eliminar') {
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("DELETE FROM seguimiento_nutricional WHERE ID = ?");
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) throw new Exception($stmt->error);
        
        ob_clean();
        echo json_encode(['success' => true, 'message' => 'Seguimiento eliminado exitosamente']);
        exit;
    }

    // 2. AGREGAR O EDITAR SEGUIMIENTO
    if ($action === 'agregar' || $action === 'editar') {
        $fecha = trim($_POST['fecha'] ?? '');
        $peso = $_POST['peso'] ?? '';
        $imc = $_POST['imc'] ?? '';
        $grasa = $_POST['grasa'] ?? '';
        $observaciones = trim($_POST['observaciones'] ?? '');
        $usuario_id = !empty($_POST['usuario_id']) ? intval($_POST['usuario_id']) : null;

        if (empty($fecha) || $peso === '' || $imc === '' || $grasa === '') {
            throw new Exception('Todos los campos obligatorios deben estar completos');
        }

        if ($action === 'agregar') {
            if ($usuario_id) {
                // Sin columna Nutricionista
                $stmt = $conn->prepare("INSERT INTO seguimiento_nutricional (Usuario_ID, Fecha, Peso, IMC, Grasa_Corporal, Observaciones) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("isddds", $usuario_id, $fecha, $peso, $imc, $grasa, $observaciones);
            } else {
                $stmt = $conn->prepare("INSERT INTO seguimiento_nutricional (Fecha, Peso, IMC, Grasa_Corporal, Observaciones) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sddds", $fecha, $peso, $imc, $grasa, $observaciones);
            }
        } else {
            $id = intval($_POST['id']);
            if ($usuario_id) {
                // Sin columna Nutricionista
                $stmt = $conn->prepare("UPDATE seguimiento_nutricional SET Usuario_ID = ?, Fecha = ?, Peso = ?, IMC = ?, Grasa_Corporal = ?, Observaciones = ? WHERE ID = ?");
                $stmt->bind_param("isdddsi", $usuario_id, $fecha, $peso, $imc, $grasa, $observaciones, $id);
            } else {
                $stmt = $conn->prepare("UPDATE seguimiento_nutricional SET Fecha = ?, Peso = ?, IMC = ?, Grasa_Corporal = ?, Observaciones = ? WHERE ID = ?");
                $stmt->bind_param("sdddsi", $fecha, $peso, $imc, $grasa, $observaciones, $id);
            }
        }

        if (!$stmt->execute()) throw new Exception($stmt->error);
        
        ob_clean();
        echo json_encode(['success' => true, 'message' => ($action === 'agregar' ? 'Seguimiento agregado' : 'Seguimiento actualizado') . ' exitosamente']);
        exit;
    }

    throw new Exception('Acción no válida: ' . $action);

} catch (Exception $e) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

$conn->close();
?>
