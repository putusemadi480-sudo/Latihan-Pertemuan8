<?php
require_once "config/auth.php";
require_once "config/database.php";

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["last_activity"] = time();
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}

$pageTitle = "Login";
require "includes/header.php";
?>
<h2>Login Pengguna</h2>
<?php if (isset($_GET["timeout"])): ?>
    <p class="error">Sesi Anda berakhir karena tidak ada aktivitas selama 15 menit. Silakan login kembali.</p>
<?php endif; ?>
<?php if ($error !== ""): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="POST" action="login.php">
    <label>Username</label><br>
    <input type="text" name="username" required autocomplete="username"><br>
    <label>Password</label><br>
    <input type="password" name="password" required autocomplete="current-password"><br>
    <button type="submit">Login</button>
</form>
<p class="muted">Akun pengujian: admin/admin123, editor/editor123, viewer/viewer123.</p>
<?php require "includes/footer.php"; ?>
