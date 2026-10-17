<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $label          = mysqli_real_escape_string($koneksi, $_POST['label']);
    $penerima       = mysqli_real_escape_string($koneksi, $_POST['penerima']);
    $alamat_lengkap = mysqli_real_escape_string($koneksi, $_POST['alamat_lengkap']);
    $kota           = mysqli_real_escape_string($koneksi, $_POST['kota']);
    $kodepos        = mysqli_real_escape_string($koneksi, $_POST['kodepos']);

    $query = "INSERT INTO alamat (label, penerima, alamat_lengkap, kota, kodepos) 
              VALUES ('$label', '$penerima', '$alamat_lengkap', '$kota', '$kodepos')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: data_pelanggan.php");
        exit();
    } else {
        echo "<h3>Gagal Menyimpan Data!</h3>";
        echo "Pesan Error: " . mysqli_error($koneksi);
    }
} else {
    echo "Akses langsung tidak diizinkan.";
}
?>