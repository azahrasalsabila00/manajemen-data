<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_query($koneksi,"SELECT * FROM alumni WHERE id_alumni='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi,"UPDATE alumni SET
        nama='$nama',
        angkatan='$angkatan',
        jurusan='$jurusan'
        WHERE id_alumni='$id'
    ");

    header("Location: dashboard_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Alumni</title>
    <link rel="stylesheet" href="edit.css?v=20">
</head>
<body>

<div class="form-container">

    <div class="form-card">

        <div class="form-header">
            <h2>Edit Data Alumni</h2>
            <p>Perbarui data dengan benar</p>
        </div>

        <form method="POST">

            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="<?= $d['nama'] ?>" required>
            </div>

            <div class="input-group">
                <label>Tahun Angkatan</label>
                <input type="number" name="angkatan" value="<?= $d['angkatan'] ?>" required>
            </div>

            <div class="input-group">
                <label>Jurusan</label>
                <select name="jurusan">
                    <option <?= $d['jurusan']=="Rekayasa Perangkat Lunak"?"selected":"" ?>>Rekayasa Perangkat Lunak</option>
                    <option <?= $d['jurusan']=="Teknik Komputer dan Jaringan"?"selected":"" ?>>Teknik Komputer dan Jaringan</option>
                    <option <?= $d['jurusan']=="Teknik Jaringan Akses Telekomunikasi"?"selected":"" ?>>Teknik Jaringan Akses Telekomunikasi</option>
                    <option <?= $d['jurusan']=="Animasi"?"selected":"" ?>>Animasi</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" name="update" class="btn-save">Simpan</button>
                <a href="dashboard_admin.php" class="btn-cancel">Batal</a>
            </div>

        </form>

    </div>

</div>

</body>
</html>