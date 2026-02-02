<?php
require_once __DIR__ . '/DB.php';

class Booking {
    private $db;

    public function __construct() {
        $this->db = DB::connect();
    }

    // Create a new booking
    public function create($userId, $timeslotId) {
        // 1. Check if already booked
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM booking WHERE user_id = ? AND timeslot_id = ? AND status = 'booked'");
        $stmt->execute([$userId, $timeslotId]);
        if ($stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'You have already booked this class.'];
        }

        // 2. Check capacity & Fetch Details
        $stmt = $this->db->prepare("
            SELECT ts.service_id, ts.capacity, ts.date, ts.start_time, s.service_name,
                   (SELECT COUNT(*) FROM booking WHERE timeslot_id = ts.timeslot_id AND status = 'booked') as current_bookings 
            FROM timeslot ts
            JOIN service s ON ts.service_id = s.service_id
            WHERE ts.timeslot_id = ?
        ");
        $stmt->execute([$timeslotId]);
        $slot = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$slot) {
            error_log("Booking Error: Class not found for timeslot ID $timeslotId");
            return ['success' => false, 'message' => 'Class not found.'];
        }

        if ($slot['current_bookings'] >= $slot['capacity']) {
            return ['success' => false, 'message' => 'Class is full.'];
        }

        // 3. Create Booking
        try {
            $stmt = $this->db->prepare("INSERT INTO booking (user_id, service_id, timeslot_id, booking_date, status) VALUES (?, ?, ?, CURDATE(), 'booked')");
            if ($stmt->execute([$userId, $slot['service_id'], $timeslotId])) {
                return [
                    'success' => true, 
                    'message' => 'Class booked successfully!',
                    'details' => [
                        'class_name' => $slot['service_name'],
                        'date' => $slot['date'],
                        'time' => $slot['start_time']
                    ]
                ];
            }
        } catch (PDOException $e) {
             error_log("Booking SQL Error: " . $e->getMessage());
             return ['success' => false, 'message' => 'Database error during booking.'];
        }

        return ['success' => false, 'message' => 'Failed to book class.'];
    }

    // Get bookings for a specific user
    public function getByUser($userId) {
        $stmt = $this->db->prepare("
            SELECT b.booking_id, b.status, b.booking_date, b.timeslot_id,
                   ts.date as class_date, ts.start_time, ts.end_time,
                   s.service_name,
                   COALESCE(
                        (SELECT name FROM users WHERE user_id = (SELECT user_id FROM trainer WHERE trainer_id = ts.trainer_id)), 
                        (SELECT u.name FROM users u JOIN trainer t ON t.user_id = u.user_id WHERE t.service_id = s.service_id AND t.status = 'active' LIMIT 1),
                        'Unknown'
                   ) as trainer_name
            FROM booking b
            JOIN timeslot ts ON b.timeslot_id = ts.timeslot_id
            JOIN service s ON ts.service_id = s.service_id
            LEFT JOIN trainer tr ON ts.trainer_id = tr.trainer_id
            LEFT JOIN users u ON tr.user_id = u.user_id
            WHERE b.user_id = ?
            AND ts.status = 'active'
            AND (u.status = 'active' OR ts.trainer_id IS NULL)
            ORDER BY ts.date ASC, ts.start_time ASC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cancel a booking
    public function cancel($bookingId, $userId) {
        // Verify ownership & Fetch Details
        $stmt = $this->db->prepare("
            SELECT b.status, s.service_name, ts.date, ts.start_time 
            FROM booking b
            JOIN timeslot ts ON b.timeslot_id = ts.timeslot_id
            JOIN service s ON ts.service_id = s.service_id
            WHERE b.booking_id = ? AND b.user_id = ?
        ");
        $stmt->execute([$bookingId, $userId]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            return ['success' => false, 'message' => 'Booking not found.'];
        }

        if ($booking['status'] === 'cancelled') {
             return ['success' => false, 'message' => 'Booking is already cancelled.'];
        }

        // Update status to cancelled
        $stmt = $this->db->prepare("UPDATE booking SET status = 'cancelled' WHERE booking_id = ?");
        if ($stmt->execute([$bookingId])) {
            return [
                'success' => true, 
                'message' => 'Booking cancelled successfully.',
                'details' => [
                    'class_name' => $booking['service_name'],
                    'date' => $booking['date'],
                    'time' => $booking['start_time']
                ]
            ];
        }
        
        return ['success' => false, 'message' => 'Failed to cancel booking.'];
    }
}
