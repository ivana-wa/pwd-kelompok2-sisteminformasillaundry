<?php
// Memastikan halaman hanya bisa diakses oleh user yang sudah login
require_once "auth.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>
    <!-- Sesuaikan dengan lokasi file CSS di repo (misal: css/style.css bila ada di folder css) -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Laundry Bersih Kilat</h1></header>
    <nav>
        <a href="pelanggan_data.php">Data Pelanggan</a>
        <!-- Disamakan ke form_pelanggan.php agar tidak 404 -->
        <a href="form_pelanggan.php">Tambah Pelanggan</a>
        <form class="inline" action="logout.php" method="post">
            <button type="submit">Logout</button>
        </form>
    </nav>
    <main>
        <h2>Tambah Pelanggan</h2>
        <!-- Kirim data ke pelanggan_proses.php lewat POST -->
        <form action="pelanggan_proses.php" method="post">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama">

            <label for="no_hp">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp">

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="4"></textarea>

            <button type="submit">Simpan</button>
        </form>
    </main>
    <footer><p>&copy; 2026 Laundry Bersih Kilat</p></footer>
</body>
</html>