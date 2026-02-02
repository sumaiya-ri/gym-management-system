<?php

require_once __DIR__ . '/../models/Service.php';

class ServiceController
{
    public static function handle()
    {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');

        try {
            $model = new ServiceModel();
            $method = $_SERVER['REQUEST_METHOD'];

            switch ($method) {

                case 'GET':
                    self::getAll($model);
                    break;

                case 'POST':
                    self::create($model);
                    break;

                case 'PUT':
                    self::update($model);
                    break;

                case 'DELETE':
                    self::delete($model);
                    break;

                default:
                    http_response_code(405);
                    echo json_encode(['message' => 'Method not allowed']);
            }

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'message' => 'Server error',
                'error' => $e->getMessage()
            ]);
        }
    }

    /* =========================
       ACTIONS
    ========================= */

    private static function getAll($model)
    {
        $services = $model->getAll();
        echo json_encode(['data' => $services]);
    }

    private static function create($model)
    {
        if (!isset($_POST['name']) || empty(trim($_POST['name']))) {
            http_response_code(400);
            echo json_encode(['message' => 'Service name is required']);
            return;
        }

        $name = trim($_POST['name']);
        $description = trim($_POST['description'] ?? '');
        $duration = intval($_POST['duration'] ?? 0);

        if ($model->create($name, $description, $duration)) {
            http_response_code(201);
            echo json_encode(['message' => 'Service added successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to add service']);
        }
    }

    private static function update($model)
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['id'])) {
            http_response_code(400);
            echo json_encode(['message' => 'Service ID required']);
            return;
        }

        $id = intval($data['id']);
        $name = trim($data['name'] ?? '');
        $description = trim($data['description'] ?? '');
        $duration = intval($data['duration'] ?? 0);

        if ($model->update($id, $name, $description, $duration)) {
            echo json_encode(['message' => 'Service updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to update service']);
        }
    }

    private static function delete($model)
    {
        $id = intval($_GET['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['message' => 'Invalid ID']);
            return;
        }

        if ($model->delete($id)) {
            echo json_encode(['message' => 'Service deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to delete service']);
        }
    }
}
