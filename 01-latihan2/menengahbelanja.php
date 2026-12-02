
<?php
session_start();

// Membuat keranjang jika belum tersedia
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Memproses produk yang ditambahkan
if (isset($_POST['tambah'])) {
    $id = trim($_POST['id_produk']);
    $nama = trim($_POST['nama_produk']);
    $harga = (int) $_POST['harga'];
    $jumlah = (int) $_POST['jumlah'];

    if ($id !== '' && $nama !== '' && $harga > 0 && $jumlah > 0) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['jumlah'] += $jumlah;
        } else {
            $_SESSION['cart'][$id] = [
                'id_produk' => $id,
                'nama' => $nama,
                'harga' => $harga,
                'jumlah' => $jumlah
            ];
        }

        $pesan = "Produk berhasil ditambahkan!";
    } else {
        $pesan = "Data produk tidak valid!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
</head>
<body>

    <h2>Tambah Produk</h2>

    <?php if (isset($pesan)) : ?>
        <p><?php echo htmlspecialchars($pesan); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>ID Produk:</label><br>
        <input type="text" name="id_produk" required><br><br>

        <label>Nama Produk:</label><br>
        <input type="text" name="nama_produk" required><br><br>

        <label>Harga:</label><br>
        <input type="number" name="harga" min="1" required><br><br>

        <label>Jumlah:</label><br>
        <input type="number" name="jumlah" min="1" required><br><br>

        <button type="submit" name="tambah">
            Tambah ke Keranjang
        </button>
    </form>

    <br>
    <a href="cart.php">Lihat Keranjang Belanja</a>

</body>
</html>
