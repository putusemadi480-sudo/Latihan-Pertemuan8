
<?php
require_once "config.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] !== 'editor') {
    header("Location: beranda.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Editor</title>
</head>
<body>

    <h2>Halaman Editor</h2>

    <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

    <p>Anda berhasil mengakses halaman khusus Editor.</p>

    <a href="beranda.php">Kembali ke Beranda</a>
    <br><br>

    <a href="logout.php">Logout</a>

</body>
</html>
