<?php
$judul = "Produk";
require "layout/header.php";

$produk = require "data/produk.php";
?>

<h1>Daftar Produk</h1>

<?php foreach ($produk as $item): ?>
    <div>
        <h3><?= e($item["nama"]) ?></h3>
        <p>Harga: <?= rupiah($item["harga"]) ?></p>
        <p>Stok: <?= e($item["stok"]) ?></p>
    <div style="background:white; padding:20px; margin:15px 0; border-radius:10px; box-shadow:0 2px 5px #ccc;">
<?php endforeach; ?>

<?php require "layout/footer.php"; ?>