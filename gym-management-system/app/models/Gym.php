<?php
require_once __DIR__ . '/DB.php';

class GymModel {
    private $pdo;
    private $jsonFile = __DIR__ . '/../../gym_details.json';

    public function __construct() {
        $this->pdo = DB::connect();
    }

    public function getGymInfo() {
        // Fetch DB data
        $stmt = $this->pdo->prepare("SELECT * FROM gym WHERE gym_id = 1 LIMIT 1");
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            // Create default if not exists
            $this->pdo->exec("INSERT INTO gym (gym_id, gym_name, address, city, phone, email) VALUES (1, 'Glow Gym', '456 Oak Ave', 'San Jose', '555-0123', 'contact@glowgym.com')");
            $data = [
                'gym_id' => 1,
                'gym_name' => 'Glow Gym',
                'address' => '456 Oak Ave',
                'city' => 'San Jose',
                'phone' => '555-0123',
                'email' => 'contact@glowgym.com'
            ];
        }

        // Fetch Extra Data from JSON
        $extra = ['description' => '', 'operating_hours' => ''];
        if (file_exists($this->jsonFile)) {
            $json = json_decode(file_get_contents($this->jsonFile), true);
            if ($json) $extra = array_merge($extra, $json);
        }

        return array_merge($data, $extra);
    }

    public function updateGymInfo($data) {
        // Update DB
        $sql = "UPDATE gym SET gym_name = :name, address = :address, city = :city, phone = :phone, email = :email WHERE gym_id = 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':name' => $data['gym_name'],
            ':address' => $data['address'],
            ':city' => $data['city'],
            ':phone' => $data['phone'],
            ':email' => $data['email']
        ]);

        // Update JSON
        $extra = [
            'description' => $data['description'] ?? '',
            'operating_hours' => $data['operating_hours'] ?? ''
        ];
        file_put_contents($this->jsonFile, json_encode($extra));

        return true;
    }
}
