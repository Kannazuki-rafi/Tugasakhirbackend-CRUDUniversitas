<?php
require_once 'Database.php';
$db = new Database();
$table = 'produk';
$message = '';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $db->sanitize($_GET['id']);
$data = $db->getById($table, $id);

if (!$data) {
    header("Location: index.php?status=data_not_found");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $db->sanitize($_POST['kode']);
    $nama = $db->sanitize($_POST['nama']);
    $kategori = $db->sanitize($_POST['kategori']);
    $harga = $db->sanitize($_POST['harga']);
    $stok = $db->sanitize($_POST['stok']);

    if (empty($kode) || empty($nama) || empty($kategori) || empty($harga) || empty($stok)) {
        $message = "Semua field harus diisi.";
    } elseif (!is_numeric($harga) || !is_numeric($stok) || $harga < 0 || $stok < 0) {
        $message = "Harga dan Stok harus berupa angka non-negatif.";
    } else {
        $sql = "UPDATE $table SET 
                kode = '$kode', 
                nama = '$nama', 
                kategori = '$kategori', 
                harga = '$harga', 
                stok = '$stok'
                WHERE id = '$id'";

        if ($db->execute($sql)) {
            $data['kode'] = $kode;
            $data['nama'] = $nama;
            $data['kategori'] = $kategori;
            $data['harga'] = $harga;
            $data['stok'] = $stok;
            
            $message = "Data berhasil diperbarui!";
        } else {
            $message = "Gagal memperbarui data. Mungkin Kode Produk sudah terdaftar.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Produk - UPDATE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Data Produk</h2>
        <a href="index.php" class="btn secondary">Kembali ke Beranda</a>
        
        <?php if ($message): ?>
            <p class="info-message"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="edit.php?id=<?php echo $id; ?>" method="POST">
            <label for="kode">Kode Produk:</label>
            <input type="text" id="kode" name="kode" value="<?php echo htmlspecialchars($data['kode']); ?>" required>

            <label for="nama">Nama Produk:</label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>

            <label for="kategori">Kategori:</label>
            <input type="text" id="kategori" name="kategori" value="<?php echo htmlspecialchars($data['kategori']); ?>" required>

            <label for="harga">Harga (Rp):</label>
            <input type="number" id="harga" name="harga" min="0" value="<?php echo htmlspecialchars($data['harga']); ?>" required>

            <label for="stok">Stok:</label>
            <input type="number" id="stok" name="stok" min="0" value="<?php echo htmlspecialchars($data['stok']); ?>" required>
            
            <label for="tanggal_input">Tanggal Input (Tidak Dapat Diubah):</label>
            <input type="text" id="tanggal_input" value="<?php echo htmlspecialchars($data['tanggal_input']); ?>" disabled>


            <button type="submit" class="btn primary">Update Data</button>
        </form>
    </div>
</body>
</html>