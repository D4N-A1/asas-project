<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

require_once "config/Database.php";

$db = new Database();

$id_user = $_SESSION['id'];

$data = mysqli_query($db->conn, "
    SELECT penyewaan.*, buku.judul
    FROM penyewaan
    JOIN buku ON buku.id = penyewaan.id_buku
    WHERE id_user='$id_user'
    ORDER BY penyewaan.id DESC
");

?>

<!DOCTYPE html>
<html>
<head>
<title>Riwayat User</title>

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

.kembali{
    background:#10B981;
}

</style>

</head>

<body>

<h1>📖 Riwayat User</h1>

<table>

<tr>
    <th>No</th>
    <th>Buku</th>
    <th>Pinjam</th>
    <th>Kembali</th>
    <th>Status</th>
    <th>Denda</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($row = mysqli_fetch_assoc($data)) : ?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['tanggal_pinjam']; ?></td>
    <td><?= $row['tanggal_kembali']; ?></td>
    <td><?= $row['status']; ?></td>
    <td>Rp <?= number_format($row['denda']); ?></td>

    <td>

        <?php if($row['status'] == 'Dipinjam') : ?>
            <a href="pengembalian.php?id=<?= $row['id']; ?>" class="btn kembali">
                Kembalikan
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