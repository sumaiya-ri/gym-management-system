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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <title>Manage Trainers - Gym Admin</title>
    <link href="../../../dist/output.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="text-gray-800 font-sans bg-gray-50">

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
                <a href="dashboard.php" class="hover:text-violet-600 transition">Overview</a>
                <a href="services.php" class="hover:text-violet-600 transition">Services</a>
                <a href="#" class="text-violet-600 border-b-2 border-violet-600 pb-1">Trainers</a>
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
            <a href="dashboard.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Overview</a>
            <a href="services.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Services</a>
            <a href="#" class="whitespace-nowrap py-3 text-violet-600 border-b-2 border-violet-600 -mb-[1px]">Trainers</a>
            <a href="classes.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Classes</a>
            <a href="gyminfo.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Gym Profile</a>
        </div>
    </nav>

    <div class="p-4 md:p-8 max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-gray-900">Manage Trainers</h2>
                <p class="text-gray-500 text-xs md:text-sm mt-1">View and edit your current roster of trainers.</p>
            </div>
            <button onclick="openModal('addTrainerModal')" class="w-full md:w-auto bg-violet-600 hover:bg-purple-700 text-white font-bold py-2.5 px-5 md:py-3 md:px-6 rounded-xl shadow-lg transition flex items-center justify-center gap-2 text-sm md:text-base">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Trainer
            </button>
        </div>

        <!-- Trainers Grid -->
        <div id="trainersGrid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Loading -->
            <div class="col-span-2 text-center py-10 text-gray-400">Loading trainers...</div>
        </div>
    </div>


    <!-- ADD TRAINER MODAL (Reused/Simplified) -->
    <div id="addTrainerModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center modal-backdrop">
        <!-- Slightly wider modal for better layout -->
        <div class="bg-white rounded-2xl p-5 md:p-8 w-full max-w-2xl shadow-2xl overflow-y-auto max-h-[90vh]">
            <h3 class="text-xl font-bold mb-6 text-gray-800">Register New Trainer</h3>
            <form id="addTrainerForm" class="space-y-4">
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
                <div class="grid grid-cols-2 gap-4">
                     <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Email</label>
                        <input type="email" name="email" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                     <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Password</label>
                        <input type="text" name="password" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                </div>
               
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Specialization</label>
                        <input type="text" name="specialty" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" placeholder="e.g. Yoga" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Hourly Rate ($)</label>
                        <input type="number" step="0.01" name="hourly_rate" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                </div>
                 <div>
                     <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Service</label>
                     <select name="service_id" id="addServiceSelect" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                        <option value="">Select Service</option>
                     </select>
                </div>
                 <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Address</label>
                    <input type="text" name="address" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeModal('addTrainerModal')" class="flex-1 py-3 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-violet-600 text-white font-bold rounded-lg hover:bg-purple-700 transition">Add Trainer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT TRAINER MODAL -->
    <div id="editTrainerModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center modal-backdrop">
        <div class="bg-white rounded-2xl p-5 md:p-8 w-full max-w-2xl shadow-2xl overflow-y-auto max-h-[90vh]">
            <h3 class="text-xl font-bold mb-6 text-gray-800">Edit Trainer Details</h3>
            <form id="editTrainerForm" class="space-y-4">
                <input type="hidden" name="id" id="edit_id">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Full Name</label>
                        <input type="text" name="name" id="edit_name" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Phone</label>
                        <input type="text" name="phone" id="edit_phone" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                </div>
                 <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Email</label>
                    <input type="email" name="email" id="edit_email" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                </div>
                <!-- Password not editable directly usually for security, omitted for edit -->
               
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Specialization</label>
                        <input type="text" name="specialty" id="edit_specialty" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Hourly Rate ($)</label>
                        <input type="number" step="0.01" name="hourly_rate" id="edit_hourly_rate" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                </div>
                 <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Address</label>
                    <input type="text" name="address" id="edit_address" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeModal('editTrainerModal')" class="flex-1 py-3 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-violet-600 text-white font-bold rounded-lg hover:bg-purple-700 transition">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CONFIRMATION MODAL -->
    <div id="confirmModal" class="fixed inset-0 bg-black/50 z-[60] hidden flex items-center justify-center modal-backdrop">
        <div class="bg-white rounded-2xl p-5 md:p-8 w-full max-w-sm shadow-2xl text-center">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 text-red-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Confirm Action</h3>
            <p id="confirmMessage" class="text-gray-500 text-sm mb-6">Are you sure you want to proceed?</p>
            <div class="flex gap-3">
                <button onclick="closeModal('confirmModal')" class="flex-1 py-2.5 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                <button id="confirmBtn" class="flex-1 py-2.5 bg-red-500 text-white font-bold rounded-lg hover:bg-red-600 transition">Confirm</button>
            </div>
        </div>
    </div>

    <!-- Custom Notification Container -->
    <div id="notification-container" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-[70] w-full max-w-md px-4 pointer-events-none"></div>

<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
    document.querySelectorAll('.modal-backdrop').forEach(m => {
        m.addEventListener('click', e => { if(e.target === m) closeModal(m.id); });
    });

    // Notification System
    function showNotification(message, type = 'error') {
        const container = document.getElementById('notification-container');
        const notif = document.createElement('div');
        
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

        requestAnimationFrame(() => {
            notif.classList.remove('translate-y-[-20px]', 'opacity-0');
        });

        setTimeout(() => {
            notif.classList.add('opacity-0', 'translate-y-[-20px]');
            setTimeout(() => notif.remove(), 300);
        }, 4000);
    }

    // Confirmation Helper
    function confirmAction(message, onConfirm) {
        document.getElementById('confirmMessage').innerText = message;
        const btn = document.getElementById('confirmBtn');
        // Remove old listeners to prevent stacking
        const newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);
        
        newBtn.addEventListener('click', () => {
            closeModal('confirmModal');
            onConfirm();
        });
        openModal('confirmModal');
    }

    async function loadTrainers() {
        try {
            const [tRes, sRes] = await Promise.all([
                fetch('/gym-management-system/api/trainer.php'),
                fetch('/gym-management-system/api/services.php')
            ]);
            const result = await tRes.json();
            const sData = await sRes.json();

            const grid = document.getElementById('trainersGrid');
            
            // Populate Service Dropdown
            const serviceSelect = document.getElementById('addServiceSelect');
            if(serviceSelect && sData.data) {
                serviceSelect.innerHTML = '<option value="">Select Service</option>' + sData.data.map(s => {
                    let label = s.service_name;
                    if(window.innerWidth < 768 && label.length > 30) label = label.substring(0, 27) + '...';
                    return `<option value="${s.service_id}">${label}</option>`;
                }).join('');
            }
            
            if(result.data && result.data.length > 0) {
                grid.innerHTML = result.data.map(t => `
                    <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition border border-gray-100 relative group">
                        <div class="absolute top-6 right-6 flex gap-2 opacity-100 md:opacity-0 md:group-hover:opacity-100 transition z-10">
                            <button onclick='openEditModal(${JSON.stringify(t)})' class="text-gray-400 hover:text-violet-600 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                            <button onclick="deleteTrainer(${t.trainer_id})" class="text-gray-400 hover:text-red-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>

                        <div class="flex items-start gap-5">
                            <div class="w-16 h-16 rounded-full bg-purple-50 text-violet-600 flex items-center justify-center text-2xl font-bold">
                                ${t.name.charAt(0).toUpperCase()}
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-gray-900">${t.name}</h3>
                                <div class="flex gap-2 mt-1">
                                    <span class="inline-block bg-purple-100 text-violet-600 text-xs font-bold px-2 py-1 rounded-md uppercase tracking-wider">
                                        ${t.specialization}
                                    </span>
                                    <span class="inline-block bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-md uppercase tracking-wider">
                                        $${parseFloat(t.hourly_rate).toFixed(2)}/hr
                                    </span>
                                </div>
                                <p class="text-gray-500 text-sm mt-4 line-clamp-2">
                                    ${t.description || 'Certified professional trainer.'}
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t border-gray-50 space-y-2">
                            <div class="flex items-center gap-3 text-sm text-gray-500">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                ${t.email}
                            </div>
                            <div class="flex items-center gap-3 text-sm text-gray-500">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                ${t.phone}
                            </div>
                        </div>
                    </div>
                `).join('');
            } else {
                grid.innerHTML = '<div class="col-span-2 text-center text-gray-400">No trainers found.</div>';
            }
        } catch(e) { console.error(e); }
    }

    // Add Trainer
    document.getElementById('addTrainerForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        
        const res = await fetch('/gym-management-system/api/trainer.php', { method: 'POST', body: fd });
        const data = await res.json();
        if(res.ok) {
            showNotification(data.message, 'success');
            closeModal('addTrainerModal');
            loadTrainers();
            e.target.reset();
        } else showNotification("Error: " + data.message);
    });

    // Edit Modal Populate
    function openEditModal(trainer) {
        document.getElementById('edit_id').value = trainer.trainer_id;
        document.getElementById('edit_name').value = trainer.name;
        document.getElementById('edit_phone').value = trainer.phone;
        document.getElementById('edit_email').value = trainer.email;
        document.getElementById('edit_specialty').value = trainer.specialization;
        document.getElementById('edit_hourly_rate').value = trainer.hourly_rate;
        document.getElementById('edit_address').value = trainer.address;
        openModal('editTrainerModal');
    }

    // Update Trainer
    document.getElementById('editTrainerForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const jsonData = Object.fromEntries(fd.entries());

        const res = await fetch('/gym-management-system/api/trainer.php', { 
            method: 'PUT',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(jsonData)
        });
        const data = await res.json();
        
        if(res.ok) {
            showNotification(data.message, 'success');
            closeModal('editTrainerModal');
            loadTrainers();
        } else showNotification("Error: " + data.message);
    });

    // Archive Trainer
    function deleteTrainer(id) {
        confirmAction("Are you sure you want to ARCHIVE this trainer? They will no longer be able to log in.", async () => {
             const res = await fetch(`/gym-management-system/api/trainer.php?id=${id}`, { method: 'DELETE' });
             const data = await res.json();
             if(res.ok) {
                showNotification("Trainer archived successfully", 'success');
                loadTrainers();
            } else showNotification("Error: " + data.message);
        });
    }

    loadTrainers();
</script>

</body>
</html>
