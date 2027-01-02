<?php
/*
 * Endpoint AJAX admin: buat draf judul dan isi artikel dari poin singkat menggunakan AI.
 * POST: poin, csrf_token (atau header X-CSRF-Token)
 * Balasan JSON: {ok:true, data:{judul, isi}} atau {ok:false, pesan:"..."}
 * Tidak menyimpan ke tabel article; admin tetap meninjau/mengedit sebelum simpan.
 */
session_start();
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/ai_client.php';
require_once __DIR__ . '/ai_parser.php';
require_once __DIR__ . '/ai_log.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        kirim_json(['ok' => false, 'pesan' => 'Metode harus POST.'], 405);
    }
    if (!isset($_SESSION['username'])) {
        kirim_json(['ok' => false, 'pesan' => 'Silakan login terlebih dahulu.'], 401);
    }
    if (!csrf_valid()) {
        kirim_json(['ok' => false, 'pesan' => 'Token keamanan tidak valid, muat ulang halaman.'], 403);
    }

    $poin = trim((string)($_POST['poin'] ?? ''));
    if (mb_strlen($poin) < 5) {
        kirim_json(['ok' => false, 'pesan' => 'Tuliskan poin singkat minimal 5 karakter.'], 400);
    }

    if (!ai_aktif()) {
        ai_catat($conn, null, 'draft', 'error', 0, 'AI dimatikan / API key kosong', 0);
        kirim_json(['ok' => false, 'pesan' => 'Fitur AI sedang dimatikan. Silakan tulis judul dan isi secara manual.'], 503);
    }

    $panggil = ai_panggil(ai_susun_prompt_draft($poin));
    if (!$panggil['ok']) {
        ai_catat($conn, null, 'draft', 'error', $panggil['http'], $panggil['error'], $panggil['ms']);
        kirim_json(['ok' => false, 'pesan' => 'Gagal membuat draf AI. ' . rtrim($panggil['error'], '.') . '. Silakan tulis manual.'], 502);
    }

    $parse = ai_parse_draft($panggil['teks']);
    if (!$parse['ok']) {
        ai_catat($conn, null, 'draft', 'error', $panggil['http'], 'Respons tidak sesuai: ' . $parse['error'], $panggil['ms']);
        kirim_json(['ok' => false, 'pesan' => 'Respons AI tidak sesuai format. ' . rtrim($parse['error'], '.') . '. Silakan tulis manual.'], 502);
    }

    ai_catat($conn, null, 'draft', 'ok', $panggil['http'], 'OK', $panggil['ms']);
    kirim_json(['ok' => true, 'data' => $parse['data']]);
} catch (Throwable $ex) {
    error_log("draft.php: " . $ex->getMessage());
    kirim_json(['ok' => false, 'pesan' => 'Terjadi kesalahan di server. Silakan tulis artikel secara manual.'], 500);
}
