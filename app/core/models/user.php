<?php
require_once __DIR__ . '/../Core/model.php';

class Users extends Model {

    public function findByUsername($username) {
        $stmt = $this->db->prepare(
            "SELECT * FROM user WHERE username = :username LIMIT 1"
        );
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
