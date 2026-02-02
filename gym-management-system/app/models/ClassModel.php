<?php
require_once __DIR__ . '/DB.php';

class ClassModel {
    private $db;

    public function __construct() {
        $this->db = DB::connect();
    }

    public function getAll() {
        // Fetch up to 5 upcoming active classes
        // Prefer explicit trainer assignment, fallback to service trainer
        $stmt = $this->db->query("
            SELECT ts.timeslot_id, ts.service_id, ts.date, ts.start_time, ts.end_time, ts.capacity,
                   COALESCE(s.service_name, 'Unknown Service') as service_name,
                   COALESCE(
                        (SELECT name FROM users WHERE user_id = (SELECT user_id FROM trainer WHERE trainer_id = ts.trainer_id)), 
                        (SELECT u.name FROM users u JOIN trainer t ON t.user_id = u.user_id WHERE t.service_id = s.service_id LIMIT 1),
                        'Unknown'
                   ) as trainer_name,
                   COALESCE(
                        (SELECT hourly_rate FROM trainer WHERE trainer_id = ts.trainer_id),
                        (SELECT t.hourly_rate FROM trainer t WHERE t.service_id = s.service_id LIMIT 1),
                        0.00
                   ) as trainer_hourly_rate,
                   (SELECT COUNT(*) FROM booking b WHERE b.timeslot_id = ts.timeslot_id AND b.status = 'booked') as enrolled_count
            FROM timeslot ts
            LEFT JOIN service s ON ts.service_id = s.service_id
            WHERE ts.date >= CURDATE() AND ts.status = 'active'
            ORDER BY ts.date ASC, ts.start_time ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($service_id, $trainer_id, $date, $start, $end, $capacity) {
        $gym_id = 1;
        $trainer_id = !empty($trainer_id) ? $trainer_id : null;
        $stmt = $this->db->prepare("INSERT INTO timeslot (gym_id, service_id, trainer_id, date, start_time, end_time, capacity, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')");
        return $stmt->execute([$gym_id, $service_id, $trainer_id, $date, $start, $end, $capacity]);
    }

    public function update($id, $service_id, $trainer_id, $date, $start, $end, $capacity) {
        $trainer_id = !empty($trainer_id) ? $trainer_id : null;
        $stmt = $this->db->prepare("UPDATE timeslot SET service_id = ?, trainer_id = ?, date = ?, start_time = ?, end_time = ?, capacity = ? WHERE timeslot_id = ?");
        return $stmt->execute([$service_id, $trainer_id, $date, $start, $end, $capacity, $id]);
    }

    public function getClassesByTrainer($user_id) {
        $stmt = $this->db->prepare("SELECT trainer_id, service_id FROM trainer WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $trainer = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$trainer) return [];
        $trainer_id = $trainer['trainer_id'];
        $service_id = $trainer['service_id'];

        $stmt = $this->db->prepare("
            SELECT ts.timeslot_id, ts.service_id, ts.date, ts.start_time, ts.end_time, ts.capacity,
                   COALESCE(s.service_name, 'Unknown Service') as service_name,
                   (SELECT COUNT(*) FROM booking b WHERE b.timeslot_id = ts.timeslot_id AND b.status = 'booked') as enrolled_count
            FROM timeslot ts
            LEFT JOIN service s ON ts.service_id = s.service_id
            WHERE ts.trainer_id = ?
            AND ts.date >= CURDATE() AND ts.status = 'active'
            ORDER BY ts.date ASC, ts.start_time ASC
        ");
        $stmt->execute([$trainer_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTrainerStats($user_id) {
        $stats = [
            'upcoming' => 0,
            'students' => 0,
            'expertise' => 'General'
        ];

        // Get trainer_id first
        $stmt = $this->db->prepare("SELECT trainer_id, service_id FROM trainer WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $trainer = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$trainer) return $stats;
        $trainer_id = $trainer['trainer_id'];
        $service_id = $trainer['service_id'];

        // Upcoming classes count (using trainer_id OR service match)
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM timeslot WHERE (trainer_id = ? OR (trainer_id IS NULL AND service_id = ?)) AND date >= CURDATE() AND status = 'active'");
        $stmt->execute([$trainer_id, $service_id]);
        $stats['upcoming'] = $stmt->fetchColumn();

        // Active students (total bookings for this trainer's classes)
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT b.user_id) FROM booking b
            JOIN timeslot ts ON b.timeslot_id = ts.timeslot_id
            WHERE ts.trainer_id = ? AND b.status = 'booked'
        ");
        $stmt->execute([$trainer_id]);
        $stats['students'] = $stmt->fetchColumn();
        
        // Expertise (Service Name)
        $stmt = $this->db->prepare("SELECT service_name FROM service WHERE service_id = ?");
        $stmt->execute([$trainer['service_id']]);
        $expertise = $stmt->fetchColumn();
        if($expertise) $stats['expertise'] = $expertise;

        return $stats;
    }

    public function delete($id) {
        try {
            $this->db->beginTransaction();

            // 1. Cancel Timeslot
            $stmt = $this->db->prepare("UPDATE timeslot SET status = 'cancelled' WHERE timeslot_id = ?");
            $stmt->execute([$id]);

            // 2. Cancel Bookings
            $stmt = $this->db->prepare("UPDATE booking SET status = 'cancelled' WHERE timeslot_id = ?");
            $stmt->execute([$id]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function isTimeSlotAvailable($service_id, $date, $start, $end, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM timeslot 
                WHERE service_id = ? 
                AND date = ? 
                AND status = 'active'
                AND ((start_time < ? AND end_time > ?))";
        
        $params = [$service_id, $date, $end, $start];

        if ($excludeId) {
            $sql .= " AND timeslot_id != ?";
            $params[] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() == 0;
    }
}
