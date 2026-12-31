<?php
// Memastikan user sudah login dan koneksi database tersedia
require_once "auth.php";
require_once "koneksi.php";

// Mengambil id_pelanggan dari URL dan memastikan berupa angka bulat positif
$id = isset($_GET["id_pelanggan"]) ? (int) $_GET["id_pelanggan"] : 0;
if ($id <= 0) {
    mysqli_close($koneksi);
    header("Location: pelanggan_data.php?status=tidak_ditemukan");
    exit;
}

// Mengambil data pelanggan yang akan diedit
$sql = "SELECT id_pelanggan, nama, no_hp, alamat FROM pelanggan WHERE id_pelanggan = ? LIMIT 1";
$stmt = mysqli_prepare($koneksi, $sql);
if (!$stmt) {
    mysqli_close($koneksi);
    die("Query gagal disiapkan.");
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$pelanggan = $hasil ? mysqli_fetch_assoc($hasil) : null;

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if (!$pelanggan) {
    header("Location: pelanggan_data.php?status=tidak_ditemukan");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan</title>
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
        <h2>Edit Pelanggan</h2>
        <form action="pelanggan_update.php" method="post">
            <input type="hidden" name="id_pelanggan" value="<?php echo (int) $pelanggan["id_pelanggan"]; ?>">

            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" maxlength="100" required
                   value="<?php echo htmlspecialchars($pelanggan["nama"], ENT_QUOTES, "UTF-8"); ?>">

            <label for="no_hp">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp" maxlength="25" required
                   value="<?php echo htmlspecialchars($pelanggan["no_hp"], ENT_QUOTES, "UTF-8"); ?>">

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="4" required><?php echo htmlspecialchars($pelanggan["alamat"], ENT_QUOTES, "UTF-8"); ?></textarea>

            <button type="submit">Simpan Perubahan</button>
            <a href="pelanggan_data.php">Batal</a>
        </form>
    </main>
    <footer><p>&copy; 2026 Laundry Bersih Kilat</p></footer>
</body>
</html>