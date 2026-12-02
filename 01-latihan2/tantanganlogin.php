
<?php
session_start();

// Mengambil pesan flash dan langsung menghapusnya
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <h2>Halaman Login</h2>

    <?php if ($flash !== null) : ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($flash); ?>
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
