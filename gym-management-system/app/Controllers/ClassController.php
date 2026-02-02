<?php
require_once __DIR__ . '/../models/ClassModel.php';

class ClassController {

    private ClassModel $model;

    public function __construct() {
        $this->model = new ClassModel();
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
        $required = ['service_id','trainer_id','date','start_time','end_time','capacity'];

        foreach ($required as $field) {
            if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
                http_response_code(400);
                echo json_encode(['message' => 'Missing required fields (including Trainer)']);
                return;
            }
        }

        $service_id = (int)$_POST['service_id'];
        $trainer_id = (int)$_POST['trainer_id'];
        $capacity   = (int)$_POST['capacity'];
        $date       = trim($_POST['date']);
        $start      = trim($_POST['start_time']);
        $end        = trim($_POST['end_time']);

        if ($service_id <= 0 || $trainer_id <= 0 || $capacity <= 0) {
            http_response_code(400);
            echo json_encode(['message' => 'Invalid input values']);
            return;
        }

        if (strtotime($end) <= strtotime($start)) {
            http_response_code(400);
            echo json_encode(['message' => 'End time must be after start time']);
            return;
        }

        if (!$this->model->isTimeSlotAvailable($service_id, $date, $start, $end)) {
            http_response_code(409);
            echo json_encode(['message' => 'A class for this service already exists at this time.']);
            return;
        }

        if ($this->model->create($service_id, $trainer_id, $date, $start, $end, $capacity)) {
            http_response_code(201);
            echo json_encode(['message' => 'Class scheduled successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to schedule class']);
        }
    }

    private function update(): void {
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['id'])) {
            http_response_code(400);
            echo json_encode(['message' => 'ID required']);
            return;
        }

        $id         = (int)$data['id'];
        $service_id = (int)$data['service_id'];
        $trainer_id = (int)$data['trainer_id'];
        $capacity   = (int)$data['capacity'];
        $date       = trim($data['date']);
        $start      = trim($data['start_time']);
        $end        = trim($data['end_time']);

        if ($trainer_id <= 0) {
            http_response_code(400);
            echo json_encode(['message' => 'Trainer is required']);
            return;
        }

        if (strtotime($end) <= strtotime($start)) {
            http_response_code(400);
            echo json_encode(['message' => 'End time must be after start time']);
            return;
        }

        if (!$this->model->isTimeSlotAvailable($service_id, $date, $start, $end, $id)) {
            http_response_code(409);
            echo json_encode(['message' => 'Time overlap detected with another class.']);
            return;
        }

        if ($this->model->update($id, $service_id, $trainer_id, $date, $start, $end, $capacity)) {
            echo json_encode(['message' => 'Class updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed update']);
        }
    }

    private function delete(): void {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['message' => 'Invalid ID']);
            return;
        }

        if ($this->model->delete($id)) {
            echo json_encode(['message' => 'Class deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed delete']);
        }
    }
}
