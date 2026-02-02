<?php
require_once '../app/Controllers/AuthController.php';

$auth = new AuthController();

$action = $_POST['action'] ?? 'login';

if ($action === 'register') {
    $auth->register();
} else {
    $auth->login($_POST['email'] ?? '', $_POST['password'] ?? '');
}


// Role: It receives the raw data from the form.

// What it does: It doesn't do the heavy lifting itself. Instead, it creates a new "Controller" object and
//  says: "Hey AuthController, here is an email and a password. Please handle the login for me" (line 5)