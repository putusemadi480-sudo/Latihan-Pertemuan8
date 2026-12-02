
<?php
$tema = $_COOKIE['tema'] ?? 'terang';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman 2</title>
    <style>
        body {
            font-family: Arial;
            padding: 30px;
            background: <?= $tema == 'gelap' ? '#222' : '#f2f2f2' ?>;
            color: <?= $tema == 'gelap' ? 'white' : 'black' ?>;
        }
    </style>
</head>
<body>

    <h2>Halaman 2</h2>

    <p>
        Tema halaman ini mengikuti pilihan tema
        yang disimpan dalam cookie.
    </p>

    <p>Tema saat ini: <?= htmlspecialchars($tema) ?></p>

    <a href="index.php">Kembali ke Halaman Utama</a>

</body>
</html>
