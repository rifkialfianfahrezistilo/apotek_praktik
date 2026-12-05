-- Database praktikum PHP Native CRUD (sesuai studi kasus pada PPT)
CREATE DATABASE IF NOT EXISTS db_apotek CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_apotek;

CREATE TABLE IF NOT EXISTS kategori_obat (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    keterangan TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS obat (
    id_obat INT AUTO_INCREMENT PRIMARY KEY,
    kode_obat VARCHAR(20) NOT NULL UNIQUE,
    nama_obat VARCHAR(100) NOT NULL,
    id_kategori INT NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    CONSTRAINT fk_obat_kategori FOREIGN KEY (id_kategori)
      REFERENCES kategori_obat(id_kategori)
      ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Data dummy awal dari materi
INSERT INTO kategori_obat (nama_kategori,keterangan) VALUES
('Obat Bebas','Dapat dibeli tanpa resep dokter (tanda lingkaran hijau)'),
('Obat Keras','Harus menggunakan resep dokter (tanda lingkaran merah huruf K)'),
('Vitamin & Suplemen','Penunjang kesehatan dan daya tahan tubuh');

INSERT INTO obat (kode_obat,nama_obat,id_kategori,harga,stok) VALUES
('OBT-001','Paracetamol 500mg',1,5000,120),
('OBT-002','Amoxicillin 500mg',2,12000,45),
('OBT-003','Vitamin C 1000mg',3,25000,80);
