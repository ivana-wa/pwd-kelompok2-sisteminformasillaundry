<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_layanan.php");
    exit;
}

$nama_layanan = isset($_POST["nama_layanan"]) ? trim($_POST["nama_layanan"]) : "";
$harga = isset($_POST["harga"]) ? trim($_POST["harga"]) : "";

if (empty($nama_layanan) || !ctype_digit($harga) || (int)$harga <= 0) {
    header("Location: form_layanan.php?status=gagal");
    exit;
}

$harga_int = (int)$harga;
$sql = "INSERT INTO layanan (nama_layanan, harga) VALUES (?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "si", $nama_layanan, $harga_int);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: layanan.php?status=tambah_sukses");
    exit;
}

header("Location: form_layanan.php?status=gagal");
exit;
