<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../functions.php";

$judul = $judul ?? "Beranda";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= e($judul) ?> | <?= APP_NAME ?></title>
    <style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: #f4f6f9;
    color: #333;
}

header {
    background: #1B5E20;
    color: white;
    padding: 20px;
}

nav {
    margin-top: 15px;
}

nav a {
    color: white;
    text-decoration: none;
    margin-right: 15px;
    font-weight: bold;
}

nav a:hover {
    color: #A5D6A7;
}

main {
    padding: 25px;
    min-height: 350px;
}

footer {
    background: #1B5E20;
    color: white;
    text-align: center;
    padding: 15px;
}
</style>
</head>
<body>

<header>
    <h2><?= APP_NAME ?></h2>

    <nav>
        <a href="<?= BASE_URL ?>index.php">Beranda</a> |
        <a href="<?= BASE_URL ?>profil.php">Profil</a> |
        <a href="<?= BASE_URL ?>kontak.php">Kontak</a> |
        | <a href="<?= BASE_URL ?>input.php">Input Data</a>
        | <a href="<?= BASE_URL ?>kalkulator.php">Kalkulator</a>
        | <a href="<?= BASE_URL ?>konversi_suhu.php">Konversi Suhu</a>
         | <a href="<?= BASE_URL ?>produk.php">Produk</a>
    </nav>
</header>

<main>