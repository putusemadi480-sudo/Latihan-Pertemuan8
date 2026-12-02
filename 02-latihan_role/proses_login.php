
<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$sql = "SELECT * FROM users WHERE username = :username LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute(['username' => $username]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && $password === $user['password']) {

    session_regenerate_id(true);

    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    header("Location: beranda.php");
    exit;

} else {

    $_SESSION['error'] = "Username atau password salah!";

    header("Location: login.php");
    exit;
}
?>
