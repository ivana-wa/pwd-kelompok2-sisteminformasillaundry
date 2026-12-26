<?php
require_once "auth.php";
require_once "koneksi.php";

// Tolak akses langsung lewat URL
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_pelanggan.php");
    exit;
}

// Ambil dan bersihkan input dari form
$nama   = isset($_POST["nama"]) ? trim($_POST["nama"]) : "";
$no_hp  = isset($_POST["no_hp"]) ? trim($_POST["no_hp"]) : "";
$alamat = isset($_POST["alamat"]) ? trim($_POST["alamat"]) : "";

// Validasi sederhana di sisi server
$errors = [];
if (empty($nama)) {
    $errors[] = "Nama wajib diisi.";
}
if (empty($no_hp)) {
    $errors[] = "Nomor HP wajib diisi.";
} elseif (!ctype_digit($no_hp)) {
    $errors[] = "Nomor HP harus berupa angka.";
}
if (empty($alamat)) {
    $errors[] = "Alamat wajib diisi.";
}

$error_db = "";

if (empty($errors)) {
    $sql = "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $nama, $no_hp, $alamat);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: pelanggan_data.php?status=sukses");
            exit;
        }
        $error_db = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $error_db = mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Gagal Simpan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h2>Data Belum Valid</h2>
        <?php if (!empty($errors)): ?>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="gagal"><?php echo htmlspecialchars($error_db); ?></p>
        <?php endif; ?>
        <p><a href="form_pelanggan.php">Kembali ke form</a></p>
    </main>
</body>
</html>