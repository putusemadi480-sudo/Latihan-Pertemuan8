<?php
require_once "config/auth.php";
require_once "config/database.php";
require_login();

$stmt = $pdo->query("SELECT id, judul, penulis, stok FROM buku ORDER BY id DESC");
$buku = $stmt->fetchAll();

$pageTitle = "Daftar Buku";
require "includes/header.php";
?>
<nav>
    <strong><?= e($_SESSION["username"]) ?></strong>
    (Role: <?= e($_SESSION["role"]) ?>)
    | <a href="index.php">Daftar Buku</a>
    <?php if (in_array($_SESSION["role"], ["admin", "editor"], true)): ?>
        <a href="tambah.php">Tambah Buku</a>
    <?php endif; ?>
    <a href="logout.php">Logout</a>
</nav>

<h2>Daftar Buku</h2>
<?php if (isset($_GET["pesan"])): ?>
    <p class="info"><?= e($_GET["pesan"]) ?></p>
<?php endif; ?>

<table>
    <tr>
        <th>No.</th><th>Judul Buku</th><th>Penulis</th><th>Stok</th><th>Aksi</th>
    </tr>
    <?php if (!$buku): ?>
        <tr><td colspan="5">Belum ada data buku.</td></tr>
    <?php else: ?>
        <?php foreach ($buku as $i => $item): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($item["judul"]) ?></td>
                <td><?= e($item["penulis"]) ?></td>
                <td><?= e($item["stok"]) ?></td>
                <td>
                    <?php if (in_array($_SESSION["role"], ["admin", "editor"], true)): ?>
                        <a href="edit.php?id=<?= (int)$item["id"] ?>">Edit</a>
                    <?php endif; ?>
                    <?php if ($_SESSION["role"] === "admin"): ?>
                        | <a href="hapus.php?id=<?= (int)$item["id"] ?>" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                    <?php endif; ?>
                    <?php if ($_SESSION["role"] === "viewer"): ?>
                        <span class="muted">Hanya melihat</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>
<?php require "includes/footer.php"; ?>
