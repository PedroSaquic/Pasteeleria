<?php

require_once '../config/database.php';
require_once '../modelos/Pastel.php';
require_once 'header_config.php';

// Inicializar conexión y modelo
$database = new Database();
$db = $database->getConnection();
$model = new Pastel($db);

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Obtener reporte de pasteles con sus ingredientes
        try {
            $reporte = $model->getReporte();
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "data" => $reporte
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Error al estructurar el reporte: " . $e->getMessage()]);
        }
        break;

    case 'POST':
        // Registrar un pastel (Maestro-Detalle)
        $data = json_get_body();

        if (empty($data['nombre']) || empty($data['preparado_por']) || empty($data['ingredientes'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Datos del pastel o ingredientes incompletos."]);
            break;
        }

        try {
            if ($model->create($data)) {
                http_response_code(201);
                echo json_encode([
                    "status" => "success",
                    "message" => "Pastel y receta registrados bajo transacción segura."
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "La operación falló. Transacción revertida: " . $e->getMessage()
            ]);
        }
        break;

    case 'PUT':
        // Actualizar el pastel y su receta
        $data = json_get_body();

        if (empty($data['id_pastel']) || empty($data['nombre']) || empty($data['ingredientes'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Información insuficiente para la actualización transaccional."]);
            break;
        }

        try {
            if ($model->update($data)) {
                http_response_code(200);
                echo json_encode([
                    "status" => "success",
                    "message" => "Pastel y detalles actualizados correctamente."
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "No se pudieron aplicar los cambios: " . $e->getMessage()
            ]);
        }
        break;

    case 'DELETE':
        // Borrado lógico de un pastel
        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID de pastel requerido."]);
            break;
        }

        try {
            if ($model->delete((int) $id)) {
                http_response_code(200);
                echo json_encode([
                    "status" => "success",
                    "message" => "Pastel dado de baja correctamente."
                ]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Error al procesar la baja: " . $e->getMessage()]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["status" => "error", "message" => "Método HTTP no permitido."]);
        break;
}

function json_get_body()
{
    return json_decode(file_get_contents('php://input'), true) ?? [];
}