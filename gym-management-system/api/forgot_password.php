<?php
session_start();
require_once __DIR__ . '/../app/models/DB.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $_SESSION['flash_notification'] = ['type' => 'error', 'message' => "Please enter your email address."];
        header('Location: ../public/forgot_password.php');
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['flash_notification'] = ['type' => 'error', 'message' => "Invalid email format."];
        header('Location: ../public/forgot_password.php');
        exit;
    }

    $db = DB::connect();
    $stmt = $db->prepare("SELECT user_id, name FROM users WHERE email = ? AND status = 'active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Email found
        $token = bin2hex(random_bytes(32)); // Generate secure token
        $_SESSION['reset_token'] = $token;
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_expires'] = time() + (15 * 60); // 15 minutes expiry

        // Simulate Email Sending
        $resetLink = "http://localhost/gym-management-system/public/reset_password.php?token=" . $token;
        
        $_SESSION['flash_notification'] = [
            'type' => 'success',
            'message' => 'We found your account. Use the link below to reset your password.',
            'details' => ['reset_link' => $resetLink]
        ];

        header('Location: ../public/forgot_password.php');
        exit;
    } else {
        // Email not found
        $_SESSION['flash_notification'] = [
            'type' => 'error',
            'message' => 'No active account found with that email.'
        ];
        header('Location: ../public/forgot_password.php');
        exit;
    }
} else {
    header('Location: ../public/forgot_password.php');
    exit;
}
?>
