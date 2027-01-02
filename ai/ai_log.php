<?php
//mencatat setiap panggilan AI (berhasil maupun gagal) ke tabel ai_log
function ai_catat($conn, $artikel_id, $fitur, $status, $http, $pesan, $ms)
{
    $stmt = $conn->prepare("INSERT INTO ai_log (article_id, fitur, status, http_code, pesan, durasi_ms, created_at)
                            VALUES (?,?,?,?,?,?,NOW())");
    if (!$stmt) {
        error_log("ai_log gagal disiapkan: " . $conn->error);
        return;
    }
    $pesan = mb_substr((string)$pesan, 0, 500);
    $stmt->bind_param("issisi", $artikel_id, $fitur, $status, $http, $pesan, $ms);
    $stmt->execute();
    $stmt->close();
}
