<?php
require_once __DIR__ . '/../config/koneksi.php';
$page_title='Data Obat'; require_once __DIR__ . '/../includes/header.php';
$result=mysqli_query($connection,"SELECT o.*,k.nama_kategori FROM obat o INNER JOIN kategori_obat k ON o.id_kategori=k.id_kategori ORDER BY o.id_obat DESC");
?>
<div class="header-section"><h1>Data Obat</h1><a class="btn" href="tambah.php">+ Tambah Obat</a></div>
<section class="panel"><div class="table-wrap"><table>
<thead><tr><th>No</th><th>Kode</th><th>Nama Obat</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
<?php if(mysqli_num_rows($result)===0): ?><tr><td colspan="7">Belum ada data obat.</td></tr>
<?php else: $no=1; while($row=mysqli_fetch_assoc($result)): ?>
<tr><td><?= $no++ ?></td><td><?= e($row['kode_obat']) ?></td><td><?= e($row['nama_obat']) ?></td><td><span class="badge"><?= e($row['nama_kategori']) ?></span></td><td>Rp <?= number_format($row['harga'],0,',','.') ?></td><td><?= (int)$row['stok'] ?></td><td><div class="actions"><a class="btn secondary" href="edit.php?id=<?= (int)$row['id_obat'] ?>">Edit</a><a class="btn danger" href="hapus.php?id=<?= (int)$row['id_obat'] ?>" onclick="return confirm('Yakin ingin menghapus obat ini?')">Hapus</a></div></td></tr>
<?php endwhile; endif; ?>
</tbody></table></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
