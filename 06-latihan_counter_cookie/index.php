
<?php
$pesan = "";
$jumlahLogin = isset($_COOKIE['jumlah_login']) ? (int) $_COOKIE['jumlah_login'] : 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "12345") {
        $jumlahLogin++;

        setcookie("jumlah_login", $jumlahLogin, time() + (30 * 24 * 60 * 60), "/");

        $_COOKIE['jumlah_login'] = $jumlahLogin;
        $pesan = "Login berhasil!";
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Counter</title>
</head>
<body>

    <h2>Aplikasi Penghitung Jumlah Login</h2>

    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p><?php echo htmlspecialchars($pesan); ?></p>

    <h3>Jumlah Login: <?php echo $jumlahLogin; ?></h3>

</body>
</html>
