<?php
session_start();

// Check if OTP session exists
if (!isset($_SESSION['otp']) || !isset($_SESSION['pending_user'])) {
    header('Location: login.php');
    exit;
}

// Check if OTP has expired
if (time() > $_SESSION['otp_expiry']) {
    unset($_SESSION['otp'], $_SESSION['otp_expiry'], $_SESSION['pending_user']);
    $_SESSION['flash_notification'] = ['type' => 'error', 'message' => 'OTP has expired. Please login again.'];
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../app/helpers.php';

// Handle OTP verification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered_otp = $_POST['otp'] ?? '';
    
    if ($entered_otp === $_SESSION['otp']) {
        // OTP is correct - complete the login
        $user = $_SESSION['pending_user'];
        $_SESSION['user'] = $user;
        
        // Handle Remember Me if it was requested
        if (isset($_SESSION['remember_me_requested'])) {
            $token = base64_encode($user['user_id']);
            setcookie('remember_user', $token, time() + (86400 * 30), "/");
            unset($_SESSION['remember_me_requested']);
        }
        
        // Clear OTP data
        unset($_SESSION['otp'], $_SESSION['otp_expiry'], $_SESSION['pending_user']);
        
        // Redirect to appropriate dashboard
        if ($user['role'] === 'admin') {
            header('Location: ../app/views/admin/dashboard.php');
        } elseif ($user['role'] === 'trainer') {
            header('Location: ../app/views/trainer/dashboard.php');
        } else {
            header('Location: ../app/views/member/available-classes.php');
        }
        exit;
    } else {
        // OTP is incorrect
        $error_message = 'Invalid OTP. Please try again.';
    }
}

$user = $_SESSION['pending_user'];
$otp = $_SESSION['otp'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification - GlowGym</title>
    <link href="../dist/output.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-[#FDFBFD] to-[#F8E7F2] min-h-screen flex items-center justify-center p-4 font-sans text-gray-800">

    <!-- Main Card -->
    <div class="bg-white w-full max-w-md rounded-[30px] shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] overflow-hidden p-8 md:p-12">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-gradient-to-br from-purple-600 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Verify Your Identity</h2>
            <p class="text-gray-600 text-sm">Enter the OTP to complete your login</p>
        </div>

        <!-- Simulation Notice -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-blue-700 font-semibold text-sm mb-1">Simulation Mode</p>
                    <p class="text-blue-600 text-xs">Your OTP is: <span class="font-mono font-bold text-lg"><?php echo esc($otp); ?></span></p>
                    <!-- <p class="text-blue-500 text-xs mt-1">In production, this would be sent via email/SMS</p> -->
                </div>
            </div>
        </div>

        <!-- Error Message -->
        <?php if (isset($error_message)): ?>
            <div class="bg-red-50 text-red-700 border border-red-200 px-4 py-3 rounded-xl mb-6 flex items-center">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium text-sm"><?php echo esc($error_message); ?></span>
            </div>
        <?php endif; ?>

        <!-- OTP Form -->
        <form method="POST" class="space-y-6">
            <div>
                <label for="otp" class="block text-sm font-semibold text-gray-700 mb-2">Enter 6-Digit OTP</label>
                <input 
                    type="text" 
                    id="otp" 
                    name="otp" 
                    maxlength="6" 
                    pattern="[0-9]{6}"
                    required 
                    autofocus
                    class="w-full px-4 py-3 bg-gray-100 border-none rounded-lg text-gray-900 text-center text-2xl font-mono tracking-widest placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
                    placeholder="000000"
                >
            </div>

            <!-- Expiry Timer -->
            <div class="text-center">
                <p class="text-xs text-gray-500">
                    OTP expires in: <span id="timer" class="font-semibold text-purple-600"></span>
                </p>
            </div>

            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-purple-600 to-pink-500 text-white font-bold text-base py-3 rounded-lg hover:shadow-lg transition"
            >
                Verify & Login
            </button>
        </form>

        <!-- Back to Login -->
        <div class="mt-6 text-center">
            <a href="login.php" class="text-sm text-gray-600 hover:text-gray-900 font-medium">
                ← Back to Login
            </a>
        </div>
    </div>

    <script>
        // Auto-format OTP input
        const otpInput = document.getElementById('otp');
        otpInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Countdown timer
        const expiryTime = <?php echo $_SESSION['otp_expiry']; ?>;
        const timerElement = document.getElementById('timer');

        function updateTimer() {
            const now = Math.floor(Date.now() / 1000);
            const remaining = expiryTime - now;

            if (remaining <= 0) {
                timerElement.textContent = 'Expired';
                timerElement.classList.add('text-red-600');
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 2000);
                return;
            }

            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;
            timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;

            setTimeout(updateTimer, 1000);
        }

        updateTimer();
    </script>
</body>
</html>
