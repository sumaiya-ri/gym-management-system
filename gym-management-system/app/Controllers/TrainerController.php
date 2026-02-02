<?php
require_once __DIR__ . '/../models/Trainer.php';

class TrainerController {

    private TrainerModel $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->model = new TrainerModel();
    }

    public function handleRequest(): void {
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                $this->getAll();
                break;

            case 'POST':
                $this->create();
                break;

            case 'PUT':
                $this->update();
                break;

            case 'DELETE':
                $this->delete();
                break;

            default:
                http_response_code(405);
                echo json_encode(['message' => 'Method not allowed']);
        }
    }

    private function getAll(): void {
        echo json_encode(['data' => $this->model->getAll()]);
    }

    private function create(): void {
        $required = [
            'name','email','password','phone',
            'address','specialty','hourly_rate','service_id'
        ];

        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                http_response_code(400);
                echo json_encode(['message' => ucfirst($field) . ' is required']);
                return;
            }
        }

        if ($this->model->emailExists($_POST['email'])) {
            http_response_code(409);
            echo json_encode(['message' => 'Email already exists']);
            return;
        }

        $result = $this->model->create(
            trim($_POST['name']),
            trim($_POST['email']),
            trim($_POST['password']),
            trim($_POST['phone']),
            trim($_POST['address']),
            trim($_POST['specialty']),
            floatval($_POST['hourly_rate']),
            intval($_POST['service_id'])
        );

        if ($result === true) {
            http_response_code(201);
            echo json_encode(['message' => 'Trainer added successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to add trainer: ' . $result]);
        }
    }

    private function update(): void {
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['id'])) {
            http_response_code(400);
            echo json_encode(['message' => 'Trainer ID is required']);
            return;
        }

        $result = $this->model->update(
            intval($data['id']),
            trim($data['name'] ?? ''),
            trim($data['email'] ?? ''),
            trim($data['phone'] ?? ''),
            trim($data['address'] ?? ''),
            trim($data['specialty'] ?? ''),
            floatval($data['hourly_rate'] ?? 0)
        );

        if ($result === true) {
            echo json_encode(['message' => 'Trainer updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to update trainer: ' . $result]);
        }
    }

    private function delete(): void {
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $_GET['id'] ?? $data['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(['message' => 'Invalid trainer ID']);
            return;
        }

        $result = $this->model->delete((int)$id);

        if ($result === true || $result == 1) {
            echo json_encode(['message' => 'Trainer archived successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to delete trainer: ' . $result]);
        }
    }
}
