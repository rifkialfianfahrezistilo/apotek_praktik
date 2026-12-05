<?php
require_once __DIR__ . '/../config/koneksi.php';
$page_title = 'Data Kategori Obat';
require_once __DIR__ . '/../includes/header.php';
$result = mysqli_query($connection, "SELECT k.id_kategori,k.nama_kategori,k.keterangan,COUNT(o.id_obat) AS jumlah_obat FROM kategori_obat k LEFT JOIN obat o ON k.id_kategori=o.id_kategori GROUP BY k.id_kategori ORDER BY k.id_kategori DESC");
?>
<div class="header-section"><h1>Data Kategori Obat</h1><a class="btn" href="tambah.php">+ Tambah Kategori</a></div>
<section class="panel"><div class="table-wrap"><table>
<thead><tr><th>No</th><th>Nama Kategori</th><th>Keterangan</th><th>Jumlah Obat</th><th>Aksi</th></tr></thead><tbody>
<?php if (mysqli_num_rows($result) === 0): ?><tr><td colspan="5">Belum ada kategori.</td></tr>
<?php else: $no=1; while($row=mysqli_fetch_assoc($result)): ?>
<tr><td><?= $no++ ?></td><td><?= e($row['nama_kategori']) ?></td><td><?= e($row['keterangan']) ?></td><td><?= (int)$row['jumlah_obat'] ?></td><td><div class="actions"><a class="btn secondary" href="edit.php?id=<?= (int)$row['id_kategori'] ?>">Edit</a><a class="btn danger" href="hapus.php?id=<?= (int)$row['id_kategori'] ?>" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a></div></td></tr>
<?php endwhile; endif; ?>
</tbody></table></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
