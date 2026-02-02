<?php
require_once __DIR__ . '/DB.php';

class ServiceModel {
    private $db;

    public function __construct() {
        $this->db = DB::connect();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM service WHERE status = 'active'")
                        ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($name, $description, $duration) {
        $gym_id = 1;
        $stmt = $this->db->prepare("INSERT INTO service (gym_id, service_name, description, duration, status) VALUES (?, ?, ?, ?, 'active')");
        return $stmt->execute([$gym_id, $name, $description, $duration]);
    }

    public function update($id, $name, $description, $duration) {
        $stmt = $this->db->prepare("UPDATE service SET service_name = ?, description = ?, duration = ? WHERE service_id = ?");
        return $stmt->execute([$name, $description, $duration, $id]);
    }

    public function delete($id) {
        try {
            $this->db->beginTransaction();

            // 1. Archive Service
            $stmt = $this->db->prepare("UPDATE service SET status = 'archived' WHERE service_id = ?");
            $stmt->execute([$id]);

            // 2. Cancel Future Timeslots
            $stmt = $this->db->prepare("UPDATE timeslot SET status = 'cancelled' WHERE service_id = ? AND date >= CURDATE()");
            $stmt->execute([$id]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
