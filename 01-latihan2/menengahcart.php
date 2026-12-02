
<?php
session_start();

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Isi Keranjang</title>
</head>
<body>

    <h2>Keranjang Belanja</h2>

    <?php if (empty($cart)) : ?>

        <p>Keranjang belanja masih kosong.</p>

    <?php else : ?>

        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID Produk</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>

            <?php foreach ($cart as $produk) : ?>
                <?php
                $subtotal = $produk['harga'] * $produk['jumlah'];
                $total += $subtotal;
                ?>

                <tr>
                    <td><?php echo htmlspecialchars($produk['id_produk']); ?></td>
                    <td><?php echo htmlspecialchars($produk['nama']); ?></td>
                    <td>Rp<?php echo number_format($produk['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $produk['jumlah']; ?></td>
                    <td>Rp<?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>

        </table>

        <h3>
            Total Harga: Rp<?php echo number_format($total, 0, ',', '.'); ?>
        </h3>

    <?php endif; ?>

    <a href="belanja.php">Tambah Produk</a>

</body>
</html>
