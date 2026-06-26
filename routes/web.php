<?php

require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/RegistrationController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/UserController.php';

$url = $_GET['url'] ?? '/';

switch ($url) {
    case '/':
    case '/login':
        (new AuthController)->login();
        break;

    case '/login/process':
        (new AuthController)->authenticate();
        break;

    case '/register':
        (new RegistrationController)->index();
        break;

    case '/register/store':
        (new RegistrationController)->store();
        break;

    case '/dashboard':
        if (!isset($_SESSION['user'])) {
            header("Location: /login");
            exit;
        }

        if ($_SESSION['user']['role'] === 'admin') {
            (new AdminController)->index();
        } else {
            (new UserController)->index();
        }
        break;
}
