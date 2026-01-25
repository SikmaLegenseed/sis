<?php
// app/Models/User.php

class User extends Model {

    // Mencari user berdasarkan username (untuk Login)
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM user WHERE username = :username LIMIT 1");
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Menambah user baru (untuk Register / Admin)
    public function create($username, $password, $role) {
        // Enkripsi password sebelum masuk ke database
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            "INSERT INTO user (username, password, role, status_akun)
             VALUES (?, ?, ?, 'aktif')"
        );

        // Eksekusi query dengan array PDO
        return $stmt->execute([$username, $hash, $role]);
    }
}