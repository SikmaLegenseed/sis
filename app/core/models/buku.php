<?php
class Buku extends Model {
    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM buku");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
