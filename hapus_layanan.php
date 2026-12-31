<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: layanan.php");
    exit;
}

$id_layanan = isset($_POST["id_layanan"]) ? trim($_POST["id_layanan"]) : "";

if (!ctype_digit($id_layanan)) {
    header("Location: layanan.php?status=hapus_gagal");
    exit;
}

$id_int = (int)$id_layanan;
$sql = "DELETE FROM layanan WHERE id_layanan = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id_int);
    mysqli_stmt_execute($stmt);
    $terhapus = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($terhapus > 0) {
        header("Location: layanan.php?status=hapus_sukses");
        exit;
    }
}

header("Location: layanan.php?status=hapus_gagal");
exit;
