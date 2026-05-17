<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="dashboard.css?v=<?= time(); ?>">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <h1>Manajemen Data Alumni</h1>

    <div class="logout-card">
        <a href="logout.php">Logout</a>
    </div>
</header>

<main class="content">

    <div class="card">

        <!-- HEADER + SEARCH -->
        <div class="table-header">
            <h2>Daftar Alumni</h2>

            <div class="right-tools">
                <input type="text" id="search" placeholder="Cari nama..." onkeyup="searchTable()">
                <a class="add-btn" href="tambah.php">+ Tambah</a>
            </div>
        </div>

        <!-- TABLE -->
        <table class="alumni-table" id="table">
            <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Angkatan</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
            </thead>

            <tbody>
            <?php
            $no = 1;
            $data = mysqli_query($koneksi, "SELECT * FROM alumni");
            while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama'] ?></td>
                <td><?= $d['angkatan'] ?></td>
                <td><?= $d['jurusan'] ?></td>
                <td class="actions">
                    <a class="edit-btn" href="edit.php?id=<?= $d['id_alumni'] ?>">✏️</a>
                    <a class="delete-btn" href="delete.php?id=<?= $d['id_alumni'] ?>">Hapus</a>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>

</main>

<footer>
    &copy; <?= date('Y') ?> sasa imut - All Rights Reserved
</footer>

<!-- SEARCH SCRIPT -->
<script>
function searchTable() {
    let input = document.getElementById("search");
    let filter = input.value.toLowerCase();
    let rows = document.querySelectorAll("#table tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
}
</script>

</body>
</html>