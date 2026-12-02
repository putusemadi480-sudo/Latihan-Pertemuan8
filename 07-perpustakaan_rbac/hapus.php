<?php
require_once "config/auth.php";
require_once "config/database.php";
require_role(["admin"]);

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($id && $id > 0) {
    $stmt = $pdo->prepare("DELETE FROM buku WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: index.php?pesan=" . urlencode("Proses hapus selesai."));
exit;
