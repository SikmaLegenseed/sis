<?php
class AdminController extends Controller {
    public function dashboard() {
        // Asumsi data akan dikirim nanti, saat ini hanya panggil view
        $this->view('admin/dashboard');
    }
}