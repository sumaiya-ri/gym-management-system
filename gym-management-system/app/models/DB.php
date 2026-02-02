<?php
class DB {
    private static $instance = null;

    public static function connect() {
        if (!self::$instance) {
            try {
                self::$instance = new PDO("mysql:host=localhost;dbname=gym_db", "root", "");
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("DB Connection failed: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
