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
    <title>Manage Services - Gym Admin</title>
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
                <a href="#" class="text-violet-600 border-b-2 border-violet-600 pb-1">Services</a>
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
            <a href="dashboard.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Overview</a>
            <a href="#" class="whitespace-nowrap py-3 text-violet-600 border-b-2 border-violet-600 -mb-[1px]">Services</a>
            <a href="trainers.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Trainers</a>
            <a href="classes.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Classes</a>
            <a href="gyminfo.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Gym Profile</a>
        </div>
    </nav>

    <div class="p-4 md:p-8 max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-gray-900">Manage Services</h2>
                <p class="text-gray-500 text-xs md:text-sm mt-1">View and edit your service offerings.</p>
            </div>
            <button onclick="openModal('addServiceModal')" class="w-full md:w-auto bg-violet-600 hover:bg-purple-700 text-white font-bold py-2.5 px-5 md:py-3 md:px-6 rounded-xl shadow-lg transition flex items-center justify-center gap-2 text-sm md:text-base">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Service
            </button>
        </div>

        <!-- Services Grid -->
        <div id="servicesGrid" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Loading -->
            <div class="col-span-3 text-center py-10 text-gray-400">Loading services...</div>
        </div>
    </div>


    <!-- ADD SERVICE MODAL -->
    <div id="addServiceModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center modal-backdrop">
        <div class="bg-white rounded-2xl p-8 w-full max-w-md shadow-2xl">
            <h3 class="text-xl font-bold mb-6 text-gray-800">Create New Service</h3>
            <form id="addServiceForm" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Service Name</label>
                    <input type="text" name="name" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3" placeholder="e.g. Pilates" required>
                </div>
                <div>
                     <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Duration (mins)</label>
                     <input type="number" name="duration" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3" placeholder="60" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Description</label>
                    <textarea name="description" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3" placeholder="Brief details about the class..."></textarea>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeModal('addServiceModal')" class="flex-1 py-3 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-violet-600 text-white font-bold rounded-lg hover:bg-purple-700 transition">Add Service</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT SERVICE MODAL -->
    <div id="editServiceModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center modal-backdrop">
        <div class="bg-white rounded-2xl p-8 w-full max-w-md shadow-2xl">
            <h3 class="text-xl font-bold mb-6 text-gray-800">Edit Service Details</h3>
            <form id="editServiceForm" class="space-y-4">
                <input type="hidden" name="id" id="edit_id">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Service Name</label>
                    <input type="text" name="name" id="edit_name" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3" required>
                </div>
                <div>
                     <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Duration (mins)</label>
                     <input type="number" name="duration" id="edit_duration" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Description</label>
                    <textarea name="description" id="edit_description" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3"></textarea>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeModal('editServiceModal')" class="flex-1 py-3 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-violet-600 text-white font-bold rounded-lg hover:bg-purple-700 transition">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CONFIRMATION MODAL -->
    <div id="confirmModal" class="fixed inset-0 bg-black/50 z-[60] hidden flex items-center justify-center modal-backdrop">
        <div class="bg-white rounded-2xl p-8 w-full max-w-sm shadow-2xl text-center">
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

    async function loadServices() {
        try {
            const res = await fetch('/gym-management-system/api/services.php');
            const result = await res.json();
            const grid = document.getElementById('servicesGrid');
            
            if(result.data && result.data.length > 0) {
                grid.innerHTML = result.data.map(s => `
                    <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition border border-gray-100 flex flex-col justify-between group h-full">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-xl text-gray-900">${s.service_name}</h3>
                                <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition">
                                    <button onclick='openEditModal(${JSON.stringify(s)})' class="text-gray-400 hover:text-violet-600 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button onclick="deleteService(${s.service_id})" class="text-gray-400 hover:text-red-500 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="inline-block bg-pink-100 text-pink-600 text-xs font-bold px-2 py-1 rounded-md mb-4">
                                ${s.duration} minutes
                            </div>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-4">
                                ${s.description || 'No description provided.'}
                            </p>
                        </div>
                    </div>
                `).join('');
                
                // Add the "Create New Service" card at the end
                grid.innerHTML += `
                    <button onclick="openModal('addServiceModal')" class="border-2 border-dashed border-gray-200 rounded-2xl p-6 flex flex-col items-center justify-center text-gray-400 hover:border-violet-600 hover:text-violet-600 transition group h-full min-h-[200px]">
                        <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center group-hover:bg-purple-50 transition mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <span class="font-bold">Create New Service</span>
                        <span class="text-xs mt-1">Add a new class type to your gym</span>
                    </button>
                `;

            } else {
                grid.innerHTML = '<div class="col-span-3 text-center text-gray-400">No services found.</div>';
                 // Still show Add button if empty
                 grid.innerHTML += `
                    <button onclick="openModal('addServiceModal')" class="col-span-3 border-2 border-dashed border-gray-200 rounded-2xl p-6 flex flex-col items-center justify-center text-gray-400 hover:border-violet-600 hover:text-violet-600 transition group py-12">
                        <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center group-hover:bg-purple-50 transition mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <span class="font-bold">Create New Service</span>
                    </button>
                `;
            }
        } catch(e) { console.error(e); }
    }

    // Add Service
    document.getElementById('addServiceForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const res = await fetch('/gym-management-system/api/services.php', { method: 'POST', body: fd });
        const data = await res.json();
        if(res.ok) {
            showNotification(data.message, 'success');
            closeModal('addServiceModal');
            loadServices();
            e.target.reset();
        } else showNotification("Error: " + data.message);
    });

    // Populate Edit
    function openEditModal(service) {
        document.getElementById('edit_id').value = service.service_id;
        document.getElementById('edit_name').value = service.service_name; // Note: service_name in DB
        document.getElementById('edit_duration').value = service.duration;
        document.getElementById('edit_description').value = service.description;
        openModal('editServiceModal');
    }

    // Edit Service
    document.getElementById('editServiceForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const jsonData = Object.fromEntries(fd.entries());

        const res = await fetch('/gym-management-system/api/services.php', { 
            method: 'PUT',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(jsonData)
        });
        const data = await res.json();
        
        if(res.ok) {
            showNotification(data.message, 'success');
            closeModal('editServiceModal');
            loadServices();
        } else showNotification("Error: " + data.message);
    });

    // Archive Service
    function deleteService(id) {
        confirmAction("Are you sure you want to ARCHIVE this service? Future classes for this service will also be cancelled.", async () => {
            const res = await fetch(`/gym-management-system/api/services.php?id=${id}`, { method: 'DELETE' });
            const data = await res.json();
            if(res.ok) {
                showNotification("Service archived successfully", 'success');
                loadServices();
            } else showNotification("Error: " + data.message);
        });
    }

    loadServices();
</script>

</body>
</html>
