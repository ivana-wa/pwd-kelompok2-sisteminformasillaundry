<?php
require_once "cek_session.php";
require_once "koneksi.php";

// Mengambil data transaksi dan nama pelanggan
$query = mysqli_query(
    $koneksi,
    "SELECT transaksi.*, pelanggan.nama
     FROM transaksi
     INNER JOIN pelanggan
     ON transaksi.pelanggan_id = pelanggan.id
     ORDER BY transaksi.id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="topbar">
    <strong>Sistem Informasi Laundry</strong>
    <a href="logout.php">Logout</a>
</header>

<div class="layout">

    <aside class="sidebar">
        <h3>MENU UTAMA</h3>

        <a href="index.php">Dashboard</a>
        <a href="data_pelanggan.php">Data Pelanggan</a>
        <a href="data_layanan.php">Data Layanan</a>
        <a href="tambah_transaksi.php">Tambah Transaksi</a>
        <a href="riwayat_transaksi.php">Riwayat Transaksi</a>
    </aside>

    <main class="content">

        <h1>Riwayat Transaksi</h1>

        <div class="card">

            <a href="tambah_transaksi.php" class="btn">
                + Tambah Transaksi
            </a>

            <table style="margin-top:20px;">

                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Nama Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $no = 1;

                while ($row = mysqli_fetch_assoc($query)):
                ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td>
                        <?= htmlspecialchars($row['kode_transaksi']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['tanggal']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['nama']) ?>
                    </td>

                    <td>
                        Rp <?= number_format(
                            $row['total'], 0, ',', '.'
                        ) ?>
                    </td>
                    <td><?= htmlspecialchars($row['status']) ?>
                    </td>
                    <td>
                        <a href="detail_transaksi.php?id=<?= $row['id'] ?>"class="btn">Detail</a>
                    </td>
                </tr><?php endwhile; ?>
            </table>
        </div>
    </main>
</div>
</body>
</html>
