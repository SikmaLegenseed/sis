<?php
require_once __DIR__ . '/../Config/Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function findByUsername($username) {
        $stmt = $this->db->prepare(
            "SELECT * FROM user WHERE username = ?"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function create($username, $password, $role) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            "INSERT INTO user (username, password, role, status_akun)
             VALUES (?, ?, ?, 'aktif')"
        );
        $stmt->bind_param("sss", $username, $hash, $role);

        return $stmt->execute();
    }
}
