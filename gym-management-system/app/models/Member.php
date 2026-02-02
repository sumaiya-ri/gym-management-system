<?php
require_once __DIR__ . '/DB.php';

class Member {

    private $db;

    public function __construct() {
        $this->db = DB::connect();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProfile($userId) {
        $stmt = $this->db->prepare("SELECT user_id, name, email, phone, address, role FROM users WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($userId, $data) {
        $fields = [];
        $params = [];

        if (!empty($data['name'])) {
            $fields[] = "name = ?";
            $params[] = $data['name'];
        }
        if (!empty($data['phone'])) {
            $fields[] = "phone = ?";
            $params[] = $data['phone'];
        }
        if (!empty($data['address'])) {
            $fields[] = "address = ?";
            $params[] = $data['address'];
        }
        // Email usually shouldn't be changed lightly without verification, but user asked for edit personal details.
        // I will allow it for now as per requirements "member can edit its personal details".
        if (!empty($data['email'])) {
             $fields[] = "email = ?";
             $params[] = $data['email'];
        }
        
        if (empty($fields)) {
            return true; // Nothing to update
        }

        $params[] = $userId;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function create($name, $email, $password, $phone, $address, $role) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$name, $email, $hashedPassword, $phone, $address, $role]);
    }
}

// talks to the database to fetch info