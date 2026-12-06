<?php
$judul = "Kalkulator";
require "layout/header.php";
?>

<?php
$hasil = "";
$error = "";
$angka1 = "";
$angka2 = "";
$operator = "+";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $angka1 = $_POST["angka1"] ?? "";
    $angka2 = $_POST["angka2"] ?? "";
    $operator = $_POST["operator"] ?? "+";

    if ($angka1 === "" || $angka2 === "" ||
        !is_numeric($angka1) || !is_numeric($angka2)) {
        $error = "Kedua input harus diisi dengan angka.";
    } elseif (!in_array($operator, ["+", "-", "*", "/"])) {
        $error = "Operator tidak valid.";
    } elseif ($operator === "/" && (float)$angka2 == 0) {
        $error = "Tidak boleh membagi dengan nol.";
    } else {
        switch ($operator) {
            case "+":
                $hasil = $angka1 + $angka2;
                break;
            case "-":
                $hasil = $angka1 - $angka2;
                break;
            case "*":
                $hasil = $angka1 * $angka2;
                break;
            case "/":
                $hasil = $angka1 / $angka2;
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator</title>
</head>
<body>

    <h2>Kalkulator Sederhana</h2>

    <form method="post" action="">
        Angka pertama:
        <input type="number" step="any" name="angka1"
        value="<?= htmlspecialchars((string)$angka1) ?>">
        <br><br>

        Angka kedua:
        <input type="number" step="any" name="angka2"
        value="<?= htmlspecialchars((string)$angka2) ?>">
        <br><br>

        Pilih operator:
        <select name="operator">
            <option value="+" <?= $operator === "+" ? "selected" : "" ?>>+</option>
            <option value="-" <?= $operator === "-" ? "selected" : "" ?>>-</option>
            <option value="*" <?= $operator === "*" ? "selected" : "" ?>>×</option>
            <option value="/" <?= $operator === "/" ? "selected" : "" ?>>÷</option>
        </select>
        <br><br>

        <button type="submit">Hitung</button>
    </form>

    <?php if ($error !== ""): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($hasil !== ""): ?>
        <h3>Hasil: <?= $hasil ?></h3>
    <?php endif; ?>

</body>
</html>
<?php require "layout/footer.php"; ?>
