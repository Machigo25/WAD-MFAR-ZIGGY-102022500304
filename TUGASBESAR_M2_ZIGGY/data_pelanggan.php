<?php
// ==========================================
// SIMULASI KONEKSI DATABASE & INISIALISASI
// ==========================================
// Pada implementasi nyata, bagian ini menggunakan PDO/MySQLi atau Model pada Laravel
session_start();

// Simulasi data pelanggan yang didapat dari database
$profil = [
    'nama'  => '',
    'email' => '',
    'nohp'  => ''
];

// Simulasi data direktori alamat dari database
include 'koneksi.php';

$daftar_alamat = [];
$query_alamat = "SELECT * FROM alamat ORDER BY id DESC";
$result_alamat = mysqli_query($koneksi, $query_alamat);

if ($result_alamat) {
    while ($row = mysqli_fetch_assoc($result_alamat)) {
        $daftar_alamat[] = $row;
    }
}

// ==========================================
// LOGIKA PEMROSESAN FORM (POST)
// ==========================================
$pesan_sukses = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengecek form mana yang disubmit menggunakan input hidden 'action'
    
    // 1. Proses Update Profil
    if (isset($_POST['action']) && $_POST['action'] == 'update_profil') {
        $profil['nama'] = htmlspecialchars($_POST['nama']);
        $profil['email'] = htmlspecialchars($_POST['email']);
        $profil['nohp'] = htmlspecialchars($_POST['nohp']);
        
        // Logika update password ke database (jika diisi) diletakkan di sini
        
        $pesan_sukses = "Profil berhasil diperbarui!";
    }
    
    // 2. Proses Tambah Alamat Baru
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Pelanggan & Alamat - PHP</title>
    <link rel="stylesheet" href="data_pelanggan.css">
    <style>
        .alert {
            padding: 15px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Manajemen Pelanggan & Alamat</h1>

        <!-- Menampilkan Pesan Sukses -->
        <?php if (!empty($pesan_sukses)): ?>
            <div class="alert">
                <strong>Sukses!</strong> <?= $pesan_sukses ?>
            </div>
        <?php endif; ?>

        <!-- Bagian Profil Pelanggan -->
        <div class="card">
            <h2>Profil Akun Pembeli</h2>
            <!-- Tambahkan method POST dan action -->
            <form method="POST" action="">
                <input type="hidden" name="action" value="update_profil">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <!-- Gunakan value dinamis dari PHP -->
                        <input type="text" id="nama" name="nama" value="<?= $profil['nama'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= $profil['email'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="nohp">No. Handphone</label>
                        <input type="text" id="nohp" name="nohp" value="<?= $profil['nohp'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password (Biarkan kosong jika tidak diubah)</label>
                        <input type="password" id="password" name="password" placeholder="********">
                    </div>
                </div>
                <!-- Ubah type="button" menjadi type="submit" -->
                <button type="submit" class="btn btn-primary">Simpan Profil</button>
            </form>
        </div>

        <!-- Bagian Form Tambah Alamat -->
        <div class="card">
            <h2>Tambah Alamat Pengiriman Baru</h2>
            <form method="POST" action="proses_tambah_alamat.php">
        
        <div class="form-grid">
            <div class="form-group">
                <label for="label_alamat">Label Alamat</label>
                <!-- Ubah name menjadi "label" -->
                <input type="text" id="label_alamat" name="label" placeholder="Rumah / Kantor" required>
            </div>
            <div class="form-group">
                <label for="penerima">Nama Penerima</label>
                <input type="text" id="penerima" name="penerima" placeholder="Nama penerima paket" required>
            </div>
            <div class="form-group full-width">
                <label for="alamat_lengkap">Alamat Lengkap</label>
                <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label for="kota">Kota/Kabupaten</label>
                <input type="text" id="kota" name="kota" required>
            </div>
            <div class="form-group">
                <label for="kodepos">Kode Pos</label>
                <input type="text" id="kodepos" name="kodepos" required>
            </div>
        </div>
        <button type="submit" class="btn btn-success">+ Tambah Alamat</button>
    </form>
</div>
        <!-- Bagian Direktori Alamat (Tabel) -->
        <div class="card">
            <h2>Direktori Daftar Alamat</h2>
            <table>
                <thead>
                    <tr>
                        <th>Label</th>
                        <th>Penerima</th>
                        <th>Kota & Kode Pos</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Melakukan looping data alamat dari PHP -->
                    <?php foreach ($daftar_alamat as $alamat): ?>
                    <tr>
                        <td><strong><?= $alamat['label'] ?></strong></td>
                        <td><?= $alamat['penerima'] ?></td>
                        <td><?= $alamat['kota'] ?>, <?= $alamat['kodepos'] ?></td>
                        <td><?= $alamat['alamat_lengkap'] ?></td>
                        <td>
                            <?php if (isset($alamat['is_utama']) && $alamat['is_utama']): ?>
        <span class="badge">Utama</span>
    <?php endif; ?>
                        </td>
                       <td class="aksi-buttons">
    <a href="edit_alamat.php?id=<?= $alamat['id'] ?>" class="button button-warning">Edit</a>
    <a href="hapus_alamat.php?id=<?= $alamat['id'] ?>" class="button button-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus alamat ini?');">Hapus</a>
</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>