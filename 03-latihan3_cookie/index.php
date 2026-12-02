
<?php
// Mengatur tema
if (isset($_POST['tema'])) {
    setcookie("tema", $_POST['tema'], time() + (30 * 24 * 60 * 60), "/");
    header("Location: index.php");
    exit;
}

// Menghapus cookie tema
if (isset($_POST['reset'])) {
    setcookie("tema", "", time() - 3600, "/");
    header("Location: index.php");
    exit;
}

// Menyimpan nama pengunjung
if (isset($_POST['nama'])) {
    $nama = trim($_POST['nama']);
    setcookie("nama", $nama, time() + (30 * 24 * 60 * 60), "/");
    header("Location: index.php");
    exit;
}

// Menyimpan persetujuan
if (isset($_POST['setuju'])) {
    setcookie("consent", "yes", time() + (365 * 24 * 60 * 60), "/");
    header("Location: index.php");
    exit;
}

$tema = $_COOKIE['tema'] ?? 'terang';
$nama = $_COOKIE['nama'] ?? '';
$consent = $_COOKIE['consent'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan Operasi Cookie</title>
    <style>
        body {
            font-family: Arial;
            background: <?= $tema == 'gelap' ? '#222' : '#f2f2f2' ?>;
            color: <?= $tema == 'gelap' ? 'white' : 'black' ?>;
            padding: 30px;
        }

        .box {
            background: <?= $tema == 'gelap' ? '#444' : 'white' ?>;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        button {
            padding: 8px 15px;
            cursor: pointer;
        }

        .banner {
            background: #ffe69c;
            color: #333;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <h2>Latihan 3: Operasi Cookie</h2>

    <div class="box">
        <h3>1. Pilihan Tema</h3>

        <form method="POST">
            <button name="tema" value="terang">Tema Terang</button>
            <button name="tema" value="gelap">Tema Gelap</button>
            <button name="reset" value="1">Reset Tema</button>
        </form>

        <p>Tema saat ini: <?= htmlspecialchars($tema) ?></p>
    </div>

    <div class="box">
        <h3>2. Sapaan Pengunjung</h3>

        <?php if ($nama != '') : ?>
            <p>
                Selamat datang kembali,
                <?= htmlspecialchars($nama) ?>!
            </p>
        <?php else : ?>
            <form method="POST">
                <label>Masukkan nama:</label><br><br>
                <input type="text" name="nama" required>
                <button type="submit">Simpan Nama</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="box">
        <h3>3. Banner Persetujuan</h3>

        <?php if ($consent != 'yes') : ?>
            <div class="banner">
                <p>Website ini menggunakan cookie untuk menyimpan pilihan Anda.</p>

                <form method="POST">
                    <button name="setuju" value="1">Setuju</button>
                </form>
            </div>
        <?php else : ?>
            <p>Terima kasih, Anda telah menyetujui penggunaan cookie.</p>
        <?php endif; ?>
    </div>

    <a href="halaman2.php">Buka Halaman 2</a>

</body>
</html>
