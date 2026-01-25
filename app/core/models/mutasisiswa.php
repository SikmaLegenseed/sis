<?php
class MutasiSiswa extends Model {
    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM mutasi_siswa");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
