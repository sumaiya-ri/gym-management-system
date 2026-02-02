<?php
require_once __DIR__ . '/DB.php';

class TrainerModel {
    private $db;

    public function __construct() {
        $this->db = DB::connect();
    }

    public function getAll() {
        return $this->db->query("
            SELECT t.*, u.name, u.email, u.phone, u.address, u.role 
            FROM trainer t
            JOIN users u ON t.user_id = u.user_id
            WHERE u.role = 'trainer' AND u.status = 'active' AND t.status = 'active'
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function emailExists($email) {
        $stmt = $this->db->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }

    public function create($name, $email, $password, $phone, $address, $specialty, $hourly_rate, $service_id) {
        try {
            $this->db->beginTransaction();
            
            $gym_id = 1;
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // 1. Create User (No gym_id)
            $stmt = $this->db->prepare("INSERT INTO users (name, email, password, phone, address, role, status) VALUES (?, ?, ?, ?, ?, 'trainer', 'active')");
            $stmt->execute([$name, $email, $hashed_password, $phone, $address]);
            $user_id = $this->db->lastInsertId();

            // 2. Create Trainer Profile (Has gym_id and specialization)
            $stmt = $this->db->prepare("INSERT INTO trainer (gym_id, user_id, service_id, specialization, hourly_rate, status) VALUES (?, ?, ?, ?, ?, 'active')");
            $stmt->execute([$gym_id, $user_id, $service_id, $specialty, $hourly_rate]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return $e->getMessage();
        }
    }

    public function update($id, $name, $email, $phone, $address, $specialty, $hourly_rate) {
        try {
            $this->db->beginTransaction();

            // Get user_id
            $stmt = $this->db->prepare("SELECT user_id FROM trainer WHERE trainer_id = ?");
            $stmt->execute([$id]);
            $trainer = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$trainer) throw new Exception("Trainer not found");

            // Update User
            $stmt = $this->db->prepare("UPDATE users SET name = ?, email = ?, phone = ?, address = ? WHERE user_id = ?");
            $stmt->execute([$name, $email, $phone, $address, $trainer['user_id']]);

            // Update Trainer (specialization)
            $stmt = $this->db->prepare("UPDATE trainer SET specialization = ?, hourly_rate = ? WHERE trainer_id = ?");
            $stmt->execute([$specialty, $hourly_rate, $id]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return $e->getMessage();
        }
    }

    public function delete($trainer_id) {
        try {
            $this->db->beginTransaction();

            // Get user_id and service_id
            $stmt = $this->db->prepare("SELECT user_id, service_id FROM trainer WHERE trainer_id = ?");
            $stmt->execute([$trainer_id]);
            $trainer = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$trainer) {
                throw new Exception("Trainer not found");
            }

            // 1. Archive User
            $stmt = $this->db->prepare("UPDATE users SET status = 'archived' WHERE user_id = ?");
            $stmt->execute([$trainer['user_id']]);

            // 2. Archive Trainer
            $stmt = $this->db->prepare("UPDATE trainer SET status = 'archived' WHERE trainer_id = ?");
            $stmt->execute([$trainer_id]);

            // 3. Cancel Future Classes (Timeslots) for this service
            // Assumption: Trainer is solely responsible for this service's classes
            $stmt = $this->db->prepare("UPDATE timeslot SET status = 'cancelled' WHERE service_id = ? AND date >= CURDATE()");
            $stmt->execute([$trainer['service_id']]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return $e->getMessage();
        }
    }
}
