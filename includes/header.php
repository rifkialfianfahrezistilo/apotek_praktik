<?php
require_once __DIR__ . '/functions.php';
$page_title = $page_title ?? 'Apotek Native';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?></title>
  <link rel="stylesheet" href="/apotek/assets/style.css">
</head>
<body>
<header class="navbar">
  <a class="brand" href="/apotek/index.php">Apotek Native</a>
  <nav>
    <a href="/apotek/index.php">Dashboard</a>
    <a href="/apotek/kategori/index.php">Kategori Obat</a>
    <a href="/apotek/obat/index.php">Data Obat</a>
  </nav>
</header>
<main class="container">
<?php show_flash(); ?>
