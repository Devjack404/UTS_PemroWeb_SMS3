<?php
/*
 * Endpoint AJAX: analisis satu artikel dengan AI.
 * POST: article_id, csrf_token (atau header X-CSRF-Token), ulang=1 (opsional, analisis ulang)
 * Balasan selalu JSON: {ok:true, data:{...}} atau {ok:false, pesan:"..."}
 * Kegagalan AI tidak pernah merusak data artikel; admin tinggal mengisi tag/mood manual.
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

    $id = (int)($_POST['article_id'] ?? 0);
    if ($id <= 0) {
        kirim_json(['ok' => false, 'pesan' => 'ID artikel tidak valid.'], 400);
    }

    $stmt = $conn->prepare("SELECT id, judul, isi FROM article WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $artikel = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$artikel) {
        kirim_json(['ok' => false, 'pesan' => 'Artikel tidak ditemukan.'], 404);
    }

    if (!ai_aktif()) {
        ai_catat($conn, $id, 'tagging', 'error', 0, 'AI dimatikan / API key kosong', 0);
        kirim_json(['ok' => false, 'pesan' => 'Fitur AI sedang dimatikan. Isi tag dan mood secara manual.'], 503);
    }

    //hemat kuota: artikel yang sudah dianalisis AI tidak dianalisis lagi kecuali diminta
    $ulang = ($_POST['ulang'] ?? '') === '1';
    if (!$ulang) {
        $cek = $conn->prepare("SELECT tags, mood, mood_word, ringkasan, sumber, status FROM article_ai WHERE article_id=? AND sumber='ai' AND status='ok'");
        $cek->bind_param("i", $id);
        $cek->execute();
        $ada = $cek->get_result()->fetch_assoc();
        $cek->close();
        if ($ada) {
            kirim_json(['ok' => true, 'dari_cache' => true, 'data' => $ada]);
        }
    }

    $panggil = ai_panggil(ai_susun_prompt($artikel['judul'], $artikel['isi']));
    if (!$panggil['ok']) {
        ai_catat($conn, $id, 'tagging', 'error', $panggil['http'], $panggil['error'], $panggil['ms']);
        ai_tandai_gagal($conn, $id);
        kirim_json(['ok' => false, 'pesan' => 'Analisis AI gagal. ' . rtrim($panggil['error'], '.') . '. Silakan coba lagi atau isi manual.'], 502);
    }

    $parse = ai_parse_balasan($panggil['teks']);
    if (!$parse['ok']) {
        ai_catat($conn, $id, 'tagging', 'error', $panggil['http'], 'Respons tidak sesuai: ' . $parse['error'], $panggil['ms']);
        ai_tandai_gagal($conn, $id);
        kirim_json(['ok' => false, 'pesan' => 'Respons AI tidak sesuai format. ' . rtrim($parse['error'], '.') . '. Silakan coba lagi atau isi manual.'], 502);
    }

    if (!ai_simpan($conn, $id, $parse['data'], 'ai', 'ok', AI_MODEL)) {
        ai_catat($conn, $id, 'tagging', 'error', $panggil['http'], 'Gagal menyimpan ke database', $panggil['ms']);
        kirim_json(['ok' => false, 'pesan' => 'Hasil AI diterima tetapi gagal disimpan ke database.'], 500);
    }

    ai_catat($conn, $id, 'tagging', 'ok', $panggil['http'], 'OK', $panggil['ms']);
    kirim_json(['ok' => true, 'dari_cache' => false, 'data' => $parse['data'] + ['sumber' => 'ai', 'status' => 'ok']]);
} catch (Throwable $ex) {
    error_log("analyze.php: " . $ex->getMessage());
    kirim_json(['ok' => false, 'pesan' => 'Terjadi kesalahan di server. Silakan isi tag dan mood secara manual.'], 500);
}
