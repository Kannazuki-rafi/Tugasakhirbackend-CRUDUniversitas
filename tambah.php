<?php
require_once 'Database.php';
$db = new Database();
$table = 'produk';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $db->sanitize($_POST['kode']);
    $nama = $db->sanitize($_POST['nama']);
    $kategori = $db->sanitize($_POST['kategori']);
    $harga = $db->sanitize($_POST['harga']);
    $stok = $db->sanitize($_POST['stok']);
    $tanggal_input = date('Y-m-d'); // Mengambil tanggal input hari ini

    if (empty($kode) || empty($nama) || empty($kategori) || empty($harga) || empty($stok)) {
        $message = "Semua field harus diisi.";
    } elseif (!is_numeric($harga) || !is_numeric($stok) || $harga < 0 || $stok < 0) {
        $message = "Harga dan Stok harus berupa angka non-negatif.";
    } else {
        $sql = "INSERT INTO $table (kode, nama, kategori, harga, stok, tanggal_input) 
                VALUES ('$kode', '$nama', '$kategori', '$harga', '$stok', '$tanggal_input')";

        if ($db->execute($sql)) {
            header("Location: index.php?status=tambah_sukses");
            exit();
        } else {
            $message = "Gagal menambah data. Mungkin Kode Produk sudah terdaftar.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Produk - CREATE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Tambah Data Produk</h2>
        <a href="index.php" class="btn secondary">Kembali ke Beranda</a>
        
        <?php if ($message): ?>
            <p class="error-message"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="tambah.php" method="POST">
            <label for="kode">Kode Produk:</label>
            <input type="text" id="kode" name="kode" required>

            <label for="nama">Nama Produk:</label>
            <input type="text" id="nama" name="nama" required>

            <label for="kategori">Kategori:</label>
            <input type="text" id="kategori" name="kategori" required>

            <label for="harga">Harga (Rp):</label>
            <input type="number" id="harga" name="harga" min="0" required>

            <label for="stok">Stok:</label>
            <input type="number" id="stok" name="stok" min="0" required>

            <button type="submit" class="btn primary">Simpan Data</button>
        </form>
    </div>
</body>
</html>