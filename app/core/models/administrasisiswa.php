<?php
class AdministrasiSiswa extends Model {
    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM administrasi_siswa");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
