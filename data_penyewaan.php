<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit;
}

require_once "classes/penyewaan.php";

$penyewaan = new penyewaan();

$data = $penyewaan->tampil();

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Penyewaan</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#0F172A;
color:white;
}

.navbar{
background:#111827;
padding:20px 40px;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
font-family:'Orbitron',sans-serif;
font-size:24px;
color:#22D3EE;
font-weight:bold;
}

.menu a{
color:white;
text-decoration:none;
margin-left:20px;
}

.container{
width:95%;
margin:auto;
padding:30px;
}

h1{
font-family:'Orbitron',sans-serif;
color:#22D3EE;
margin-bottom:20px;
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
border-bottom:1px solid #1E293B;
}

tr:hover{
background:#1E293B;
}

.btn{
padding:8px 12px;
border-radius:6px;
text-decoration:none;
font-weight:bold;
}

.konfirmasi{
background:#F59E0B;
color:white;
}

.kembali{
background:#10B981;
color:white;
}

.status-menunggu{
color:#F59E0B;
font-weight:bold;
}

.status-pinjam{
color:#22D3EE;
font-weight:bold;
}

.status-kembali{
color:#10B981;
font-weight:bold;
}

</style>

</head>

<body>

<div class="navbar">

<div class="logo">
🤖 AI_LIBRARY
</div>

<div class="menu">

<a href="dashboard.php">
Dashboard
</a>

<a href="data_buku.php">
Data Buku
</a>

<a href="logout.php">
Logout
</a>

</div>

</div>

<div class="container">

<h1>📖 DATA PENYEWAAN</h1>

<table>

<tr>

<th>No</th>
<th>Nama User</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
<th>Denda</th>
<th>Aksi</th>

</tr>

<?php $no = 1; ?>

<?php foreach($data as $row) : ?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['judul']; ?></td>

<td><?= $row['tanggal_pinjam']; ?></td>

<td><?= $row['tanggal_kembali']; ?></td>

<td>

<?php if($row['status'] == 'Menunggu') : ?>

<span class="status-menunggu">
<?= $row['status']; ?>
</span>

<?php elseif($row['status'] == 'Dipinjam') : ?>

<span class="status-pinjam">
<?= $row['status']; ?>
</span>

<?php else : ?>

<span class="status-kembali">
<?= $row['status']; ?>
</span>

<?php endif; ?>

</td>

<td>
Rp <?= number_format($row['denda']); ?>
</td>

<td>

<?php if($row['status'] == 'Menunggu') : ?>

<a
href="konfirmasi.php?id=<?= $row['id']; ?>"
class="btn konfirmasi">
Konfirmasi
</a>

<?php endif; ?>

<?php if($row['status'] == 'Dipinjam') : ?>

<a
href="pengembalian.php?id=<?= $row['id']; ?>"
class="btn kembali">
Kembalikan
</a>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>