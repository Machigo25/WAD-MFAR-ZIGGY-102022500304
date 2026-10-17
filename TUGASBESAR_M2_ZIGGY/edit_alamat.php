<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: data_pelanggan.php");
    exit();
}

// Ambil data alamat berdasarkan ID
$query = "SELECT * FROM alamat WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alamat</title>
    <link rel="stylesheet" href="data_pelanggan.css">
</head>
<body>
    <div class="container">
        <div class="kotak">
            <h2>Edit Alamat Pengiriman</h2>
            <form method="POST" action="proses_edit_alamat.php">
                <!-- Input hidden untuk mengirimkan ID -->
                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="label">Label Alamat</label>
                        <input type="text" id="label" name="label" value="<?= $data['label'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="penerima">Nama Penerima</label>
                        <input type="text" id="penerima" name="penerima" value="<?= $data['penerima'] ?>" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="alamat_lengkap">Alamat Lengkap</label>
                        <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3" required><?= $data['alamat_lengkap'] ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="kota">Kota/Kabupaten</label>
                        <input type="text" id="kota" name="kota" value="<?= $data['kota'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="kodepos">Kode Pos</label>
                        <input type="text" id="kodepos" name="kodepos" value="<?= $data['kodepos'] ?>" required>
                    </div>
                </div>
                <button type="submit" class="button button-warning">Update Alamat</button>
                <a href="data_pelanggan.php" class="button button-danger" style="text-decoration:none; display:inline-block; text-align:center;">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>