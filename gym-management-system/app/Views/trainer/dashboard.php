<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'trainer') {
    header('Location: ../../../public/login.php');
    exit;
}

require_once __DIR__ . '/../../helpers.php';
require_once __DIR__ . '/../../models/ClassModel.php';
$classModel = new ClassModel();
$userId = $_SESSION['user']['user_id'];
$trainerName = $_SESSION['user']['name'] ?? 'Trainer';

// Fetch real trainer_id
$db = DB::connect();
$stmt = $db->prepare("SELECT trainer_id FROM trainer WHERE user_id = ?");
$stmt->execute([$userId]);
$realTrainerId = $stmt->fetchColumn();

$classes = $classModel->getClassesByTrainer($userId);
$stats = $classModel->getTrainerStats($userId);

// Get initials for avatar
$initials = strtoupper(substr($trainerName, 0, 2));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Dashboard - GlowGym</title>
    <link href="../../../dist/output.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 font-['Outfit'] text-gray-600">

    <!-- Header -->
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-pink-500 to-violet-500 flex items-center justify-center text-white font-bold text-lg">G</div>
                <span class="text-xl font-bold text-gray-900">Trainer Dashboard</span>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-900"><?php echo esc($trainerName); ?></p>
                    <p class="text-xs text-gray-500">Premium Trainer</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-500 to-violet-500 flex items-center justify-center text-white font-bold">
                    <?php echo $initials; ?>
                </div>
                <!-- Logout -->
                <a href="../../../public/logout.php" class="text-sm text-gray-400 hover:text-pink-500">Logout</a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">
        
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
                <span class="block sm:inline font-medium"><?php echo esc($flash['message']); ?></span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <!-- Left Sidebar: Profile -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Profile Card -->
                <div class="bg-white rounded-3xl p-8 text-center shadow-sm border border-gray-100">
                    <div class="w-24 h-24 rounded-full bg-gradient-to-r from-pink-500 to-violet-500 flex items-center justify-center text-white font-bold text-3xl mx-auto mb-4 shadow-lg shadow-pink-100">
                        <?php echo esc($initials); ?>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900"><?php echo esc($trainerName); ?></h2>
                    <p class="text-sm text-gray-500 mb-6">Certified Instructor </p>
                    
                    <div class="flex justify-center gap-2 mb-8">
                        <span class="px-3 py-1 bg-purple-50 text-purple-600 rounded-full text-xs font-bold uppercase tracking-wide">
                            <?php echo esc($stats['expertise']); ?>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 border-t border-gray-100 pt-6">
                        <div>
                            <span class="block text-2xl font-bold text-gray-900">4.9</span>
                            <span class="text-xs text-gray-400 uppercase tracking-wider">Rating</span>
                        </div>
                        <div>
                            <span class="block text-2xl font-bold text-gray-900">850+</span>
                            <span class="text-xs text-gray-400 uppercase tracking-wider">Sessions</span>
                        </div>
                    </div>
                </div>

                <!-- Promo Card -->
                <div class="bg-gradient-to-br from-violet-600 to-indigo-700 rounded-3xl p-8 text-white relative overflow-hidden shadow-lg">
                     <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 blur-2xl"></div>
                     <h3 class="text-xl font-bold mb-2 relative z-10">Grow your expertise</h3>
                     <p class="text-indigo-100 text-sm mb-6 relative z-10">New certification courses available next month.</p>
                     <button class="bg-white text-indigo-700 px-4 py-2 rounded-lg text-sm font-bold shadow-md hover:bg-gray-50 transition relative z-10">Explore Courses</button>
                </div>
            </div>

            <!-- Right Content: Stats & Schedule -->
            <div class="lg:col-span-3 space-y-8">
                
                <!-- Stats Row -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">UPCOMING CLASSES</p>
                        <p class="text-4xl font-extrabold text-violet-500"><?php echo $stats['upcoming']; ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">ACTIVE STUDENTS</p>
                        <p class="text-4xl font-extrabold text-violet-500"><?php echo $stats['students']; ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Expertise Areas</p>
                        <p class="text-4xl font-extrabold text-violet-500">1</p>
                    </div>
                </div>

                <!-- Schedule Section -->
                <div>
                    <div class="flex justify-between items-end mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">My Schedule</h2>
                        <a href="#" class="text-pink-500 font-medium hover:underline text-sm">View Calendar</a>
                    </div>

                    <div class="space-y-4">
                        <?php if (empty($classes)): ?>
                            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center">
                                <p class="text-gray-500">No upcoming classes scheduled.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($classes as $class): 
                                $percent = ($class['capacity'] > 0) ? round(($class['enrolled_count'] / $class['capacity']) * 100) : 0;
                                $dateObj = new DateTime($class['date']);
                                $startObj = new DateTime($class['start_time']);
                                $endObj = new DateTime($class['end_time']);
                            ?>
                            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                                    <div class="flex-1">
                                        <div class="flex justify-between items-start mb-2">
                                            <h3 class="text-xl font-bold text-gray-900"><?php echo esc($class['service_name']); ?></h3>
                                            <div class="text-right md:hidden">
                                                <span class="block text-2xl font-bold text-violet-500"><?php echo $dateObj->format('d'); ?></span>
                                                <span class="text-xs font-bold text-gray-400 uppercase"><?php echo $dateObj->format('M D'); ?></span>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-2 text-gray-500 text-sm mb-4">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <?php echo $startObj->format('H:i'); ?> - <?php echo $endObj->format('H:i'); ?> (60 min)
                                        </div>

                                        <!-- Enrollment -->
                                        <div class="mb-1 flex justify-between text-xs font-medium">
                                            <span class="text-gray-500">Enrollment</span>
                                            <span class="text-gray-900"><?php echo $class['enrolled_count']; ?>/<?php echo $class['capacity']; ?></span>
                                        </div>
                                        <div class="w-full bg-gray-100 rounded-full h-2">
                                            <div class="bg-pink-300 h-2 rounded-full" style="width: <?php echo $percent; ?>%"></div>
                                        </div>
                                        <div class="text-right mt-1">
                                            <span class="text-xs text-violet-500 font-bold"><?php echo $percent; ?>% Capacity</span>
                                        </div>
                                    </div>

                                    <!-- Date Badge (Desktop) -->
                                    <div class="hidden md:block text-center px-4 border-l border-gray-100">
                                        <span class="block text-3xl font-extrabold text-violet-500"><?php echo $dateObj->format('d'); ?></span>
                                        <span class="text-xs font-bold text-gray-400 uppercase"><?php echo $dateObj->format('M D'); ?></span>
                                    </div>

                                    <!-- Actions -->
                                    <div class="flex flex-col gap-2 min-w-[140px]">
                                        <button onclick="openEditModal(<?php echo $class['timeslot_id']; ?>, <?php echo $class['service_id']; ?>, '<?php echo $class['date']; ?>', '<?php echo $class['start_time']; ?>', '<?php echo $class['end_time']; ?>')" class="w-full bg-pink-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm hover:bg-pink-500 transition">
                                            Edit Time
                                        </button>
                                        <button onclick="cancelClass(<?php echo $class['timeslot_id']; ?>)" class="w-full bg-white text-red-500 border border-red-100 px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-50 transition">
                                            Cancel Class
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeEditModal()"></div>
        <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md relative z-10 transition-transform">
            <h3 class="text-xl font-bold text-gray-900 mb-6">Update Class Schedule</h3>
            <form id="editForm" onsubmit="handleEdit(event)">
                <input type="hidden" id="editClassId" name="id">
                <input type="hidden" id="editServiceId" name="service_id">
                <input type="hidden" name="trainer_id" value="<?php echo $realTrainerId; ?>">
                <input type="hidden" id="editCapacity" name="capacity" value="20"> <!-- Default capacity, or fetch if needed -->
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Date</label>
                        <input type="date" id="editDate" name="date" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Start Time</label>
                            <input type="time" id="editStartTime" name="start_time" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:outline-none">
                        </div>
                        <div>
                             <label class="block text-sm font-bold text-gray-700 mb-1">End Time</label>
                             <input type="time" id="editEndTime" name="end_time" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:outline-none">
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <button type="button" onclick="closeEditModal()" class="flex-1 px-4 py-2 bg-gray-100 text-gray-600 font-bold rounded-lg hover:bg-gray-200">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-gradient-to-r from-pink-500 to-violet-500 text-white font-bold rounded-lg hover:shadow-lg">Update</button>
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
                <button id="cancelConfirmBtn" class="flex-1 py-2.5 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition" onclick="document.getElementById('confirmModal').classList.add('hidden')">Cancel</button>
                <button id="confirmBtn" class="flex-1 py-2.5 bg-red-500 text-white font-bold rounded-lg hover:bg-red-600 transition">Confirm</button>
            </div>
        </div>
    </div>

    <!-- Custom Notification Container -->
    <div id="notification-container" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-[70] w-full max-w-md px-4 pointer-events-none"></div>

    <script>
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

        function confirmAction(message, onConfirm) {
            document.getElementById('confirmMessage').innerText = message;
            const modal = document.getElementById('confirmModal');
            const btn = document.getElementById('confirmBtn');
            const cancelBtn = document.getElementById('cancelConfirmBtn');

            // Clean up old listeners to prevent stacking
            const newBtn = btn.cloneNode(true);
            btn.parentNode.replaceChild(newBtn, btn);
            
            // Re-attach cancel just in case (though inline onclick works)
            const newCancel = cancelBtn.cloneNode(true);
            cancelBtn.parentNode.replaceChild(newCancel, cancelBtn);

            newBtn.addEventListener('click', () => {
                modal.classList.add('hidden');
                onConfirm();
            });
            
            newCancel.addEventListener('click', () => modal.classList.add('hidden'));

            modal.classList.remove('hidden');
        }

        function cancelClass(id) {
            confirmAction('Are you sure you want to CANCEL this class? This will notify all enrolled students.', () => {
                fetch(`../../../api/classes.php?id=${id}`, { method: 'DELETE' })
                .then(res => res.json())
                .then(data => {
                    if(data.message && data.message.toLowerCase().includes('success')) {
                        showNotification(data.message, 'success');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showNotification(data.message || 'Error cancelling class', 'error');
                    }
                })
                .catch(err => showNotification('Error cancelling class', 'error'));
            });
        }

        function openEditModal(id, serviceId, date, start, end) {
            document.getElementById('editClassId').value = id;
            document.getElementById('editServiceId').value = serviceId;
            document.getElementById('editDate').value = date;
            document.getElementById('editStartTime').value = start.substring(0, 5); // Trim seconds
            document.getElementById('editEndTime').value = end.substring(0, 5);
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function handleEdit(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());
            
            fetch('../../../api/classes.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(data => {
                if(data.message && (data.message.toLowerCase().includes('success') || data.message.includes('successfully'))) {
                    showNotification(data.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showNotification(data.message || 'Error updating class', 'error');
                }
            })
            .catch(err => showNotification('Error updating class', 'error'));
        }
    </script>
</body>
</html>
