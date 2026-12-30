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

$id     = isset($_POST["id_pelanggan"]) ? (int) $_POST["id_pelanggan"] : 0;
$nama   = isset($_POST["nama"]) ? trim($_POST["nama"]) : "";
$no_hp  = isset($_POST["no_hp"]) ? trim($_POST["no_hp"]) : "";
$alamat = isset($_POST["alamat"]) ? trim($_POST["alamat"]) : "";

$errors = [];
if ($id <= 0) {
    $errors[] = "ID pelanggan tidak valid.";
}
if ($nama === "") {
    $errors[] = "Nama wajib diisi.";
}
if ($no_hp === "") {
    $errors[] = "Nomor HP wajib diisi.";
} elseif (!preg_match("/^[0-9]+$/", $no_hp)) {
    $errors[] = "Nomor HP harus berupa angka.";
}
if ($alamat === "") {
    $errors[] = "Alamat wajib diisi.";
}

$pesan_error = "";

if (empty($errors)) {
    $sql = "UPDATE pelanggan SET nama = ?, no_hp = ?, alamat = ? WHERE id_pelanggan = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssi", $nama, $no_hp, $alamat, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: pelanggan_data.php?status=diupdate");
            exit;
        }

        $pesan_error = mysqli_error($koneksi);
        mysqli_stmt_close($stmt);
    } else {
        $pesan_error = mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gagal Update Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Laundry Bersih Kilat</h1></header>
    <main>
        <h2>Perubahan Belum Berhasil Disimpan</h2>

        <?php if (!empty($errors)): ?>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="gagal">Gagal memperbarui data: <?php echo htmlspecialchars($pesan_error); ?></p>
        <?php endif; ?>

        <p><a href="pelanggan_edit.php?id_pelanggan=<?php echo $id; ?>">Kembali ke form edit</a></p>
    </main>
    <footer><p>&copy; 2026 Laundry Bersih Kilat</p></footer>
</body>
</html>