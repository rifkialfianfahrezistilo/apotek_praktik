<?php
// Koneksi database MariaDB/MySQL menggunakan MySQLi.
$host = "localhost";
$user = "root";
$password = "";
$database = "db_apotek";

$connection = mysqli_connect($host, $user, $password, $database);
if (!$connection) {
    die("Koneksi database gagal: " . htmlspecialchars(mysqli_connect_error()));
}
mysqli_set_charset($connection, "utf8mb4");
