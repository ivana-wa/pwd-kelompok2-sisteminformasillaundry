<?php
require_once "cek_session.php";
require_once "koneksi.php";

$id = (int)($_GET['id'] ?? 0);

// Mengubah status transaksi
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $status = $_POST['status'] ?? "";

    $status_valid = [
        "Baru",
        "Diproses",
        "Selesai",
        "Diambil"
    ];

    if (in_array($status, $status_valid, true)) {

        $update = mysqli_prepare(
            $koneksi,
            "UPDATE transaksi SET status = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "si",
            $status,
            $id
        );

        mysqli_stmt_execute($update);
    }

    header("Location: detail_transaksi.php?id=" . $id);
    exit;
}

// Mengambil informasi transaksi
$query = mysqli_prepare(
    $koneksi,
    "SELECT transaksi.*, pelanggan.nama,
            pelanggan.no_hp, pelanggan.alamat
     FROM transaksi
     JOIN pelanggan
     ON transaksi.pelanggan_id = pelanggan.id
     WHERE transaksi.id = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$transaksi = mysqli_fetch_assoc(
    mysqli_stmt_get_result($query)
);

if (!$transaksi) {
    die("Data transaksi tidak ditemukan.");
}

// Mengambil detail layanan
$detail = mysqli_prepare(
    $koneksi,
    "SELECT transaksi_detail.*,
            layanan.nama_layanan,
            layanan.satuan
     FROM transaksi_detail
     JOIN layanan
     ON transaksi_detail.layanan_id = layanan.id
     WHERE transaksi_detail.transaksi_id = ?"
);

mysqli_stmt_bind_param($detail, "i", $id);
mysqli_stmt_execute($detail);

$hasil_detail = mysqli_stmt_get_result($detail);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="content">

    <div class="card">

        <h1>Detail Transaksi Laundry</h1>

        <hr>

        <h3>Informasi Transaksi</h3>

        <p>
            <b>Kode Transaksi:</b>
            <?= htmlspecialchars($transaksi['kode_transaksi']) ?>
        </p>

        <p>
            <b>Tanggal:</b>
            <?= htmlspecialchars($transaksi['tanggal']) ?>
        </p>

        <p>
            <b>Nama Pelanggan:</b>
            <?= htmlspecialchars($transaksi['nama']) ?>
        </p>

        <p>
            <b>Nomor HP:</b>
            <?= htmlspecialchars($transaksi['no_hp']) ?>
        </p>

        <p>
            <b>Alamat:</b>
            <?= htmlspecialchars($transaksi['alamat']) ?>
        </p>

        <hr>

        <h3>Rincian Layanan</h3>

        <table>

            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>

            <?php
            $no = 1;

            while ($row = mysqli_fetch_assoc($hasil_detail)):
            ?>

            <tr>

                <td><?= $no++ ?></td>

                <td>
                    <?= htmlspecialchars($row['nama_layanan']) ?>
                </td>

                <td>
                    <?= $row['jumlah'] ?>
                    <?= htmlspecialchars($row['satuan']) ?>
                </td>

                <td>
                    Rp <?= number_format(
                        $row['harga'], 0, ',', '.'
                    ) ?>
                </td>

                <td>
                    Rp <?= number_format(
                        $row['subtotal'], 0, ',', '.'
                    ) ?>
                </td>

            </tr>

            <?php endwhile; ?>

        </table>

        <h2>
            Total Pembayaran:
            Rp <?= number_format(
                $transaksi['total'], 0, ',', '.'
            ) ?>
        </h2>

        <hr>

        <h3>Status Cucian</h3>

        <form method="POST">

            <label>Pilih Status</label>

            <select name="status">

                <option value="Baru"
                    <?= $transaksi['status'] == 'Baru' ? 'selected' : '' ?>>
                    Baru
                </option>

                <option value="Diproses"
                    <?= $transaksi['status'] == 'Diproses' ? 'selected' : '' ?>>
                    Diproses
                </option>

                <option value="Selesai"
                    <?= $transaksi['status'] == 'Selesai' ? 'selected' : '' ?>>
                    Selesai
                </option>

                <option value="Diambil"
                    <?= $transaksi['status'] == 'Diambil' ? 'selected' : '' ?>>
                    Diambil
                </option>

            </select>

            <button type="submit" class="btn success">
                Update Status
            </button>

        </form>

        <br>

        <a href="riwayat_transaksi.php" class="btn secondary">
            Kembali
        </a>

    </div>

</div>

</body>
</html>
