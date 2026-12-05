<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';
$kategori=mysqli_query($connection,"SELECT id_kategori,nama_kategori FROM kategori_obat ORDER BY nama_kategori");
if($_SERVER['REQUEST_METHOD']==='POST'){
    $kode=trim($_POST['kode_obat']??''); $nama=trim($_POST['nama_obat']??'');
    $kategoriId=filter_var($_POST['id_kategori']??'',FILTER_VALIDATE_INT);
    $harga=filter_var($_POST['harga']??'',FILTER_VALIDATE_INT); $stok=filter_var($_POST['stok']??'',FILTER_VALIDATE_INT);
    if($kode===''||$nama===''||!$kategoriId||$harga===false||$harga<0||$stok===false||$stok<0) set_flash('Semua data wajib diisi dengan benar. Harga dan stok tidak boleh negatif.','error');
    else{
      $stmt=mysqli_prepare($connection,"INSERT INTO obat(kode_obat,nama_obat,id_kategori,harga,stok) VALUES(?,?,?,?,?)");
      mysqli_stmt_bind_param($stmt,"ssiii",$kode,$nama,$kategoriId,$harga,$stok);
      if(mysqli_stmt_execute($stmt)){set_flash('Data obat berhasil ditambahkan.');header('Location: index.php');exit;}
      set_flash(mysqli_errno($connection)===1062?'Kode obat sudah digunakan.':'Gagal menyimpan data obat.','error');
    }
}
$page_title='Tambah Obat'; require_once __DIR__ . '/../includes/header.php';
?>
<div class="header-section"><h1>Tambah Obat</h1><a class="btn secondary" href="index.php">Kembali</a></div>
<section class="panel"><form method="post">
<label>Kode Obat *</label><input name="kode_obat" maxlength="20" required value="<?= e($_POST['kode_obat']??'') ?>">
<label>Nama Obat *</label><input name="nama_obat" maxlength="100" required value="<?= e($_POST['nama_obat']??'') ?>">
<label>Kategori *</label><select name="id_kategori" required><option value="">-- Pilih Kategori --</option><?php while($k=mysqli_fetch_assoc($kategori)): ?><option value="<?= (int)$k['id_kategori'] ?>" <?= (($_POST['id_kategori']??'')==$k['id_kategori'])?'selected':'' ?>><?= e($k['nama_kategori']) ?></option><?php endwhile; ?></select>
<label>Harga (Rp) *</label><input type="number" name="harga" min="0" required value="<?= e($_POST['harga']??'') ?>">
<label>Stok *</label><input type="number" name="stok" min="0" required value="<?= e($_POST['stok']??'') ?>">
<div class="form-actions"><button class="btn" type="submit">Simpan</button><a class="btn secondary" href="index.php">Batal</a></div>
</form></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
