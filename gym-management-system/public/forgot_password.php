<?php
session_start();

// Flash messages are handled directly in the HTML block below
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - GlowGym</title>
    <link href="../dist/output.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-[#FDFBFD] to-[#F8E7F2] min-h-screen flex items-center justify-center p-4 font-sans text-gray-800 relative">

    <div class="bg-white w-full max-w-md rounded-[30px] shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] overflow-hidden p-8 md:p-12 relative z-10">
        
        <div class="flex justify-center mb-8">
             <a href="login.php" class="flex items-center gap-2 text-gray-500 hover:text-black transition font-medium text-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Login
            </a>
        </div>

        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Forgot Password?</h2>
            <p class="text-gray-600 text-sm">Enter your email and we'll obtain a reset link for you.</p>
        </div>

        <?php if (isset($_SESSION['flash_notification'])): ?>
            <?php 
                $flash = $_SESSION['flash_notification'];
                unset($_SESSION['flash_notification']);
                $bgClass = $flash['type'] === 'success' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200';
                $icon = $flash['type'] === 'success' 
                    ? '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />' 
                    : '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />';
            ?>
            <div class="<?php echo $bgClass; ?> border px-4 py-3 rounded-xl mb-6 shadow-sm relative text-sm">
                <div class="flex items-center gap-2 font-bold mb-1">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><?php echo $icon; ?></svg>
                    <span><?php echo htmlspecialchars($flash['message']); ?></span>
                </div>
                
                <?php if (isset($flash['details']['reset_link'])): ?>
                    <div class="mt-2 text-xs text-gray-600 bg-white/50 p-2 rounded border border-gray-200/50">
                        <p class="font-semibold mb-1 text-gray-500 uppercase tracking-wider">Development Simulation:</p>
                        <a href="<?php echo htmlspecialchars($flash['details']['reset_link']); ?>" class="text-primary font-bold hover:underline break-all block">
                            <?php echo htmlspecialchars($flash['details']['reset_link']); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form action="../api/forgot_password.php" method="POST" class="space-y-5">
            <div class="space-y-1.5">
                <label for="email" class="text-xs font-semibold text-gray-700 ml-1">Email Address</label>
                <input id="email" name="email" type="email" required 
                    class="w-full px-4 py-3 bg-gray-100 border-none rounded-lg text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-black/5 transition" 
                    placeholder="name@example.com">
            </div>

            <button type="submit" class="w-full bg-[#4B3B3B] text-white font-bold text-base py-3 rounded-lg hover:bg-gray-800 transition shadow-lg shadow-gray-200">
                Send Reset Link
            </button>
        </form>

    </div>

</body>
</html>
