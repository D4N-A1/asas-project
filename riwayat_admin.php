<?php

session_start();

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit;
}

require_once "config/Database.php";

$db = new Database();

$data = mysqli_query($db->conn, "
    SELECT penyewaan.*, users.nama, buku.judul
    FROM penyewaan
    JOIN users ON users.id = penyewaan.id_user
    JOIN buku ON buku.id = penyewaan.id_buku
    ORDER BY penyewaan.id DESC
");

?>

<!DOCTYPE html>
<html>
<head>
<title>Riwayat Admin</title>

<style>
body{
    font-family:Arial;
    background:#0F172A;
    color:white;
    padding:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#111827;
}

th{
    background:#22D3EE;
    color:black;
    padding:12px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #333;
}

.btn{
    padding:8px 12px;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
    background:#22D3EE;
    color:black;
}

.konfirmasi{
    background:#F59E0B;
}

</style>

</head>

<body>

<h1>📋 Riwayat Admin</h1>

<table>

<tr>
    <th>No</th>
    <th>User</th>
    <th>Buku</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($row = mysqli_fetch_assoc($data)) : ?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['status']; ?></td>

    <td>

        <?php if($row['status'] == 'Menunggu') : ?>
            <a href="konfirmasi.php?id=<?= $row['id']; ?>" class="btn konfirmasi">
                Konfirmasi
            </a>
        <?php else : ?>
            -
        <?php endif; ?>

    </td>
</tr>

<?php endwhile; ?>

</table>

</body>
</html>