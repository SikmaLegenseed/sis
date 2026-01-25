<?php
class SiswaController extends Controller {
    public function index() {
        $model = $this->model('Siswa');
        $data['siswa'] = $model->getAll();
        $this->view('admin/siswa', $data);
    }

    public function detail($id) {
        $model = $this->model('Siswa');
        $data['siswa'] = $model->getById($id);
        $this->view('siswa/profil', $data);
    }

    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = $this->model('Siswa');
            $model->create($_POST);
            header('Location: /SiswaController/index');
        }
    }

    public function delete($id) {
        $model = $this->model('Siswa');
        $model->delete($id);
        header('Location: /SiswaController/index');
    }
}
