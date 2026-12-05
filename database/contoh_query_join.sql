USE db_apotek;

-- INNER JOIN: hanya data obat yang memiliki kategori
SELECT o.kode_obat,o.nama_obat,k.nama_kategori
FROM obat o INNER JOIN kategori_obat k ON o.id_kategori=k.id_kategori;

-- LEFT JOIN: semua kategori, termasuk yang belum memiliki obat
SELECT k.nama_kategori,o.nama_obat
FROM kategori_obat k LEFT JOIN obat o ON k.id_kategori=o.id_kategori;

-- RIGHT JOIN: semua obat pada tabel kanan (termasuk jika relasi tidak cocok)
SELECT k.nama_kategori,o.nama_obat
FROM kategori_obat k RIGHT JOIN obat o ON k.id_kategori=o.id_kategori;

-- FULL OUTER JOIN: MySQL/MariaDB tidak menyediakan FULL OUTER JOIN langsung.
-- Gabungkan LEFT JOIN dan RIGHT JOIN menggunakan UNION.
SELECT k.id_kategori,k.nama_kategori,o.id_obat,o.nama_obat
FROM kategori_obat k LEFT JOIN obat o ON k.id_kategori=o.id_kategori
UNION
SELECT k.id_kategori,k.nama_kategori,o.id_obat,o.nama_obat
FROM kategori_obat k RIGHT JOIN obat o ON k.id_kategori=o.id_kategori;

-- CROSS JOIN: semua kombinasi kategori dan obat
SELECT k.nama_kategori,o.nama_obat
FROM kategori_obat k CROSS JOIN obat o;

-- SELF JOIN: membandingkan dua obat dalam kategori yang sama
SELECT a.nama_obat AS obat_1,b.nama_obat AS obat_2,k.nama_kategori
FROM obat a JOIN obat b ON a.id_kategori=b.id_kategori AND a.id_obat<b.id_obat
JOIN kategori_obat k ON k.id_kategori=a.id_kategori;

-- ANTI JOIN: kategori yang belum memiliki obat
SELECT k.id_kategori,k.nama_kategori
FROM kategori_obat k LEFT JOIN obat o ON k.id_kategori=o.id_kategori
WHERE o.id_obat IS NULL;

-- MULTI-TABLE JOIN (contoh pengembangan jika tabel supplier dan pembelian dibuat)
-- SELECT o.nama_obat,k.nama_kategori,s.nama_supplier
-- FROM obat o
-- JOIN kategori_obat k ON o.id_kategori=k.id_kategori
-- JOIN supplier s ON o.id_supplier=s.id_supplier;
