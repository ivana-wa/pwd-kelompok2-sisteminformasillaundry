<?php
require_once "auth.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header><h1>Sistem Informasi Laundry</h1></header>
    <nav>
        <a href="pelanggan_data.php">Data Pelanggan</a>
        <a href="pelanggan_form.php">Tambah Pelanggan</a>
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
    <footer><p>Sistem Informasi Laundry</p></footer>
</body>
</html>