<?php
class User extends Model {
    public function getByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM user WHERE username=?");
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
