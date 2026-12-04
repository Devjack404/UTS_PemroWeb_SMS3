<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit; //hentikan script supaya isi halaman tidak ikut terkirim
}

echo "Selamat Datang " . htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
echo "<br><a href='logout.php'>Logout</a>";
?>
