
<?php

// Pengaturan keamanan session
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict'
    ]);

    session_start();
}

// Pemeriksaan waktu session: 15 menit
if (
    isset($_SESSION['user_id']) &&
    isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity'] > 900)
) {
    $params = session_get_cookie_params();

    $_SESSION = [];

    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?? 'Strict'
    ]);

    session_destroy();

    header('Location: login.php?timeout=1');
    exit;
}

// Perbarui aktivitas pengguna
if (isset($_SESSION['user_id'])) {
    $_SESSION['last_activity'] = time();
}

// Fungsi untuk mengamankan tampilan teks
if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

// Pemeriksaan apakah pengguna sudah login
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

// Wajib login untuk mengakses halaman
function require_login()
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// Pemeriksaan hak akses berdasarkan role
function require_role($roles)
{
    require_login();

    if (!is_array($roles)) {
        $roles = [$roles];
    }

    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
        http_response_code(403);
        exit('Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}
