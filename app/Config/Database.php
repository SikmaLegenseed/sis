<?php
class Database {
    private static $instance = null;
    private $conn;

    private $host = "localhost";
    private $db   = "db_sis";
    private $user = "root";
    private $pass = "";

    private function __construct() {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->db
        );

        if ($this->conn->connect_error) {
            die("Database Error: " . $this->conn->connect_error);
        }
    }

    public static function connect() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }
}
