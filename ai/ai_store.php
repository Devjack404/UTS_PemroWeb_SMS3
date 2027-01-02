<?php
//menyimpan hasil analisis (dari AI atau input manual) ke tabel article_ai
//satu baris per artikel (article_id UNIQUE), jadi analisis ulang menimpa hasil lama
function ai_simpan($conn, $article_id, $data, $sumber, $status, $model)
{
    $stmt = $conn->prepare("INSERT INTO article_ai (article_id, tags, mood, mood_word, ringkasan, sumber, status, model, updated_at)
                            VALUES (?,?,?,?,?,?,?,?,NOW())
                            ON DUPLICATE KEY UPDATE
                              tags=VALUES(tags), mood=VALUES(mood), mood_word=VALUES(mood_word),
                              ringkasan=VALUES(ringkasan), sumber=VALUES(sumber), status=VALUES(status),
                              model=VALUES(model), updated_at=NOW()");
    if (!$stmt) {
        error_log("ai_simpan gagal disiapkan: " . $conn->error);
        return false;
    }
    $tags = $data['tags'];
    $mood = $data['mood'];
    $kata = $data['mood_word'];
    $ring = $data['ringkasan'];
    $stmt->bind_param("isssssss", $article_id, $tags, $mood, $kata, $ring, $sumber, $status, $model);
    $ok = $stmt->execute();
    if (!$ok) {
        error_log("ai_simpan gagal: " . $stmt->error);
    }
    $stmt->close();
    return $ok;
}

//tandai artikel gagal dianalisis tanpa menimpa tag/mood yang sudah ada
function ai_tandai_gagal($conn, $article_id)
{
    $stmt = $conn->prepare("UPDATE article_ai SET status='gagal', updated_at=NOW() WHERE article_id=? AND sumber='ai'");
    if ($stmt) {
        $stmt->bind_param("i", $article_id);
        $stmt->execute();
        $stmt->close();
    }
}

//simpan (atau perbarui) refleksi bulanan ke tabel monthly_reflection
function ai_simpan_refleksi($conn, $bulan, $ringkasan, $sumber, $model)
{
    $stmt = $conn->prepare("INSERT INTO monthly_reflection (bulan, ringkasan, sumber, model, updated_at)
                            VALUES (?,?,?,?,NOW())
                            ON DUPLICATE KEY UPDATE
                              ringkasan=VALUES(ringkasan), sumber=VALUES(sumber),
                              model=VALUES(model), updated_at=NOW()");
    if (!$stmt) {
        error_log("ai_simpan_refleksi gagal disiapkan: " . $conn->error);
        return false;
    }
    $stmt->bind_param("ssss", $bulan, $ringkasan, $sumber, $model);
    $ok = $stmt->execute();
    if (!$ok) {
        error_log("ai_simpan_refleksi gagal: " . $stmt->error);
    }
    $stmt->close();
    return $ok;
}

//ambil refleksi bulanan dari tabel monthly_reflection (null jika belum ada)
function ai_ambil_refleksi($conn, $bulan)
{
    $stmt = $conn->prepare("SELECT bulan, ringkasan, sumber, model, updated_at FROM monthly_reflection WHERE bulan=?");
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param("s", $bulan);
    $stmt->execute();
    $hasil = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $hasil ?: null;
}
