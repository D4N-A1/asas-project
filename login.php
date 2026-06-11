<?php

session_start();

require_once "classes/User.php";

$user = new User();

if(isset($_POST['login'])){

    $cek = $user->login(
        $_POST['username'],
        $_POST['password']
    );

    if($cek){

        $_SESSION['login'] = true;
        $_SESSION['id'] = $cek['id'];
        $_SESSION['nama'] = $cek['nama'];
        $_SESSION['role'] = $cek['role'];

        header("Location: dashboard.php");
        exit;
    }

    $error = true;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AI_LIBRARY Login</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    background:
    linear-gradient(
    135deg,
    #020617,
    #0F172A,
    #111827
    );

    color:white;
}

.container{

    width:420px;

    background:rgba(255,255,255,.05);

    backdrop-filter:blur(15px);

    border:1px solid rgba(34,211,238,.2);

    border-radius:20px;

    padding:35px;

    box-shadow:
    0 0 25px rgba(34,211,238,.25);

}

.logo{

    text-align:center;

    font-size:60px;

    margin-bottom:10px;

}

h1{

    text-align:center;

    color:#22D3EE;

    margin-bottom:10px;

    font-family:'Orbitron',sans-serif;

}

.subtitle{

    text-align:center;

    color:#CBD5E1;

    margin-bottom:25px;

}

.input-group{

    margin-bottom:15px;

}

input{

    width:100%;

    padding:14px;

    border:none;

    outline:none;

    border-radius:10px;

    background:rgba(255,255,255,.08);

    color:white;

    font-size:15px;

}

input::placeholder{

    color:#94A3B8;

}

button{

    width:100%;

    padding:14px;

    border:none;

    border-radius:10px;

    background:#22D3EE;

    color:#0F172A;

    font-weight:bold;

    cursor:pointer;

    transition:.3s;

}

button:hover{

    transform:translateY(-2px);

    box-shadow:
    0 0 20px #22D3EE;

}

.error{

    background:#991B1B;

    color:white;

    padding:10px;

    border-radius:8px;

    margin-bottom:15px;

    text-align:center;

}

.footer{

    text-align:center;

    margin-top:20px;

}

.footer a{

    color:#22D3EE;

    text-decoration:none;

    font-weight:bold;

}

.footer a:hover{

    text-decoration:underline;

}

</style>

</head>

<body>

<div class="container">

    <div class="logo">
        🤖
    </div>

    <h1>AI_LIBRARY</h1>

    <div class="subtitle">
        Sistem Penyewaan Buku Online
    </div>

    <?php if(isset($error)) : ?>

        <div class="error">
            Username atau Password Salah
        </div>

    <?php endif; ?>

    <form method="post">

        <div class="input-group">

            <input
            type="text"
            name="username"
            placeholder="Masukkan Username"
            required>

        </div>

        <div class="input-group">

            <input
            type="password"
            name="password"
            placeholder="Masukkan Password"
            required>

        </div>

        <button
        type="submit"
        name="login">

            LOGIN

        </button>

    </form>

    <div class="footer">

        Belum punya akun?

        <a href="register.php">
            Register
        </a>

    </div>

</div>

</body>
</html>