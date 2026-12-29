<?php
require_once "koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";

if (!ctype_digit($id)) {
    header("Location: layanan.php");
    exit;
}

$id_int = (int)$id;
$sql = "SELECT id_layanan, nama_layanan, harga FROM layanan WHERE id_layanan = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_int);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

if (!$hasil || mysqli_num_rows($hasil) === 0) {
    mysqli_stmt_close($stmt);
    header("Location: layanan.php");
    exit;
}

$data = mysqli_fetch_assoc($hasil);
mysqli_free_result($hasil);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan - Laundry Bersih Kilat</title>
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
            <h2>Edit Layanan</h2>
            <form action="proses_update_layanan.php" method="POST" id="formLayanan">
                <input type="hidden" name="id_layanan" value="<?= htmlspecialchars($data["id_layanan"]); ?>">

                <div>
                    <label for="nama_layanan">Nama Layanan</label>
                    <input type="text" id="nama_layanan" name="nama_layanan" value="<?= htmlspecialchars($data["nama_layanan"]); ?>" required>
                </div>

                <div>
                    <label for="harga">Harga</label>
                    <input type="number" id="harga" name="harga" min="1" value="<?= htmlspecialchars($data["harga"]); ?>" required>
                </div>

                <p id="pesanError"></p>

                <button type="submit">Simpan Perubahan</button>
                <a href="layanan.php">Batal</a>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Laundry Bersih Kilat</p>
    </footer>
</body>
</html>
