# My Daily Journal

Website sederhana untuk menampilkan aktivitas dan kegiatan sehari-hari mahasiswa, dilengkapi dengan halaman login menggunakan PHP dan Bootstrap 5.

## Fitur

- Halaman artikel dan galeri kegiatan
- Jadwal kuliah
- Profil mahasiswa
- Tampilan dark mode dan light mode
- Menampilkan tanggal dan jam secara real-time
- Tombol kembali ke atas
- Menu navigasi **Login** yang mengarah ke `login.php`
- Form login dengan validasi client-side (JavaScript) dan server-side (PHP)
- Autentikasi login ke database MySQL/MariaDB (prepared statement, password md5)
- Halaman admin yang dilindungi session, serta logout

## Cara Menjalankan Project

Yang dibutuhkan: [XAMPP](https://www.apachefriends.org/) (Apache, PHP, dan MySQL). Koneksi internet diperlukan untuk memuat Bootstrap dari CDN.

### 1. Salin project ke `htdocs`

Unduh project ini (**Code → Download ZIP**, lalu ekstrak) atau clone:

```bash
git clone https://github.com/Devjack404/UTS_PemroWeb_SMS3.git latihan_php2
```

Letakkan foldernya sebagai `htdocs/pbw/latihan_php2`, sehingga `login.php` berada langsung di dalamnya.

- Windows: `C:\xampp\htdocs\pbw\latihan_php2`
- Linux: `/opt/lampp/htdocs/pbw/latihan_php2`

### 2. Nyalakan Apache dan MySQL

Windows: buka XAMPP Control Panel, klik **Start** pada Apache dan MySQL. Linux: `sudo /opt/lampp/lampp start`.

### 3. Import database

1. Buka `http://localhost/phpmyadmin`.
2. Pilih menu **Import**, pilih file `webdailyjournal.sql`, lalu klik **Import** / **Go**.

Database `webdailyjournal`, tabel `user`, dan akun awal dibuat otomatis.

### 4. Buka di browser

`http://localhost/pbw/latihan_php2/login.php`

| Username | Password |
|---|---|
| `admin` | `123456` |

### Jika ada kendala

| Kendala | Solusi |
|---|---|
| Apache memakai port selain 80 (misalnya 8080) | Tambahkan port pada alamat, contoh `http://localhost:8080/pbw/latihan_php2/login.php` dan `http://localhost:8080/phpmyadmin` |
| Apache atau MySQL gagal start | Matikan program lain yang memakai port yang sama (80, 443, atau 3306) |
| Muncul `Connection failed` | Pastikan MySQL aktif, lalu sesuaikan username dan password di `koneksi.php` (bawaan XAMPP: `root` tanpa password) |
| Muncul `Not Found` | Periksa nama dan letak folder di `htdocs` |
| Kode PHP tampil sebagai teks atau file terunduh | Buka lewat `http://localhost/...`, bukan dengan klik ganda file atau Live Server |

## Pengujian Login

Akun awal: username `admin`, password `123456`.

1. **Input kosong**: muncul peringatan dan login tidak diproses.
2. **Username atau password salah**: tetap di halaman login.
3. **Username dan password benar**: dialihkan ke `admin.php` dengan teks `Selamat Datang admin`.
4. **Membuka `login.php` saat sudah login**: langsung dialihkan ke `admin.php`.
5. **Klik Logout**: kembali ke halaman login, dan `admin.php` tidak bisa diakses lagi.

## Teknologi

- HTML
- PHP
- MySQL / MariaDB
- Bootstrap 5.3.8
- Bootstrap Icons
- CSS
- JavaScript

## Struktur Project

- `index.html` — Halaman utama My Daily Journal (memuat menu `Login` pada navbar)
- `login.php` — Halaman form login beserta validasi JavaScript & autentikasi PHP
- `admin.php` — Halaman admin, hanya bisa diakses setelah login
- `logout.php` — Mengakhiri session lalu kembali ke halaman login
- `koneksi.php` — Konfigurasi koneksi database
- `webdailyjournal.sql` — Struktur database dan user awal
- `img/` — Aset gambar dan icon (`logo.png`, `banner.jpg`, `keg1.jpg`–`keg5.jpg`, `gal1.jpg`–`gal5.jpg`, `profile.png`)

## Database

Nama database: `webdailyjournal`, dengan satu tabel `user`.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `INT(11)` | Primary key, auto increment |
| `username` | `VARCHAR(50)` | Nama pengguna |
| `password` | `TEXT` | Hash md5 dari password |
| `foto` | `TEXT` | Belum dipakai (dikosongkan) |

> md5 dipakai mengikuti materi perkuliahan. Untuk aplikasi sungguhan, gunakan `password_hash()` dan `password_verify()`.

## Alur Login dan Session

1. Form di `login.php` mengirim username dan password dengan method POST.
2. Password di-hash dengan md5, lalu dicocokkan ke tabel `user` memakai prepared statement.
3. Jika cocok, username disimpan di `$_SESSION['username']` dan halaman dialihkan ke `admin.php`. Jika tidak, kembali ke `login.php`.
4. `admin.php` memeriksa session. Tanpa session, pengunjung dialihkan ke `login.php`.
5. `logout.php` menghancurkan session lalu mengalihkan ke `login.php`.
