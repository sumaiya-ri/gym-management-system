<?php
session_start();

// Get token from URL
$token = $_GET['token'] ?? '';
$sessionToken = $_SESSION['reset_token'] ?? '';
$sessionExpires = $_SESSION['reset_expires'] ?? 0;

// Basic Token Validation
if (empty($token) || $token !== $sessionToken || time() > $sessionExpires) {
    $_SESSION['error'] = "Invalid or expired reset link. Please request a new one.";
    header('Location: forgot_password.php');
    exit;
}

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - GlowGym</title>
    <link href="../dist/output.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-[#FDFBFD] to-[#F8E7F2] min-h-screen flex items-center justify-center p-4 font-sans text-gray-800 relative">

    <div class="bg-white w-full max-w-md rounded-[30px] shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] overflow-hidden p-8 md:p-12 relative z-10">
        
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Reset Password</h2>
            <p class="text-gray-600 text-sm">Create a new secure password for your account.</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-6 border border-red-100 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="../api/reset_password.php" method="POST" class="space-y-5">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            
            <div class="space-y-1.5">
                <label for="password" class="text-xs font-semibold text-gray-700 ml-1">New Password</label>
                <div class="relative">
                    <input id="password" name="password" type="password" required minlength="6"
                        class="w-full px-4 py-3 bg-gray-100 border-none rounded-lg text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-black/5 transition" 
                        placeholder="New password">
                    <button type="button" id="togglePassword" class="absolute right-4 top-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    </button>
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="confirm_password" class="text-xs font-semibold text-gray-700 ml-1">Confirm Password</label>
                <input id="confirm_password" name="confirm_password" type="password" required minlength="6"
                    class="w-full px-4 py-3 bg-gray-100 border-none rounded-lg text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-black/5 transition" 
                    placeholder="Confirm new password">
            </div>

            <button type="submit" class="w-full bg-[#4B3B3B] text-white font-bold text-base py-3 rounded-lg hover:bg-gray-800 transition shadow-lg shadow-gray-200">
                Update Password
            </button>
        </form>

    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
        });
    </script>
</body>
</html>
