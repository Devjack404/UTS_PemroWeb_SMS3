# Smart Journal (My Daily Journal + fitur AI)

Web Daily Journal untuk mencatat kegiatan sehari-hari, dilengkapi **fitur AI tambahan**: setiap artikel dianalisis AI untuk mendapatkan 3–5 tag topik, mood (positif/netral/negatif), satu kata suasana, dan ringkasan 1–2 kalimat. Tag dipakai untuk memfilter artikel di halaman publik, mood tampil sebagai kalender bulanan.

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

- Tombol **Analisis AI** per artikel di admin (AJAX) → tag, mood, kata suasana, ringkasan tersimpan di database
- **Filter tag** (AJAX) dan badge mood di halaman publik
- **Kalender mood** bulanan (warna tanggal = mood jurnal hari itu)
- **Ringkasan otomatis** (TL;DR) di kartu artikel
- **Jalur cadangan**: form tag dan mood manual jika AI gagal atau dimatikan
- **AI Log** di admin: setiap panggilan AI, termasuk yang gagal, tercatat
- Provider: Gemini (utama) atau Groq (cadangan), API key di `config.php` yang tidak ikut repo

## Cara menjalankan

Lihat **[INSTALL.md](INSTALL.md)** (import `database.sql`, membuat `config.php`, mengisi API key, deploy ke hosting).

Singkatnya: letakkan folder di `htdocs`, import `database.sql` lewat phpMyAdmin, salin `config.example.php` menjadi `config.php`, lalu buka `http://localhost/<nama-folder>/`.

Akun demo: `admin` / `Admin#2026`.

## Struktur project

```
index.php              halaman publik (artikel, galeri, filter tag, kalender mood)
login.php, logout.php  autentikasi (password_hash / password_verify)
admin.php              induk halaman admin (parameter page: dashboard, article, gallery, ailog)
dashboard.php          isi menu Dashboard
article.php            isi menu Article (CRUD, tombol AI, form manual)
article_search.php     endpoint AJAX admin: daftar artikel + hasil AI
gallery.php            isi menu Gallery (CRUD galeri)
ailog.php              isi menu AI Log
public_filter.php      endpoint AJAX publik: kartu artikel, filter per tag
mood_calendar.php      endpoint AJAX publik: kalender mood satu bulan
upload_foto.php        validasi dan unggah gambar (ukuran, ekstensi, MIME)
koneksi.php            koneksi database (membaca config.php)
helpers.php            escape output, token CSRF, respons JSON
config.example.php     contoh konfigurasi (config.php dibuat sendiri, tidak ikut repo)
ai/ai_client.php       satu-satunya file yang memanggil API AI (cURL) dan memakai API key
ai/ai_parser.php       menyusun prompt, memvalidasi dan menormalisasi balasan AI
ai/ai_store.php        menyimpan hasil ke tabel article_ai
ai/ai_log.php          mencatat panggilan ke tabel ai_log
ai/analyze.php         endpoint AJAX: analisis satu artikel
ai/manual.php          endpoint AJAX: simpan tag/mood manual
partials/              potongan tampilan bersama
assets/js/             JavaScript halaman publik
database.sql           struktur database dan data awal
docs/                  dokumentasi teknis dan user guide
```

## Keamanan (ringkas)

- Semua query yang memakai input memakai **prepared statement**
- Semua output ke HTML di-**escape** (`htmlspecialchars`); JavaScript memakai `textContent` untuk pesan
- **API key dan kredensial database tidak ada di repo** (`config.php` di `.gitignore`)
- Password memakai **`password_hash()`**, `session_regenerate_id()` setelah login
- **Token CSRF** di semua form admin dan permintaan AJAX
- Endpoint AJAX admin wajib login; upload dicek ekstensi, ukuran, dan MIME asli; folder `img/` tidak boleh menjalankan PHP
- Panggilan AI hanya lewat PHP (server), browser tidak pernah melihat API key

## Dokumentasi

- [Dokumentasi teknis](docs/dokumentasi-teknis.md): arsitektur, alur, rancangan database, integrasi AI
- [User guide](docs/user-guide.md): cara memakai aplikasi dan fitur AI

## Pengujian

Skenario uji (termasuk uji tanpa AI dan uji kegagalan API) ada di bagian akhir [dokumentasi teknis](docs/dokumentasi-teknis.md).
