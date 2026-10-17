<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // Hapus data berdasarkan ID
    $query = "DELETE FROM alamat WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: data_pelanggan.php");
        exit();
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: data_pelanggan.php");
    exit();
}
?>