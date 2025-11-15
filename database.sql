CREATE TABLE produk (
    id INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    kode VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga INT(11) NOT NULL,
    stok INT(11) NOT NULL,
    tanggal_input DATE NOT NULL
);

INSERT INTO produk (kode, nama, kategori, harga, stok, tanggal_input) VALUES
('ELC001', 'Smartphone X', 'Elektronik', 4500000, 50, '2025-10-01'),
('FSH002', 'T-Shirt Katun', 'Fashion', 120000, 150, '2025-09-28'),
('MKN003', 'Kopi Arabika 250gr', 'Makanan & Minuman', 55000, 200, '2025-10-03');