<?php
class PeminjamanBuku extends Model {
    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM peminjaman_buku");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
