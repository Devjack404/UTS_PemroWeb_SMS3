<?php
//fungsi bantu umum: escape output, CSRF, respons JSON

//escape output ke HTML
function e($teks)
{
    return htmlspecialchars((string)($teks ?? ''), ENT_QUOTES, 'UTF-8');
}

//pastikan session sudah berjalan
function pastikan_session()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

//ambil (atau buat) token CSRF untuk session ini
function csrf_token()
{
    pastikan_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

//input hidden berisi token, dipasang di setiap form admin
function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

//cek token dari POST field atau header X-CSRF-Token (AJAX)
function csrf_valid()
{
    pastikan_session();
    $kirim = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return !empty($_SESSION['csrf']) && is_string($kirim) && hash_equals($_SESSION['csrf'], $kirim);
}

//hentikan request jika token salah (untuk halaman biasa)
function csrf_wajib()
{
    if (!csrf_valid()) {
        http_response_code(403);
        die("Permintaan ditolak (token keamanan tidak valid). Muat ulang halaman lalu coba lagi.");
    }
}

//kirim respons JSON lalu berhenti
function kirim_json($data, $kode = 200)
{
    http_response_code($kode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

//apakah fitur AI aktif dan siap dipakai
function ai_aktif()
{
    return defined('AI_ENABLED') && AI_ENABLED === true && defined('AI_API_KEY') && AI_API_KEY !== '';
}
