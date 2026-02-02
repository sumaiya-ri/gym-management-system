<?php
session_start();
// Check if user is logged in and has completed OTP verification
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../../../public/login.php');
    exit;
}
// Prevent bypassing OTP - if pending_user exists, OTP wasn't completed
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <title>Gym Admin Dashboard</title>
    <link href="../../../dist/output.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="text-gray-800 font-sans bg-gray-50 overflow-x-hidden">

    <!-- Top Navigation -->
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
                <a href="#" class="text-violet-600 border-b-2 border-violet-600 pb-1">Overview</a>
                <a href="services.php" class="hover:text-violet-600 transition">Services</a>
                <a href="trainers.php" class="hover:text-violet-600 transition">Trainers</a>
                <a href="classes.php" class="hover:text-violet-600 transition">Classes</a>
                <a href="gyminfo.php" class="hover:text-violet-600 transition">Gym Profile</a>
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
            <a href="dashboard.php" class="whitespace-nowrap py-3 text-violet-600 border-b-2 border-violet-600 -mb-[1px]">Overview</a>
            <a href="services.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Services</a>
            <a href="trainers.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Trainers</a>
            <a href="classes.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Classes</a>
            <a href="gyminfo.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Gym Profile</a>
        </div>
    </nav>

    <div class="p-4 md:p-8 max-w-7xl mx-auto">
        <h2 class="text-2xl font-bold mb-6">Dashboard Overview</h2>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition flex flex-col items-center justify-center border border-gray-100 h-32">
                <span class="text-3xl font-bold text-gray-800" id="countServices">0</span>
                <span class="text-xs text-gray-400 font-bold tracking-wider mt-1 uppercase">Services</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition flex flex-col items-center justify-center border border-gray-100 h-32">
                <span class="text-3xl font-bold text-gray-800" id="countTrainers">0</span>
                <span class="text-xs text-gray-400 font-bold tracking-wider mt-1 uppercase">Trainers</span>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition flex flex-col items-center justify-center border border-gray-100 h-32">
                <span class="text-3xl font-bold text-gray-800" id="countClasses">0</span>
                <span class="text-xs text-gray-400 font-bold tracking-wider mt-1 uppercase">Classes</span>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Quick Actions -->
            <div class="lg:w-1/3 space-y-4">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Quick Actions</h3>
                
                <button onclick="openModal('serviceModal')" class="w-full bg-white p-4 md:p-6 rounded-xl shadow-sm border border-gray-100 hover:border-violet-600/30 hover:shadow-md transition flex items-center justify-center gap-3 group h-auto md:h-24">
                    <div class="bg-purple-50 p-2 rounded-full group-hover:bg-violet-600 group-hover:text-white transition text-violet-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <span class="font-semibold text-gray-700 text-sm md:text-base">Add Service</span>
                </button>

                <button onclick="openModal('trainerModal')" class="w-full bg-white p-4 md:p-6 rounded-xl shadow-sm border border-gray-100 hover:border-violet-600/30 hover:shadow-md transition flex items-center justify-center gap-3 group h-auto md:h-24">
                    <div class="bg-purple-50 p-2 rounded-full group-hover:bg-violet-600 group-hover:text-white transition text-violet-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    </div>
                    <span class="font-semibold text-gray-700 text-sm md:text-base">Add Trainer</span>
                </button>

                <button onclick="openModal('classModal')" class="w-full bg-white p-4 md:p-6 rounded-xl shadow-sm border border-gray-100 hover:border-violet-600/30 hover:shadow-md transition flex items-center justify-center gap-3 group h-auto md:h-24">
                    <div class="bg-purple-50 p-2 rounded-full group-hover:bg-violet-600 group-hover:text-white transition text-violet-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="font-semibold text-gray-700 text-sm md:text-base">Schedule Class</span>
                </button>
            </div>

            <!-- Upcoming Classes -->
            <div class="lg:w-2/3">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Upcoming Classes</h3>
                    <a href="#" class="text-xs text-violet-600 font-bold hover:underline">View All</a>
                </div>

                <div id="classesContainer" class="space-y-4">
                    <!-- Loaded via JS -->
                    <div class="text-center text-gray-400 py-10">Loading classes...</div>
                </div>
            </div>
        </div>
    </div>


    <!-- ADD SERVICE MODAL -->
    <div id="serviceModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center modal-backdrop">
        <div class="bg-white rounded-2xl p-5 md:p-8 w-full max-w-md shadow-2xl transform transition-all scale-100">
            <h3 class="text-xl font-bold mb-6 text-gray-800">Add New Service</h3>
            <form id="serviceForm" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Service Name</label>
                    <input type="text" name="name" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm focus:outline-none focus:border-violet-600 transition" placeholder="e.g. HIIT" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Description</label>
                    <textarea name="description" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm focus:outline-none focus:border-violet-600 transition" placeholder="Brief details..."></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Duration (mins)</label>
                    <input type="number" name="duration" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm focus:outline-none focus:border-violet-600 transition" placeholder="60" required>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeModal('serviceModal')" class="flex-1 py-3 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-violet-600 text-white font-bold rounded-lg hover:bg-purple-700 transition">Add Service</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ADD TRAINER MODAL -->
    <div id="trainerModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center modal-backdrop">
        <div class="bg-white rounded-2xl p-5 md:p-8 w-full max-w-lg shadow-2xl overflow-y-auto max-h-[90vh]">
            <h3 class="text-xl font-bold mb-6 text-gray-800">Add New Trainer</h3>
            <form id="trainerForm" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Full Name</label>
                        <input type="text" name="name" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Phone</label>
                        <input type="text" name="phone" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Email</label>
                    <input type="email" name="email" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Temporary Password</label>
                    <input type="text" name="password" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Specialization</label>
                    <input type="text" name="specialty" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" placeholder="e.g. Yoga" required>
                </div>
                <div>
                     <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Service</label>
                     <select name="service_id" id="trainerServiceSelect" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                        <option value="">Select Service</option>
                     </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Hourly Rate ($)</label>
                    <input type="number" step="0.01" name="hourly_rate" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                </div>
                 <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Address</label>
                    <input type="text" name="address" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                </div>
                <!-- <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Description</label>
                    <textarea name="description" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3" placeholder="Trainer bio..."></textarea>
                </div> -->
                
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeModal('trainerModal')" class="flex-1 py-3 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-violet-600 text-white font-bold rounded-lg hover:bg-purple-700 transition">Add Trainer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCHEDULE CLASS MODAL -->
    <div id="classModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center modal-backdrop">
        <div class="bg-white rounded-2xl p-5 md:p-8 w-full max-w-md shadow-2xl">
            <h3 class="text-xl font-bold mb-6 text-gray-800">Schedule Class</h3>
            <form id="classForm" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Service</label>
                    <select name="service_id" id="serviceSelect" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                        <option value="">Select Service</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Trainer</label>
                    <select name="trainer_id" id="trainerSelect" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm">
                        <option value="">Select Trainer</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Date</label>
                    <input type="date" name="date" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Start Time</label>
                        <input type="time" name="start_time" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">End Time</label>
                        <input type="time" name="end_time" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Capacity</label>
                    <input type="number" name="capacity" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" placeholder="15" required>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeModal('classModal')" class="flex-1 py-3 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-violet-600 text-white font-bold rounded-lg hover:bg-purple-700 transition">Schedule</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-50 flex flex-col gap-3 pointer-events-none"></div>

<script>
    // Modal Logic
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    // Close on click outside
    document.querySelectorAll('.modal-backdrop').forEach(m => {
        m.addEventListener('click', e => {
            if(e.target === m) closeModal(m.id);
        });
    });

    // Helper fetcher
    async function fetchData(url) {
        try {
            const res = await fetch(url);
            return await res.json();
        } catch(e) { console.error("Fetch error:", e); return null; }
    }

    // Toast Notification
    // Toast Notification
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        
        // Tailwind classes for the toast
        const baseClasses = "bg-white p-4 pl-5 rounded-xl shadow-2xl border-l-4 flex items-center gap-3 transform transition-all duration-500 translate-x-[120%] pointer-events-auto min-w-[320px]";
        const typeClasses = type === 'success' ? "border-violet-600" : "border-red-500";
        
        toast.className = `${baseClasses} ${typeClasses}`;
        
        const iconInfo = type === 'success' 
            ? { svg: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>', bg: 'bg-violet-50 text-violet-600' }
            : { svg: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>', bg: 'bg-red-50 text-red-500' };
        
        const iconHtml = `<div class="shrink-0 w-7 h-7 flex items-center justify-center rounded-full ${iconInfo.bg}">${iconInfo.svg}</div>`;
        
        toast.innerHTML = `
            ${iconHtml}
            <div class="font-medium text-sm text-gray-800">${message}</div>
        `;
        container.appendChild(toast);
        
        // Trigger animation
        requestAnimationFrame(() => {
            toast.classList.remove('translate-x-[120%]');
            toast.classList.add('translate-x-0');
        });

        setTimeout(() => {
            toast.classList.remove('translate-x-0');
            toast.classList.add('translate-x-[120%]');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    // Load Data
    async function loadDashboard() {
        const services = await fetchData('/gym-management-system/api/services.php');
        const trainers = await fetchData('/gym-management-system/api/trainer.php'); // trainer.php (singular)
        const classes = await fetchData('/gym-management-system/api/classes.php');

        // Update Counts
        document.getElementById('countServices').innerText = services?.data?.length || 0;
        document.getElementById('countTrainers').innerText = trainers?.data?.length || 0;
        document.getElementById('countClasses').innerText = classes?.data?.length || 0;

        // Render Classes
        const container = document.getElementById('classesContainer');
        if(classes?.data?.length) {
            container.innerHTML = classes.data.map(c => {
                const enrolled = parseInt(c.enrolled_count || 0);
                const capacity = parseInt(c.capacity || 1);
                const pct = Math.min(100, Math.round((enrolled / capacity) * 100));

                return `
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-purple-50 text-violet-600 flex items-center justify-center">
                            🧘
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">${c.service_name}</h4>
                            <p class="text-xs text-gray-500">👤 ${c.trainer_name || 'Unknown'}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                📅 ${c.date} | ⏰ ${c.start_time.substring(0,5)}
                            </p>
                        </div>
                    </div>
                    <div class="w-32">
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span>Capacity</span>
                            <span class="font-bold text-gray-800">${enrolled}/${capacity}</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-violet-600 to-violet-400 transition-all duration-500" style="width: ${pct}%"></div>
                        </div>
                    </div>
                </div>
            `}).join('');
        } else {
            container.innerHTML = '<p class="text-center text-gray-400">No classes found.</p>';
        }

        // Populate Selects
        const serviceSelect = document.getElementById('serviceSelect');
        const trainerSelect = document.getElementById('trainerSelect');
        
        serviceSelect.innerHTML = '<option value="">Select Service</option>' + (services?.data || []).map(s => {
            let label = s.service_name;
            if(window.innerWidth < 768 && label.length > 30) label = label.substring(0, 27) + '...';
            return `<option value="${s.service_id}">${label}</option>`;
        }).join('');

        trainerSelect.innerHTML = '<option value="">Select Trainer</option>' + (trainers?.data || []).map(t => {
            let label = `${t.name} (${t.specialization})`;
            if(window.innerWidth < 768 && label.length > 30) label = label.substring(0, 27) + '...';
            return `<option value="${t.trainer_id}">${label}</option>`;
        }).join('');

        // Populate Trainer Modal Service Select
        const trainerServiceSelect = document.getElementById('trainerServiceSelect');
        if(trainerServiceSelect) {
            trainerServiceSelect.innerHTML = '<option value="">Select Service</option>' + (services?.data || []).map(s => {
                let label = s.service_name;
                if(window.innerWidth < 768 && label.length > 30) label = label.substring(0, 27) + '...';
                return `<option value="${s.service_id}">${label}</option>`;
            }).join('');
        }
    }

    // Forms
    // ADD SERVICE
    document.getElementById('serviceForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const res = await fetch('/gym-management-system/api/services.php', { method: 'POST', body: fd });
        const data = await res.json();
        if(res.ok) {
            showToast(data.message, 'success');
            closeModal('serviceModal');
            loadDashboard();
            e.target.reset();
        } else showToast("Error: " + data.message, 'error');
    });

    // ADD TRAINER
    document.getElementById('trainerForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const res = await fetch('/gym-management-system/api/trainer.php', { method: 'POST', body: fd });
        const data = await res.json();
        if(res.ok) {
            showToast(data.message, 'success');
            closeModal('trainerModal');
            loadDashboard();
            e.target.reset();
        } else showToast("Error: " + data.message, 'error');
    });

    // SCHEDULE CLASS
    document.getElementById('classForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const res = await fetch('/gym-management-system/api/classes.php', { method: 'POST', body: fd });
        const data = await res.json();
        if(res.ok) {
            showToast(data.message, 'success');
            closeModal('classModal');
            loadDashboard();
            e.target.reset();
        } else showToast("Error: " + data.message, 'error');
    });

    loadDashboard();
</script>

</body>
</html>