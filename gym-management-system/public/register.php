<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join GlowGym - Choose Your Journey</title>
    <link href="../dist/output.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen flex flex-col bg-[#FFF0F5] font-sans">

    <!-- Navbar/Header -->
    <nav class="p-6 pl-12 flex justify-start items-center">
        <a href="index.php" class="text-gray-600 font-medium hover:text-black transition flex items-center gap-2 text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to home
        </a>
    </nav>

    <!-- STEP 1: CHOICE SELECTION -->
    <div id="step-selection" class="flex-grow flex flex-col items-center justify-center px-4 pb-12 transition-all duration-300">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-800 mb-3">Choose Your Journey</h1>
            <p class="text-gray-600 text-base max-w-xl mx-auto">Join the exclusive community designed for ladies-only fitness. Select how you'd like to experience GymGlow.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl w-full">
            <!-- Member Card -->
            <div class="bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 cursor-pointer h-[550px] flex flex-col relative">
                <div class="h-[300px] overflow-hidden relative">
                    <div class="absolute top-4 left-4 bg-pink-400 text-white text-xs font-bold px-3 py-1 rounded-full z-10 uppercase tracking-wider">For Members</div>
                    <!-- Removed hover scale to "zoom out" feel -->
                    <img src="../Resources/images/member.jpg" onerror="this.src='https://images.unsplash.com/photo-1518611012118-696072aa579a?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80'" class="w-full h-full object-cover object-center" alt="Member">
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <h2 class="text-2xl font-bold text-gray-800 mb-3">Join as a Member</h2>
                    <p class="text-gray-600 text-sm mb-4">Ready to glow? Start your personal fitness journey with access to world-class programs, tracking tools, and a supportive community of women.</p>
                    
                    <ul class="space-y-2 mb-6 flex-grow text-sm">
                        <li class="flex items-center gap-3 text-gray-600">
                            <span class="bg-pink-100 text-pink-500 rounded-full p-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></span>
                            Book fitness classes and manage your gym appointments 
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <span class="bg-pink-100 text-pink-500 rounded-full p-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></span>
                            Access to ladies-only local gyms
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <span class="bg-pink-100 text-pink-500 rounded-full p-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></span>
                            Choose classes that fit your fitness goals
                        </li>
                    </ul>

                    <button onclick="showMemberForm()" class="w-full bg-pink-400 hover:bg-pink-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-pink-200">
                        Member Sign Up
                    </button>
                </div>
            </div>

            <!-- Enterprise Card (Updated Style) -->
            <div class="bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 cursor-pointer h-[550px] flex flex-col relative">
                 <div class="h-[300px] overflow-hidden relative">
                    <div class="absolute top-4 left-4 bg-pink-400 text-white text-xs font-bold px-3 py-1 rounded-full z-10 uppercase tracking-wider">For Enterprises</div>
                    <img src="../Resources/images/gymenterprise.jpg" onerror="this.src='https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80'" class="w-full h-full object-cover object-center" alt="Gym Enterprise">
                </div>
                 <div class="p-6 flex flex-col flex-grow">
                    <h2 class="text-2xl font-bold text-gray-800 mb-3">Join as a Gym Enterprise</h2>
                    <p class="text-gray-600 text-sm mb-4">Scale your business with the most powerful management suite built specifically for ladies-only gyms. Manage members, staff, and payments with ease.</p>
                    
                    <ul class="space-y-2 mb-6 flex-grow text-sm">
                        <li class="flex items-center gap-3 text-gray-600">
                           <span class="bg-pink-100 text-pink-500 rounded-full p-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></span>
                           Multi-branch management
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <span class="bg-pink-100 text-pink-500 rounded-full p-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></span>
                            Advanced business analytics
                        </li>
                         <li class="flex items-center gap-3 text-gray-600">
                            <span class="bg-pink-100 text-pink-500 rounded-full p-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></span>
                            Automated billing & CRM
                        </li>
                    </ul>

                    <button onclick="showEnterpriseForm()" class="w-full bg-pink-400 hover:bg-pink-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-pink-200">
                        Enterprise Sign Up
                    </button>
                </div>
            </div>
        </div>
        
         <div class="mt-12 text-gray-600">
             Already have an account? <a href="login.php" class="text-pink-500 font-bold hover:underline">Sign In</a>
        </div>
        
        <!-- Toggle Dark Mode? (from image corner) -->
        <button class="fixed bottom-8 right-8 bg-white p-3 rounded-full shadow-lg text-gray-800 hover:scale-110 transition">
             <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/></svg>
        </button>
    </div>

    <!-- STEP 2: MEMBER REGISTRATION FORM -->
    <div id="member-form" class="flex-grow hidden flex-col items-center justify-center px-4 pb-12 w-full max-w-lg mx-auto transition-all duration-300">
        <div class="bg-white p-6 md:p-10 rounded-3xl shadow-xl w-full">
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-2">Create Account</h2>
             <p class="text-center text-gray-500 mb-8">Join <strong>GymGlow</strong> and start your journey</p>

             <form id="form-member" class="space-y-4">
                 <input type="hidden" name="type" value="member">
                 
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                     <div>
                         <label class="block text-sm font-bold text-gray-700 mb-1">Full name</label>
                         <input type="text" name="name" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="Jane Doe" required>
                     </div>
                     <div>
                         <label class="block text-sm font-bold text-gray-700 mb-1">Phone number</label>
                         <input type="text" name="phone" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="+1 (555) 000-0000" required>
                     </div>
                 </div>

                 <div>
                     <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                     <input type="email" name="email" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="jane@example.com" required>
                 </div>
                 
                 <div>
                     <label class="block text-sm font-bold text-gray-700 mb-1">Address</label>
                     <input type="text" name="address" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="123 Wellness St" required>
                 </div>

                 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                     <div>
                         <label class="block text-sm font-bold text-gray-700 mb-1">Password</label>
                         <div class="relative">
                            <input type="password" id="member_pass" name="password" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="••••••••" required>
                             <span id="toggle_member_pass" class="absolute right-4 top-3 text-gray-400 cursor-pointer">👁</span>
                         </div>
                     </div>
                     <div>
                         <label class="block text-sm font-bold text-gray-700 mb-1">Confirm Password</label>
                           <div class="relative">
                            <input type="password" id="member_confirm" name="confirm_password" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="••••••••" required>
                            <span id="toggle_member_confirm" class="absolute right-4 top-3 text-gray-400 cursor-pointer">👁</span>
                         </div>
                     </div>
                 </div>

                 <button type="submit" class="w-full bg-[#4B3B3B] hover:bg-gray-800 text-white font-bold py-3 rounded-xl mt-6 transition transform hover:scale-[1.01]">
                     Create Account
                 </button>

                 <div class="text-center mt-6">
                    <p class="text-gray-600">Already have an account? <a href="login.php" class="text-blue-600 font-bold hover:underline">Sign In</a></p>
                    <div class="border-t border-gray-100 my-4"></div>
                    <p class="text-sm text-gray-500">Are you a gym owner? <button type="button" onclick="showEnterpriseForm()" class="font-bold text-gray-800 hover:underline">Register your gym here</button></p>
                 </div>
             </form>
        </div>
    </div>

    <!-- STEP 3: ENTERPRISE REGISTRATION FORM -->
    <div id="enterprise-form" class="flex-grow hidden flex-col items-center justify-center px-4 pb-12 w-full max-w-xl mx-auto transition-all duration-300">
         <div class="bg-white p-6 md:p-10 rounded-3xl shadow-xl w-full">
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-2">Create Account</h2>
             <p class="text-center text-gray-500 mb-8">Join <strong>GymGlow</strong> and start your journey</p>

                 <form id="form-enterprise" class="space-y-4">
                 <input type="hidden" name="type" value="enterprise">
                 
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                     <div>
                         <label class="block text-sm font-bold text-gray-700 mb-1">Gym name</label>
                         <input type="text" name="gym_name" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="Enter your gym's name" required>
                     </div>
                     <div>
                         <label class="block text-sm font-bold text-gray-700 mb-1">Admin name</label>
                         <input type="text" name="admin_name" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="Full name of administrator" required>
                     </div>
                 </div>

                 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                         <label class="block text-sm font-bold text-gray-700 mb-1">Address</label>
                         <input type="text" name="address" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="Street address" required>
                     </div>
                     <div>
                         <label class="block text-sm font-bold text-gray-700 mb-1">Admin Email</label>
                         <input type="email" name="admin_email" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="admin@example.com" required>
                     </div>
                 </div>

                 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                         <label class="block text-sm font-bold text-gray-700 mb-1">City</label>
                         <input type="text" name="city" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="City" required>
                    </div>
                     <div>
                         <label class="block text-sm font-bold text-gray-700 mb-1">Admin Password</label>
                         <div class="relative">
                            <input type="password" id="ent_pass" name="admin_password" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="••••••••" required>
                            <span id="toggle_ent_pass" class="absolute right-4 top-3 text-gray-400 cursor-pointer">👁</span>
                         </div>
                     </div>
                 </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                         <label class="block text-sm font-bold text-gray-700 mb-1">Phone</label>
                         <input type="text" name="phone" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="+1 (555) 000-0000" required>
                    </div>
                     <div>
                         <div class="border border-dashed border-pink-200 bg-pink-50 rounded-xl p-3 h-full flex items-center text-xs text-gray-500 italic">
                             "GymGlow provides a seamless management experience tailored for women-only fitness spaces."
                         </div>
                     </div>
                 </div>

                 <div>
                     <label class="block text-sm font-bold text-gray-700 mb-1">Gym Email</label>
                     <input type="email" name="gym_email" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="contact@yourgym.com" required>
                 </div>
                 
                 <div>
                     <label class="block text-sm font-bold text-gray-700 mb-1">Confirm Password</label>
                     <div class="relative">
                        <input type="password" id="ent_confirm" name="confirm_password" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:border-pink-500 transition" placeholder="••••••••" required>
                        <span id="toggle_ent_confirm" class="absolute right-4 top-3 text-gray-400 cursor-pointer">👁</span>
                     </div>
                 </div>

                 <button type="submit" class="w-full bg-[#4B3B3B] hover:bg-gray-800 text-white font-bold py-3 rounded-xl mt-6 transition transform hover:scale-[1.01]">
                     Create Account
                 </button>

                 <div class="text-center mt-6">
                    <p class="text-gray-600">Already have an account? <a href="login.php" class="text-blue-600 font-bold hover:underline">Sign In</a></p>
                 </div>
             </form>
         </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-6 text-gray-400 text-sm mt-auto">
        Privacy Policy &nbsp; Terms of Service &nbsp; Help Center
    </footer>

    <!-- Custom Notification Container -->
    <div id="notification-container" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-md px-4 pointer-events-none"></div>

    <script>
        const stepSelection = document.getElementById('step-selection');
        const memberForm = document.getElementById('member-form');
        const enterpriseForm = document.getElementById('enterprise-form');

        function showMemberForm() {
            stepSelection.classList.add('hidden');
            memberForm.classList.remove('hidden');
            enterpriseForm.classList.add('hidden');
            window.scrollTo(0,0);
        }

        function showEnterpriseForm() {
            stepSelection.classList.add('hidden');
            memberForm.classList.add('hidden');
            enterpriseForm.classList.remove('hidden');
            window.scrollTo(0,0);
        }

        // Notification System
        function showNotification(message, type = 'error') {
            const container = document.getElementById('notification-container');
            const notif = document.createElement('div');
            
            // Colors
            const baseClasses = "mb-3 p-4 rounded-xl shadow-lg border flex items-center gap-3 transform transition-all duration-300 translate-y-[-20px] opacity-0 pointer-events-auto backdrop-blur-sm";
            const typeClasses = type === 'success' 
                ? "bg-green-50/90 border-green-200 text-green-800"
                : "bg-red-50/90 border-red-200 text-red-800";
            
            const icon = type === 'success'
                ? `<svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`
                : `<svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;

            notif.className = `${baseClasses} ${typeClasses}`;
            notif.innerHTML = `${icon} <span class="font-medium text-sm leading-tight">${message}</span>`;
            
            container.appendChild(notif);

            // Animate In
            requestAnimationFrame(() => {
                notif.classList.remove('translate-y-[-20px]', 'opacity-0');
            });

            // Remove after 4s
            setTimeout(() => {
                notif.classList.add('opacity-0', 'translate-y-[-20px]');
                setTimeout(() => notif.remove(), 300);
            }, 4000);
        }

        // Logic to handle forms
        async function handleRegister(e) {
            e.preventDefault();
            const form = e.target;
            const fd = new FormData(form);
            
            // VALIDATION LOGIC
            const type = fd.get('type');
            let emails = [];
            let phones = [];

            if (type === 'member') {
                emails.push(fd.get('email'));
                phones.push(fd.get('phone'));
            } else {
                emails.push(fd.get('admin_email'));
                emails.push(fd.get('gym_email'));
                phones.push(fd.get('phone')); // Enterprise form uses 'phone' for gym phone
            }

            // 1. Validate Name (Letters and spaces only, 2-50 chars)
            const nameRegex = /^[a-zA-Z\s]{2,50}$/;
            const userName = type === 'member' ? fd.get('name') : fd.get('admin_name');
            if (!nameRegex.test(userName)) {
                showNotification("Invalid Name: Use letters only (2-50 characters).");
                return;
            }

            // 2. Validate Emails (Strict format, max 254 chars)
            // Regex: At least one char before @, exactly one @, at least one char after @, dot, at least one char after dot. No spaces.
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            for (let em of emails) {
                if (!em || em.length > 254 || !emailRegex.test(em) || em.includes(' ')) {
                    showNotification(`Invalid Email: '${em}'. Check format and length.`);
                    return;
                }
            }

            // 3. Validate Phone (Digits only, optional +, 10-15 chars)
            const phoneRegex = /^\+?[0-9]{10,15}$/;
            for (let ph of phones) {
                if (!phoneRegex.test(ph)) {
                    showNotification(`Invalid Phone: '${ph}'. Digits only (10-15 chars).`);
                    return;
                }
            }

            // 4. Validate Password (Strong complexity)
            // Min 8, Max 64, 1 Upper, 1 Lower, 1 Number, No spaces
            const pass = fd.get('password') || fd.get('admin_password');
            const confirm = fd.get('confirm_password');
            const passRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?!.*\s).{8,64}$/;

            if (!passRegex.test(pass)) {
                showNotification("Weak Password: Must be 8-64 chars, include uppercase, lowercase, number, and NO spaces.");
                return;
            }

            if(pass !== confirm) {
                showNotification("Passwords do not match!");
                return;
            }

            fd.append('action', 'register');

            try {
                const btn = form.querySelector('button[type="submit"]');
                const originalText = btn.innerText;
                btn.innerText = 'Creating Account...';
                btn.disabled = true;

                const res = await fetch('../api/auth.php', { method: 'POST', body: fd });
                const contentType = res.headers.get("content-type");
                
                let data;
                if (contentType && contentType.indexOf("application/json") !== -1) {
                    data = await res.json();
                } else {
                    const text = await res.text();
                    console.error("Server return non-JSON:", text);
                    showNotification("Server Error. Check console.");
                    return;
                }
                
                if(data.success) {
                    // Success handling is now session based via AuthController
                    window.location.href = 'login.php';
                } else {
                    showNotification(data.message);
                }
                btn.innerText = originalText;
                btn.disabled = false;
            } catch(error) {
                console.error(error);
                showNotification('An error occurred.');
            }
        }

        document.getElementById('form-member').addEventListener('submit', handleRegister);
        document.getElementById('form-enterprise').addEventListener('submit', handleRegister);

        // Password Toggle Logic
        function setupToggle(inputId, toggleId) {
            const input = document.getElementById(inputId);
            const toggle = document.getElementById(toggleId);
            if(!input || !toggle) return;

            toggle.addEventListener('click', () => {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                
                // Toggle Icon
                if(type === 'text') {
                     toggle.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>`; // Slash Eye
                } else {
                     toggle.innerHTML = '👁'; // Simple eye or reset to SVG if preferred
                     // Reverting to the simple character for consistency with initial state or SVG if I had it handy. 
                     // Actually, initial state was text 👁.
                }
            });
        }

        setupToggle('member_pass', 'toggle_member_pass');
        setupToggle('member_confirm', 'toggle_member_confirm');
        setupToggle('ent_pass', 'toggle_ent_pass');
        setupToggle('ent_confirm', 'toggle_ent_confirm');

    </script>
</body>
</html>
