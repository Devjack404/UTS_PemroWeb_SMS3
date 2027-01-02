<?php
/*
 * Endpoint AJAX admin: buat refleksi bulanan AI (atau simpan manual sebagai fallback).
 * POST: bulan (YYYY-MM), mode ('ai' atau 'manual'), ringkasan (wajib jika mode='manual'), csrf_token
 * Balasan JSON: {ok:true, data:{bulan, ringkasan, sumber, model}} atau {ok:false, pesan:"..."}
 */
session_start();
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/ai_client.php';
require_once __DIR__ . '/ai_parser.php';
require_once __DIR__ . '/ai_log.php';
require_once __DIR__ . '/ai_store.php';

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

    $bulan = trim((string)($_POST['bulan'] ?? ''));
    if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
        kirim_json(['ok' => false, 'pesan' => 'Format bulan harus YYYY-MM.'], 400);
    }

    $mode = ($_POST['mode'] ?? 'ai') === 'manual' ? 'manual' : 'ai';

    if ($mode === 'manual') {
        $ringkasan = trim(preg_replace('/\s+/u', ' ', (string)($_POST['ringkasan'] ?? '')));
        $ringkasan = mb_substr($ringkasan, 0, 1500);
        if ($ringkasan === '') {
            kirim_json(['ok' => false, 'pesan' => 'Refleksi tidak boleh kosong.'], 400);
        }
        if (!ai_simpan_refleksi($conn, $bulan, $ringkasan, 'manual', '')) {
            kirim_json(['ok' => false, 'pesan' => 'Gagal menyimpan refleksi ke database.'], 500);
        }
        kirim_json(['ok' => true, 'data' => [
            'bulan'     => $bulan,
            'ringkasan' => $ringkasan,
            'sumber'    => 'manual',
            'model'     => '',
        ]]);
    }

    if (!ai_aktif()) {
        ai_catat($conn, null, 'reflect', 'error', 0, 'AI dimatikan / API key kosong', 0);
        kirim_json(['ok' => false, 'pesan' => 'Fitur AI sedang dimatikan. Silakan tulis refleksi bulanan secara manual.'], 503);
    }

    $awal  = $bulan . '-01 00:00:00';
    $akhir = date('Y-m-d H:i:s', strtotime($awal . ' +1 month'));

    $stmt = $conn->prepare("SELECT a.judul, a.isi, a.tanggal, ai.mood
                            FROM article a
                            LEFT JOIN article_ai ai ON ai.article_id = a.id
                            WHERE a.tanggal >= ? AND a.tanggal < ?
                            ORDER BY a.tanggal ASC");
    $stmt->bind_param("ss", $awal, $akhir);
    $stmt->execute();
    $hasil = $stmt->get_result();
    $artikel_list = [];
    while ($row = $hasil->fetch_assoc()) {
        $artikel_list[] = $row;
    }
    $stmt->close();

    if (count($artikel_list) === 0) {
        kirim_json(['ok' => false, 'pesan' => 'Belum ada artikel di bulan ' . $bulan . ' untuk dirangkum.'], 404);
    }

    $panggil = ai_panggil(ai_susun_prompt_refleksi($bulan, $artikel_list));
    if (!$panggil['ok']) {
        ai_catat($conn, null, 'reflect', 'error', $panggil['http'], $panggil['error'], $panggil['ms']);
        kirim_json(['ok' => false, 'pesan' => 'Gagal membuat refleksi AI. ' . rtrim($panggil['error'], '.') . '. Silakan isi manual.'], 502);
    }

    $parse = ai_parse_refleksi($panggil['teks']);
    if (!$parse['ok']) {
        ai_catat($conn, null, 'reflect', 'error', $panggil['http'], 'Respons tidak sesuai: ' . $parse['error'], $panggil['ms']);
        kirim_json(['ok' => false, 'pesan' => 'Respons AI tidak sesuai format. ' . rtrim($parse['error'], '.') . '. Silakan isi manual.'], 502);
    }

    $model = defined('AI_MODEL') ? AI_MODEL : '';
    if (!ai_simpan_refleksi($conn, $bulan, $parse['data']['ringkasan'], 'ai', $model)) {
        ai_catat($conn, null, 'reflect', 'error', $panggil['http'], 'Gagal menyimpan ke database', $panggil['ms']);
        kirim_json(['ok' => false, 'pesan' => 'Refleksi AI diterima tetapi gagal disimpan ke database.'], 500);
    }

    ai_catat($conn, null, 'reflect', 'ok', $panggil['http'], 'OK (' . $bulan . ')', $panggil['ms']);
    kirim_json(['ok' => true, 'data' => [
        'bulan'     => $bulan,
        'ringkasan' => $parse['data']['ringkasan'],
        'sumber'    => 'ai',
        'model'     => $model,
    ]]);
} catch (Throwable $ex) {
    error_log("reflect.php: " . $ex->getMessage());
    kirim_json(['ok' => false, 'pesan' => 'Terjadi kesalahan di server. Silakan isi refleksi secara manual.'], 500);
}
