<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

require_once "config/database.php";

$db = new database();

// TOTAL BUKU
$totalBuku = mysqli_num_rows(
    mysqli_query($db->conn, "SELECT * FROM buku")
);

// TOTAL USER
$totalUser = mysqli_num_rows(
    mysqli_query($db->conn, "SELECT * FROM users WHERE role='user'")
);

// TOTAL PENYEWAAN
$totalPenyewaan = mysqli_num_rows(
    mysqli_query($db->conn, "SELECT * FROM penyewaan")
);

?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard AI_LIBRARY</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

/* ===== CSS FULL ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:linear-gradient(135deg,#0F172A,#111827);
    color:white;
}

/* NAVBAR */
.navbar{
    background:#111827;
    padding:20px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 0 25px rgba(34,211,238,.15);
    position:sticky;
    top:0;
    z-index:100;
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
    transition:.3s;
    font-weight:500;
}

.menu a:hover{
    color:#22D3EE;
}

/* CONTAINER */
.container{
    width:90%;
    margin:auto;
    padding:40px 0;
}

/* WELCOME */
.welcome{
    background:#111827;
    padding:30px;
    border-radius:15px;
    margin-bottom:30px;
    box-shadow:0 0 20px rgba(34,211,238,.15);
    border:1px solid rgba(34,211,238,.08);
}

.role{
    color:#22D3EE;
    font-weight:bold;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.card{
    background:#111827;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 0 20px rgba(34,211,238,.12);
    border:1px solid rgba(34,211,238,.08);
    transition:.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card h2{
    color:#22D3EE;
    margin-bottom:10px;
}

.card p{
    font-size:40px;
    font-weight:bold;
}

/* PANEL */
.admin-panel,
.user-panel{
    margin-top:30px;
    background:#111827;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 20px rgba(34,211,238,.12);
    border:1px solid rgba(34,211,238,.08);
}

.admin-panel h2,
.user-panel h2{
    color:#22D3EE;
}

/* BUTTON */
.menu-btn{
    display:inline-block;
    margin:10px 10px 0 0;
    padding:12px 18px;
    background:linear-gradient(135deg,#22D3EE,#06B6D4);
    color:#0F172A;
    text-decoration:none;
    border-radius:10px;
    font-weight:bold;
    transition:.3s;
}

.menu-btn:hover{
    transform:scale(1.05);
}

/* HR */
hr{
    border:none;
    height:1px;
    background:rgba(255,255,255,.1);
    margin:20px 0;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">🤖 AI_LIBRARY</div>

    <div class="menu">
        <a href="dashboard.php">Dashboard</a>

        <?php if($_SESSION['role'] == 'admin') : ?>
            <a href="data_buku.php">Data Buku</a>
            <a href="data_penyewaan.php">Penyewaan</a>
        <?php endif; ?>

        <?php if($_SESSION['role'] == 'user') : ?>
            <a href="data_buku.php">Daftar Buku</a>
        <?php endif; ?>

        <a href="logout.php" style="color:#ff4d4d;">Logout</a>
    </div>

</div>

<!-- CONTENT -->
<div class="container">

    <div class="welcome">
        <h1>Selamat Datang, <?= $_SESSION['nama']; ?></h1>
        <p>Login sebagai <span class="role"><?= strtoupper($_SESSION['role']); ?></span></p>
    </div>

    <!-- CARD -->
    <div class="cards">

        <div class="card">
            <h2>📚 Total Buku</h2>
            <p><?= $totalBuku; ?></p>
        </div>

        <div class="card">
            <h2>👤 Total User</h2>
            <p><?= $totalUser; ?></p>
        </div>

        <div class="card">
            <h2>📖 Total Penyewaan</h2>
            <p><?= $totalPenyewaan; ?></p>
        </div>

    </div>

    <!-- ADMIN -->
    <?php if($_SESSION['role'] == 'admin') : ?>
    <div class="admin-panel">
        <h2>Panel Admin</h2>
        <hr>
        <a href="data_buku.php" class="menu-btn">Kelola Buku</a>
        <a href="data_penyewaan.php" class="menu-btn">Kelola Penyewaan</a>
    </div>
    <?php endif; ?>

    <!-- USER -->
    <?php if($_SESSION['role'] == 'user') : ?>
    <div class="user-panel">
        <h2>Menu User</h2>
        <hr>
        <a href="data_buku.php" class="menu-btn">Lihat Buku</a>
        <a href="riwayat_user.php" class="menu-btn">Riwayat Penyewaan</a>
        
    </div>
    <?php endif; ?>

</div>

</body>
</html>