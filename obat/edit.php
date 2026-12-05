<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id){set_flash('ID obat tidak valid.','error');header('Location: index.php');exit;}
$stmt=mysqli_prepare($connection,"SELECT * FROM obat WHERE id_obat=?");mysqli_stmt_bind_param($stmt,"i",$id);mysqli_stmt_execute($stmt);$data=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$data){set_flash('Data obat tidak ditemukan.','error');header('Location: index.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $kode=trim($_POST['kode_obat']??'');$nama=trim($_POST['nama_obat']??'');$kategoriId=filter_var($_POST['id_kategori']??'',FILTER_VALIDATE_INT);$harga=filter_var($_POST['harga']??'',FILTER_VALIDATE_INT);$stok=filter_var($_POST['stok']??'',FILTER_VALIDATE_INT);
 if($kode===''||$nama===''||!$kategoriId||$harga===false||$harga<0||$stok===false||$stok<0)set_flash('Periksa kembali semua input.','error');
 else{$up=mysqli_prepare($connection,"UPDATE obat SET kode_obat=?,nama_obat=?,id_kategori=?,harga=?,stok=? WHERE id_obat=?");mysqli_stmt_bind_param($up,"ssiiii",$kode,$nama,$kategoriId,$harga,$stok,$id);if(mysqli_stmt_execute($up)){set_flash('Data obat berhasil diperbarui.');header('Location: index.php');exit;}set_flash(mysqli_errno($connection)===1062?'Kode obat sudah digunakan.':'Gagal memperbarui data.','error');}
 $data=array_merge($data,['kode_obat'=>$kode,'nama_obat'=>$nama,'id_kategori'=>$kategoriId,'harga'=>$harga,'stok'=>$stok]);
}
$kategori=mysqli_query($connection,"SELECT id_kategori,nama_kategori FROM kategori_obat ORDER BY nama_kategori");
$page_title='Edit Obat';require_once __DIR__ . '/../includes/header.php';
?>
<div class="header-section"><h1>Edit Obat</h1><a class="btn secondary" href="index.php">Kembali</a></div>
<section class="panel"><form method="post">
<label>Kode Obat *</label><input name="kode_obat" maxlength="20" required value="<?= e($data['kode_obat']) ?>">
<label>Nama Obat *</label><input name="nama_obat" maxlength="100" required value="<?= e($data['nama_obat']) ?>">
<label>Kategori *</label><select name="id_kategori" required><?php while($k=mysqli_fetch_assoc($kategori)): ?><option value="<?= (int)$k['id_kategori'] ?>" <?= $data['id_kategori']==$k['id_kategori']?'selected':'' ?>><?= e($k['nama_kategori']) ?></option><?php endwhile; ?></select>
<label>Harga (Rp) *</label><input type="number" name="harga" min="0" required value="<?= e($data['harga']) ?>">
<label>Stok *</label><input type="number" name="stok" min="0" required value="<?= e($data['stok']) ?>">
<div class="form-actions"><button class="btn" type="submit">Update</button><a class="btn secondary" href="index.php">Batal</a></div>
</form></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
