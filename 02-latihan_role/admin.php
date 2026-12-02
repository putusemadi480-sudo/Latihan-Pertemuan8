
<?php
require_once "config.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: beranda.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin</title>
</head>
<body>

    <h2>Halaman Admin</h2>

    <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

    <p>Anda berhasil mengakses halaman khusus Admin.</p>

    <a href="beranda.php">Kembali ke Beranda</a>
    <br><br>

    <a href="logout.php">Logout</a>

</body>
</html>
