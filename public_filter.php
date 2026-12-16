<?php
//endpoint AJAX publik: kartu artikel, bisa difilter per tag (?tag=kuliah). Hanya membaca database.
require_once "koneksi.php";
require_once "partials/article_cards.php";

header('Content-Type: text/html; charset=utf-8');
tampil_kartu_artikel($conn, $_GET['tag'] ?? '');
