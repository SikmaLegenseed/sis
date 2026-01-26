<?php
// app/Core/App.php

class App {
    // Controller Default jika user hanya buka /public/
    protected $controller = 'AdminController'; 
    protected $method = 'dashboard'; 
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        if (isset($url[0]) && file_exists(__DIR__ . '/../Controllers/' . $url[0] . '.php')) {
            $this->controller = $url[0];
            unset($url[0]);
        }

       
        require_once __DIR__ . '/../Controllers/' . $this->controller . '.php';
        
        
        $this->controller = new $this->controller;

       
        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }
        
        $this->params = $url ? array_values($url) : [];
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return []; // Kembalikan array kosong jika tidak ada URL
    }
}