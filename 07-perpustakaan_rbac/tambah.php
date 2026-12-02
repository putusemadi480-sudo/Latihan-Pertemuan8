<?php
require_once "config/auth.php";
require_once "config/database.php";
require_role(["admin", "editor"]);

$error = "";
$judul = "";
$penulis = "";
$stok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $stokInput = $_POST["stok"] ?? "";

    if ($judul === "" || $penulis === "" || $stokInput === "" ||
        filter_var($stokInput, FILTER_VALIDATE_INT) === false || (int)$stokInput < 0) {
        $error = "Isi semua data dengan benar. Stok harus berupa angka 0 atau lebih.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO buku (judul, penulis, stok) VALUES (?, ?, ?)");
        $stmt->execute([$judul, $penulis, (int)$stokInput]);
        header("Location: index.php?pesan=" . urlencode("Buku berhasil ditambahkan."));
        exit;
    }
}

$pageTitle = "Tambah Buku";
require "includes/header.php";
?>
<nav><a href="index.php">Kembali ke daftar buku</a> | <a href="logout.php">Logout</a></nav>
<h2>Tambah Buku</h2>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="POST">
    <label>Judul Buku</label><br>
    <input type="text" name="judul" value="<?= e($judul) ?>" required><br>
    <label>Penulis</label><br>
    <input type="text" name="penulis" value="<?= e($penulis) ?>" required><br>
    <label>Stok</label><br>
    <input type="number" name="stok" min="0" value="<?= e($stok) ?>" required><br>
    <button type="submit">Simpan</button>
</form>
<?php require "includes/footer.php"; ?>
