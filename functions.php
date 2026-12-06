<?php
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, "UTF-8");
}

function tanggalIndo(string $tanggal): string
{
    $bulan = [
        1 => "Januari", "Februari", "Maret", "April",
        "Mei", "Juni", "Juli", "Agustus",
        "September", "Oktober", "November", "Desember"
    ];

    $tanggalObjek = new DateTime($tanggal);

    return $tanggalObjek->format("j") . " " .
        $bulan[(int) $tanggalObjek->format("n")] . " " .
        $tanggalObjek->format("Y");
}
function rupiah(int $angka): string
{
    return "Rp " . number_format($angka, 0, ",", ".");
}