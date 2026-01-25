<?php
class Siswa extends Model {
    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM siswa");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM siswa WHERE id_siswa=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, alamat, status_siswa) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$data['nis'], $data['nama_siswa'], $data['jenis_kelamin'], $data['alamat'], $data['status_siswa']]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE siswa SET nis=?, nama_siswa=?, jenis_kelamin=?, alamat=?, status_siswa=? WHERE id_siswa=?");
        return $stmt->execute([$data['nis'], $data['nama_siswa'], $data['jenis_kelamin'], $data['alamat'], $data['status_siswa'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM siswa WHERE id_siswa=?");
        return $stmt->execute([$id]);
    }
}
