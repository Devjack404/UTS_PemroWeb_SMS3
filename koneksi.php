<?php
date_default_timezone_set('Asia/Jakarta');

//kredensial database dan API key dibaca dari config.php (tidak ikut repo)
if (!is_file(__DIR__ . '/config.php')) {
    die("config.php belum ada. Salin config.example.php menjadi config.php lalu isi kredensial database (lihat INSTALL.md).");
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

//sejak PHP 8.1 mysqli melempar exception saat gagal, matikan supaya
//pengecekan connect_error di bawah tetap berjalan
mysqli_report(MYSQLI_REPORT_OFF);

//create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

//check apakah ada error connection
if ($conn->connect_error) {
    //pesan teknis hanya ke log server, pengguna melihat pesan umum
    error_log("DB connection failed: " . $conn->connect_error);
    die("Koneksi database gagal. Periksa pengaturan di config.php.");
}

$conn->set_charset("utf8mb4");
?>
