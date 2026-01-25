<?php
class Controller {
    
    public function model($model) {
        require_once __DIR__ . "/../Models/$model.php";
        return new $model();
    }

    
    public function view($view, $data = []) {
        require_once __DIR__ . "/../Views/$view.php";
    }

    
    public function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}