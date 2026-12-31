<?php
// Memastikan user sudah login dan koneksi database tersedia
require_once "auth.php";
require_once "koneksi.php";

// Tolak akses langsung selain POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    mysqli_close($koneksi);
    header("Location: pelanggan_data.php");
    exit;
}

$id = isset($_POST["id_pelanggan"]) ? (int) $_POST["id_pelanggan"] : 0;
if ($id <= 0) {
    mysqli_close($koneksi);
    header("Location: pelanggan_data.php?status=tidak_ditemukan");
    exit;
}

$sql = "DELETE FROM pelanggan WHERE id_pelanggan = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    mysqli_close($koneksi);
    header("Location: pelanggan_data.php?status=gagal_hapus");
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    $terhapus = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);

    if ($terhapus > 0) {
        header("Location: pelanggan_data.php?status=dihapus");
    } else {
        header("Location: pelanggan_data.php?status=tidak_ditemukan");
    }
    exit;
}

$kode_error = mysqli_errno($koneksi);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

// Kode 1451: gagal hapus karena masih direferensikan foreign key (misalnya transaksi)
if ($kode_error === 1451) {
    header("Location: pelanggan_data.php?status=dipakai_transaksi");
    exit;
}

header("Location: pelanggan_data.php?status=gagal_hapus");
exit;