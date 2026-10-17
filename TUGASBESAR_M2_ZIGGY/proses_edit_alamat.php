<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id             = mysqli_real_escape_string($koneksi, $_POST['id']);
    $label          = mysqli_real_escape_string($koneksi, $_POST['label']);
    $penerima       = mysqli_real_escape_string($koneksi, $_POST['penerima']);
    $alamat_lengkap = mysqli_real_escape_string($koneksi, $_POST['alamat_lengkap']);
    $kota           = mysqli_real_escape_string($koneksi, $_POST['kota']);
    $kodepos        = mysqli_real_escape_string($koneksi, $_POST['kodepos']);

    // Query untuk update data
    $query = "UPDATE alamat SET 
                label = '$label', 
                penerima = '$penerima', 
                alamat_lengkap = '$alamat_lengkap', 
                kota = '$kota', 
                kodepos = '$kodepos' 
              WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        // Jika berhasil, kembali ke halaman utama
        header("Location: data_pelanggan.php");
        exit();
    } else {
        echo "<h3>Gagal Mengupdate Data!</h3>";
        echo "Pesan Error: " . mysqli_error($koneksi);
    }
} else {
    echo "Akses langsung tidak diizinkan.";
}
?>