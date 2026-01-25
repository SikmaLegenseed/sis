<?php
class PerpustakaanController extends Controller {
    public function index() {
        $model = $this->model('Buku');
        $data['buku'] = $model->getAll();
        $this->view('admin/perpustakaan', $data);
    }
}
