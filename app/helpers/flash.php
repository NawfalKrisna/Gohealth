<?php

function flash($type, $message) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['flash'] = [
        'type' => $type,     // error | success | warning | info
        'message' => $message
    ];
}
