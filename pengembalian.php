<?php

session_start();

require_once "classes/penyewaan.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$penyewaan = new penyewaan();

$hasil = $penyewaan->kembali($id);

if ($hasil) {
    header("Location: data_penyewaan.php?pesan=kembali_berhasil");
    exit;
} else {
    echo "Gagal mengembalikan buku!";
    echo mysqli_error($penyewaan->conn);
}