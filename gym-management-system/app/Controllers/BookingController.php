<?php
require_once __DIR__ . '/../models/Booking.php';

class BookingController {

    private Booking $bookingModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode(['message' => 'Unauthorized']);
            exit;
        }

        $this->bookingModel = new Booking();
    }

    public function handleRequest(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $userId = $_SESSION['user']['user_id'];

        switch ($method) {
            case 'GET':
                $this->getUserBookings($userId);
                break;

            case 'POST':
                $this->handlePost($userId);
                break;

            case 'DELETE':
                $this->cancelBooking($userId);
                break;

            default:
                http_response_code(405);
                echo json_encode(['message' => 'Method not allowed']);
        }
    }

    private function getUserBookings(int $userId): void {
        echo json_encode($this->bookingModel->getByUser($userId));
    }

    private function handlePost(int $userId): void {
        $data = json_decode(file_get_contents('php://input'), true);

        // Cancel via POST
        if (($data['action'] ?? '') === 'cancel') {
            if (empty($data['booking_id'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Booking ID required']);
                return;
            }

            echo json_encode($this->bookingModel->cancel($data['booking_id'], $userId));
            return;
        }

        // Create booking
        if (empty($data['timeslot_id'])) {
            http_response_code(400);
            echo json_encode(['message' => 'Timeslot ID required']);
            return;
        }

        $result = $this->bookingModel->create($userId, $data['timeslot_id']);

        if (!$result['success']) {
            http_response_code(400);
        } else {
            // Set flash notification for successful booking
            $_SESSION['flash_notification'] = [
                'type' => 'success',
                'message' => 'You have successfully booked this class!'
            ];
        }

        echo json_encode($result);
    }

    private function cancelBooking(int $userId): void {
        $data = json_decode(file_get_contents('php://input'), true);
        $bookingId = $_GET['id'] ?? $data['booking_id'] ?? null;

        if (!$bookingId) {
            http_response_code(400);
            echo json_encode(['message' => 'Booking ID required']);
            return;
        }

        $result = $this->bookingModel->cancel($bookingId, $userId);

        if (!$result['success']) {
            http_response_code(400);
        }

        echo json_encode($result);
    }
}
