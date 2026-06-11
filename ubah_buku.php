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

$data = mysqli_fetch_assoc(
    mysqli_query(
        $buku->conn,
        "SELECT * FROM buku
        WHERE id='$id'"
    )
);

if(isset($_POST['submit'])){

    if($buku->ubah($_POST) > 0){

        echo "
        <script>

        alert('Data berhasil diubah');

        document.location.href='data_buku.php';

        </script>
        ";

    }else{

        echo "
        <script>

        alert('Data gagal diubah');

        </script>
        ";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Ubah Buku</title>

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
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{

    width:500px;

    background:#111827;

    padding:30px;

    border-radius:15px;

    box-shadow:
    0 0 20px rgba(34,211,238,.2);

}

h1{

    text-align:center;

    color:#22D3EE;

    margin-bottom:25px;

    font-family:'Orbitron',sans-serif;

}

input{

    width:100%;

    padding:12px;

    margin-bottom:15px;

    border:none;

    border-radius:8px;

    background:#1E293B;

    color:white;

}

img{

    width:120px;

    display:block;

    margin:auto;

    margin-bottom:15px;

    border-radius:10px;

}

button{

    width:100%;

    padding:12px;

    border:none;

    border-radius:8px;

    background:#22D3EE;

    color:#0F172A;

    font-weight:bold;

    cursor:pointer;

}

button:hover{

    opacity:.9;

}

.back{

    display:block;

    text-align:center;

    margin-top:15px;

    color:#22D3EE;

    text-decoration:none;

}

</style>

</head>

<body>

<div class="container">

<h1>✏ Ubah Buku</h1>

<form
method="post"
enctype="multipart/form-data">

<input
type="hidden"
name="id"
value="<?= $data['id']; ?>">

<input
type="hidden"
name="coverLama"
value="<?= $data['cover']; ?>">

<input
type="text"
name="judul"
value="<?= $data['judul']; ?>"
required>

<input
type="text"
name="penulis"
value="<?= $data['penulis']; ?>"
required>

<input
type="text"
name="kategori"
value="<?= $data['kategori']; ?>"
required>

<input
type="number"
name="stok"
value="<?= $data['stok']; ?>"
required>

<img
src="img/<?= $data['cover']; ?>">

<input
type="file"
name="cover">

<button
type="submit"
name="submit">
Update Buku
</button>

</form>

<a
href="data_buku.php"
class="back">
← Kembali
</a>

</div>

</body>
</html>