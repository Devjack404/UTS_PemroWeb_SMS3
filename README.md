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

## Cara Menjalankan Project

Gunakan XAMPP (Apache dan MySQL).

1. Jalankan **Apache** dan **MySQL** dari XAMPP.
2. Buat database: buka `http://localhost/phpmyadmin`, lalu **Import** file `webdailyjournal.sql`.
3. Salin folder project ke `htdocs` sebagai `pbw/latihan_php2` (Windows: `C:\xampp\htdocs`, Linux: `/opt/lampp/htdocs`).
4. Buka `http://localhost/pbw/latihan_php2/login.php`.

Konfigurasi koneksi di `koneksi.php` memakai user `root` tanpa password (bawaan XAMPP). Sesuaikan jika server database berbeda.

### Perintah untuk Linux

Jalankan dari folder project. Baris pertama hanya diperlukan jika Apache atau MariaDB bawaan sistem sedang aktif (port 80 dan 3306 bentrok dengan XAMPP).

```bash
sudo systemctl stop httpd mariadb
sudo /opt/lampp/lampp start
sudo /opt/lampp/bin/mysql -u root < webdailyjournal.sql
sudo mkdir -p /opt/lampp/htdocs/pbw/latihan_php2
sudo cp -r index.html login.php admin.php logout.php koneksi.php img /opt/lampp/htdocs/pbw/latihan_php2/
```

Setelah mengubah kode, ulangi perintah `cp` agar salinan di `htdocs` ikut diperbarui.

## Pengujian Login

Akun awal: username `admin`, password `123456`.

1. **Input kosong**: muncul peringatan dan login tidak diproses.
2. **Username atau password salah**: tetap di halaman login.
3. **Username dan password benar**: dialihkan ke `admin.php` dengan teks `Selamat Datang admin`.
4. **Membuka `login.php` saat sudah login**: langsung dialihkan ke `admin.php`.
5. **Klik Logout**: kembali ke halaman login, dan `admin.php` tidak bisa diakses lagi.
