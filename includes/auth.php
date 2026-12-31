<?php
require_once __DIR__ . '/helpers.php';

// Protege as telas internas: exige login antes de qualquer saída.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (empty($_SESSION['usuario_id']) && empty($_SESSION['usuario'])) {
    header("Location: ../../index.php");
    exit;
}

csrf_token();
