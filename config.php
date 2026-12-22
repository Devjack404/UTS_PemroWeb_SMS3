<?php
/*
 * Contoh konfigurasi. Salin file ini menjadi config.php lalu isi nilainya.
 *   cp config.example.php config.php
 * config.php SUDAH masuk .gitignore, jangan pernah di-commit.
 */

// --- Database ---
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'pbw');
define('DB_PASS', 'pbw123');
define('DB_NAME', 'webdailyjournal');

// --- Fitur AI (opsional) ---
// false = fitur AI dimatikan total, aplikasi tetap jalan normal (input tag/mood manual).
define('AI_ENABLED', false);

// Provider: 'gemini' (utama) atau 'groq' (cadangan). Keduanya punya free tier.
define('AI_PROVIDER', 'gemini');

// API key dari provider yang dipilih. Biarkan kosong jika belum punya.
//  - Gemini: https://aistudio.google.com/apikey
//  - Groq:   https://console.groq.com/keys
define('AI_API_KEY', '');

// Nama model. Cek daftar model free tier terbaru di dokumentasi provider
// karena nama model bisa berubah.
//  - Gemini contoh: 'gemini-2.5-flash'
//  - Groq contoh:   'llama-3.3-70b-versatile'
define('AI_MODEL', 'gemini-2.5-flash');

// Batas waktu panggilan ke API AI (detik)
define('AI_TIMEOUT', 15);
