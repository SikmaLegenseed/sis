<?php
require_once 'Config/Database.php';
require_once 'Core/models/app.php';
require_once 'Core/models/Controller.php';
require_once 'Core/models/Model.php';

spl_autoload_register(function ($class) {
    $paths = [
        '../Controllers/',
        '../Models/'
    ];

    foreach ($paths as $path) {
        if (file_exists($path . $class . '.php')) {
            require_once $path . $class . '.php';
            return;
        }
    }
});
