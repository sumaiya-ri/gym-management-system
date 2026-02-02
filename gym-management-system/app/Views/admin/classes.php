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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Manage Classes - Gym Admin</title>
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
                <a href="trainers.php" class="hover:text-violet-600 transition">Trainers</a>
                <a href="#" class="text-violet-600 border-b-2 border-violet-600 pb-1">Classes</a>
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
        <div class="md:hidden flex overflow-x-auto px-4 md:px-8 gap-6 text-sm font-medium text-gray-500 scrollbar-hide border-b border-gray-50 bg-white shadow-[0_2px_4px_-2px_rgba(0,0,0,0.05)]">
            <a href="dashboard.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Overview</a>
            <a href="services.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Services</a>
            <a href="trainers.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Trainers</a>
            <a href="#" class="whitespace-nowrap py-3 text-violet-600 border-b-2 border-violet-600 -mb-[1px]">Classes</a>
            <a href="gyminfo.php" class="whitespace-nowrap py-3 hover:text-violet-600 transition">Gym Profile</a>
        </div>
    </nav>

    <div class="p-4 md:p-8 max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-gray-900">Class Management</h2>
                <p class="text-gray-500 text-sm mt-1">Schedule and manage your upcoming class sessions.</p>
            </div>
            <button onclick="openModal('addClassModal')" class="w-full md:w-auto bg-violet-600 hover:bg-purple-700 text-white font-bold py-2.5 px-5 md:py-3 md:px-6 rounded-xl shadow-lg transition flex items-center justify-center gap-2 text-sm md:text-base">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Schedule Class
            </button>
        </div>



        <!-- Classes List -->
        <div id="classesList" class="space-y-4">
             <div class="text-center py-10 text-gray-400">Loading classes...</div>
        </div>
    </div>

    <!-- Footer -->

    <!-- SCHEDULE CLASS MODAL -->
    <div id="addClassModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center modal-backdrop">
        <div class="bg-white rounded-2xl p-5 md:p-8 w-full max-w-md shadow-2xl max-h-[90vh] overflow-y-auto">
            <h3 class="text-xl font-bold mb-6 text-gray-800">Schedule Class</h3>
            <form id="addClassForm" class="space-y-4">
                <div>
                     <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Service</label>
                     <select name="service_id" id="addServiceSelect" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required></select>
                </div>
                <div>
                     <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Trainer</label>
                     <select name="trainer_id" id="addTrainerSelect" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm">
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
                     <input type="number" name="capacity" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeModal('addClassModal')" class="flex-1 py-3 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-violet-600 text-white font-bold rounded-lg hover:bg-purple-700 transition">Schedule</button>
                </div>
            </form>
        </div>
    </div>

     <!-- EDIT CLASS MODAL -->
    <div id="editClassModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center modal-backdrop">
        <div class="bg-white rounded-2xl p-5 md:p-8 w-full max-w-md shadow-2xl max-h-[90vh] overflow-y-auto">
            <h3 class="text-xl font-bold mb-6 text-gray-800">Edit Class Details</h3>
            <form id="editClassForm" class="space-y-4">
                <input type="hidden" name="id" id="edit_id">
                <div>
                     <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Service</label>
                     <select name="service_id" id="editServiceSelect" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required></select>
                </div>
                <div>
                     <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Trainer</label>
                     <select name="trainer_id" id="editTrainerSelect" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm">
                        <option value="">Select Trainer</option>
                     </select>
                </div>
                <div>
                     <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Date</label>
                     <input type="date" name="date" id="edit_date" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                         <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Start Time</label>
                         <input type="time" name="start_time" id="edit_start_time" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                     <div>
                         <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">End Time</label>
                         <input type="time" name="end_time" id="edit_end_time" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                    </div>
                </div>
                 <div>
                     <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Capacity</label>
                     <input type="number" name="capacity" id="edit_capacity" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm" required>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeModal('editClassModal')" class="flex-1 py-3 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-violet-600 text-white font-bold rounded-lg hover:bg-purple-700 transition">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CONFIRMATION MODAL -->
    <div id="confirmModal" class="fixed inset-0 bg-black/50 z-[60] hidden flex items-center justify-center modal-backdrop">
        <div class="bg-white rounded-2xl p-5 md:p-8 w-full max-w-sm shadow-2xl text-center max-h-[90vh] overflow-y-auto">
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
    window.onclick = function(event) {
        if (event.target.classList.contains('modal-backdrop')) {
            event.target.classList.add('hidden');
        }
    }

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

    let servicesList = [];

    async function fetchData() {
        try {
            // Load services for dropdowns
            const sRes = await fetch('/gym-management-system/api/services.php');
            const sData = await sRes.json();
            servicesList = sData.data || [];
            
            const dropdowns = ['addServiceSelect', 'editServiceSelect'];
            dropdowns.forEach(id => {
                const sel = document.getElementById(id);
                sel.innerHTML = '<option value="">Select Service</option>' + servicesList.map(s => {
                    return `<option value="${s.service_id}">${s.service_name}</option>`;
                }).join('');
            });

            // Load trainers for dropdown
            const tRes = await fetch('/gym-management-system/api/trainer.php');
            const tData = await tRes.json();
            const trainers = tData.data || [];
            const trainerSelects = ['addTrainerSelect', 'editTrainerSelect'];
            trainerSelects.forEach(id => {
                const sel = document.getElementById(id);
                if(sel) {
                    sel.innerHTML = '<option value="">Select Trainer</option>' + trainers.map(t => {
                        const label = `${t.name} (${t.specialty || t.specialization || 'General'})`;
                        return `<option value="${t.trainer_id}">${label}</option>`;
                    }).join('');
                }
            });

            // Load classes
            const cRes = await fetch('/gym-management-system/api/classes.php');
            const cData = await cRes.json();
            renderClasses(cData.data || []);

        } catch(e) { console.error(e); }
    }

    function renderClasses(classes) {
        const container = document.getElementById('classesList');
        if(classes.length === 0) {
            container.innerHTML = '<div class="text-center text-gray-400 py-10">No upcoming classes scheduled.</div>';
            return;
        }

        container.innerHTML = classes.map(c => {
            const enrolled = parseInt(c.enrolled_count || 0);
            const capacity = parseInt(c.capacity || 1);
            const pct = Math.min(100, Math.round((enrolled / capacity) * 100));
            const colorClass = pct > 80 ? 'bg-purple-600' : (pct > 50 ? 'bg-yellow-400' : 'bg-green-400');
            const trainer = c.trainer_name ? c.trainer_name : 'No Trainer Assigned';

            return `
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-full bg-purple-50 text-violet-600 flex items-center justify-center font-bold text-xl">
                                ${c.service_name.charAt(0)}
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-gray-900 flex items-center gap-2">
                                    ${c.service_name}
                                    <span class="bg-purple-100 text-violet-600 text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wide">Class</span>
                                </h3>
                                <p class="text-gray-400 text-xs mt-1">● ${trainer}</p>
                                <div class="flex items-center gap-6 mt-3 text-sm text-gray-600 font-medium">
                                    <span class="flex items-center gap-2 bg-gray-50 px-3 py-1 rounded-lg">
                                        📅 ${c.date}
                                    </span>
                                    <span class="flex items-center gap-2 bg-gray-50 px-3 py-1 rounded-lg">
                                        ⏰ ${c.start_time.substring(0,5)} - ${c.end_time ? c.end_time.substring(0,5) : ''}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                             <button onclick='openEditModal(${JSON.stringify(c)})' class="text-violet-600 md:text-gray-400 md:hover:text-violet-600 transition p-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                            <button onclick="deleteClass(${c.timeslot_id})" class="text-red-500 md:text-gray-400 md:hover:text-red-500 transition p-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="mt-2">
                        <div class="flex justify-between text-xs mb-1 font-semibold text-gray-500">
                            <span>Enrollment</span>
                            <span>${enrolled} / ${capacity} <span class="ml-1 bg-gray-100 text-gray-600 px-1 rounded">${pct}%</span></span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full ${colorClass} transition-all duration-500" style="width: ${pct}%"></div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    document.getElementById('addClassForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const start = fd.get('start_time');
        const end = fd.get('end_time');

        if (start >= end) {
            showNotification("End Time must be after Start Time", 'error');
            return;
        }

        const res = await fetch('/gym-management-system/api/classes.php', { method: 'POST', body: fd });
        const data = await res.json();
        if(res.ok) { 
            showNotification(data.message, 'success'); 
            closeModal('addClassModal'); 
            fetchData(); 
            e.target.reset(); 
        } else {
            showNotification(data.message, 'error');
        }
    });

    function openEditModal(c) {
        document.getElementById('edit_id').value = c.timeslot_id;
        document.getElementById('editServiceSelect').value = c.service_id;
        document.getElementById('editTrainerSelect').value = c.trainer_id || '';
        document.getElementById('edit_date').value = c.date;
        document.getElementById('edit_start_time').value = c.start_time;
        document.getElementById('edit_end_time').value = c.end_time || '';
        document.getElementById('edit_capacity').value = c.capacity;
        
        openModal('editClassModal');
    }

    document.getElementById('editClassForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const jsonData = Object.fromEntries(fd.entries());
        
        if (jsonData.start_time >= jsonData.end_time) {
            showNotification("End Time must be after Start Time", 'error');
            return;
        }

        const res = await fetch('/gym-management-system/api/classes.php', { 
            method: 'PUT',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(jsonData)
        });
        const data = await res.json();
        if(res.ok) { 
            showNotification(data.message, 'success'); 
            closeModal('editClassModal'); 
            fetchData(); 
        } else {
            showNotification(data.message, 'error');
        }
    });

    // Cancel Class
    function deleteClass(id) {
        confirmAction("Are you sure you want to CANCEL this scheduled class? All enrolled members will be notified.", async () => {
             const res = await fetch(`/gym-management-system/api/classes.php?id=${id}`, { method: 'DELETE' });
             if(res.ok) { 
                showNotification("Class cancelled successfully", 'success');
                fetchData(); 
            } else {
                showNotification("Failed to cancel class", 'error');
            }
        });
    }

    fetchData();
</script>
</body>
</html>
