
<?php
session_start();

// Memeriksa login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Memeriksa fingerprint User-Agent
$user_agent = hash(
    'sha256',
    $_SERVER['HTTP_USER_AGENT'] ?? ''
);

if (!hash_equals($_SESSION['user_agent'], $user_agent)) {
    session_unset();
    session_destroy();

    header("Location: login.php?status=fingerprint");
    exit;
}

// Memeriksa idle timeout 2 menit
if (time() - $_SESSION['last_activity'] > 120) {
    session_unset();
    session_destroy();

    header("Location: login.php?status=timeout");
    exit;
}

// Memperbarui waktu aktivitas
$_SESSION['last_activity'] = time();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

    <h2>Dashboard</h2>

    <p>
        Selamat datang,
        <?= htmlspecialchars($_SESSION['username']) ?>!
    </p>

    <p>Status: Anda berhasil login.</p>

    <p>Idle timeout: 2 menit.</p>

    <p>Fingerprint User-Agent berhasil diperiksa.</p>

    <a href="dashboard.php">Periksa Aktivitas</a><br><br>

    <a href="logout.php">Logout</a>

</body>
</html>
