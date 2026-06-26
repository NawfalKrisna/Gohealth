<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../helpers/flash.php';

class AuthController {

    public function login() {
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function authenticate() {
        global $conn;

        $login    = $_POST['login'];
        $password = $_POST['password'];

        // cari user
        $query = "SELECT * FROM users WHERE email = ? OR username = ?";
        $stmt  = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $login, $login);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);

        // ❌ login gagal
        if (!$user || !password_verify($password, $user['password'])) {
            flash('error', 'Email / Username atau password salah.');
            header("Location: /GoHealth/public/login");
            exit;
        }

        // ✅ login berhasil
        $_SESSION['user'] = [
            'id'       => $user['id'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role']
        ];

        flash('success', 'Login berhasil, selamat datang 👋');
        header("Location: /GoHealth/public/dashboard");
        exit;
    }

    public function logout() {
        session_destroy();
        header("Location: /GoHealth/public/login");
        exit;
    }
}
