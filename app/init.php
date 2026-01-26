<?php
// app/init.php

require_once __DIR__ . '/Config/Database.php';

require_once __DIR__ . '/Core/App.php';
require_once __DIR__ . '/Controllers/Controller.php';
require_once __DIR__ . '/Models/Model.php';

spl_autoload_register(function ($class) {
    // Daftar folder tempat mencari class
    $paths = [
        __DIR__ . '/Controllers/',
        __DIR__ . '/Models/'
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});