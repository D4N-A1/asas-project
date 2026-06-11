<?php

require_once "config/Database.php";
require_once "classes/user.php";

$db = new Database();
$user = new user($db->conn);

$pesan_sukses = "";
$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_lengkap = htmlspecialchars(trim($_POST['nama_lengkap']));
    $username     = htmlspecialchars(trim($_POST['username']));
    $email        = htmlspecialchars(trim($_POST['email']));
    $password     = $_POST['password'];
    $konfirmasi   = $_POST['konfirmasi'];

    // VALIDASI
    if (
        empty($nama_lengkap) ||
        empty($username) ||
        empty($email) ||
        empty($password) ||
        empty($konfirmasi)
    ) {
        $pesan_error = "Semua kolom wajib diisi!";
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan_error = "Format email tidak valid!";
    }

    elseif ($password !== $konfirmasi) {
        $pesan_error = "Password dan konfirmasi tidak cocok!";
    }

    else {

        // 🔥 INSERT KE DATABASE (INI YANG KAMU KURANG)
        $hasil = $user->register(
            $nama_lengkap,
            $username,
            $email,
            $password
        ,   $konfirmasi
        );

        if ($hasil) {
            $pesan_sukses = "Akun berhasil dibuat! Halo, " . $username;
        } else {
            $pesan_error = "Gagal menyimpan ke database!";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI LIBRARY - Daftar Akun</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #0b132b; }
        .glow-effect { box-shadow: 0 0 20px rgba(6, 182, 212, 0.4); }
        .bg-card { background-color: #1c2541; }
        .input-bg { background-color: #0b132b; }
    </style>
</head>

<body class="flex flex-col items-center justify-center min-h-screen p-4 text-white">

<div class="flex flex-col items-center mb-8">
    <div class="w-16 h-16 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-2xl flex items-center justify-center glow-effect mb-3">
        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
        </svg>
    </div>
    <h1 class="text-2xl font-bold tracking-widest text-cyan-400">AI_LIBRARY</h1>
</div>

<div class="bg-card w-full max-w-md p-8 rounded-3xl border border-gray-800 shadow-2xl">

    <h2 class="text-2xl font-bold mb-1">Buat Akun</h2>
    <p class="text-gray-400 text-sm mb-4">Daftar untuk mulai menyewa buku</p>

    <!-- ERROR -->
    <?php if (!empty($pesan_error)) : ?>
        <div class="bg-red-500/20 border border-red-500 text-red-300 text-sm p-3 rounded-xl mb-4 text-center">
            <?= $pesan_error ?>
        </div>
    <?php endif; ?>

    <!-- SUCCESS -->
    <?php if (!empty($pesan_sukses)) : ?>
        <div class="bg-emerald-500/20 border border-emerald-500 text-emerald-300 text-sm p-3 rounded-xl mb-4 text-center">
            <?= $pesan_sukses ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">

        <div class="grid grid-cols-2 gap-4">
            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap"
                   value="<?= $nama_lengkap ?? '' ?>"
                   class="w-full input-bg border border-gray-700 rounded-xl px-4 py-3 text-sm text-white">

            <input type="text" name="username" placeholder="Username"
                   value="<?= $username ?? '' ?>"
                   class="w-full input-bg border border-gray-700 rounded-xl px-4 py-3 text-sm text-white">
        </div>

        <input type="email" name="email" placeholder="Email"
               value="<?= $email ?? '' ?>"
               class="w-full input-bg border border-gray-700 rounded-xl px-4 py-3 text-sm text-white">

        <div class="grid grid-cols-2 gap-4">
            <input type="password" name="password" placeholder="Password"
                   class="w-full input-bg border border-gray-700 rounded-xl px-4 py-3 text-sm text-white">

            <input type="password" name="konfirmasi" placeholder="Konfirmasi"
                   class="w-full input-bg border border-gray-700 rounded-xl px-4 py-3 text-sm text-white">
        </div>

        <button type="submit"
                class="w-full bg-cyan-400 hover:bg-cyan-500 text-slate-900 font-bold py-3 rounded-xl glow-effect">
            Daftar Sekarang
        </button>

    </form>

    <div class="text-center mt-6 text-sm text-gray-400">
        Sudah punya akun? <a href="login.php" class="text-cyan-400">Masuk</a>
    </div>

</div>

</body>
</html>