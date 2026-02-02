<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../../../public/login.php');
    exit;
}
if (isset($_SESSION['pending_user']) || isset($_SESSION['otp'])) {
    header('Location: ../../../public/otp_verify.php');
    exit;
}
require_once __DIR__ . '/../../helpers.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Profile | Admin</title>
    <link href="../../../dist/output.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Top Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-20 w-full mb-6 relative">
        <div class="px-4 md:px-8 py-4 flex justify-between items-center bg-white/95 backdrop-blur-sm">
            <!-- Branding -->
            <div class="flex items-center gap-3">
                <div class="bg-purple-100 p-2 rounded-lg shrink-0">
                    <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div class="leading-tight">
                    <h1 class="font-bold text-gray-900 text-base md:text-lg">GYM ADMIN DASHBOARD</h1>
                    <p class="text-[10px] md:text-xs text-gray-400">manage your fitness center with ease</p>
                </div>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex gap-8 text-sm font-medium text-gray-500">
                <a href="dashboard.php" class="hover:text-violet-600 transition">Overview</a>
                <a href="services.php" class="hover:text-violet-600 transition">Services</a>
                <a href="trainers.php" class="hover:text-violet-600 transition">Trainers</a>
                <a href="classes.php" class="hover:text-violet-600 transition">Classes</a>
                <a href="#" class="text-violet-600 border-b-2 border-violet-600 pb-1">Gym Profile</a>
            </div>

            <!-- User/Logout -->
            <div class="flex items-center gap-4">
                <div class="hidden md:flex w-10 h-10 bg-purple-100 rounded-full items-center justify-center text-violet-600 font-bold">AD</div>
                 <a href="../../../public/logout.php" class="md:hidden text-red-500 hover:bg-red-50 p-2 rounded-full transition">
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </a>
                <a href="../../../public/logout.php" class="hidden md:block text-sm text-red-500 hover:text-red-700">Logout</a>
            </div>
        </div>

        <!-- Mobile Tabs (Hidden on Desktop) -->
        <div class="md:hidden flex overflow-x-auto px-4 gap-6 text-sm font-medium text-gray-500 scrollbar-hide border-b border-gray-50 bg-white shadow-[0_2px_4px_-2px_rgba(0,0,0,0.05)]">
            <a href="dashboard.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Overview</a>
            <a href="services.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Services</a>
            <a href="trainers.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Trainers</a>
            <a href="classes.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Classes</a>
            <a href="#" class="whitespace-nowrap py-3 text-violet-600 border-b-2 border-violet-600 -mb-[1px]">Gym Profile</a>
        </div>
    </nav>

    <div class="p-4 md:p-8 max-w-7xl mx-auto">
        
        <!-- HEADER SECTION -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Gym Profile</h2>
                <p class="text-gray-500 text-sm mt-1">Manage your gym's public information and details.</p>
            </div>
            <button id="editBtn" onclick="toggleEdit(true)" class="hidden w-full md:w-auto bg-white border border-gray-200 text-gray-700 font-bold py-2.5 px-5 md:py-3 md:px-6 rounded-xl shadow-sm hover:bg-gray-50 transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Information
            </button>
        </div>

        <!-- LOADING STATE -->
        <div id="loadingState" class="text-center py-20">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-violet-600"></div>
            <p class="mt-2 text-gray-400">Loading profile...</p>
        </div>

        <!-- VIEW MODE -->
        <div id="viewMode" class="hidden space-y-6">
            <!-- Hero Card -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 flex flex-col md:flex-row gap-8 items-center md:items-start relative overflow-hidden">

                
                <div class="w-32 h-32 bg-purple-50 rounded-full flex items-center justify-center text-violet-600 shrink-0 z-10">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                
                <div class="text-center md:text-left z-10 flex-1">
                    <div class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold mb-2">Verified Gym</div>
                    <h1 id="view_gym_name" class="text-3xl font-bold text-gray-900 mb-2">Loading...</h1>
                    <div class="flex flex-wrap justify-center md:justify-start gap-4 text-sm text-gray-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span id="view_city">...</span>
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span id="view_phone">...</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Info Section -->
                <div class="md:col-span-2 bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4 pb-4 border-b border-gray-50">Contact & Address</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-4">
                        <div>
                            <span class="block text-xs font-bold text-gray-400 uppercase mb-1">Email Address</span>
                            <span id="view_email" class="text-gray-800 font-medium">...</span>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-gray-400 uppercase mb-1">Phone Number</span>
                            <span id="view_phone_detail" class="text-gray-800 font-medium">...</span>
                        </div>
                         <div class="md:col-span-2">
                            <span class="block text-xs font-bold text-gray-400 uppercase mb-1">Full Address</span>
                            <span id="view_address" class="text-gray-800 font-medium">...</span>
                        </div>
                    </div>

                    <h3 class="font-bold text-gray-900 mt-8 mb-4 pb-4 border-b border-gray-50">About Us</h3>
                    <div class="prose prose-sm max-w-none text-gray-600">
                        <p id="view_description" class="whitespace-pre-line">No description added yet.</p>
                    </div>
                </div>

                <!-- Side Card -->
                <div class="space-y-6">
                     <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Operating Hours
                        </h3>
                        <p id="view_hours" class="text-sm text-gray-600 whitespace-pre-line bg-gray-50 p-4 rounded-xl border border-gray-100">
                            No hours configured.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- EDIT MODE -->
        <form id="editMode" class="hidden grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Branding -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
                    <div class="w-32 h-32 bg-purple-50 rounded-full mx-auto flex items-center justify-center mb-4 text-purple-200">
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-xs text-gray-400">Logo upload is disabled in this demo.</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Operating Hours</h3>
                    <textarea name="operating_hours" rows="4" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 text-sm focus:outline-none focus:border-violet-600 transition" placeholder="e.g. Mon-Fri: 6am - 10pm&#10;Sat-Sun: 8am - 8pm"></textarea>
                </div>
            </div>

            <!-- Right Column: Info & Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Info -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                    <h3 class="font-bold text-gray-800 mb-6 flex items-center gap-2 border-b border-gray-50 pb-4">Edit Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Gym Name</label>
                            <input type="text" name="gym_name" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 focus:border-violet-600 focus:bg-white transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Email Address</label>
                            <input type="email" name="email" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 focus:border-violet-600 focus:bg-white transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Phone Number</label>
                            <input type="text" name="phone" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 focus:border-violet-600 focus:bg-white transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Address</label>
                            <input type="text" name="address" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 focus:border-violet-600 focus:bg-white transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">City</label>
                            <input type="text" name="city" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 focus:border-violet-600 focus:bg-white transition" required>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                    <h3 class="font-bold text-gray-800 mb-6 border-b border-gray-50 pb-4">Description</h3>
                    <div>
                         <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">About the Gym</label>
                         <textarea name="description" rows="6" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-4 focus:border-violet-600 focus:bg-white transition" placeholder="Tell us about your facility..."></textarea>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" onclick="toggleEdit(false)" class="px-6 py-3 text-gray-500 font-bold hover:bg-white hover:text-gray-800 rounded-xl transition">Cancel</button>
                    <button type="submit" class="bg-violet-600 hover:bg-purple-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>


    <!-- Custom Notification Container -->
    <div id="notification-container" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-md px-4 pointer-events-none"></div>

    <script>
        let gymData = {};

        // Notification System (Standardized)
        function showNotification(message, type = 'error') {
            const container = document.getElementById('notification-container');
            const notif = document.createElement('div');
            
            // Colors
            const baseClasses = "mb-3 p-4 rounded-xl shadow-lg border flex items-center gap-3 transform transition-all duration-300 translate-y-[-20px] opacity-0 pointer-events-auto backdrop-blur-sm bg-white";
            const typeClasses = type === 'success' 
                ? "border-green-200 text-green-800"
                : "border-red-200 text-red-800";
            
            const icon = type === 'success'
                ? `<svg class="w-6 h-6 flex-shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`
                : `<svg class="w-6 h-6 flex-shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;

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

        // Toggle Modes
        function toggleEdit(isEditing) {
            const viewMode = document.getElementById('viewMode');
            const editMode = document.getElementById('editMode');
            const editBtn = document.getElementById('editBtn');

            if (isEditing) {
                viewMode.classList.add('hidden');
                editMode.classList.remove('hidden');
                editBtn.classList.add('hidden');
                // Populate Form
                const inputs = document.getElementById('editMode').elements;
                inputs.gym_name.value = gymData.gym_name || '';
                inputs.email.value = gymData.email || '';
                inputs.phone.value = gymData.phone || '';
                inputs.address.value = gymData.address || '';
                inputs.city.value = gymData.city || '';
                inputs.description.value = gymData.description || '';
                inputs.operating_hours.value = gymData.operating_hours || '';
            } else {
                viewMode.classList.remove('hidden');
                editMode.classList.add('hidden');
                editBtn.classList.remove('hidden');
            }
        }

        // Load Data
        async function loadGymInfo() {
            const loading = document.getElementById('loadingState');
            const view = document.getElementById('viewMode');
            const editBtn = document.getElementById('editBtn');

            loading.classList.remove('hidden');
            view.classList.add('hidden');

            try {
                const res = await fetch('/gym-management-system/api/gym.php');
                const json = await res.json();
                if(json.data) {
                    gymData = json.data;
                    
                    // Update View
                    document.getElementById('view_gym_name').textContent = gymData.gym_name || 'My Gym';
                    document.getElementById('view_city').textContent = gymData.city || 'City';
                    document.getElementById('view_phone').textContent = gymData.phone || 'N/A';
                    document.getElementById('view_phone_detail').textContent = gymData.phone || 'N/A';
                    document.getElementById('view_email').textContent = gymData.email || 'N/A';
                    document.getElementById('view_address').textContent = gymData.address ? `${gymData.address}, ${gymData.city}` : 'N/A';
                    
                    document.getElementById('view_description').textContent = gymData.description || 'No description provided.';
                    document.getElementById('view_hours').textContent = gymData.operating_hours || 'No operating hours configured.';

                    // Show content
                    loading.classList.add('hidden');
                    view.classList.remove('hidden');
                    editBtn.classList.remove('hidden');
                }
            } catch(e) {
                console.error(e);
                showNotification('Failed to load gym info');
            }
        }

        // Save Data
        document.getElementById('editMode').addEventListener('submit', async e => {
            e.preventDefault();
            const btn = e.target.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            btn.innerHTML = 'Saving...';
            btn.disabled = true;

            try {
                const fd = new FormData(e.target);
                const res = await fetch('/gym-management-system/api/gym.php', { method: 'POST', body: fd });
                const data = await res.json();
                
                if(res.ok) {
                    showNotification('Profile updated successfully!', 'success');
                    await loadGymInfo(); // Reload data
                    toggleEdit(false);   // Switch back to view
                } else {
                    showNotification('Error: ' + data.message);
                }
            } catch(e) {
                showNotification('An error occurred');
                console.error(e);
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });

        loadGymInfo();
    </script>
</body>
</html>
