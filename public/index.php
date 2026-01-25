<?php
// public/index.php

// 1. Memulai Session (Wajib untuk Login)
if (!session_id()) {
    session_start();
}

// 2. Memanggil Bootstrap (Semua file app/ diload di sini)
require_once dirname(__DIR__) . '/app/init.php';

// 3. Menjalankan Router Otomatis
// Baris inilah yang akan membaca URL dan memanggil Controller yang tepat
$app = new App();