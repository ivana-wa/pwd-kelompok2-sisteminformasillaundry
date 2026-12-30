<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: layanan.php");
    exit;
}

$id_layanan = isset($_POST["id_layanan"]) ? trim($_POST["id_layanan"]) : "";
$nama_layanan = isset($_POST["nama_layanan"]) ? trim($_POST["nama_layanan"]) : "";
$harga = isset($_POST["harga"]) ? trim($_POST["harga"]) : "";

if (!ctype_digit($id_layanan) || empty($nama_layanan) || !ctype_digit($harga) || (int)$harga <= 0) {
    header("Location: edit_layanan.php?id=" . urlencode($id_layanan) . "&status=gagal");
    exit;
}

$id_int = (int)$id_layanan;
$harga_int = (int)$harga;
$sql = "UPDATE layanan SET nama_layanan = ?, harga = ? WHERE id_layanan = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sii", $nama_layanan, $harga_int, $id_int);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: layanan.php?status=edit_sukses");
    exit;
}

header("Location: edit_layanan.php?id=" . urlencode($id_layanan) . "&status=gagal");
exit;
