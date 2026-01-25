<?php
require_once __DIR__ . '/../models/siswa.php';

class SiswaController {

    public function index() {
        header('Content-Type: application/json');
        $model = new Siswa();
        echo json_encode($model->getAll());
    }
}
