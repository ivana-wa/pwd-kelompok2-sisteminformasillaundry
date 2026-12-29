<?php
require_once "koneksi.php";

$query = "SELECT id_layanan, nama_layanan, harga FROM layanan ORDER BY id_layanan ASC";
$hasil = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Layanan - Laundry Bersih Kilat</title>
</head>
<body>
    <header>
        <h1>Laundry Bersih Kilat</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="layanan.php">Layanan</a>
            <a href="riwayat_transaksi.php">Riwayat Transaksi</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Daftar Layanan Laundry</h2>
            <a href="form_layanan.php">Tambah Layanan</a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($hasil && mysqli_num_rows($hasil) > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($baris = mysqli_fetch_assoc($hasil)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($baris["nama_layanan"]); ?></td>
                                <td>Rp <?= number_format($baris["harga"], 0, ",", "."); ?></td>
                                <td>-</td>
                            </tr>
                        <?php endwhile; ?>
                        <?php mysqli_free_result($hasil); ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Belum ada data layanan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Laundry Bersih Kilat</p>
    </footer>
</body>
</html>
