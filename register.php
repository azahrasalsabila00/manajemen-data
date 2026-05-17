<?php
include 'koneksi.php';

if(isset($_POST['register'])){
    $jurusan    = $_POST['jurusan'];
    $nama       = $_POST['nama'];
    $username   = $_POST['username'];
    $telepon    = $_POST['telepon'];
    $password   = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];
    $role       = "user";

    if($password !== $konfirmasi){
        echo "<script>alert('Konfirmasi password tidak sama!')</script>";
    } else {

        $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
        if(mysqli_num_rows($cek) > 0){
            echo "<script>alert('Username sudah digunakan!')</script>";
        } else {

            $insertUser = mysqli_query($koneksi, "INSERT INTO users 
            (jurusan, nama, username, telepon, password, role) 
            VALUES 
            ('jurusan','$nama','$username','$telepon','$password','$role')");

            if($insertUser){

                mysqli_query($koneksi, "INSERT INTO alumni 
                (nama, angkatan, jurusan) 
                VALUES 
                ('$nama', 2025, '$jurusan')");

                echo "<script>
                    alert('Registrasi berhasil!');
                    window.location='login.php';
                </script>";

            } else {
                echo "Gagal simpan user: " . mysqli_error($koneksi);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="auth.css?v=<?= time(); ?>">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <!-- LOGO -->
        <div class="logo">
            <img src="logo-telkom-schools.png" alt="Logo Sekolah" class="logo-img">
            <h2>Daftar Akun</h2>
            <p>SMK Telkom Lampung</p>
        </div>

        <!-- FORM -->
        <form method="POST">

            <div class="input-group">
                <label>Jurusan</label>
                <select name="jurusan" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                    <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                    <option value="Teknik Jaringan Akses Telekomunikasi">Teknik Jaringan Akses Telekomunikasi</option>
                    <option value="Animasi">Animasi</option>
                </select>
            </div>

            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>

            <div class="input-group">
                <label>Nomor Telepon</label>
                <input type="text" name="telepon" placeholder="Masukkan nomor telepon" required>
            </div>

            <div class="input-group">
                <label>Kata Sandi</label>
                <input type="password" name="password" placeholder="Masukkan kata sandi" required>
            </div>

            <div class="input-group">
                <label>Konfirmasi Kata Sandi</label>
                <input type="password" name="konfirmasi" placeholder="Ulangi kata sandi" required>
            </div>

            <button type="submit" name="register" class="btn-auth">
                Buat Akun
            </button>

        </form>

        <!-- LINK -->
        <div class="auth-link">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>

    </div>
</div>

</body>
</html>