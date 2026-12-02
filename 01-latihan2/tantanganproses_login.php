
<?php
session_start();

// Mengambil data login
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Memeriksa username dan password
if ($username === 'admin' && $password === '12345') {

    echo "Login berhasil! Selamat datang, admin.";

} else {

    // Menyimpan pesan error sementara
    $_SESSION['flash'] = "Login gagal! Username atau password salah.";

    // Kembali ke halaman login
    header("Location: login.php");
    exit;
}
?>
