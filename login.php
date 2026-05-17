<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $data = mysqli_query($koneksi,"SELECT * FROM users WHERE username='$username' AND password='$password'");
    $user = mysqli_fetch_assoc($data);

    if($user){
        $_SESSION['login'] = true;
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'admin'){
            header("Location: dashboard_admin.php");
        }else{
            header("Location: dashboard_user.php");
        }
    }else{
        echo "<script>alert('Username atau password salah')</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="auth.css?v=<?= time(); ?>">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <!-- LOGO -->
        <div class="logo">
            <img src="logo-telkom-schools.png" alt="Logo Sekolah" class="logo-img">
            <h2>Masuk Akun</h2>
            <p>SMK Telkom Lampung</p>
        </div>

        <!-- FORM -->
        <form method="POST">

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>

            <div class="input-group">
                <label>Kata Sandi</label>
                <input type="password" name="password" placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" name="login" class="btn-auth">
                Masuk Sekarang
            </button>

        </form>

        <!-- LINK -->
        <div class="auth-link">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>

    </div>
</div>

</body>
</html>