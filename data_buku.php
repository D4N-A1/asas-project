<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

require_once "classes/Buku.php";

$buku = new Buku();

$data = $buku->tampil();

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Buku AI_LIBRARY</title>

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
    color:#22D3EE;
    font-size:24px;
    font-weight:bold;
}

.menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
}

.menu a:hover{
    color:#22D3EE;
}

.container{
    width:95%;
    margin:auto;
    padding:30px;
}

h1{
    color:#22D3EE;
    margin-bottom:20px;
    font-family:'Orbitron',sans-serif;
}

.btn{
    background:#22D3EE;
    color:#0F172A;
    padding:10px 15px;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
}

.edit{
    background:#F59E0B;
    color:white;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
}

.hapus{
    background:#EF4444;
    color:white;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
}

.sewa{
    background:#10B981;
    color:white;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
}

table{
    width:100%;
    margin-top:20px;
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

img{
    width:80px;
    height:100px;
    object-fit:cover;
    border-radius:8px;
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

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>

<div class="container">

<h1>📚 DATA BUKU</h1>

<?php if($_SESSION['role'] == 'admin') : ?>

<a href="tambah_buku.php" class="btn">
➕ Tambah Buku
</a>

<?php endif; ?>

<table>

<tr>

<th>No</th>
<th>Cover</th>
<th>Judul</th>
<th>Penulis</th>
<th>Kategori</th>
<th>Stok</th>
<th>Aksi</th>

</tr>

<?php $no = 1; ?>

<?php foreach($data as $row) : ?>

<tr>

<td><?= $no++; ?></td>

<td>
<img src="img/<?= $row['cover']; ?>">
</td>

<td><?= $row['judul']; ?></td>

<td><?= $row['penulis']; ?></td>

<td><?= $row['kategori']; ?></td>

<td><?= $row['stok']; ?></td>

<td>

<?php if($_SESSION['role'] == 'admin') : ?>

<a
href="ubah_buku.php?id=<?= $row['id']; ?>"
class="edit">
✏ Edit
</a>

<a
href="hapus_buku.php?id=<?= $row['id']; ?>"
class="hapus"
onclick="return confirm('Yakin hapus buku?')">
🗑 Hapus
</a>

<?php endif; ?>

<?php if($_SESSION['role'] == 'user') : ?>

<a
href="sewa.php?id=<?= $row['id']; ?>"
class="sewa">
📖 Sewa
</a>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>