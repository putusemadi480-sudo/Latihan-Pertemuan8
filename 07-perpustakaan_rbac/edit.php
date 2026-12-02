<?php
require_once "config/auth.php";
require_once "config/database.php";
require_role(["admin", "editor"]);

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, judul, penulis, stok FROM buku WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    header("Location: index.php?pesan=" . urlencode("Data buku tidak ditemukan."));
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $stokInput = $_POST["stok"] ?? "";

    if ($judul === "" || $penulis === "" || $stokInput === "" ||
        filter_var($stokInput, FILTER_VALIDATE_INT) === false || (int)$stokInput < 0) {
        $error = "Isi semua data dengan benar. Stok harus berupa angka 0 atau lebih.";
        $item["judul"] = $judul;
        $item["penulis"] = $penulis;
        $item["stok"] = $stokInput;
    } else {
        $update = $pdo->prepare("UPDATE buku SET judul = ?, penulis = ?, stok = ? WHERE id = ?");
        $update->execute([$judul, $penulis, (int)$stokInput, $id]);
        header("Location: index.php?pesan=" . urlencode("Buku berhasil diperbarui."));
        exit;
    }
}

$pageTitle = "Edit Buku";
require "includes/header.php";
?>
<nav><a href="index.php">Kembali ke daftar buku</a> | <a href="logout.php">Logout</a></nav>
<h2>Edit Buku</h2>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="POST">
    <label>Judul Buku</label><br>
    <input type="text" name="judul" value="<?= e($item["judul"]) ?>" required><br>
    <label>Penulis</label><br>
    <input type="text" name="penulis" value="<?= e($item["penulis"]) ?>" required><br>
    <label>Stok</label><br>
    <input type="number" name="stok" min="0" value="<?= e($item["stok"]) ?>" required><br>
    <button type="submit">Simpan Perubahan</button>
</form>
<?php require "includes/footer.php"; ?>
