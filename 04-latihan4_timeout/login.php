
<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";

if (isset($_GET['status'])) {
    if ($_GET['status'] == "timeout") {
        $pesan = "Sesi Anda berakhir.";
    } elseif ($_GET['status'] == "fingerprint") {
        $pesan = "Sesi dihentikan karena User-Agent berubah.";
    } elseif ($_GET['status'] == "error") {
        $pesan = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <h2>Login Sistem</h2>

    <?php if ($pesan != "") : ?>
        <p style="color:red;">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <form action="proses_login.php" method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

</body>
</html>
