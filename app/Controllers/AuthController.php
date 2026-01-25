<?php
require_once __DIR__ . '/../Models/User.php';

class AuthController {
    private $user;

    public function __construct() {
        session_start();
        $this->user = new User();
    }

    public function login() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $data = $this->user->findByUsername($username);

        if (!$data || !password_verify($password, $data['password'])) {
            http_response_code(401);
            echo "Login gagal";
            return;
        }

        $_SESSION['user'] = [
            'id'   => $data['id_user'],
            'role' => $data['role']
        ];

        echo "Login berhasil sebagai " . $data['role'];
    }

    public function logout() {
        session_destroy();
        echo "Logout berhasil";
    }
}
