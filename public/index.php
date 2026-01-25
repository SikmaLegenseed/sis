<?php
require_once __DIR__ . '/../app/Controllers/AuthController.php';

$path = $_GET['url'] ?? '';

$auth = new AuthController();

switch ($path) {
    case 'login':
        $auth->login();
        break;

    case 'logout':
        $auth->logout();
        break;

    default:
        echo "API SIS Backend";
}
