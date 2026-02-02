<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../app/models/DB.php';
require_once __DIR__ . '/../app/models/Member.php';

session_start();

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['message' => 'Unauthorized']);
    exit;
}

$memberModel = new Member();
$userId = $_SESSION['user']['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($memberModel->updateProfile($userId, $data)) {
        // Update session data to reflect changes immediately
        $_SESSION['user']['name'] = $data['name'] ?? $_SESSION['user']['name'];
        $_SESSION['user']['email'] = $data['email'] ?? $_SESSION['user']['email'];
        // Phone and address might not be in session depending on login logic, but let's update what we have.
        
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update profile']);
    }
    exit;
}

if ($method === 'GET') {
     $profile = $memberModel->getProfile($userId);
     echo json_encode($profile);
     exit;
}

http_response_code(405);
echo json_encode(['message' => 'Method not allowed']);
