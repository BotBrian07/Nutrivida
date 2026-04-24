<?php
/**
 * Backend para la gestión de Planes de Alimentación (CMS)
 * Maneja operaciones CRUD vía AJAX.
 */
session_start();
include "../../config/conexion.php";
$conn = obtenerConexion();

// Verificar que sea admin
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "Admin") {
    echo json_encode(["status" => "error", "message" => "Acceso no autorizado"]);
    exit();
}

$action = $_GET["action"] ?? "";

switch ($action) {
    case "listar":
        // Listar solo los planes del catálogo maestro (sin asignaciones individuales)
        $res = $conn->query("SELECT * FROM planes_alimentacion 
                             WHERE (Nutricionista_ID IS NULL OR Nutricionista_ID = 0) 
                             AND (Usuario_ID IS NULL OR Usuario_ID = 0) 
                             ORDER BY ID ASC");
        $data = [];
        while ($row = $res->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $data]);
        break;

    case "crear":
        $tipo        = $_POST["tipo_plan"] ?? "";
        $precio      = $_POST["precio"] ?? 0;
        $duracion    = $_POST["duracion"] ?? "";
        $descripcion = $_POST["descripcion"] ?? "";

        $stmt = $conn->prepare("INSERT INTO planes_alimentacion (Tipo_de_Plan, Precio, Duración, Descripción, activo) VALUES (?, ?, ?, ?, 1)");
        $stmt->bind_param("sdss", $tipo, $precio, $duracion, $descripcion);
        
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Plan creado correctamente"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error al crear: " . $conn->error]);
        }
        break;

    case "editar":
        $id          = $_POST["id"] ?? 0;
        $tipo        = $_POST["tipo_plan"] ?? "";
        $precio      = $_POST["precio"] ?? 0;
        $duracion    = $_POST["duracion"] ?? "";
        $descripcion = $_POST["descripcion"] ?? "";

        $stmt = $conn->prepare("UPDATE planes_alimentacion SET Tipo_de_Plan=?, Precio=?, Duración=?, Descripción=? WHERE ID=?");
        $stmt->bind_param("sdssi", $tipo, $precio, $duracion, $descripcion, $id);
        
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Plan actualizado"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error al actualizar: " . $conn->error]);
        }
        break;

    case "eliminar":
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data["id"] ?? 0;
        $stmt = $conn->prepare("DELETE FROM planes_alimentacion WHERE ID = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Plan eliminado"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error al eliminar"]);
        }
        break;

    case "toggle":
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data["id"] ?? 0;
        $stmt = $conn->prepare("UPDATE planes_alimentacion SET activo = 1 - activo WHERE ID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        echo json_encode(["status" => "success"]);
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Acción no válida"]);
        break;
}

$conn->close();
