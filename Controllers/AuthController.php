<?php
require_once __DIR__ . '/../Models/Users.php';

class AuthController {

    public function login() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([
                'status' => 'error',
                'message' => 'Method not allowed'
            ]);
            return;
        }

        session_start();

        $input = json_decode(file_get_contents("php://input"), true);

        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';

        $userModel = new Users();
        $user = $userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            http_response_code(401);
            echo json_encode([
                'status' => 'error',
                'message' => 'Username atau password salah'
            ]);
            return;
        }

        $_SESSION['user'] = [
            'id_user' => $user['id_user'],
            'role' => $user['role']
        ];

        echo json_encode([
            'status' => 'success',
            'message' => 'Login berhasil',
            'data' => [
                'id_user' => $user['id_user'],
                'role' => $user['role']
            ]
        ]);
    }

    public function logout() {
        header('Content-Type: application/json');
        session_start();
        session_destroy();

        echo json_encode([
            'status' => 'success',
            'message' => 'Logout berhasil'
        ]);
    }
}
