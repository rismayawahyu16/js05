
<?php
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

$prodiList = [
    "TI" => "Teknik Informatika",
    "SI" => "Sistem Informasi",
    "MI" => "Manajemen Informatika"
];

$errors = [];
$data = [
    "nama" => "",
    "email" => "",
    "umur" => "",
    "prodi" => ""
];

$sukses = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["nama"] = trim($_POST["nama"] ?? "");
    $data["email"] = trim($_POST["email"] ?? "");
    $data["umur"] = trim($_POST["umur"] ?? "");
    $data["prodi"] = $_POST["prodi"] ?? "";

    if ($data["nama"] === "") {
        $errors["nama"] = "Nama wajib diisi.";
    } elseif (mb_strlen($data["nama"]) < 3) {
        $errors["nama"] = "Nama minimal 3 karakter.";
    }

    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Format email tidak valid.";
    }

    $umur = filter_var(
        $data["umur"],
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 15, "max_range" => 60]]
    );

    if ($umur === false) {
        $errors["umur"] = "Umur harus bilangan bulat 15 sampai 60.";
    }

    if (!array_key_exists($data["prodi"], $prodiList)) {
        $errors["prodi"] = "Pilih program studi.";
    }

    if (!isset($_POST["setuju"])) {
        $errors["setuju"] = "Anda harus menyetujui syarat.";
    }

    $sukses = count($errors) === 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran</title>
    <style>
        .error {
            color: #c62828;
            font-size: .9em;
        }
        label {
            display: block;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<h2>Form Pendaftaran Workshop</h2>

<?php if ($sukses): ?>
<p>Terima kasih, <strong><?= e($data["nama"]) ?></strong>. Pendaftaran berhasil.</p>
<?php endif; ?>

<form method="post" action="">

    <label>Nama
        <input type="text" name="nama" value="<?= e($data["nama"]) ?>">
    </label>
    <span class="error"><?= $errors["nama"] ?? "" ?></span>

    <label>Email
        <input type="text" name="email" value="<?= e($data["email"]) ?>">
    </label>
    <span class="error"><?= $errors["email"] ?? "" ?></span>

    <label>Umur
        <input type="text" name="umur" value="<?= e($data["umur"]) ?>">
    </label>
    <span class="error"><?= $errors["umur"] ?? "" ?></span>

    <label>Prodi
        <select name="prodi">
            <option value="">-- pilih --</option>
            <?php foreach ($prodiList as $kode => $label): ?>
                <option value="<?= $kode ?>" <?= $data["prodi"] === $kode ? "selected" : "" ?>>
                    <?= $label ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <span class="error"><?= $errors["prodi"] ?? "" ?></span>

    <label>
        <input type="checkbox" name="setuju">
        Saya menyetujui syarat dan ketentuan
    </label>
    <span class="error"><?= $errors["setuju"] ?? "" ?></span>

    <p><button type="submit">Daftar</button></p>

</form>

</body>
</html>
