<?php
require_once 'Database.php';
$db = new Database();
$table = 'produk';

$search = '';
$sql = "SELECT * FROM " . $table;

if (isset($_GET['search'])) {
    $search = $db->sanitize($_GET['search']);
    $sql .= " WHERE nama LIKE '%$search%' OR kode LIKE '%$search%' OR kategori LIKE '%$search%'";
}

$data_produk = $db->query($sql);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk - READ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Data Produk</h2>
        <a href="tambah.php" class="btn primary">Tambah Data Produk</a>

        <div class="search-container">
            <form action="index.php" method="GET">
                <input type="text" name="search" placeholder="Cari Nama/Kode/Kategori..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Cari</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($data_produk->num_rows > 0): ?>
                    <?php while($row = $data_produk->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['kode']; ?></td>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['kategori']; ?></td>
                        <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['stok']; ?></td>
                        <td><?php echo $row['tanggal_input']; ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn secondary">Edit</a>
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8">Tidak ada data produk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>