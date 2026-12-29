<?php
// pastikan user sudah login dan koneksi database siap
require_once "auth.php";
require_once "koneksi.php";

// ambil status notifikasi dari URL bila ada
$status = isset($_GET["status"]) ? $_GET["status"] : "";

// ambil data pelanggan dari yang terbaru
$sql = "SELECT id, nama, no_hp, alamat FROM pelanggan ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header><h1>Sistem Informasi Laundry</h1></header>
    <nav>
        <a href="pelanggan_data.php">Data Pelanggan</a>
        <a href="form_pelanggan.php">Tambah Pelanggan</a>
    </nav>
    <main>
        <h2>Data Pelanggan</h2>
        <?php if (!$hasil): ?>
            <p class="gagal">Query gagal: <?php echo htmlspecialchars(mysqli_error($koneksi)); ?></p>
        <?php elseif (mysqli_num_rows($hasil) === 0): ?>
            <p>Belum ada data pelanggan.</p>
        <?php endif; ?>
    </main>
    <footer><p>Sistem Informasi Laundry</p></footer>
</body>
</html>
<?php mysqli_close($koneksi); ?>