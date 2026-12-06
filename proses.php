
<?php
$nama = $_POST["nama"];
$nilai = $_POST["nilai"];

if ($nilai >= 75) {
    $status = "Lulus";
} else {
    $status = "Tidak lulus";
}

echo "Halo " . htmlspecialchars($nama, ENT_QUOTES, "UTF-8") . ", status Anda: " . $status;
?>

