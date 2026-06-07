<?php

require_once '../config/database.php';
require_once '../modelos/Ingrediente.php';
require_once 'header_config.php';

$database = new Database();
$db = $database->getConnection();
$model = new Ingrediente($db);

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Listar todos los ingredientes activos
        try {
            $resultado = $model->getAll();
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "data" => $resultado
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Error al consultar: " . $e->getMessage()]);
        }
        break;

    case 'POST':
        // Crear un nuevo ingrediente
        $data = json_get_body();

        if (empty($data['nombre']) || empty($data['fecha_ingreso']) || empty($data['fecha_vencimiento'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Datos obligatorios incompletos."]);
            break;
        }

        try {
            if ($model->create($data)) {
                http_response_code(201);
                echo json_encode([
                    "status" => "success",
                    "message" => "Ingrediente creado exitosamente."
                ]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Error al guardar: " . $e->getMessage()]);
        }
        break;

    case 'PUT':
        // Actualizar un ingrediente existente
        $data = json_get_body();

        if (empty($data['id_ingrediente']) || empty($data['nombre'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID y Nombre son campos requeridos para actualizar."]);
            break;
        }

        try {
            if ($model->update($data)) {
                http_response_code(200);
                echo json_encode([
                    "status" => "success",
                    "message" => "Ingrediente modificado correctamente."
                ]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Error al actualizar: " . $e->getMessage()]);
        }
        break;

    case 'DELETE':
        // Eliminar ingrediente Borrado lógico
        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Se requiere el ID del ingrediente."]);
            break;
        }

        try {
            if ($model->delete((int) $id)) {
                http_response_code(200);
                echo json_encode([
                    "status" => "success",
                    "message" => "Ingrediente dado de baja del catálogo."
                ]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Error al eliminar: " . $e->getMessage()]);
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