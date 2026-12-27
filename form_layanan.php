<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Layanan - Laundry Bersih Kilat</title>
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
            <h2>Tambah Layanan</h2>
            <form action="proses_layanan.php" method="POST" id="formLayanan">
                <div>
                    <label for="nama_layanan">Nama Layanan</label>
                    <input type="text" id="nama_layanan" name="nama_layanan" required>
                </div>

                <div>
                    <label for="harga">Harga</label>
                    <input type="number" id="harga" name="harga" min="1" required>
                </div>

                <p id="pesanError"></p>

                <button type="submit">Simpan</button>
                <a href="layanan.php">Batal</a>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Laundry Bersih Kilat</p>
    </footer>
</body>
</html>
