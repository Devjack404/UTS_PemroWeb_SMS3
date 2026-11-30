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

## Teknologi

- HTML
- PHP
- Bootstrap 5.3.8
- Bootstrap Icons
- CSS
- JavaScript

## Struktur Project

- `index.html` — Halaman utama My Daily Journal (memuat menu `Login` pada navbar)
- `login.php` — Halaman form login beserta validasi JavaScript & pemrosesan PHP
- `img/` — Aset gambar dan icon (`logo.png`, `banner.jpg`, `keg1.jpg`–`keg5.jpg`, `gal1.jpg`–`gal5.jpg`, `profile.png`)

## Cara Menjalankan Project

Karena project ini sudah menggunakan PHP (`login.php`), halaman tidak bisa dijalankan dengan membuka file secara langsung (`file://`) atau Live Server statis. Jalankan menggunakan web server PHP dengan salah satu cara berikut:

### Opsi 1: Menggunakan XAMPP (Apache)

1. Install dan buka **XAMPP Control Panel**, lalu klik **Start** pada module **Apache** (dan **MySQL** jika diperlukan).
2. Salin folder project ini ke dalam direktori `htdocs` XAMPP (misalnya `C:\xampp\htdocs\pbw\latihan_php1` pada Windows, atau `/opt/lampp/htdocs/pbw/latihan_php1` pada Linux).
3. Buka web browser dan akses melalui URL:
   - Halaman utama: `http://localhost/pbw/latihan_php1/` (atau sesuai nama folder di dalam `htdocs`)
   - Halaman login: `http://localhost/pbw/latihan_php1/login.php` (atau klik menu **Login** di pojok kanan atas navbar)

### Opsi 2: Menggunakan PHP Built-in Server (Terminal)

1. Pastikan PHP sudah terinstall (`php -v`).
2. Buka terminal di dalam folder root project ini, lalu jalankan:
   ```bash
   php -S localhost:8000
   ```
3. Buka web browser dan akses:
   - Halaman utama: `http://localhost:8000/index.html`
   - Halaman login: `http://localhost:8000/login.php`

## Pengujian Form Login (`login.php`)

Kredensial dummy yang digunakan di `login.php`:

- **Username**: `admin`
- **Password**: `123456`

Skenario pengujian yang dapat dicoba:

1. **Input kosong (JavaScript aktif)**:
   - Jika `Username` kosong, muncul pop-up `alert("Username tidak boleh kosong!")` dan form tidak dikirim ke server.
   - Jika `Password` kosong, muncul pop-up `alert("Password tidak boleh kosong!")` dan form tidak dikirim ke server.
2. **Input kosong (JavaScript dinonaktifkan di browser)**:
   - Validasi server-side PHP tetap menahan proses dan menampilkan pesan `Username tidak boleh kosong!` atau `Password tidak boleh kosong!`.
3. **Username dan password benar** (`admin` / `123456`):
   - Menampilkan data `$_POST` (`user : admin` dan `pass : 123456`) serta pesan `Username dan Password Benar`.
4. **Username atau password salah**:
   - Menampilkan data `$_POST` serta pesan `Username dan Password Salah`.

