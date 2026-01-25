<?php
class PengembalianBuku extends Model {
    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM pengembalian_buku");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
