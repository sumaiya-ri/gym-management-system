<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../app/models/Gym.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0);

try {
    $gym = new GymModel();
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        echo json_encode(['data' => $gym->getGymInfo()]);
    } 
    elseif ($method === 'POST') {
        // Handle Form Data
        $data = [
            'gym_name' => $_POST['gym_name'] ?? '',
            'address' => $_POST['address'] ?? '',
            'city' => $_POST['city'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'email' => $_POST['email'] ?? '',
            'description' => $_POST['description'] ?? '',
            'operating_hours' => $_POST['operating_hours'] ?? ''
        ];

        if ($gym->updateGymInfo($data)) {
            echo json_encode(['status' => 'success', 'message' => 'Gym profile updated successfully!']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update profile']);
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
