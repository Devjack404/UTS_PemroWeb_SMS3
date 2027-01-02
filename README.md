# Smart Journal (My Daily Journal + fitur AI)

Web Daily Journal untuk mencatat kegiatan sehari-hari, dilengkapi **fitur AI tambahan**: analisis otomatis tiap artikel (tag topik, mood, kata suasana, ringkasan TL;DR), generator draf artikel dari poin singkat, serta refleksi bulanan. Tag dipakai untuk memfilter artikel di halaman publik, dan mood beserta refleksi bulanan tampil di kalender bulanan.

Proyek Akhir Pemrograman Web 2026. **AI hanya fitur tambahan**: seluruh fungsi utama tetap berjalan saat AI dimatikan.

Teknologi: HTML, CSS, JavaScript (AJAX), PHP native, MySQL/MariaDB, Bootstrap 5.3.

## Fitur

**Aplikasi dasar (tanpa AI)**

- Halaman publik: artikel dan galeri dinamis dari database, jadwal kuliah, profil, dark/light mode, jam real-time
- Login dengan `password_hash()`, session, logout, halaman admin terlindungi
- CRUD artikel (modal Bootstrap, unggah gambar, pencarian langsung via AJAX)
- CRUD galeri (tambah, edit, hapus foto, teks alternatif)
- Dashboard: jumlah artikel, galeri, artikel yang dianalisis AI, kegagalan AI

**Fitur AI (Smart Journal)**

- **Auto-tagging, mood, kata suasana & ringkasan TL;DR** per artikel (`ai/analyze.php`) → tersimpan di tabel `article_ai`, lengkap dengan fallback input manual (`ai/manual.php`)
- **Filter artikel per tag** (`public_filter.php`) dan **kalender mood bulanan** (`mood_calendar.php`) di halaman publik (hanya membaca database, tidak memanggil API AI)
- **Generator Draf Artikel AI** (`ai/draft.php`): ubah poin singkat menjadi draf judul dan isi artikel di modal Tambah Artikel (tanpa tabel baru, tetap bisa diedit manual sebelum disimpan)
- **Refleksi Bulanan AI** (`ai/reflect.php`): merangkum artikel 1 bulan menjadi 1 paragraf refleksi di bawah kalender mood (disimpan di tabel `monthly_reflection`, dengan fallback input manual)
- **Halaman AI Log** (`ailog.php`) dan **statistik AI** di dashboard admin (`dashboard.php`): mencatat setiap panggilan AI beserta status, kode HTTP, durasi, dan pesan error
- Provider: Gemini (utama, default `gemini-3.5-flash-lite`) atau Groq (cadangan), API key disimpan aman di `config.php` (tidak ikut repo)

## Setup & Cara Menjalankan

Panduan lengkap tersedia di **[INSTALL.md](INSTALL.md)** (import database, konfigurasi `config.php`, mendapatkan API key, dan deploy ke hosting).

1. **Clone repositori** ke folder web server (`htdocs` pada XAMPP, `www` pada Laragon, atau `public_html` di hosting):
   ```bash
   git clone https://github.com/Devjack404/UTS_PemroWeb_SMS3.git
   ```
2. **Import database**: buat/pilih database di phpMyAdmin lalu import `database.sql`.
   > **Catatan database:** skema terbaru di `database.sql` sudah mencakup tabel `user`, `article`, `gallery`, `article_ai`, `ai_log`, serta tabel **`monthly_reflection`** untuk fitur refleksi bulanan. Jika sebelumnya sudah pernah meng-import versi lama, import ulang `database.sql` (aman karena memakai `CREATE TABLE IF NOT EXISTS`) atau jalankan blok `CREATE TABLE IF NOT EXISTS monthly_reflection`.
3. **Konfigurasi**: salin `config.example.php` menjadi `config.php`, lalu isi kredensial database dan pengaturan AI (`AI_ENABLED`, `AI_PROVIDER`, `AI_API_KEY`, `AI_MODEL`).
4. **Jalankan**: buka `http://localhost/UTS_PemroWeb_SMS3/` di browser (login admin lewat `/login.php`).

Akun demo: `admin` / `Admin#2026`.

## Struktur project

```
index.php              halaman publik (artikel, galeri, filter tag, kalender mood)
login.php, logout.php  autentikasi (password_hash / password_verify)
admin.php              induk halaman admin (parameter page: dashboard, article, gallery, ailog)
dashboard.php          isi menu Dashboard (statistik AI + form Refleksi Bulanan)
article.php            isi menu Article (CRUD, Draf AI, Analisis AI, form manual)
article_search.php     endpoint AJAX admin: daftar artikel + hasil AI (dilindungi CSRF)
gallery.php            isi menu Gallery (CRUD galeri)
ailog.php              isi menu AI Log (50 panggilan AI terakhir)
public_filter.php      endpoint AJAX publik: kartu artikel, filter per tag
mood_calendar.php      endpoint AJAX publik: kalender mood & refleksi satu bulan
upload_foto.php        validasi dan unggah gambar (ukuran, ekstensi, MIME)
koneksi.php            koneksi database (membaca config.php)
helpers.php            escape output, token CSRF, respons JSON, ai_aktif()
config.example.php     contoh konfigurasi (config.php dibuat sendiri, tidak ikut repo)
ai/ai_client.php       satu-satunya file yang memanggil API AI (cURL) dan memakai API key
ai/ai_parser.php       menyusun prompt dan memvalidasi balasan JSON AI (tagging, draf, refleksi)
ai/ai_store.php        simpan/ambil hasil di tabel article_ai dan monthly_reflection
ai/ai_log.php          mencatat panggilan ke tabel ai_log
ai/analyze.php         endpoint AJAX: analisis satu artikel (tag, mood, TL;DR)
ai/manual.php          endpoint AJAX: simpan tag/mood manual
ai/draft.php           endpoint AJAX: generator draf judul & isi artikel dari poin singkat
ai/reflect.php         endpoint AJAX: refleksi bulanan AI & simpan manual
partials/              potongan tampilan bersama (article_cards.php)
assets/js/             JavaScript halaman publik (smart-journal.js)
database.sql           struktur database dan data awal (termasuk monthly_reflection)
docs/                  dokumentasi teknis dan user guide
```

## Keamanan (ringkas)

- Semua query yang memakai input memakai **prepared statement**
- Semua output ke HTML di-**escape** (`htmlspecialchars`); JavaScript memakai `textContent` untuk pesan
- **API key dan kredensial database tidak ada di repo** (`config.php` di `.gitignore`)
- Password memakai **`password_hash()`**, `session_regenerate_id()` setelah login
- **Token CSRF** di semua form admin dan endpoint AJAX (termasuk `article_search.php`, `ai/analyze.php`, `ai/manual.php`, `ai/draft.php`, `ai/reflect.php`)
- Endpoint AJAX admin wajib login; upload dicek ekstensi, ukuran, dan MIME asli; folder `img/` tidak boleh menjalankan PHP
- Panggilan AI hanya lewat PHP (server), browser tidak pernah melihat API key

## Dokumentasi

- [Dokumentasi teknis](docs/dokumentasi-teknis.md): arsitektur, alur, rancangan database, integrasi AI
- [User guide](docs/user-guide.md): cara memakai aplikasi dan fitur AI

## Pengujian

Skenario uji (termasuk uji tanpa AI dan uji kegagalan API) ada di bagian akhir [dokumentasi teknis](docs/dokumentasi-teknis.md).
