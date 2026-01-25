<?php
class User {
    private $conn;
    private $table = "user";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function findByUsernamePassword($username, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " 
                                      WHERE username = :username AND password = :password");
        $stmt->execute(['username' => $username, 'password' => $password]);
        return $stmt->fetch();
    }

    public function findByUsername($username) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE username = :username");
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }

    public function create($username, $password, $role) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " 
                                      (username, password, role, status_akun) 
                                      VALUES (:username, :password, :role, 'aktif')");
        return $stmt->execute([
            'username' => $username,
            'password' => $password,
            'role' => $role
        ]);
    }
}