<?php
if (!isset($pageTitle)) {
    $pageTitle = "Aplikasi Perpustakaan";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 950px; margin: 30px auto; padding: 0 15px; color: #222; }
        h1 { color: #183b68; }
        nav { background: #eef3f8; padding: 12px; margin-bottom: 20px; }
        nav a { margin-right: 15px; text-decoration: none; color: #164a7b; }
        .info { background: #eef7ee; padding: 10px; margin: 12px 0; }
        .error { background: #fff0f0; padding: 10px; margin: 12px 0; color: #9b1c1c; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 9px; text-align: left; }
        th { background: #e9eff6; }
        input { padding: 8px; width: 100%; max-width: 420px; box-sizing: border-box; margin: 5px 0 12px; }
        button, .btn { background: #1c5b91; color: white; padding: 8px 12px; border: 0; text-decoration: none; cursor: pointer; display: inline-block; }
        .danger { background: #a52a2a; }
        .muted { color: #555; }
        label { font-weight: bold; }
    </style>
</head>
<body>
<h1>Aplikasi Perpustakaan</h1>
