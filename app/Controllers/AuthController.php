<?php
class AuthController extends Controller {

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResponse([
                'status' => 'error', 
                'message' => 'Method not allowed'
            ], 405);
        }

        // Jika session belum dimulai di index.php, aktifkan di sini
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $input = json_decode(file_get_contents("php://input"), true);
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';

        // Menggunakan method model() dari Base Controller
        $userModel = $this->model('User'); 
        $user = $userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            return $this->jsonResponse([
                'status' => 'error', 
                'message' => 'Username atau password salah'
            ], 401);
        }

        $_SESSION['user'] = [
            'id_user' => $user['id_user'],
            'role' => $user['role']
        ];

        return $this->jsonResponse([
            'status' => 'success',
            'message' => 'Login berhasil',
            'data' => $_SESSION['user']
        ]);
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();

        return $this->jsonResponse([
            'status' => 'success',
            'message' => 'Logout berhasil'
        ]);
    }

    // Tambahkan fungsi ini di dalam class AuthController

    public function register() {
        // 1. Jika form di-submit (Method POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Tangkap data dari form HTML (menggunakan $_POST)
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'user';

            // Validasi jika ada yang kosong
            if(empty($username) || empty($password)) {
                echo "Username dan Password wajib diisi!";
                return;
            }

            // Panggil Model User
            $userModel = $this->model('User');

            // Simpan ke database (fungsi create ini otomatis mengenkripsi password)
            if ($userModel->create($username, $password, $role)) {
                // Jika berhasil, arahkan ke halaman login
                echo "<script>
                        alert('Registrasi Berhasil! Silakan Login.');
                        window.location.href = '/sis/public/AuthController/login';
                    </script>";
            } else {
                echo "Gagal menyimpan data ke database.";
            }
        } 
        // 2. Jika hanya membuka halaman biasa (Method GET)
        else {
            // Tampilkan halaman HTML register
            $this->view('auth/register');
        }
    }
}