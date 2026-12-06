<?php
$judul = "Konversi Suhu";
require "layout/header.php";
?>

<?php
$suhu = "";
$jenis = "c_to_f";
$hasil = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $suhu = $_POST["suhu"] ?? "";
    $jenis = $_POST["jenis"] ?? "c_to_f";

    if ($suhu === "" || !is_numeric($suhu)) {
        $hasil = "Masukkan suhu berupa angka.";
    } elseif ($jenis === "c_to_f") {
        $hasil = ($suhu * 9 / 5) + 32;
    } elseif ($jenis === "f_to_c") {
        $hasil = ($suhu - 32) * 5 / 9;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konversi Suhu</title>
</head>
<body>

    <h2>Konversi Suhu</h2>

    <form method="post" action="">
        Masukkan suhu:
        <input type="number" step="any" name="suhu"
        value="<?= htmlspecialchars((string)$suhu) ?>">

        <br><br>

        Pilih konversi:
        <input type="radio" name="jenis" value="c_to_f"
<?= $jenis === "c_to_f" ? "checked" : "" ?>>
Celsius ke Fahrenheit

<br>

<input type="radio" name="jenis" value="f_to_c"
<?= $jenis === "f_to_c" ? "checked" : "" ?>>
Fahrenheit ke Celsius

        <br><br>

        <button type="submit">Konversi</button>
    </form>

    <?php if ($hasil !== ""): ?>
        <h3>Hasil: <?= htmlspecialchars((string)$hasil) ?></h3>
    <?php endif; ?>

</body>
</html>
<?php require "layout/footer.php"; ?>
