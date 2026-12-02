
<?php
// Pengaturan keamanan session
ini_set('session.use_strict_mode', 1);

$isSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isSecure,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

$pesan = "";

// Password demo dalam bentuk hash
$passwordHash = password_hash("Admin#2026", PASSWORD_DEFAULT);

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        $username === "admin" &&
        password_verify($password, $passwordHash)
    ) {
        session_regenerate_id(true);

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'admin';

        header("Location: index.php");
        exit;

    } else {
        $pesan = "Username atau password salah!";
    }
}

// Nama pengunjung
$nama = $_GET['nama'] ?? ($_SESSION['username'] ?? '');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Audit Keamanan</title>
</head>
<body>

    <h2>Latihan 5: Audit Keamanan</h2>

    <?php if (!isset($_SESSION['login'])) : ?>

        <h3>Login Sistem</h3>

        <p style="color:red;">
            <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <form method="POST">
            <label>Username:</label><br>
            <input type="text" name="username" required><br><br>

            <label>Password:</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit">Login</button>
        </form>

    <?php else : ?>

        <h3>Dashboard</h3>

        <p>
            Halo,
            <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>!
        </p>

        <p>Status: Login berhasil.</p>

        <p>
            Role:
            <?= htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <a href="logout.php">Logout</a>

    <?php endif; ?>

</body>
</html>
