<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'member') {
    header('Location: ../../../public/login.php');
    exit;
}
require_once __DIR__ . '/../../helpers.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - GlowGym</title>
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
                <a href="mybookings.php" class="text-purple-700 font-medium relative py-2 border-b-2 border-purple-600 flex items-center">
                    <svg class="w-5 h-5 mr-1 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                    My Bookings
                </a>
                <a href="myprofile.php" class="text-gray-500 hover:text-gray-900 font-medium transition-colors flex items-center">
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
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Flash Notification -->
    <?php if (isset($_SESSION['flash_notification'])): ?>
        <?php 
            $flash = $_SESSION['flash_notification']; 
            $bgClass = $flash['type'] === 'success' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-blue-50 text-blue-700 border-blue-200';
            $icon = $flash['type'] === 'success' ? '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />' : '<path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />';
            unset($_SESSION['flash_notification']);
        ?>
        <div class="<?php echo $bgClass; ?> border px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm relative fade-up" role="alert">
            <svg class="w-6 h-6 mr-3 fill-none stroke-current stroke-2" viewBox="0 0 24 24"><?php echo $icon; ?></svg>
            <span class="block sm:inline font-medium"><?php echo htmlspecialchars($flash['message']); ?></span>
        </div>
    <?php endif; ?>

    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
        <div>
             <h2 class="text-3xl font-bold text-gray-900 mb-2">Manage your upcoming class bookings</h2>
             <p class="text-gray-500">View details, reschedule, or cancel your reserved sessions.</p>
        </div>
        <a href="available-classes.php" class="w-full md:w-auto bg-violet-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-medium transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Book New Class
        </a>
    </div>

    <!-- Booking List -->
    <div id="bookingList" class="space-y-6">
        <!-- Loaded via JS -->
    </div>
    
    <!-- Empty State Template (Hidden) -->
    <div id="emptyState" class="hidden">
        <div class="bg-white rounded-2xl p-10 border-2 border-dashed border-gray-200 text-center">
            <div class="w-16 h-16 bg-purple-50 rounded-full flex items-center justify-center mx-auto mb-4 text-purple-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Plan your week ahead</h3>
            <p class="text-gray-500 mb-6 max-w-md mx-auto">Check out our schedule to find more classes that fit your goals.</p>
            <a href="available-classes.php" class="text-violet-600 font-medium hover:underline inline-flex items-center">
                Browse Schedule 
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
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
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10" id="modalIconBg">
                            <svg class="h-6 w-6 text-red-600" id="modalIcon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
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

<script>
// Modal Logic
const modal = {
    el: document.getElementById('glowModal'),
    backdrop: document.getElementById('modalBackdrop'),
    panel: document.getElementById('modalPanel'),
    title: document.getElementById('modalTitle'),
    message: document.getElementById('modalMessage'),
    buttons: document.getElementById('modalButtons'),
    icon: document.getElementById('modalIcon'),
    iconBg: document.getElementById('modalIconBg'),
    
    show: function(title, msg, type = 'confirm', onConfirm = null) {
        this.title.textContent = title;
        this.message.innerHTML = msg;
        this.el.classList.remove('hidden');
        
        requestAnimationFrame(() => {
             this.backdrop.classList.remove('opacity-0');
             this.panel.classList.remove('opacity-0', 'scale-95');
             this.panel.classList.add('opacity-100', 'scale-100');
        });

        if(type === 'success') {
            this.iconBg.classList.replace('bg-red-100', 'bg-green-100');
            this.iconBg.classList.replace('bg-purple-100', 'bg-green-100');
            this.icon.classList.replace('text-red-600', 'text-green-600');
            this.icon.classList.replace('text-purple-600', 'text-green-600');
            this.icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />';
        } else if (type === 'error') { // Used for Delete Confirmation (Red)
            this.iconBg.className = 'mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10';
            this.icon.className = 'h-6 w-6 text-red-600';
             this.icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />';
        } else {
             this.iconBg.className = 'mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-purple-100 sm:mx-0 sm:h-10 sm:w-10';
             this.icon.className = 'h-6 w-6 text-purple-600';
             this.icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />';
        }

        this.buttons.innerHTML = '';
        
        if (type === 'confirm' || type === 'error') {
            const confirmBtn = document.createElement('button');
            const isDelete = type === 'error';
            confirmBtn.className = isDelete 
                ? "inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto transition-colors"
                : "inline-flex w-full justify-center rounded-md bg-violet-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-700 sm:ml-3 sm:w-auto transition-colors";
            
            confirmBtn.textContent = isDelete ? 'Yes, Cancel It' : 'Yes, Confirm';
            confirmBtn.onclick = () => { this.hide(); if(onConfirm) onConfirm(); };
            
            const cancelBtn = document.createElement('button');
            cancelBtn.className = "mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors";
            cancelBtn.textContent = 'Keep It';
            cancelBtn.onclick = () => this.hide();
            
            this.buttons.appendChild(confirmBtn);
            this.buttons.appendChild(cancelBtn);
        } else {
            const okBtn = document.createElement('button');
            okBtn.className = "inline-flex w-full justify-center rounded-md bg-violet-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-700 sm:ml-3 sm:w-auto transition-colors";
            okBtn.textContent = 'OK';
            okBtn.onclick = () => { this.hide(); if(onConfirm) onConfirm(); };
            this.buttons.appendChild(okBtn);
        }
    },
    
    hide: function() {
        this.backdrop.classList.add('opacity-0');
        this.panel.classList.remove('opacity-100', 'scale-100');
        this.panel.classList.add('opacity-0', 'scale-95');
        setTimeout(() => { this.el.classList.add('hidden'); }, 300);
    }
};

async function loadBookings() {
    try {
        const response = await fetch('../../../api/bookings.php');
        const bookings = await response.json();
        const container = document.getElementById('bookingList');
        const emptyState = document.getElementById('emptyState');
        
        container.innerHTML = '';
        
        const activeBookings = Array.isArray(bookings) ? bookings.filter(b => b.status === 'booked') : [];

        if(activeBookings.length === 0) {
            container.innerHTML = emptyState.innerHTML;
            return;
        }

        activeBookings.forEach(b => {
             const startTime = new Date(`${b.class_date}T${b.start_time}`).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
             const endTime = new Date(`${b.class_date}T${b.end_time}`).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});

             const card = `
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col md:flex-row items-center justify-between gap-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center gap-6 w-full md:w-auto">
                        <div class="h-16 w-16 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 shrink-0">
                             <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-3 mb-1">
                                <h3 class="text-2xl font-bold text-gray-900">${b.service_name}</h3>
                                <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Confirmed</span>
                            </div>
                            <p class="text-purple-600 font-medium text-sm tracking-wide uppercase">Studio A</p>
                            
                            <div class="mt-4 space-y-2">
                                <div class="flex items-center text-gray-600 text-sm font-medium">
                                    <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    ${b.trainer_name || 'Staff'}
                                </div>
                                <div class="flex items-center text-gray-600 text-sm font-medium">
                                    <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    ${new Date(b.class_date).toLocaleDateString(undefined, {weekday: 'short', month: 'short', day: 'numeric', year: 'numeric'})}
                                </div>
                                <div class="flex items-center text-gray-600 text-sm font-medium">
                                    <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    ${startTime} - ${endTime} <span class="text-gray-400 ml-2">• 60 min</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="w-full md:w-auto">
                        <button onclick="cancelBooking(${b.booking_id})" class="w-full md:w-auto px-8 py-3 border border-red-100 text-red-600 hover:bg-red-50 hover:border-red-200 rounded-lg font-medium transition-all flex items-center justify-center gap-2 group">
                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Cancel Booking
                        </button>
                    </div>
                </div>
             `;
             container.innerHTML += card;
        });
        
    } catch (error) {
        console.error('Error:', error);
    }
}

function cancelBooking(bookingId) {
    modal.show(
        'Cancel Booking?',
        'Are you sure you want to cancel this booking? This spot will be released immediately.',
        'error', // Triggers Red styling
        async () => {
             try {
                const response = await fetch('../../../api/bookings.php?id=' + bookingId, {
                    method: 'DELETE'
                });
                
                const result = await response.json();
                if(result.success) {
                    modal.show('Cancelled', 'Your booking has been cancelled successfully.', 'success', () => window.location.reload());
                } else {
                    modal.show('Error', result.message || 'Cancellation failed.', 'error');
                }
            } catch (error) {
                modal.show('Error', 'An unexpected error occurred. Please try again.', 'error');
            }
        }
    );
}

document.addEventListener('DOMContentLoaded', loadBookings);
</script>
</body>
</html>
