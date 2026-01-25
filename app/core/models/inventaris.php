<?php
class Inventaris extends Model {
    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM inventaris");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
