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
    <title>Available Classes - GlowGym</title>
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
                <a href="available-classes.php" class="text-purple-700 font-medium relative py-2 border-b-2 border-purple-600 flex items-center">
                    <svg class="w-5 h-5 mr-1 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Available Classes
                </a>
                <a href="mybookings.php" class="text-gray-500 hover:text-gray-900 font-medium transition-colors flex items-center">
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
    <div class="mb-10">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Browse and book upcoming classes</h2>
        <p class="text-gray-500">Find the perfect class to fit your schedule and fitness goals.</p>
    </div>

    <!-- Classes Grid -->
    <div id="classesGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Classes will be loaded here via JS -->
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
                    <!-- Buttons will be injected here -->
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
        this.message.innerHTML = msg; // Allow HTML for line breaks
        this.el.classList.remove('hidden');
        
        // Trigger generic animations
        requestAnimationFrame(() => {
             this.backdrop.classList.remove('opacity-0');
             this.panel.classList.remove('opacity-0', 'scale-95');
             this.panel.classList.add('opacity-100', 'scale-100');
        });

        // Icon & Type Styling
        if(type === 'success') {
            this.iconBg.classList.replace('bg-purple-100', 'bg-green-100');
            this.icon.classList.replace('text-purple-600', 'text-green-600');
            this.icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />';
        } else if (type === 'error') {
            this.iconBg.classList.replace('bg-green-100', 'bg-red-100');
            this.iconBg.classList.replace('bg-purple-100', 'bg-red-100');
            this.icon.classList.replace('text-green-600', 'text-red-600');
            this.icon.classList.replace('text-purple-600', 'text-red-600');
             this.icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />';
        } else {
             // Default/Confirm (Purple)
             this.iconBg.className = 'mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-purple-100 sm:mx-0 sm:h-10 sm:w-10';
             this.icon.className = 'h-6 w-6 text-purple-600';
             this.icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />';
        }

        // Buttons
        this.buttons.innerHTML = '';
        
        if (type === 'confirm') {
            const confirmBtn = document.createElement('button');
            confirmBtn.className = "inline-flex w-full justify-center rounded-md bg-violet-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-700 sm:ml-3 sm:w-auto transition-colors";
            confirmBtn.textContent = 'Yes, Book It';
            confirmBtn.onclick = () => { this.hide(); if(onConfirm) onConfirm(); };
            
            const cancelBtn = document.createElement('button');
            cancelBtn.className = "mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors";
            cancelBtn.textContent = 'Cancel';
            cancelBtn.onclick = () => this.hide();
            
            this.buttons.appendChild(confirmBtn);
            this.buttons.appendChild(cancelBtn);
        } else {
             // Alert (OK only)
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
        
        setTimeout(() => {
            this.el.classList.add('hidden');
        }, 300); // Match transition duration
    }
};

async function loadClasses() {
    try {
        const [classesRes, bookingsRes] = await Promise.all([
            fetch('../../../api/classes.php'),
            fetch('../../../api/bookings.php')
        ]);
        
        const classesData = await classesRes.json();
        const classes = Array.isArray(classesData.data) ? classesData.data : [];

        let bookings = [];
        try {
            bookings = await bookingsRes.json();
        } catch(e) { console.error('Booking Parse Error', e); }

        const bookedTimeslots = new Set();
        if (Array.isArray(bookings)) {
            bookings
            .filter(b => b.status === 'booked')
            .forEach(b => bookedTimeslots.add(parseInt(b.timeslot_id) || 0));
        }

        const grid = document.getElementById('classesGrid');
        grid.innerHTML = '';

        if(classes.length === 0) {
            grid.innerHTML = '<p class="col-span-3 text-center text-gray-500 py-10">No upcoming classes available.</p>';
            return;
        }

        classes.forEach(c => {
            const timeslotId = parseInt(c.timeslot_id);
            const isBooked = bookedTimeslots.has(timeslotId);
            const spotsLeft = c.capacity - c.enrolled_count;
            
            let statusBadge = '';
            let btnState = '';
            
            if (isBooked) {
                 statusBadge = `<span class="text-green-600 font-medium text-sm flex items-center gap-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    You're booked!
                 </span>`;
                 btnState = `
                    <button disabled class="w-full py-3 bg-green-100 text-green-700 rounded-lg font-bold flex items-center justify-center gap-2 cursor-default border border-green-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Booked
                    </button>`;
            } else if (spotsLeft <= 0) {
                statusBadge = '<span class="text-red-500 font-medium text-sm">Full</span>';
                btnState = `
                    <button disabled class="w-full py-3 bg-gray-200 text-gray-400 rounded-lg font-medium cursor-not-allowed">
                        Waitlist Full
                    </button>`;
            } else if (spotsLeft <= 3) {
                 statusBadge = `<span class="text-orange-500 font-medium text-sm flex items-center gap-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/></svg>
                    Only ${spotsLeft} spot${spotsLeft > 1 ? 's' : ''} left!
                 </span>`;
                 btnState = `
                    <button onclick="bookClass(${c.timeslot_id}, '${c.service_name}')" class="w-full py-3 bg-violet-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        Book Class
                    </button>`;
            } else {
                 statusBadge = `<span class="text-green-600 font-medium text-sm flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    ${spotsLeft} spots left
                 </span>`;
                 btnState = `
                    <button onclick="bookClass(${c.timeslot_id}, '${c.service_name}')" class="w-full py-3 bg-violet-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        Book Class
                    </button>`;
            }
            
            // Format time
            const startTime = new Date(`${c.date}T${c.start_time}`).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            
            const card = `
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <span class="bg-purple-100 text-violet-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                            ${c.service_name}
                        </span>
                        <span class="text-gray-400 text-xs bg-gray-50 px-2 py-1 rounded">60 min</span>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-1">${c.service_name} Session</h3>
                    
                    <div class="flex justify-between items-center mb-4">
                        <p class="text-sm text-gray-500 flex items-center gap-2">
                             <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                             ${c.trainer_name || 'Staff'}
                        </p>
                        <span class="text-xs font-bold bg-green-50 text-green-700 px-2 py-1 rounded-md">
                            $${parseFloat(c.trainer_hourly_rate || 0).toFixed(2)} / hr
                        </span>
                    </div>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex items-center text-gray-600 text-sm">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            ${new Date(c.date).toLocaleDateString(undefined, {weekday: 'short', month: 'short', day: 'numeric', year: 'numeric'})}
                        </div>
                        <div class="flex items-center text-gray-600 text-sm">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            ${startTime}
                        </div>
                         <div class="flex items-center gap-2 mt-2">
                           ${statusBadge}
                        </div>
                    </div>
                    
                    ${btnState}
                </div>
            `;
            grid.innerHTML += card;
        });
        
    } catch (error) {
        console.error('Error:', error);
    }
}

function bookClass(timeslotId, serviceName) {
    modal.show(
        'Confirm Booking',
        `Are you sure you want to book the <b>${serviceName}</b> session?<br><span class="text-xs text-gray-500">This will reserve your spot instantly.</span>`,
        'confirm',
        async () => {
             try {
                const response = await fetch('../../../api/bookings.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({timeslot_id: timeslotId})
                });
                
                const result = await response.json();
                if(result.success) {
                    // Redirect to My Bookings to show flash notification
                    window.location.href = 'mybookings.php';
                } else {
                    modal.show('Booking Failed', result.message || 'Something went wrong.', 'error', () => loadClasses());
                }
            } catch (error) {
                modal.show('Error', 'An unexpected error occurred. Please try again.', 'error');
            }
        }
    );
}

// Initial Load
document.addEventListener('DOMContentLoaded', loadClasses);
</script>
</body>
</html>
