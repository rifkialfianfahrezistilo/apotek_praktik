<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id){set_flash('ID kategori tidak valid.','error');header('Location: index.php');exit;}
$stmt=mysqli_prepare($connection,"DELETE FROM kategori_obat WHERE id_kategori=?");
mysqli_stmt_bind_param($stmt,"i",$id);
if(mysqli_stmt_execute($stmt)){
    if(mysqli_stmt_affected_rows($stmt)>0) set_flash('Kategori berhasil dihapus.');
    else set_flash('Kategori tidak ditemukan.','error');
}else{
    set_flash('Kategori tidak dapat dihapus karena masih digunakan oleh data obat. Hapus atau pindahkan obat terkait terlebih dahulu.','error');
}
header('Location: index.php'); exit;
