<?php
// Memastikan user sudah login dan koneksi database siap
require_once "auth.php";
require_once "koneksi.php";

// Menolak akses langsung lewat URL (hanya menerima metode POST dari form)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_pelanggan.php");
    exit;
}

// Mengambil dan merapikan input dari form
$nama   = isset($_POST["nama"]) ? trim($_POST["nama"]) : "";
$no_hp  = isset($_POST["no_hp"]) ? trim($_POST["no_hp"]) : "";
$alamat = isset($_POST["alamat"]) ? trim($_POST["alamat"]) : "";

// Validasi sederhana di sisi server
$errors = [];
if ($nama === "") {
    $errors[] = "Nama wajib diisi.";
}
if ($no_hp === "") {
    $errors[] = "Nomor HP wajib diisi.";
} elseif (!ctype_digit($no_hp)) {
    $errors[] = "Nomor HP harus berupa angka.";
}
if ($alamat === "") {
    $errors[] = "Alamat wajib diisi.";
}

$error_db = "";

// Menyimpan data ke tabel pelanggan memakai prepared statement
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

        // Menyimpan pesan error jika eksekusi query gagal
        $error_db = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    } else {
        // Menyimpan pesan error jika prepared statement gagal disiapkan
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
    <!-- Path CSS disamakan dengan form_pelanggan.php -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h2>Data Belum Valid</h2>
        <?php if (!empty($errors)): ?>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err, ENT_QUOTES, "UTF-8"); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="gagal"><?php echo htmlspecialchars($error_db, ENT_QUOTES, "UTF-8"); ?></p>
        <?php endif; ?>
        <p><a href="form_pelanggan.php">Kembali ke form</a></p>
    </main>
</body>
</html>