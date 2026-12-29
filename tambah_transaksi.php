<?php
require_once "cek_session.php";
require_once "koneksi.php";

$error = "";

// Mengambil data pelanggan
$pelanggan = mysqli_query($koneksi,"SELECT * FROM pelanggan ORDER BY nama ASC");

// Mengambil data layanan
$layanan = mysqli_query($koneksi,"SELECT * FROM layanan ORDER BY nama_layanan ASC");

$daftarLayanan = []; while ($row = mysqli_fetch_assoc($layanan)) {$daftarLayanan[] = $row;}

// Proses penyimpanan transaksi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pelanggan_id = (int)($_POST["pelanggan_id"] ?? 0);
    $layanan_id = $_POST["layanan_id"] ?? [];
    $jumlah = $_POST["jumlah"] ?? [];

    if ($pelanggan_id <= 0 || empty($layanan_id)) {$error = "Pilih pelanggan dan layanan terlebih dahulu.";
    } else {
        mysqli_begin_transaction($koneksi);
        try {
            // Periksa pelanggan
            $cek = mysqli_prepare($koneksi,"SELECT id FROM pelanggan WHERE id = ?");
            mysqli_stmt_bind_param($cek, "i", $pelanggan_id);
            mysqli_stmt_execute($cek);

            if (!mysqli_fetch_assoc(mysqli_stmt_get_result($cek))) {
                throw new Exception("Pelanggan tidak ditemukan.");
            }

            // Membuat kode transaksi
            $kode = "TRX" . date("YmdHis") . rand(10, 99);

            // Simpan transaksi utama
            $query = mysqli_prepare(
                $koneksi,
                "INSERT INTO transaksi
                (kode_transaksi, pelanggan_id, total, status)
                VALUES (?, ?, 0, 'Baru')"
            );

            mysqli_stmt_bind_param($query, "si", $kode, $pelanggan_id);
            mysqli_stmt_execute($query);
            $transaksi_id = mysqli_insert_id($koneksi);
            $total = 0;

            // Siapkan penyimpanan detail
            $detail = mysqli_prepare($koneksi,"INSERT INTO transaksi_detail
                (transaksi_id, layanan_id, jumlah, harga, subtotal) 
                VALUES (?, ?, ?, ?, ?)");

            foreach ($layanan_id as $i => $id_layanan) {

                $id_layanan = (int)$id_layanan;
                $qty = (float)($jumlah[$i] ?? 0);

                if ($id_layanan <= 0 || $qty <= 0) {
                    throw new Exception("Data layanan atau jumlah tidak valid.");
                }

                // Mengambil harga dari database
                $ambil = mysqli_prepare(
                    $koneksi,
                    "SELECT harga FROM layanan WHERE id = ?"
                );

                mysqli_stmt_bind_param(
                    $ambil,
                    "i",
                    $id_layanan
                );

                mysqli_stmt_execute($ambil);

                $data = mysqli_fetch_assoc(
                    mysqli_stmt_get_result($ambil)
                );

                if (!$data) {
                    throw new Exception("Layanan tidak ditemukan.");
                }

                $harga = (float)$data["harga"];
                $subtotal = $harga * $qty;

                $total += $subtotal;

                mysqli_stmt_bind_param($detail, "iiddd", $transaksi_id, $id_layanan, $qty, $harga, $subtotal);
                mysqli_stmt_execute($detail);
            }

            if ($total <= 0) {throw new Exception("Total transaksi tidak valid."); }

            // Update total transaksi
            $update = mysqli_prepare($koneksi, "UPDATE transaksi SET total = ? WHERE id = ?" );

            mysqli_stmt_bind_param($update, "di", $total, $transaksi_id);
            mysqli_stmt_execute($update);
            mysqli_commit($koneksi);
            header("Location: detail_transaksi.php?id=" . $transaksi_id);
            exit;
        } catch (Throwable $e) {
            mysqli_rollback($koneksi);
            $error = "Transaksi gagal: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="content">
    <div class="card">
        <h1>Tambah Transaksi Laundry</h1>
        <?php if ($error != ""): ?>
            <div class="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <form method="POST" id="formTransaksi">

            <label>Pilih Pelanggan</label>
            <select name="pelanggan_id" required>
                <option value="">-- Pilih Pelanggan --</option>

                <?php while ($p = mysqli_fetch_assoc($pelanggan)): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= htmlspecialchars($p['nama']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <h2>Daftar Layanan</h2>
            <div id="daftarItem"></div>
            <button type="button" class="btn secondary" onclick="tambahItem()"> + Tambah Layanan</button>
            <hr> 

            <h2>Total Pembayaran:<span id="total">Rp 0</span></h2>
            <button type="submit" class="btn success">Simpan Transaksi</button>

            <a href="index.php" class="btn secondary">Kembali</a>
        </form>
    </div>
</div>
<script>
const layanan = <?= json_encode($daftarLayanan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

function formatRupiah(angka) {
    return "Rp " + Number(angka).toLocaleString("id-ID");
}

// Menambah baris layanan
function tambahItem() {

    let div = document.createElement("div");
    div.className = "item";

    let pilihan = `
        <option value="">-- Pilih Layanan --</option>
    `;

    layanan.forEach(function(l) {
        pilihan += `
            <option value="${l.id}"
                data-harga="${l.harga}">
                ${l.nama_layanan} - ${formatRupiah(l.harga)}
                / ${l.satuan}
            </option>
        `;
    });

    div.innerHTML = `
        <div class="form-row">

            <div>
                <label>Jenis Layanan</label>

                <select name="layanan_id[]"
                    onchange="hitungTotal()" required>
                    ${pilihan}
                </select>
            </div>

            <div>
                <label>Jumlah</label>

                <input type="number"
                    name="jumlah[]"
                    min="0.1"
                    step="0.1"
                    value="1"
                    oninput="hitungTotal()"
                    required>

                <button type="button"
                    class="btn danger"
                    onclick="hapusItem(this)">
                    Hapus
                </button>
            </div>

        </div>
    `;

    document.getElementById("daftarItem")
        .appendChild(div);

    hitungTotal();
}

// Menghitung total otomatis
function hitungTotal() {

    let total = 0;

    document.querySelectorAll(".item").forEach(function(item) {

        let select = item.querySelector("select");
        let jumlah = item.querySelector("input");

        let harga = Number(
            select.options[select.selectedIndex]?.dataset.harga || 0
        );

        let qty = Number(jumlah.value || 0);

        total += harga * qty;
    });

    document.getElementById("total").innerText =
        formatRupiah(total);
}

// Menghapus layanan
function hapusItem(tombol) {
    tombol.closest(".item").remove();
    hitungTotal();
}

// Pemeriksaan sebelum menyimpan
document.getElementById("formTransaksi")
.addEventListener("submit", function(e) {

    let item = document.querySelectorAll(".item");

    if (item.length === 0) {
        e.preventDefault();
        alert("Tambahkan minimal satu layanan!");
        return;
    }

    let valid = [...item].every(function(x) {
        return x.querySelector("select").value !== "" &&
               Number(x.querySelector("input").value) > 0;
    });

    if (!valid) {
        e.preventDefault();
        alert("Pilih layanan dan isi jumlah dengan benar!");
    }
});

// Baris pertama otomatis
tambahItem();
</script>
</body>
</html>
