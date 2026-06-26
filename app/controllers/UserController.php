<?php
class UserController {

    public function dashboard() {
        if (!isset($_SESSION['user'])) {
            header("Location: /GoHealth/public/login");
            exit;
        }

        require_once __DIR__ . '/../views/user/dashboard.php';
    }

}
