<?php
require_once __DIR__ . '/config/koneksi.php';
$page_title = 'Dashboard Apotek';
require_once __DIR__ . '/includes/header.php';

$qKategori = mysqli_query($connection, "SELECT COUNT(*) AS total FROM kategori_obat");
$qObat = mysqli_query($connection, "SELECT COUNT(*) AS total FROM obat");
$totalKategori = (int)mysqli_fetch_assoc($qKategori)['total'];
$totalObat = (int)mysqli_fetch_assoc($qObat)['total'];
$stok = mysqli_query($connection, "SELECT COALESCE(SUM(stok),0) AS total FROM obat");
$totalStok = (int)mysqli_fetch_assoc($stok)['total'];
?>
<section class="hero">
  <h1>Dashboard Apotek</h1>
  <p>Aplikasi pengelolaan kategori dan data obat menggunakan PHP Native, MySQLi, dan MariaDB/MySQL.</p>
</section>
<div class="cards">
  <article class="card"><div class="muted">Jumlah Kategori</div><div class="number"><?= $totalKategori ?></div><a href="kategori/index.php">Kelola kategori →</a></article>
  <article class="card"><div class="muted">Jumlah Obat</div><div class="number"><?= $totalObat ?></div><a href="obat/index.php">Kelola obat →</a></article>
  <article class="card"><div class="muted">Total Stok</div><div class="number"><?= $totalStok ?></div><span class="muted">Seluruh item obat</span></article>
</div>
<section class="panel">
  <h2>Obat Terbaru</h2>
  <div class="table-wrap"><table>
    <thead><tr><th>Kode</th><th>Nama Obat</th><th>Kategori</th><th>Harga</th><th>Stok</th></tr></thead>
    <tbody>
    <?php
    $recent = mysqli_query($connection, "SELECT o.kode_obat,o.nama_obat,k.nama_kategori,o.harga,o.stok FROM obat o INNER JOIN kategori_obat k ON o.id_kategori=k.id_kategori ORDER BY o.id_obat DESC LIMIT 5");
    if (mysqli_num_rows($recent) === 0): ?>
      <tr><td colspan="5">Belum ada data obat.</td></tr>
    <?php else: while ($row = mysqli_fetch_assoc($recent)): ?>
      <tr><td><?= e($row['kode_obat']) ?></td><td><?= e($row['nama_obat']) ?></td><td><?= e($row['nama_kategori']) ?></td><td>Rp <?= number_format($row['harga'],0,',','.') ?></td><td><?= (int)$row['stok'] ?></td></tr>
    <?php endwhile; endif; ?>
    </tbody>
  </table></div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
