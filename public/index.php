<?php
require_once dirname(__DIR__) . '/app/init.php';

$url = $_GET['url'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($url) {
    case 'login':
        (new AuthController())->login();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    default:
        header('Content-Type: application/json');
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'message' => 'Endpoint tidak ditemukan'
        ]);
        break;
    case 'siswa':
    (new SiswaController())->index();
    break;

    case 'siswa/store':
        (new SiswaController())->store();
        break;

    case 'siswa/show':
        (new SiswaController())->show();
        break;

    case 'siswa/update':
        (new SiswaController())->update();
        break;

    case 'siswa/delete':
        (new SiswaController())->delete();
        break;

}
