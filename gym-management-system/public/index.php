<?php
session_start();

// Check for Remember Me cookie
if (isset($_COOKIE['remember_user']) && !isset($_SESSION['user'])) {
    require_once __DIR__ . '/../app/models/DB.php';
    $db = DB::connect();
    $userId = base64_decode($_COOKIE['remember_user']);
    $stmt = $db->prepare("SELECT * FROM users WHERE user_id = ? AND status = 'active'");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $_SESSION['user'] = $user;
    }
}

// If already logged in, send user to dashboard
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
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowGym - Empowering Women's Fitness</title>
    <!-- Use user's Tailwind build if available, fallback to CDN for immediate preview stability -->
    <link href="../dist/output.css" rel="stylesheet"> 
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="font-['Outfit',_sans-serif] antialiased text-gray-500 bg-white overflow-x-hidden">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 transition-all duration-300 relative bg-white/85 backdrop-blur-md shadow-sm border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                 <!-- Logo Icon -->
                 <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-pink-500 to-violet-500 flex items-center justify-center text-white font-bold text-lg">G</div>
                 <span class="text-xl sm:text-2xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-pink-500 to-violet-500 tracking-tight">GlowGym</span>
            </div>
            <div class="flex items-center gap-3 sm:gap-6">
                <a href="login.php" class="text-xs sm:text-sm font-semibold text-gray-600 hover:text-pink-500 transition">Log In</a>
                <a href="register.php" class="bg-gradient-to-r from-pink-500 to-violet-500 text-white px-4 sm:px-6 py-2 sm:py-2.5 rounded-full text-xs sm:text-sm font-bold shadow-lg shadow-pink-200 hover:shadow-pink-300 hover:scale-105 transition transform">
                    <span class="hidden sm:inline"> </span>Register
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative pt-24 pb-12 lg:pt-32 lg:pb-20 overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="../Resources/images/gymladies.jpg" class="w-full h-full object-cover" alt="Gym Background">
            <!-- Radial Gradient Overlay: Strong white center, transparent edges -->
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(255,255,255,0.95)_0%,rgba(255,255,255,0.8)_40%,rgba(255,255,255,0.2)_100%)]"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out">
            <span class="inline-block py-1 px-3 rounded-full bg-pink-50 text-pink-600 text-xs font-bold tracking-wider mb-6 border border-pink-100 uppercase">#1 Fitness Management Software</span>
            <h1 class="text-4xl md:text-5xl lg:text-7xl font-extrabold mb-6 leading-tight text-gray-900">
                EMPOWERING <br>
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-pink-500 to-violet-500">WOMEN'S FITNESS</span>
            </h1>
            
            <div class="max-w-2xl mx-auto bg-white/60 backdrop-blur-md border border-gray-200 rounded-2xl p-2 mb-10 shadow-sm">
                <p class="text-gray-600 font-medium text-lg lg:text-xl py-3 px-6">
                    All-in-One Gym Management platform for ladies Gym
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="register.php" class="px-8 py-4 bg-gradient-to-r from-pink-500 to-violet-500 text-white font-bold rounded-full text-lg shadow-xl shadow-pink-200 hover:shadow-pink-300 hover:scale-105 transition transform w-full sm:w-auto">
                    Get Started Free
                </a>
            </div>
        </div>
    </header>

    <!-- Problems Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-16">
                <!-- Image -->
                <div class="lg:w-1/2 relative js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out">
                    <div class="absolute -inset-4 bg-gradient-to-r from-pink-100 to-purple-100 rounded-3xl blur-xl opacity-50 animate-pulse"></div>
                    <img src="../Resources/images/gymgirls.png" class="relative rounded-3xl shadow-xl w-full object-cover h-[500px]" alt="Gym Struggle">
                    
                    <!-- Floating Badge -->
                    <div class="absolute bottom-10 left-10 bg-white/90 backdrop-blur-sm p-4 rounded-xl shadow-lg border border-gray-100 max-w-xs">
                        <p class="font-bold text-gray-800 text-sm">"How Gym simplifies management so you can empower more women."</p>
                    </div>
                </div>

                <!-- Content -->
                <div class="lg:w-1/2 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out delay-200">
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-2">What Gym Owners</h2>
                    <h3 class="text-3xl lg:text-4xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-pink-500 to-violet-500 mb-8">Struggle With</h3>
                    
                    <div class="space-y-8">
                        <div class="flex gap-4 items-start group">
                            <!-- Changed Red to Pink -->
                            <div class="w-12 h-12 rounded-full bg-pink-50 flex items-center justify-center text-pink-500 shrink-0 group-hover:scale-110 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-1">Chaotic Class Scheduling</h4>
                                <p class="text-gray-500 leading-relaxed text-sm">Manual scheduling leads to confusion, overbooked classes, and frustrated members. Automate it instantly.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start group">
                            <div class="w-12 h-12 rounded-full bg-violet-50 flex items-center justify-center text-violet-500 shrink-0 group-hover:scale-110 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-1">Missed Classes & No-shows</h4>
                                <p class="text-gray-500 leading-relaxed text-sm">Up to 25% revenue loss monthly due to lack of reminders. Our automated notifications fix this.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start group">
                            <!-- Changed Pink to Blue for variety but keeping soft -->
                            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-500 shrink-0 group-hover:scale-110 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-1">Inflexible Memberships</h4>
                                <p class="text-gray-500 leading-relaxed text-sm">Membership tiers and pricing are hard to manage manually. Simplify billing and access control.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-pink-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out">
                <p class="text-xs font-bold tracking-widest text-black uppercase mb-2">All the tools U need to</p>
                <h2 class="text-4xl lg:text-5xl font-extrabold text-[#DA4482] uppercase">Grow UR Business</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-300 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out group">
                    <div class="w-14 h-14 bg-pink-50 rounded-2xl flex items-center justify-center mb-6 text-pink-500 group-hover:rotate-6 transition">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Notifications</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Consumers have xxxx automatically to keep them engaged and reduce dropout rates.</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-300 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out delay-100">
                    <div class="w-14 h-14 bg-violet-50 rounded-2xl flex items-center justify-center mb-6 text-violet-500 group-hover:rotate-6 transition">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Member Management</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Easily manage members, monitor engagement, and track progress all in one place.</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-300 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out delay-200">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 text-blue-500 group-hover:rotate-6 transition">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Trainer Scheduling</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Assign trainers to classes and manage their availability effortlessly without conflicts.</p>
                </div>
                
                 <!-- Card 4 -->
                 <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-300 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out">
                    <!-- Changed Red to Pink -->
                    <div class="w-14 h-14 bg-pink-50 rounded-2xl flex items-center justify-center mb-6 text-pink-500 group-hover:rotate-6 transition">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Class & Timeslot</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Members book classes real-time, anywhere. Full control over capacity and waitlists.</p>
                </div>

                 <!-- Card 5 -->
                 <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-300 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out delay-100">
                    <div class="w-14 h-14 bg-violet-50 rounded-2xl flex items-center justify-center mb-6 text-violet-500 group-hover:rotate-6 transition">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Analytics Dashboard</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Track attendance trends, popular classes, and gym growth with visual data.</p>
                </div>

                 <!-- Card 6 -->
                 <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-300 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out delay-200">
                    <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center mb-6 text-green-500 group-hover:rotate-6 transition">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Payment Processing</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Integrated payments for seamless membership renewals and merchandise sales.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Support Section -->
    <section class="py-20 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-center mb-16 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out">TYPES OF GYMS WE <span class="bg-clip-text text-transparent bg-gradient-to-r from-pink-500 to-violet-500">SUPPORT</span></h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Pilates -->
                <div class="group relative rounded-3xl overflow-hidden h-64 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out cursor-pointer">
                    <img src="../Resources/images/pilates.png" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Pilates">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-6 left-0 right-0 text-center">
                        <span class="text-white font-bold text-lg">Pilates Studio</span>
                    </div>
                </div>

                <!-- Fitness -->
                <div class="group relative rounded-3xl overflow-hidden h-64 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out delay-100 cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Fitness">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-6 left-0 right-0 text-center">
                        <span class="text-white font-bold text-lg">Fitness Training Gym</span>
                    </div>
                </div>

                <!-- HIIT -->
                <div class="group relative rounded-3xl overflow-hidden h-64 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out delay-200 cursor-pointer">
                    <img src="../Resources/images/HIIT.jpg" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="HIIT">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-6 left-0 right-0 text-center">
                        <span class="text-white font-bold text-lg">HIIT Studio</span>
                    </div>
                </div>

                <!-- Yoga -->
                <div class="group relative rounded-3xl overflow-hidden h-64 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out delay-300 cursor-pointer">
                    <img src="../Resources/images/yogastudio.jpg" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Yoga">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-6 left-0 right-0 text-center">
                        <span class="text-white font-bold text-lg">Yoga Studio</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-12 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-violet-50 via-pink-50 to-white z-0"></div>
        <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-pink-200 to-transparent"></div>
        
        <div class="relative z-10 max-w-4xl mx-auto text-center px-6 js-scroll-fade opacity-0 translate-y-[30px] transition-all duration-[800ms] ease-out">
            <h2 class="text-4xl lg:text-5xl font-extrabold text-gray-900 mb-6">Interested in joining? Get Started with <span class="bg-clip-text text-transparent bg-gradient-to-r from-pink-500 to-violet-500">GlowGym</span> today</h2>
            <p class="text-gray-500 text-lg mb-10">Join hundreds of women-focused fitness centers that are scaling their business with our all-in-one platform.</p>
            
            <a href="register.php" class="inline-block px-10 py-4 bg-gradient-to-r from-pink-500 to-violet-500 text-white font-bold rounded-full text-lg shadow-xl shadow-pink-300 hover:scale-105 hover:shadow-2xl transition transform">
                JOIN NOW
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-16">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <div>
                 <div class="flex items-center gap-2 mb-6">
                    <div class="w-6 h-6 rounded bg-gradient-to-r from-pink-500 to-violet-500 flex items-center justify-center text-white font-bold text-xs">G</div>
                    <span class="text-xl font-bold text-gray-900">GlowGym</span>
                </div>
                <div class="space-y-3 text-sm text-gray-500">
                    <p class="flex items-center gap-2"><span class="w-2 h-2 bg-pink-500 rounded-full"></span> glowgym@gmail.com</p>
                    <p class="flex items-center gap-2"><span class="w-2 h-2 bg-violet-500 rounded-full"></span> 456 Oak Avenue, Salt Lake, UT</p>
                </div>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-6">Service</h4>
                <ul class="space-y-3 text-sm text-gray-500">
                    <li><a href="#" class="hover:text-pink-500 transition">Pricing</a></li>
                    <!-- <li><a href="#" class="hover:text-pink-500 transition">Features</a></li>
                    <li><a href="#" class="hover:text-pink-500 transition">Integrations</a></li> -->
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-6">Support</h4>
                <ul class="space-y-3 text-sm text-gray-500">
                    <li><a href="#" class="hover:text-pink-500 transition">Contact Us</a></li>
                    <!-- <li><a href="#" class="hover:text-pink-500 transition">Help Center</a></li>
                    <li><a href="#" class="hover:text-pink-500 transition">Privacy Policy</a></li> -->
                </ul>
            </div>

            <div>
                 <h4 class="font-bold text-gray-900 mb-6">Stay Updated</h4>
                 <form class="flex gap-2">
                     <input type="email" placeholder="Enter your email" class="bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 text-sm w-full focus:outline-none focus:border-pink-500 transition text-gray-700">
                     <button class="bg-pink-500 text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-pink-600 transition">Subscribe</button>
                 </form>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 mt-16 pt-8 border-t border-gray-50 text-center text-xs text-gray-400">
            &copy; 2026 GlowGym Inc. All rights reserved.
        </div>
    </footer>

    <!-- Scroll Reveal Script -->
    <script>
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('opacity-0', 'translate-y-[30px]');
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.js-scroll-fade').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>
