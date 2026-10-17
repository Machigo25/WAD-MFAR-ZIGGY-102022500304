<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_shopku"; // Sesuaikan dengan nama database Anda
$port = 3306;

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>