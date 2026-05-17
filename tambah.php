<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi,"INSERT INTO alumni VALUES(NULL,'$nama','$angkatan','$jurusan')");
    header("Location: dashboard_admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Alumni</title>
    <link rel="stylesheet" href="tambah.css?v=10">
</head>
<body>

<div class="form-container">

    <div class="form-card">

        <!-- HEADER -->
        <div class="form-header">
            <h2>Tambah Data Alumni</h2>
            <p>Isi data dengan lengkap dan benar</p>
        </div>

        <!-- FORM -->
        <form method="POST">

            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama alumni" required>
            </div>

            <div class="input-group">
                <label>Tahun Angkatan</label>
                <input type="number" name="angkatan" placeholder="Contoh: 2025" required>
            </div>

            <div class="input-group">
                <label>Jurusan</label>
                <select name="jurusan" required>
                    <option value="" disabled selected>Pilih jurusan</option>
                    <option>Rekayasa Perangkat Lunak</option>
                    <option>Teknik Komputer dan Jaringan</option>
                    <option>Teknik Jaringan Akses Telekomunikasi</option>
                    <option>Animasi</option>
                </select>
            </div>

            <!-- BUTTON -->
            <div class="form-actions">
                <button type="submit" name="simpan" class="btn-save">Simpan</button>
                <a href="dashboard_admin.php" class="btn-cancel">Batal</a>
            </div>

        </form>

    </div>

</div>

</body>
</html>