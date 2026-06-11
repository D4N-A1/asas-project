<?php

session_start();

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit;
}

require_once "classes/penyewaan.php";

$penyewaan = new penyewaan();

$id = $_GET['id'];

$hasil = $penyewaan->konfirmasi($id);

if($hasil){
    header("Location: data_penyewaan.php");
    exit;
} else {
    echo "Gagal konfirmasi!";
}