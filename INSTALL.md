# INSTALL: Smart Journal (My Daily Journal + fitur AI)

Panduan memasang aplikasi di komputer sendiri (XAMPP) maupun di hosting.
Kebutuhan: **PHP 8.x** (ekstensi `mysqli`, `curl`, `fileinfo`), **MySQL/MariaDB**, Apache, akses **HTTPS** ke internet (untuk memanggil API AI).

## 1. Ambil kode

```bash
git clone <URL-repo-ini> pbw
```

Letakkan foldernya di `htdocs` (XAMPP) atau `public_html` (hosting) sehingga `index.php` berada langsung di dalamnya.

## 2. Import database

1. Buka phpMyAdmin.
2. Menu **Import**, pilih `database.sql`, klik **Go**.

File ini membuat database `webdailyjournal` beserta tabel `user`, `article`, `gallery`, `article_ai`, `ai_log`, akun demo, 5 artikel, 5 foto galeri, dan contoh tag/mood. Aman di-import ulang (data awal hanya dimasukkan jika tabel masih kosong).

Di hosting: buat database lewat panel hosting, pilih database itu di phpMyAdmin, lalu Import. Jika hosting melarang `CREATE DATABASE`, hapus baris `CREATE DATABASE` dan `USE` di bagian atas `database.sql` sebelum di-import, dan isi `DB_NAME` di `config.php` dengan nama database dari hosting.

## 3. Buat config.php

```bash
cp config.example.php config.php
```

Edit `config.php`:

| Pengaturan | Isi |
|---|---|
| `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` | Kredensial database (XAMPP bawaan: `localhost`, `root`, kosong, `webdailyjournal`) |
| `AI_ENABLED` | `true` untuk menyalakan fitur AI, `false` untuk mematikan |
| `AI_PROVIDER` | `gemini` (utama) atau `groq` (cadangan) |
| `AI_API_KEY` | API key dari provider (lihat bagian 4) |
| `AI_MODEL` | Nama model free tier yang aktif, contoh `gemini-3.5-flash-lite` atau `llama-3.3-70b-versatile`. Cek dokumentasi provider karena nama model bisa berubah |

`config.php` sudah ada di `.gitignore`. **Jangan pernah meng-commit-nya.** Di hosting, buat file ini langsung di server.

## 4. Mendapatkan API key (gratis)

- **Gemini**: buka https://aistudio.google.com/apikey, masuk dengan akun Google, klik *Create API key*.
- **Groq** (cadangan): buka https://console.groq.com/keys, buat akun, klik *Create API Key*.

Tempel key ke `AI_API_KEY` di `config.php`. Free tier punya batas permintaan per menit/hari; karena hasil disimpan di database dan tiap artikel cukup dianalisis sekali, batas ini jarang tercapai.

## 5. Izin folder gambar

Apache harus bisa menulis ke folder `img/` (untuk unggah gambar). Linux/XAMPP:

```bash
sudo chown -R daemon /opt/lampp/htdocs/pbw/img
```

Di hosting, set izin folder `img` ke 755 (atau 775 jika unggah gagal).

## 6. Buka aplikasi

- Halaman publik: `http://localhost/pbw/` (atau URL hosting kamu)
- Login admin: `/login.php`

Akun demo: **admin** / **Admin#2026**. Ganti password ini untuk penggunaan sungguhan.

> Jika kamu memakai database lama dengan password md5, akun lama tetap bisa login dan otomatis di-upgrade ke `password_hash()` saat login pertama.

## 7. Mematikan fitur AI

Ubah `AI_ENABLED` menjadi `false` di `config.php`. Aplikasi tetap berjalan penuh: login, CRUD artikel dan galeri, upload, serta tag dan mood tetap bisa diisi manual lewat tombol **Manual** di halaman admin Article.

## 8. Checklist deploy ke hosting

- [ ] PHP 8.x aktif (cek `phpinfo()` sementara, lalu hapus file itu)
- [ ] Ekstensi `curl`, `mysqli`, `fileinfo` aktif; hosting mengizinkan koneksi keluar HTTPS ke API AI
- [ ] HTTPS aktif (SSL gratis dari panel hosting)
- [ ] `database.sql` sudah di-import, `config.php` dibuat di server
- [ ] Folder `img/` bisa ditulis
- [ ] `display_errors` mati di produksi
- [ ] Uji di URL publik: login, tambah artikel, Analisis AI, filter tag, kalender mood

## Masalah umum

| Masalah | Solusi |
|---|---|
| `config.php belum ada` | Jalankan langkah 3 |
| `Koneksi database gagal` | Periksa kredensial `config.php`, pastikan MySQL aktif |
| Tombol Analisis AI tidak muncul | `AI_ENABLED` masih `false` atau `AI_API_KEY` kosong |
| Analisis AI gagal terus | Buka menu **AI Log** di admin untuk melihat penyebab (HTTP 403 = key salah, 429 = kuota habis, timeout = hosting memblokir koneksi keluar) |
| Gambar gagal diunggah | Periksa izin tulis folder `img/` dan batas `upload_max_filesize` di php.ini |
