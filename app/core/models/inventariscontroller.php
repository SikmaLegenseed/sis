<?php
class InventarisController extends Controller {
    public function index() {
        $model = $this->model('Inventaris');
        $data['inventaris'] = $model->getAll();
        $this->view('admin/inventaris', $data);
    }
}
