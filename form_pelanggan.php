<?php
// Memastikan halaman hanya bisa diakses oleh user yang sudah login
require_once "auth.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Laundry Bersih Kilat</h1></header>
    <nav>
        <a href="pelanggan_data.php">Data Pelanggan</a>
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
            <input type="text" id="nama" name="nama" maxlength="100" required>

            <label for="no_hp">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp" maxlength="25" required>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="4" required></textarea>

            <button type="submit">Simpan</button>
        </form>
    </main>
    <footer><p>&copy; 2026 Laundry Bersih Kilat</p></footer>
</body>
</html>