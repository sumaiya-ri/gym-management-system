<?php
session_start();

// Prevent logged-in users from seeing login page
if (isset($_COOKIE['remember_user']) && !isset($_SESSION['user'])) {
    require_once __DIR__ . '/../app/models/Member.php';
    $userId = base64_decode($_COOKIE['remember_user']);
    $memberModel = new Member();
  
    require_once __DIR__ . '/../app/models/DB.php';
    $db = DB::connect();
    $stmt = $db->prepare("SELECT * FROM users WHERE user_id = ? AND status = 'active'");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $_SESSION['user'] = $user;
    }
}

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        header('Location: ../app/views/admin/dashboard.php');
    } elseif ($_SESSION['user']['role'] === 'trainer') {
        header('Location: ../app/views/trainer/dashboard.php');
    } else {
        header('Location: ../app/Views/member/available-classes.php');
    }
    exit;
}

require_once __DIR__ . '/../app/helpers.php';
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GlowGym</title>
    <link href="../dist/output.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-[#FDFBFD] to-[#F8E7F2] min-h-screen flex items-center justify-center p-4 font-sans text-gray-800 relative">

    <!-- Main Card -->
    <div class="bg-white w-full max-w-[960px] min-h-[580px] rounded-[30px] shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] overflow-hidden flex relative z-10">
        
        <!-- Left Side: Form -->
        <div class="w-full lg:w-1/2 p-8 md:p-12 flex flex-col justify-center relative z-10">
            
            <div class="max-w-[320px] w-full mx-auto">
                
                <!-- Back to Home Link (Centered Above) -->
                <div class="flex justify-center mb-8 -mt-2">
                    <a href="index.php" class="flex items-center gap-2 text-gray-500 hover:text-black transition font-medium text-xs">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Back to home
                    </a>
                </div>

                <!-- Header Section -->
    <div class="mb-8 text-center lg:text-left">
        <h2 class="text-2xl font-bold text-gray-900 mb-1">Welcome Back</h2>
        <p class="text-gray-600 text-sm">Log in to your GlowGym account</p>
    </div>

    <?php if (isset($_SESSION['flash_notification'])): ?>
        <?php 
            $flash = $_SESSION['flash_notification']; 
            $bgClass = $flash['type'] === 'success' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200';
            $icon = $flash['type'] === 'success' 
                ? '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />' 
                : '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />';
            unset($_SESSION['flash_notification']);
        ?>
        <div class="<?php echo $bgClass; ?> border px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm relative" role="alert">
            <svg class="w-6 h-6 mr-3 fill-none stroke-current stroke-2" viewBox="0 0 24 24"><?php echo $icon; ?></svg>
            <span class="block sm:inline font-medium"><?php echo esc($flash['message']); ?></span>
        </div>
    <?php endif; ?>

                <form action="../api/auth.php" method="POST" class="space-y-5">
                    
                    <div class="space-y-1.5">
                        <label for="email" class="text-xs font-semibold text-gray-700 ml-1">Email</label>
                        <input id="email" name="email" type="email" required 
                            class="w-full px-4 py-3 bg-gray-100 border-none rounded-lg text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-black/5 transition" 
                            placeholder="Enter your email">
                    </div>

                    <div class="space-y-1.5">
                         <label for="password" class="text-xs font-semibold text-gray-700 ml-1">Password</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required 
        class="w-full px-4 py-3 bg-gray-100 border-none rounded-lg text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-black/5 transition" 
        placeholder="Enter your password">
    <button type="button" id="togglePassword" class="absolute right-4 top-3 text-gray-400 hover:text-gray-600 focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    if (!togglePassword || !password) return;

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        this.innerHTML = type === 'text'
            ? `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
              </svg>`
            : `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>`;
    });
});
</script>

                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember-me" class="w-4 h-4 rounded text-black focus:ring-0 bg-gray-100 border-gray-300 checked:bg-black checked:border-black transition">
                            <span class="text-xs font-medium text-gray-600">Remember me</span>
                        </label>
                        <a href="forgot_password.php" class="text-xs font-semibold text-gray-800 hover:underline">Forgot Password?</a>
                    </div>

                    <div class="pt-3">
                        <button type="submit" class="w-full bg-[#4B3B3B] text-white font-bold text-base py-3 rounded-lg hover:bg-gray-800 transition shadow-lg shadow-gray-200">
                            Log In
                        </button>
                    </div>
                </form>

                <?php if (isset($_GET['reset']) && $_GET['reset'] === 'success'): ?>
                <div class="mt-4 bg-green-50 text-green-600 p-3 rounded-lg text-xs font-semibold text-center border border-green-100">
                    Password updated! Please log in.
                </div>
                <?php endif; ?>

                <div class="mt-6 text-center">
                    <p class="text-xs text-gray-500 font-medium">
                        Don't have an account? 
                        <a href="register.php" class="text-gray-900 font-bold hover:underline">Register</a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Side: Image -->
        <div class="hidden lg:block w-1/2 relative bg-purple-100">
            <!-- Adjusted object position to center-right to show the hand -->
            <img src="../Resources/images/login_hero.png" class="absolute inset-0 w-full h-full object-cover object-[75%_center]" alt="Fitness Model">
        </div>
    </div>

</body>
</html>
