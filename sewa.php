<?php

session_start();

require_once "classes/penyewaan.php";

// cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// ambil data
$id_user = $_SESSION['id'];
$id_buku = isset($_GET['id']) ? $_GET['id'] : null;

// validasi id buku
if (!$id_buku) {
    die("ID buku tidak ditemukan!");
}

$sewa = new penyewaan();

// proses sewa
$hasil = $sewa->sewa($id_user, $id_buku);

// debug (opsional)
if ($hasil) {
    header("Location: dashboard.php?pesan=sewa_berhasil");
    exit;
} else {
    echo "Gagal menyewa buku!";
    echo "<br>";
    echo mysqli_error($sewa->conn);
}