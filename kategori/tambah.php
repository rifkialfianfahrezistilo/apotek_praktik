<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori'] ?? '');
    $ket = trim($_POST['keterangan'] ?? '');
    if ($nama === '') {
        set_flash('Nama kategori wajib diisi.', 'error');
    } else {
        $stmt = mysqli_prepare($connection, "INSERT INTO kategori_obat (nama_kategori,keterangan) VALUES (?,?)");
        mysqli_stmt_bind_param($stmt, "ss", $nama, $ket);
        if (mysqli_stmt_execute($stmt)) { set_flash('Kategori berhasil ditambahkan.'); header('Location: index.php'); exit; }
        set_flash('Gagal menyimpan kategori: ' . mysqli_error($connection), 'error');
    }
}
$page_title='Tambah Kategori'; require_once __DIR__ . '/../includes/header.php';
?>
<div class="header-section"><h1>Tambah Kategori</h1><a class="btn secondary" href="index.php">Kembali</a></div>
<section class="panel"><form method="post">
<label>Nama Kategori *</label><input type="text" name="nama_kategori" maxlength="100" required value="<?= e($_POST['nama_kategori'] ?? '') ?>">
<label>Keterangan</label><textarea name="keterangan"><?= e($_POST['keterangan'] ?? '') ?></textarea>
<div class="form-actions"><button class="btn" type="submit">Simpan</button><a class="btn secondary" href="index.php">Batal</a></div>
</form></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
