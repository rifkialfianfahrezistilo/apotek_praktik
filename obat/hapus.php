<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id){set_flash('ID obat tidak valid.','error');header('Location: index.php');exit;}
$stmt=mysqli_prepare($connection,"DELETE FROM obat WHERE id_obat=?");mysqli_stmt_bind_param($stmt,"i",$id);mysqli_stmt_execute($stmt);
set_flash(mysqli_stmt_affected_rows($stmt)>0?'Data obat berhasil dihapus.':'Data obat tidak ditemukan.',mysqli_stmt_affected_rows($stmt)>0?'success':'error');
header('Location: index.php');exit;
