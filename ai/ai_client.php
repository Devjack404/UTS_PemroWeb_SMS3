<?php
/*
 * Klien API AI. Satu-satunya file yang memakai API key.
 * Semua panggilan AI WAJIB lewat PHP ini (server), bukan dari JavaScript di browser,
 * supaya API key tidak terlihat pengunjung.
 *
 * ai_panggil($prompt) mengembalikan array:
 *   ['ok' => true,  'teks' => '<isi balasan model>', 'http' => 200, 'ms' => 840]
 *   ['ok' => false, 'error' => '<pesan>', 'http' => 429, 'ms' => 120]
 */

function ai_panggil($prompt)
{
    if (!ai_aktif()) {
        return ['ok' => false, 'error' => 'Fitur AI dimatikan atau API key belum diisi.', 'http' => 0, 'ms' => 0];
    }

    $provider = defined('AI_PROVIDER') ? AI_PROVIDER : 'gemini';
    $model    = defined('AI_MODEL') ? AI_MODEL : 'gemini-3.5-flash-lite';
    $timeout  = defined('AI_TIMEOUT') ? (int)AI_TIMEOUT : 15;

    //AI_BASE_URL (opsional) hanya untuk pengujian/proxy; biarkan tidak didefinisikan di produksi
    $dasar = defined('AI_BASE_URL') ? rtrim(AI_BASE_URL, '/') : null;

    if ($provider === 'groq') {
        $url     = ($dasar ?? 'https://api.groq.com') . '/openai/v1/chat/completions';
        $headers = ['Content-Type: application/json', 'Authorization: Bearer ' . AI_API_KEY];
        $body    = [
            'model'           => $model,
            'messages'        => [['role' => 'user', 'content' => $prompt]],
            'temperature'     => 0.2,
            'response_format' => ['type' => 'json_object'],
        ];
    } else {
        //Gemini: key dikirim lewat header, bukan di URL, supaya tidak tercatat di log
        $url     = ($dasar ?? 'https://generativelanguage.googleapis.com') . '/v1beta/models/' . rawurlencode($model) . ':generateContent';
        $headers = ['Content-Type: application/json', 'x-goog-api-key: ' . AI_API_KEY];
        $body    = [
            'contents'         => [['parts' => [['text' => $prompt]]]],
            'generationConfig' => ['temperature' => 0.2, 'responseMimeType' => 'application/json'],
        ];
    }

    $hasil = ai_kirim_curl($url, $headers, json_encode($body), $timeout);

    //satu kali ulang hanya untuk rate limit (429) atau layanan sibuk (503)
    if (!$hasil['ok'] && in_array($hasil['http'], [429, 503], true)) {
        sleep(2);
        $ulang = ai_kirim_curl($url, $headers, json_encode($body), $timeout);
        $ulang['ms'] += $hasil['ms'];
        $hasil = $ulang;
    }

    if (!$hasil['ok']) {
        return $hasil;
    }

    //ambil teks balasan dari struktur JSON masing-masing provider
    $json = json_decode($hasil['raw'], true);
    if ($provider === 'groq') {
        $teks = $json['choices'][0]['message']['content'] ?? null;
    } else {
        $teks = $json['candidates'][0]['content']['parts'][0]['text'] ?? null;
    }

    if (!is_string($teks) || trim($teks) === '') {
        return ['ok' => false, 'error' => 'Balasan API tidak berisi teks (mungkin diblokir filter atau kosong).', 'http' => $hasil['http'], 'ms' => $hasil['ms']];
    }

    return ['ok' => true, 'teks' => $teks, 'http' => $hasil['http'], 'ms' => $hasil['ms']];
}

//kirim POST JSON lewat cURL, kembalikan status dan isi mentah
function ai_kirim_curl($url, $headers, $payload, $timeout)
{
    $mulai = microtime(true);
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);
    $raw   = curl_exec($ch);
    $errno = curl_errno($ch);
    $errms = curl_error($ch);
    $http  = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    $ms = (int)round((microtime(true) - $mulai) * 1000);

    if ($errno !== 0) {
        return ['ok' => false, 'error' => 'Koneksi ke API AI gagal: ' . $errms, 'http' => 0, 'ms' => $ms];
    }
    if ($http < 200 || $http >= 300) {
        //ambil pesan error singkat dari API tanpa membocorkan data lain
        $j   = json_decode((string)$raw, true);
        $msg = $j['error']['message'] ?? $j['error'] ?? 'tanpa keterangan';
        if (is_array($msg)) {
            $msg = json_encode($msg);
        }
        return ['ok' => false, 'error' => 'API AI membalas HTTP ' . $http . ': ' . mb_substr((string)$msg, 0, 200), 'http' => $http, 'ms' => $ms];
    }
    return ['ok' => true, 'raw' => (string)$raw, 'http' => $http, 'ms' => $ms];
}
