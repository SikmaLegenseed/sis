<?php
// app/Core/App.php

class App {
    // Controller Default jika user hanya buka /public/
    protected $controller = 'AdminController'; 
    protected $method = 'dashboard'; 
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // 1. Cek apakah Controller yang diminta ada di URL
        // PERBAIKAN: Menggunakan __DIR__ . '/../Controllers/'
        if (isset($url[0]) && file_exists(__DIR__ . '/../Controllers/' . $url[0] . '.php')) {
            $this->controller = $url[0];
            unset($url[0]);
        }

        // 2. Panggil File Controller-nya
        // PERBAIKAN: Menggunakan __DIR__ . '/../Controllers/'
        require_once __DIR__ . '/../Controllers/' . $this->controller . '.php';
        
        // Buat objek dari Controller tersebut
        $this->controller = new $this->controller;

        // 3. Cek apakah ada Method/Fungsi yang diminta di URL (contoh: /siswa/index)
        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        // 4. Siapkan parameter jika ada (contoh: /siswa/edit/5)
        $this->params = $url ? array_values($url) : [];

        // 5. Jalankan Controller dan Method-nya
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return []; // Kembalikan array kosong jika tidak ada URL
    }
}