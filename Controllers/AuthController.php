<?php
include_once __DIR__ . "/../app/Config/Database.php";
include_once __DIR__ . "/../models/User.php";

class AuthController {
    private $user;

    public function __construct() {
        $db = new Database();
        $conn = $db->getConnection();
        $this->user = new User($conn);
    }

    // LOGIN
    public function login() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $row = $this->user->findByUsernamePassword($username, $password);

            if ($row) {
                if ($row['status_akun'] !== 'aktif') {
                    echo "❌ Akun nonaktif!";
                    return;
                }

                session_start();
                $_SESSION['username'] = $row['username'];
                $_SESSION['role']     = $row['role'];

                echo "✅ Login berhasil sebagai " . $row['role'];
            } else {
                echo "❌ Username atau password salah!";
            }
        }
    }

    // REGISTER
    public function register() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $role     = $_POST['role'];

            if ($this->user->findByUsername($username)) {
                echo "❌ Username sudah dipakai!";
            } else {
                if ($this->user->create($username, $password, $role)) {
                    echo "✅ Register berhasil!";
                } else {
                    echo "❌ Register gagal!";
                }
            }
        }
    }

    // LOGOUT
    public function logout() {
        session_start();
        session_destroy();
        header("Location: /sis/views/auth/login.php");
        exit;
    }
}

// Routing sederhana
$auth = new AuthController();
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'login') {
        $auth->login();
    } elseif ($_GET['action'] == 'register') {
        $auth->register();
    } elseif ($_GET['action'] == 'logout') {
        $auth->logout();
    }
}