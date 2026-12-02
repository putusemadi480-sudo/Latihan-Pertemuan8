
<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username == "admin" && $password == "admin123") {

    session_regenerate_id(true);

    $_SESSION['username'] = $username;

    // Menyimpan hash User-Agent
    $_SESSION['user_agent'] = hash(
        'sha256',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    );

    // Mencatat waktu aktivitas
    $_SESSION['last_activity'] = time();

    header("Location: dashboard.php");
    exit;

} else {
    header("Location: login.php?status=error");
    exit;
}
?>
