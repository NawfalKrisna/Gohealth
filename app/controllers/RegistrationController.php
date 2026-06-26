<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../helpers/flash.php';

class RegistrationController {

    public function store() {
        global $conn;

        session_start();

        // ambil data
        $username = trim($_POST['username']);
        $email    = trim($_POST['email']);
        $password = $_POST['password'];

        // 🔐 VALIDASI PASSWORD
        if (
            strlen($password) < 8 ||
            !preg_match('/[A-Za-z]/', $password) ||
            !preg_match('/[0-9]/', $password)
        ) {
            flash('warning', 'Password minimal 8 karakter dan harus mengandung huruf & angka.');
            header("Location: /GoHealth/public/register");
            exit;
        }

        // 🔎 CEK USERNAME / EMAIL
        $check = mysqli_prepare($conn,
            "SELECT id FROM users WHERE username = ? OR email = ?"
        );
        mysqli_stmt_bind_param($check, "ss", $username, $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            flash('error', 'Username atau email sudah digunakan.');
            header("Location: /GoHealth/public/register");
            exit;
        }

        // 🔐 HASH PASSWORD
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // ➕ INSERT USER
        $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt  = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sss",
            $username,
            $email,
            $hashedPassword
        );
        mysqli_stmt_execute($stmt);

        // ✅ BERHASIL
        flash('success', 'Akun berhasil dibuat. Silakan login.');
        header("Location: /GoHealth/public/login");
        exit;
    }
}
