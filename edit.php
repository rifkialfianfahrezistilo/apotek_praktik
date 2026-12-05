<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { set_flash('ID kategori tidak valid.', 'error'); header('Location: index.php'); exit; }
$stmt = mysqli_prepare($connection, "SELECT * FROM kategori_obat WHERE id_kategori=?");
mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$data) { set_flash('Kategori tidak ditemukan.', 'error'); header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama=trim($_POST['nama_kategori'] ?? ''); $ket=trim($_POST['keterangan'] ?? '');
    if ($nama === '') set_flash('Nama kategori wajib diisi.', 'error');
    else {
        $up=mysqli_prepare($connection,"UPDATE kategori_obat SET nama_kategori=?,keterangan=? WHERE id_kategori=?");
        mysqli_stmt_bind_param($up,"ssi",$nama,$ket,$id);
        if(mysqli_stmt_execute($up)){set_flash('Kategori berhasil diperbarui.');header('Location: index.php');exit;}
        set_flash('Gagal memperbarui kategori.','error');
    }
    $data['nama_kategori']=$nama; $data['keterangan']=$ket;
}
$page_title='Edit Kategori'; require_once __DIR__ . '/../includes/header.php';
?>
<div class="header-section"><h1>Edit Kategori</h1><a class="btn secondary" href="index.php">Kembali</a></div>
<section class="panel"><form method="post">
<label>Nama Kategori *</label><input name="nama_kategori" maxlength="100" required value="<?= e($data['nama_kategori']) ?>">
<label>Keterangan</label><textarea name="keterangan"><?= e($data['keterangan']) ?></textarea>
<div class="form-actions"><button class="btn" type="submit">Update</button><a class="btn secondary" href="index.php">Batal</a></div>
</form></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
