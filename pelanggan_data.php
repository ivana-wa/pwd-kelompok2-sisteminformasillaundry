<?php
// memastikan user sudah login dan koneksi database tersedia
require_once "auth.php";
require_once "koneksi.php";

// mengambil status notifikasi dari URL (contoh: ?status=sukses) bila ada
$status = isset($_GET["status"]) ? $_GET["status"] : "";

// mengambil seluruh data pelanggan diurutkan dari data yang paling baru
$sql = "SELECT id, nama, no_hp, alamat FROM pelanggan ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
    <!-- menggunakan file CSS dari folder css agar konsisten -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Laundry Bersih Kilat</h1></header>
    <nav>
        <a href="pelanggan_data.php">Data Pelanggan</a>
        <a href="form_pelanggan.php">Tambah Pelanggan</a>
        <!-- Form logout menggunakan POST untuk mengakhiri session -->
        <form class="inline" action="logout.php" method="post">
            <button type="submit">Logout</button>
        </form>
    </nav>
    <main>
        <h2>Data Pelanggan</h2>

        <!-- menampilkan pesan berhasil jika baru saja menyimpan data -->
        <?php if ($status === "sukses"): ?>
            <p class="sukses">Data pelanggan berhasil disimpan.</p>
        <?php endif; ?>

        <!-- cek apakah query gagal, data kosong, atau ada isinya -->
        <?php if (!$hasil): ?>
            <p class="gagal">Query gagal: <?php echo htmlspecialchars(mysqli_error($koneksi)); ?></p>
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
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; // nomor urut baris tabel ?>
                    <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row["nama"]); ?></td>
                            <td><?php echo htmlspecialchars($row["no_hp"]); ?></td>
                            <td><?php echo htmlspecialchars($row["alamat"]); ?></td>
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
// menutup koneksi database setelah selesai digunakan
mysqli_close($koneksi);
?>