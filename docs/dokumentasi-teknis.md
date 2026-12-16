# Dokumentasi Teknis: Smart Journal

## 1. Gambaran umum

Smart Journal adalah Web Daily Journal (PHP native + MySQL) dengan fitur AI tambahan. Pada setiap artikel, AI memberi 3–5 tag topik, mood (positif/netral/negatif), satu kata suasana, dan ringkasan 1–2 kalimat. Hasilnya disimpan di database lalu dipakai untuk filter tag, kalender mood, dan TL;DR di halaman publik.

Prinsip rancangan:

1. **AI hanya tambahan.** Semua fungsi inti (login, CRUD artikel dan galeri, upload, baca jurnal) tidak memanggil AI. Jika AI mati, admin mengisi tag dan mood manual.
2. **AI hanya dipanggil dari server.** Browser tidak pernah memegang API key. JavaScript hanya memanggil endpoint PHP milik aplikasi.
3. **Hasil AI disimpan.** Tiap artikel dianalisis sekali; halaman publik hanya membaca database sehingga tidak terpengaruh kuota atau gangguan API.
4. **Balasan AI tidak dipercaya.** Semua balasan divalidasi dan dinormalisasi sebelum disimpan.

## 2. Arsitektur

```
Browser (HTML, CSS, JS/AJAX)
   │  AJAX POST (admin)                    │  AJAX GET (publik)
   ▼                                        ▼
ai/analyze.php, ai/manual.php         public_filter.php, mood_calendar.php, index.php
   │ include                                │ (hanya membaca)
   ▼                                        │
ai/ai_client.php ──cURL HTTPS──► Gemini / Groq
ai/ai_parser.php (prompt + validasi)        │
ai/ai_store.php, ai/ai_log.php              │
   └───────────────► MySQL ◄────────────────┘
                      user, article, gallery, article_ai, ai_log
```

Kode AI dipisah di folder `ai/`; halaman (`index.php`, `article.php`, dst.) tidak berisi logika pemanggilan API.

## 3. Alur proses analisis AI

1. Admin membuka **Admin → Article**. Daftar artikel dimuat lewat AJAX dari `article_search.php`.
2. Admin menekan **Analisis AI** pada satu artikel. JavaScript mengirim `POST ai/analyze.php` berisi `article_id`, `ulang` (opsional), dan token CSRF.
3. `analyze.php` memeriksa metode POST, session login, dan token CSRF, lalu membaca judul dan isi artikel (prepared statement).
4. Jika artikel sudah punya hasil AI berstatus `ok` dan bukan permintaan analisis ulang, hasil dari database dikembalikan (hemat kuota).
5. `ai_susun_prompt()` menyusun prompt; `ai_panggil()` mengirimnya lewat cURL (timeout `AI_TIMEOUT`, HTTPS terverifikasi). Satu kali ulang hanya untuk HTTP 429/503.
6. `ai_parse_balasan()` membersihkan pembungkus kode, mem-parse JSON, dan memvalidasi: 3–5 tag, mood salah satu dari tiga nilai, kata suasana tunggal, ringkasan maks 300 karakter.
7. Jika valid: `ai_simpan()` menyimpan ke `article_ai` (INSERT ... ON DUPLICATE KEY UPDATE), `ai_catat()` menulis ke `ai_log`, lalu JSON `{ok:true,data}` dikirim ke browser. Browser memuat ulang daftar.
8. Jika gagal pada langkah mana pun (AI mati, timeout, HTTP error, balasan tidak sesuai): kegagalan dicatat di `ai_log`, artikel ditandai `gagal` tanpa menghapus data lama, browser menampilkan pesan dan **membuka form manual** untuk artikel tersebut.

## 4. Rancangan database

Database `webdailyjournal`:

| Tabel | Kolom utama | Keterangan |
|---|---|---|
| `user` | id, username, password, foto | Password berisi hash `password_hash()` |
| `article` | id, judul, isi, gambar, tanggal, username | Tidak berubah dari aplikasi dasar |
| `gallery` | id, judul, gambar, alt_text, tanggal, username | CRUD galeri |
| `article_ai` | id, article_id (UNIQUE, FK CASCADE), tags, mood, mood_word, ringkasan, sumber (`ai`/`manual`), status (`ok`/`gagal`/`pending`), model, updated_at | Satu baris per artikel |
| `ai_log` | id, article_id, fitur, status (`ok`/`error`), http_code, pesan, durasi_ms, created_at | Catatan semua panggilan AI |

Relasi: `article_ai.article_id → article.id` (ON DELETE CASCADE), jadi hasil AI ikut terhapus bersama artikelnya. Tag disimpan sebagai teks dipisah koma (cukup untuk skala PoC) dan difilter dengan `FIND_IN_SET(?, tags)` memakai prepared statement.

## 5. Integrasi AI

**Provider.** Gemini (utama) lewat `generateContent` dengan `responseMimeType: application/json`, atau Groq (cadangan, kompatibel OpenAI) dengan `response_format: json_object`. API key dikirim lewat header, bukan di URL.

**Prompt (ringkas).** Meminta HANYA JSON `{"tags":[...],"mood":"positif|netral|negatif","mood_word":"...","ringkasan":"..."}` dengan aturan tiap field, dan menyatakan bahwa teks jurnal hanyalah data (mengurangi pengaruh *prompt injection* dari isi artikel). Isi artikel dipotong 4000 karakter.

**Penanganan respons tidak sesuai.** Pembungkus ```` ```json ```` dibuang; tag dinormalisasi (huruf kecil, tanpa simbol, unik, maks 5, minimal 3); mood di luar tiga nilai ditolak (tidak ditebak); semua nilai di-escape saat ditampilkan.

**Karakteristik provider yang dipertimbangkan.** Free tier ada batas permintaan per menit/hari (HTTP 429), sehingga hasil disimpan dan tidak dianalisis ulang tanpa diminta; keduanya mendukung JSON mode; nama model free tier dapat berubah sehingga dibuat configurable (`AI_MODEL`).

## 6. Keamanan

| Aspek | Implementasi |
|---|---|
| SQL injection | Prepared statement di semua query berinput |
| XSS | `htmlspecialchars()` (fungsi `e()`) untuk semua output; `textContent` di JavaScript; output AI dinormalisasi dan di-escape |
| API key | Hanya di `config.php` (di `.gitignore`); panggilan AI hanya dari PHP |
| Password | `password_hash()` / `password_verify()`, `session_regenerate_id()` setelah login; hash md5 lama di-upgrade saat login |
| CSRF | Token session di semua form admin dan header `X-CSRF-Token` pada AJAX |
| Otorisasi | Semua endpoint admin (`article_search.php`, `ai/*.php`, halaman admin) wajib login |
| Upload | Cek ekstensi, ukuran (500 KB), MIME asli (`finfo`), `getimagesize`; nama file dibuat server; `img/.htaccess` melarang eksekusi PHP |
| Konfigurasi | `config.php` dan `database.sql` diblokir dari akses URL lewat `.htaccess` |

## 7. Skenario pengujian

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | `AI_ENABLED=false` | Login, CRUD artikel/galeri, upload, baca jurnal normal; tombol AI hilang; form manual tersedia |
| 2 | API key salah | Pesan gagal ramah, form manual terbuka, baris error (HTTP 403) di AI Log |
| 3 | Balasan AI bukan JSON / mood aneh / tag kurang | Ditolak parser, tidak ada data rusak di DB, error tercatat |
| 4 | Timeout / HTTP 429 | Satu kali ulang (429), lalu fallback; halaman tidak macet |
| 5 | Judul artikel berisi `<script>` | Tampil sebagai teks, tidak dieksekusi |
| 6 | Akses `ai/analyze.php` atau `article_search.php` tanpa login | Ditolak (HTTP 401) |
| 7 | Upload file PHP berganti nama `.jpg` | Ditolak oleh cek MIME |
| 8 | Form tanpa token CSRF | Ditolak |
| 9 | Cari API key di repo (`git log -p`) | Tidak ditemukan |
| 10 | Filter tag dengan input `' OR 1=1--` | Tidak ada hasil, tidak ada error SQL |

Skenario 1–8 dan 10 diuji pada versi pengembangan memakai server tiruan untuk API AI (balasan valid, berpembungkus kode, bukan JSON, mood aneh, tag kurang, kosong, timeout, 429, key salah).
