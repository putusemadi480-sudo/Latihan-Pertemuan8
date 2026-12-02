
<?php
require_once "config.php";

if (!isset($_SESSION['username'], $_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

$username = htmlspecialchars($_SESSION['username']);
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda</title>
</head>
<body>

    <h2>Selamat Datang di Beranda</h2>

    <p>Username: <?php echo $username; ?></p>
    <p>Role: <?php echo ucfirst($role); ?></p>

    <?php if ($role === 'admin') : ?>
        <a href="admin.php">Halaman Admin</a>
        <br><br>

    <?php elseif ($role === 'editor') : ?>
        <a href="editor.php">Halaman Editor</a>
        <br><br>

    <?php endif; ?>

    <a href="logout.php">Logout</a>

</body>
</html>
