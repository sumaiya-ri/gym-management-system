<?php
session_start();
require_once __DIR__ . '/../app/models/DB.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $sessionToken = $_SESSION['reset_token'] ?? '';
    $sessionEmail = $_SESSION['reset_email'] ?? '';
    $sessionExpires = $_SESSION['reset_expires'] ?? 0;

    // Validate Token & Session
    if (empty($token) || $token !== $sessionToken || time() > $sessionExpires || empty($sessionEmail)) {
        $_SESSION['error'] = "Session expired or invalid token.";
        header('Location: ../public/forgot_password.php');
        exit;
    }

    // Validate Password
    if (strlen($password) < 6) {
        $_SESSION['error'] = "Password must be at least 6 characters.";
        header("Location: ../public/reset_password.php?token=$token");
        exit;
    }

    if ($password !== $confirmPassword) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: ../public/reset_password.php?token=$token");
        exit;
    }

    // Update Database
    try {
        $db = DB::connect();
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, $sessionEmail]);

        // Cleanup Session
        unset($_SESSION['reset_token']);
        unset($_SESSION['reset_email']);
        unset($_SESSION['reset_expires']);
        unset($_SESSION['reset_link']);

        // Set Login Flash Message (assuming login.php might someday show success messages, 
        // though our current login.php might not check for it, it's good practice)
        // Note: For now, I'll just rely on the user trying to log in.
        // Or I could redirect to login with a query param like ?reset=success
        
        header('Location: ../public/login.php?reset=success');
        exit;
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        header("Location: ../public/reset_password.php?token=$token");
        exit;
    }

} else {
    header('Location: ../public/login.php');
    exit;
}
?>
