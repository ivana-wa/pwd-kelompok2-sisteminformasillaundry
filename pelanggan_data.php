<?php
// Memastikan user sudah login dan koneksi database tersedia
require_once "auth.php";
require_once "koneksi.php";

// Mengambil status notifikasi dari URL bila ada
$status = isset($_GET["status"]) ? $_GET["status"] : "";

// Mengambil seluruh data pelanggan diurutkan dari yang paling baru
$sql = "SELECT id_pelanggan, nama, no_hp, alamat FROM pelanggan ORDER BY id_pelanggan DESC";
$hasil = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan</title>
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
        <h2>Data Pelanggan</h2>

        <?php if ($status === "sukses"): ?>
            <p class="sukses">Data pelanggan berhasil disimpan.</p>
        <?php elseif ($status === "diupdate"): ?>
            <p class="sukses">Data pelanggan berhasil diperbarui.</p>
        <?php elseif ($status === "dihapus"): ?>
            <p class="sukses">Data pelanggan berhasil dihapus.</p>
        <?php elseif ($status === "tidak_ditemukan"): ?>
            <p class="gagal">Data pelanggan tidak ditemukan.</p>
        <?php elseif ($status === "dipakai_transaksi"): ?>
            <p class="gagal">Data pelanggan tidak bisa dihapus karena masih tercatat di transaksi.</p>
        <?php elseif ($status === "gagal_hapus"): ?>
            <p class="gagal">Gagal menghapus data pelanggan.</p>
        <?php endif; ?>

        <?php if (!$hasil): ?>
            <p class="gagal">Query gagal: <?php echo htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, "UTF-8"); ?></p>
        <?php elseif (mysqli_num_rows($hasil) === 0): ?>
            <p>Belum ada data pelanggan.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                        <?php $id = (int) $row["id_pelanggan"]; ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($row["no_hp"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($row["alamat"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td>
                                <a href="pelanggan_edit.php?id_pelanggan=<?php echo $id; ?>">Edit</a>
                                <form class="inline" action="pelanggan_hapus.php" method="post" onsubmit="return confirm('Yakin ingin menghapus data pelanggan ini?');">
                                    <input type="hidden" name="id_pelanggan" value="<?php echo $id; ?>">
                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
    <footer><p>&copy; 2026 Laundry Bersih Kilat</p></footer>
</body>
</html>
<?php
mysqli_close($koneksi);
?>