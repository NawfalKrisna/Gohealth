<?php
session_start();

// load controller
require_once __DIR__ . '/../app/controllers/UserController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/RegistrationController.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// HOME
if ($path === '/GoHealth/public/' || $path === '/GoHealth/public') {
    require_once __DIR__ . '/../app/views/home/index.php';
}

// LOGIN
elseif ($path === '/GoHealth/public/login') {
    (new AuthController)->login();
}

// LOGIN PROCESS
elseif ($path === '/GoHealth/public/login/process') {
    (new AuthController)->authenticate();
}

// REGISTER
elseif ($path === '/GoHealth/public/register') {
    require_once __DIR__ . '/../app/views/auth/register.php';
}

// DASHBOARD
elseif ($path === '/GoHealth/public/dashboard') {

    if (!isset($_SESSION['user'])) {
        header("Location: /GoHealth/public/login");
        exit;
    }

    if ($_SESSION['user']['role'] === 'admin') {
        (new AdminController)->dashboard();
    } else {
        (new UserController)->dashboard();
    }
}

// LOGOUT
elseif ($path === '/GoHealth/public/logout') {
    (new AuthController)->logout();
}

elseif ($path === '/GoHealth/public/register/process') {
    (new RegistrationController)->store();
}

// 404
else {
    echo "404 - Halaman tidak ditemukan";
}
