<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'member') {
    header('Location: ../../../public/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - GlowGym</title>
    <link href="../../../dist/output.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800 font-['Outfit']">

<!-- Navigation -->
<nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:justify-between md:h-20">
            <!-- Top Mobile Row: Logo + User Actions -->
            <div class="flex justify-between items-center h-20 md:h-auto w-full md:w-auto">
                 <!-- Logo -->
                 <div class="flex items-center gap-3">
                     <div class="w-10 h-10 bg-gradient-to-br from-purple-600 to-pink-500 rounded-lg flex items-center justify-center text-white font-bold text-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-purple-700 to-pink-600">GLOWGYM</h1>
                        <p class="text-[10px] text-gray-500 tracking-wider">FITNESS STUDIO</p>
                    </div>
                 </div>

                 <!-- User Actions (Visible on Mobile & Desktop) -->
                 <div class="flex items-center gap-4 md:hidden">
                    <div class="h-8 w-8 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold">
                        <?php echo substr($_SESSION['user']['name'] ?? 'U', 0, 2); ?>
                    </div>
                    <a href="../../../public/logout.php" class="text-gray-500 hover:text-red-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </a>
                 </div>
            </div>

            <!-- Navigation Links -->
            <div class="flex items-center overflow-x-auto md:overflow-visible pb-3 md:pb-0 gap-6 md:gap-8 text-sm md:text-base whitespace-nowrap scrollbar-hide">
                <a href="available-classes.php" class="text-gray-500 hover:text-gray-900 font-medium transition-colors flex items-center">
                    <svg class="w-5 h-5 mr-1 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Available Classes
                </a>
                <a href="mybookings.php" class="text-gray-500 hover:text-gray-900 font-medium transition-colors flex items-center">
                    <svg class="w-5 h-5 mr-1 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                    My Bookings
                </a>
                <a href="myprofile.php" class="text-purple-700 font-medium relative py-2 border-b-2 border-purple-600 flex items-center">
                    <svg class="w-5 h-5 mr-1 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    My Profile
                </a>
                
                <!-- Desktop Only User Actions -->
                 <div class="hidden md:flex items-center gap-6 ml-4 border-l pl-6 border-gray-200">
                    <a href="../../../public/logout.php" class="text-gray-500 hover:text-red-600 font-medium transition-colors flex items-center">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Logout
                    </a>
                   <div class="h-8 w-8 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold">
                        <?php echo substr($_SESSION['user']['name'] ?? 'U', 0, 2); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-10">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">My Profile</h2>
        <p class="text-gray-500">Manage your personal information and contact details.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-8 py-6 border-b border-gray-100">
             <div class="flex items-center gap-4">
                 <div class="h-20 w-20 rounded-full bg-gradient-to-br from-violet-600 to-pink-500 flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                      <span id="initialsDisplay">U</span>
                 </div>
                 <div>
                     <h3 class="text-xl font-bold text-gray-900" id="headerName">User Name</h3>
                     <p class="text-sm text-purple-600 font-medium bg-purple-100 px-3 py-1 rounded-full inline-block mt-1">Premium Member</p>
                 </div>
             </div>
        </div>
        
        <form id="profileForm" onsubmit="updateProfile(event)" class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                     <input type="text" id="name" name="name" disabled class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all disabled:text-gray-500 disabled:bg-gray-100 disabled:cursor-not-allowed" required>
                </div>
                 <!-- Email -->
                 <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                     <input type="email" id="email" name="email" disabled class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all disabled:text-gray-500 disabled:bg-gray-100 disabled:cursor-not-allowed" required>
                </div>
                 <!-- Phone -->
                 <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                     <input type="tel" id="phone" name="phone" disabled placeholder="+1 (555) 000-0000" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all disabled:text-gray-500 disabled:bg-gray-100 disabled:cursor-not-allowed">
                </div>
                 <!-- Address -->
                 <div class="md:col-span-2">
                     <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                     <textarea id="address" name="address" rows="3" disabled class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all disabled:text-gray-500 disabled:bg-gray-100 disabled:cursor-not-allowed"></textarea>
                </div>
            </div>

             <div class="pt-4 flex justify-end gap-3">
                 <!-- View Mode Buttons -->
                 <button type="button" id="editBtn" onclick="toggleEdit(true)" class="bg-white border border-purple-200 text-purple-700 hover:bg-purple-50 px-8 py-3 rounded-lg font-medium transition-all shadow-sm hover:shadow-md flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    Edit Information
                </button>

                <!-- Edit Mode Buttons (Hidden initially) -->
                 <button type="button" id="cancelBtn" onclick="toggleEdit(false)" class="hidden bg-gray-100 text-gray-600 hover:bg-gray-200 px-6 py-3 rounded-lg font-medium transition-all">
                    Cancel
                </button>
                <button type="submit" id="saveBtn" class="hidden bg-violet-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-medium transition-all shadow-lg hover:shadow-xl flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Custom Modal -->
<div id="glowModal" class="fixed inset-0 z-[100] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity opacity-0" id="modalBackdrop"></div>
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md opacity-0 scale-95" id="modalPanel">
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-purple-100 sm:mx-0 sm:h-10 sm:w-10" id="modalIconBg">
                            <svg class="h-6 w-6 text-purple-600" id="modalIcon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg font-semibold leading-6 text-gray-900" id="modalTitle">Confirm Action</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500" id="modalMessage">Are you sure you want to proceed?</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2" id="modalButtons">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Notification Container -->
<div id="notification-container" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-md px-4 pointer-events-none"></div>

<script>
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

// Modal Logic (Kept for Confirmations if needed later, simplified)
const modal = {
    el: document.getElementById('glowModal'),
    backdrop: document.getElementById('modalBackdrop'),
    panel: document.getElementById('modalPanel'),
    title: document.getElementById('modalTitle'),
    message: document.getElementById('modalMessage'),
    buttons: document.getElementById('modalButtons'),
    
    show: function(title, msg, onConfirm = null) {
        this.title.textContent = title;
        this.message.innerHTML = msg;
        this.el.classList.remove('hidden');
        
        requestAnimationFrame(() => {
             this.backdrop.classList.remove('opacity-0');
             this.panel.classList.remove('opacity-0', 'scale-95');
             this.panel.classList.add('opacity-100', 'scale-100');
        });

        this.buttons.innerHTML = '';
        
        // Always simplified confirm style for now
        const confirmBtn = document.createElement('button');
        confirmBtn.className = "inline-flex w-full justify-center rounded-md bg-violet-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-700 sm:ml-3 sm:w-auto transition-colors";
        confirmBtn.textContent = 'Yes, Confirm';
        confirmBtn.onclick = () => { this.hide(); if(onConfirm) onConfirm(); };
        
        const cancelBtn = document.createElement('button');
        cancelBtn.className = "mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors";
        cancelBtn.textContent = 'Cancel';
        cancelBtn.onclick = () => this.hide();
        
        this.buttons.appendChild(confirmBtn);
        this.buttons.appendChild(cancelBtn);
    },
    
    hide: function() {
        this.backdrop.classList.add('opacity-0');
        this.panel.classList.remove('opacity-100', 'scale-100');
        this.panel.classList.add('opacity-0', 'scale-95');
        setTimeout(() => { this.el.classList.add('hidden'); }, 300);
    }
};

let userOriginalData = {}; // Store for cancel functionality

function toggleEdit(isEditing) {
    const inputs = document.querySelectorAll('#profileForm input, #profileForm textarea');
    const editBtn = document.getElementById('editBtn');
    const saveBtn = document.getElementById('saveBtn');
    const cancelBtn = document.getElementById('cancelBtn');

    inputs.forEach(input => {
        input.disabled = !isEditing;
        if(isEditing && input.id === 'name') input.focus();
    });

    if (isEditing) {
        editBtn.classList.add('hidden');
        saveBtn.classList.remove('hidden');
        cancelBtn.classList.remove('hidden');
        // Cache data in case of cancel
        userOriginalData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            address: document.getElementById('address').value
        };
    } else {
        editBtn.classList.remove('hidden');
        saveBtn.classList.add('hidden');
        cancelBtn.classList.add('hidden');
        // Restore data if cancelling (and we have data)
        if(Object.keys(userOriginalData).length > 0) {
             document.getElementById('name').value = userOriginalData.name || '';
             document.getElementById('email').value = userOriginalData.email || '';
             document.getElementById('phone').value = userOriginalData.phone || '';
             document.getElementById('address').value = userOriginalData.address || '';
        }
    }
}

async function loadProfile() {
    try {
        const response = await fetch('../../../api/member.php');
        const user = await response.json();
        
        if(user) {
            document.getElementById('name').value = user.name || '';
            document.getElementById('email').value = user.email || '';
            document.getElementById('phone').value = user.phone || '';
            document.getElementById('address').value = user.address || '';
            
            document.getElementById('headerName').innerText = user.name || 'User';
            document.getElementById('initialsDisplay').innerText = (user.name || 'U').substring(0,2).toUpperCase();
            
             // Store original data
             userOriginalData = {
                name: user.name || '',
                email: user.email || '',
                phone: user.phone || '',
                address: user.address || ''
            };
        }
    } catch (error) {
        console.error('Error loading profile:', error);
    }
}

async function updateProfile(e) {
    e.preventDefault();
    const btn = document.getElementById('saveBtn'); // Target the specific save button
    const originalText = btn.innerHTML;
    btn.innerHTML = 'Saving...';
    btn.disabled = true;

    const data = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        address: document.getElementById('address').value
    };

    try {
        const response = await fetch('../../../api/member.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if(result.success) {
            userOriginalData = {}; 
            toggleEdit(false);
            loadProfile(); 
            showNotification('Your profile has been successfully updated.', 'success');
        } else {
            showNotification(result.message || 'Could not save changes.', 'error');
        }
    } catch (error) {
        showNotification('An unexpected error occurred. Please try again.', 'error');
    } finally {
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', loadProfile);
</script>
</body>
</html>
