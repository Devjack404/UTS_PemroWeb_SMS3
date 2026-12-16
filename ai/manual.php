<?php
/*
 * Endpoint AJAX: simpan tag dan mood secara manual (jalur cadangan jika AI gagal/dimatikan).
 * POST: article_id, tags (dipisah koma), mood, mood_word (opsional), csrf_token
 */
session_start();
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/ai_parser.php';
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
    $cek = $conn->prepare("SELECT id FROM article WHERE id=?");
    $cek->bind_param("i", $id);
    $cek->execute();
    $ada = $cek->get_result()->fetch_assoc();
    $cek->close();
    if (!$ada) {
        kirim_json(['ok' => false, 'pesan' => 'Artikel tidak ditemukan.'], 404);
    }

    $tags = normalisasi_daftar_tag($_POST['tags'] ?? '');
    if ($tags === '') {
        kirim_json(['ok' => false, 'pesan' => 'Isi minimal 1 tag (pisahkan dengan koma, maksimal 5).'], 400);
    }
    $mood = strtolower(trim((string)($_POST['mood'] ?? '')));
    if (!in_array($mood, AI_MOOD_VALID, true)) {
        kirim_json(['ok' => false, 'pesan' => 'Mood harus positif, netral, atau negatif.'], 400);
    }
    $kata = mb_strtolower(preg_split('/\s+/u', trim((string)($_POST['mood_word'] ?? '')))[0] ?? '');
    $kata = preg_replace('/[^\p{L}\p{N}-]/u', '', $kata);
    $kata = mb_substr($kata, 0, 30);

    //ringkasan lama dipertahankan bila ada
    $ring = '';
    $r = $conn->prepare("SELECT ringkasan FROM article_ai WHERE article_id=?");
    $r->bind_param("i", $id);
    $r->execute();
    $lama = $r->get_result()->fetch_assoc();
    $r->close();
    if ($lama) {
        $ring = (string)$lama['ringkasan'];
    }

    $data = ['tags' => $tags, 'mood' => $mood, 'mood_word' => $kata, 'ringkasan' => $ring];
    if (!ai_simpan($conn, $id, $data, 'manual', 'ok', '')) {
        kirim_json(['ok' => false, 'pesan' => 'Gagal menyimpan ke database.'], 500);
    }
    kirim_json(['ok' => true, 'data' => $data + ['sumber' => 'manual', 'status' => 'ok']]);
} catch (Throwable $ex) {
    error_log("manual.php: " . $ex->getMessage());
    kirim_json(['ok' => false, 'pesan' => 'Terjadi kesalahan di server.'], 500);
}
