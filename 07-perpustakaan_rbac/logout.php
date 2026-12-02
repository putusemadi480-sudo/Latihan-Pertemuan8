
<?php
require_once __DIR__ . '/config/auth.php';

// Ambil pengaturan cookie session
$params = session_get_cookie_params();

// Hapus cookie session
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => $params['path'],
    'domain' => $params['domain'],
    'secure' => $params['secure'],
    'httponly' => $params['httponly'],
    'samesite' => $params['samesite'] ?? 'Strict'
]);

// Hapus semua data session
$_SESSION = [];

// Hancurkan session
session_destroy();

// Kembali ke halaman login
header('Location: login.php');
exit;
