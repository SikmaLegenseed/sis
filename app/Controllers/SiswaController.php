<?php
// app/Controllers/SiswaController.php

class SiswaController extends Controller {
    public function index() {
        $model = $this->model('Siswa');
        $this->jsonResponse($model->getAll());
    }
}