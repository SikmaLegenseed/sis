<?php
require_once 'Config/Database.php';
require_once 'Core/App.php';
require_once 'Core/Controller.php';
require_once 'Core/Model.php';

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
