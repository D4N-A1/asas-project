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

require_once "classes/Buku.php";

$buku = new Buku();

$id = $_GET['id'];

if($buku->hapus($id) > 0){

    echo "
    <script>

    alert('Buku berhasil dihapus');

    document.location.href='data_buku.php';

    </script>
    ";

}else{

    echo "
    <script>

    alert('Buku gagal dihapus');

    document.location.href='data_buku.php';

    </script>
    ";
}