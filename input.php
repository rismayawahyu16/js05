<?php
$judul = "Input Data";
require "layout/header.php";

$nama = "";
$nilai = "";
?>

<h1>Form Input Data</h1>

<form method="post">
    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Nilai:</label><br>
    <input type="number" name="nilai" min="0" max="100" required><br><br>

    <button type="submit">Kirim</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $nilai = $_POST["nilai"] ?? "";

    echo "<h3>Hasil Input</h3>";
    echo "<p>Nama: " . e($nama) . "</p>";
    echo "<p>Nilai: " . e($nilai) . "</p>";
}
?>

<?php require "layout/footer.php"; ?>