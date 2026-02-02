<?php
require_once __DIR__ . '/../models/Member.php';

class AuthController {

    public function login($email, $password) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Server-side Validation
        if (empty($email) || empty($password)) {
            $_SESSION['flash_notification'] = ['type' => 'error', 'message' => 'Invalid email or password.'];
            header('Location: ../public/login.php');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_notification'] = ['type' => 'error', 'message' => 'Invalid email or password.'];
            header('Location: ../public/login.php');
            exit;
        }

        $userModel = new Member();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['flash_notification'] = ['type' => 'error', 'message' => 'Invalid email or password.'];
            header('Location: ../public/login.php');
            exit;
        }

        if ($user['status'] !== 'active') {
             $_SESSION['flash_notification'] = ['type' => 'error', 'message' => 'Account is archived. Please contact support.'];
             header('Location: ../public/login.php');
             exit;
        }

        // Check if user is admin - only admins require OTP
        if ($user['role'] === 'admin') {
            // Store user data temporarily (not fully logged in yet)
            $_SESSION['pending_user'] = $user;
            
            // Generate 6-digit OTP for admin
            $otp = sprintf("%06d", mt_rand(0, 999999));
            $_SESSION['otp'] = $otp;
            $_SESSION['otp_expiry'] = time() + 300; // 5 minutes expiration
            
            // Handle Remember Me (will be set after OTP verification)
            if (isset($_POST['remember-me'])) {
                $_SESSION['remember_me_requested'] = true;
            }
            
            // Redirect to OTP verification page
            header('Location: ../public/otp_verify.php');
            exit;
        }
        
        // For trainers and members - complete login directly (no OTP required)
        $_SESSION['user'] = $user;
        unset($_SESSION['error']); // Clear any previous legacy errors
        
        // Handle Remember Me for trainers and members
        if (isset($_POST['remember-me'])) {
            $token = base64_encode($user['user_id']);
            setcookie('remember_user', $token, time() + (86400 * 30), "/"); // 30 days
        }
        
        // Redirect to appropriate dashboard
        if ($user['role'] === 'trainer') {
            header('Location: ../app/views/trainer/dashboard.php');
        } else {
            header('Location: ../app/views/member/available-classes.php');
        }
        exit;
    }

    public function register() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $type = $_POST['type'] ?? 'member';
        $userModel = new Member();

        if ($type === 'member') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = $_POST['password']; // Don't trim password
            $phone = trim($_POST['phone']);
            $address = trim($_POST['address']);

            // 1. Validate Name
            if (!preg_match("/^[a-zA-Z\s]{2,50}$/", $name)) {
                echo json_encode(['success' => false, 'message' => 'Invalid Name: Letters only, 2-50 chars']);
                exit;
            }

            // 2. Validate Email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strpos($email, ' ') !== false) {
                 echo json_encode(['success' => false, 'message' => 'Invalid Email Format']);
                 exit;
            }

            // 3. Validate Phone
            if (!preg_match("/^\+?[0-9]{10,15}$/", $phone)) {
                 echo json_encode(['success' => false, 'message' => 'Invalid Phone: 10-15 digits only']);
                 exit;
            }

            // 4. Validate Password
            if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?!.*\s).{8,64}$/", $password)) {
                 echo json_encode(['success' => false, 'message' => 'Weak Password: Min 8 chars, 1 Upper, 1 Lower, 1 Number']);
                 exit;
            }

            if($userModel->findByEmail($email)) {
                echo json_encode(['success' => false, 'message' => 'Email already registered']);
                exit;
            }

            if ($userModel->create($name, $email, $password, $phone, $address, 'member')) {
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['flash_notification'] = [
                    'type' => 'success',
                    'message' => 'Account created successfully! Please sign in.'
                ];
                echo json_encode(['success' => true, 'message' => 'Member account created successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to create account']);
            }

        } elseif ($type === 'enterprise') {
            $gymName = trim($_POST['gym_name']);
            $gymAddress = trim($_POST['address']); 
            $gymCity = trim($_POST['city']);
            $gymPhone = trim($_POST['phone']);
            $gymEmail = trim($_POST['gym_email']);
            
            $adminName = trim($_POST['admin_name']);
            $adminEmail = trim($_POST['admin_email']);
            $adminPassword = $_POST['admin_password'];

            // Validate Admin inputs (reuse regex)
            if (!preg_match("/^[a-zA-Z\s]{2,50}$/", $adminName)) { echo json_encode(['success' => false, 'message' => 'Invalid Admin Name']); exit; }
            if (!preg_match("/^\+?[0-9]{10,15}$/", $gymPhone)) { echo json_encode(['success' => false, 'message' => 'Invalid Phone']); exit; }
            if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?!.*\s).{8,64}$/", $adminPassword)) { echo json_encode(['success' => false, 'message' => 'Weak Password']); exit; }

            if($userModel->findByEmail($adminEmail)) {
                echo json_encode(['success' => false, 'message' => 'Admin email already registered']);
                exit;
            }

            $db = DB::connect();
            try {
                $db->beginTransaction();

                $stmt = $db->prepare("INSERT INTO gym (gym_name, address, city, phone, email, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$gymName, $gymAddress, $gymCity, $gymPhone, $gymEmail]);
                
                // For admin user, we use their specific name/email/pass. 
                // For phone/address, we'll genericize or reuse gym info since UI doesn't ask for PERSONAL admin phone/address separate from Gym.
                // The UI form for enterprise has: Gym Name, Gym Address, City, Phone, Gym Email, Admin Name, Admin Email, Admin Pass.
                // So $gymPhone and $gymAddress apply to the Enterprise entity, which the Admin represents.
                $hashedInfo = password_hash($adminPassword, PASSWORD_DEFAULT);
                $stmtUser = $db->prepare("INSERT INTO users (name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, 'admin')");
                $stmtUser->execute([$adminName, $adminEmail, $hashedInfo, $gymPhone, $gymAddress]);

                $db->commit();
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['flash_notification'] = [
                    'type' => 'success',
                    'message' => 'Enterprise account created successfully! Please sign in.'
                ];
                echo json_encode(['success' => true, 'message' => 'Enterprise account created successfully']);
                
            } catch (Exception $e) {
                $db->rollBack();
                echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()]);
            }
        }
        exit;
    }
}
