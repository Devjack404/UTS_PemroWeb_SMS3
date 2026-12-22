# My Daily Journal

Website sederhana untuk menampilkan aktivitas dan kegiatan sehari-hari mahasiswa, dilengkapi dengan login dan halaman admin untuk mengelola artikel menggunakan PHP dan Bootstrap 5.

## Fitur

- Artikel ditampilkan dinamis dari database, serta galeri kegiatan
- Jadwal kuliah
- Profil mahasiswa
- Tampilan dark mode dan light mode
- Menampilkan tanggal dan jam secara real-time
- Tombol kembali ke atas
- Menu navigasi **Login** yang mengarah ke `login.php`
- Form login dengan validasi client-side (JavaScript) dan server-side (PHP)
- Autentikasi login ke database MySQL/MariaDB (prepared statement, password md5)
- Halaman admin yang dilindungi session, serta logout
- Dashboard berisi jumlah artikel
- Tambah, edit, dan hapus artikel lewat modal Bootstrap, termasuk unggah gambar (JPG, JPEG, PNG, GIF, maksimal 500 KB)

## Cara Menjalankan Project

Yang dibutuhkan: [XAMPP](https://www.apachefriends.org/) (Apache, PHP, dan MySQL). Koneksi internet diperlukan untuk memuat Bootstrap dari CDN.

### 1. Salin project ke `htdocs`

Unduh project ini (**Code → Download ZIP**, lalu ekstrak) atau clone:

```bash
git clone https://github.com/Devjack404/UTS_PemroWeb_SMS3.git latihan_php3
```

Letakkan foldernya sebagai `htdocs/pbw/latihan_php3`, sehingga `login.php` berada langsung di dalamnya.

- Windows: `C:\xampp\htdocs\pbw\latihan_php3`
- Linux: `/opt/lampp/htdocs/pbw/latihan_php3`

### 2. Nyalakan Apache dan MySQL

Windows: buka XAMPP Control Panel, klik **Start** pada Apache dan MySQL. Linux: `sudo /opt/lampp/lampp start`.

#### Jika port 80 atau 3306 sudah dipakai program lain

Gejalanya Apache gagal start (`Another web server is already running`) atau muncul `Connection failed`. Pindahkan Apache ke port **8080**.

Windows: di XAMPP Control Panel klik **Config** pada Apache → `httpd.conf`, ubah `Listen 80` menjadi `Listen 8080`, simpan, lalu klik **Start**.

Linux:

```bash
# pindahkan Apache ke port 8080 (cukup sekali)
sudo sed -i 's/^Listen 80$/Listen 8080/' /opt/lampp/etc/httpd.conf

# bebaskan port 3306 jika MariaDB/MySQL bawaan sistem sedang berjalan
sudo systemctl stop mariadb

# nyalakan MySQL dan Apache XAMPP
sudo /opt/lampp/lampp startmysql
sudo /opt/lampp/bin/apachectl -k start -E /opt/lampp/logs/error_log -DPHP
```

Jangan pakai `lampp start` atau `lampp startapache`: skripnya selalu mengecek port 80, jadi tetap gagal walaupun Apache sudah dipindah. Untuk mematikan, jalankan `sudo /opt/lampp/lampp stop`.

Setelah pindah port, tambahkan `:8080` pada semua alamat di langkah 3 dan 4, contoh `http://localhost:8080/pbw/latihan_php3/`.

### 3. Import database

1. Buka `http://localhost/phpmyadmin`.
2. Pilih menu **Import**, pilih file `webdailyjournal.sql`, lalu klik **Import** / **Go**.

Database `webdailyjournal`, tabel `user` dan `article`, akun awal, dan 5 artikel awal dibuat otomatis. Jika database dari latihan sebelumnya sudah ada, import ulang file ini aman: tabel `article` ditambahkan tanpa mengubah data `user`.

Khusus Linux: beri Apache izin menulis ke folder gambar supaya unggah dan hapus gambar berhasil.

```bash
sudo chown -R daemon /opt/lampp/htdocs/pbw/latihan_php3/img
```

### 4. Buka di browser

- Halaman utama: `http://localhost/pbw/latihan_php3/`
- Login admin: `http://localhost/pbw/latihan_php3/login.php`

| Username | Password |
|---|---|
| `admin` | `123456` |

### Jika ada kendala

| Kendala | Solusi |
|---|---|
| Apache atau MySQL gagal start | Port sedang dipakai program lain, lihat [bagian port di langkah 2](#jika-port-80-atau-3306-sudah-dipakai-program-lain) |
| Muncul `Connection failed` | Pastikan MySQL aktif, lalu sesuaikan username dan password di `koneksi.php` (bawaan XAMPP: `root` tanpa password) |
| Gambar gagal diunggah (`there was an error uploading your file`) | Pastikan Apache punya izin menulis ke folder `img` (lihat langkah 3) |
| Muncul `Not Found` | Periksa nama dan letak folder di `htdocs` |
| Kode PHP tampil sebagai teks atau file terunduh | Buka lewat `http://localhost/...`, bukan dengan klik ganda file atau Live Server |

## Pengujian Login

Akun awal: username `admin`, password `123456`.

1. **Input kosong**: muncul peringatan dan login tidak diproses.
2. **Username atau password salah**: tetap di halaman login.
3. **Username dan password benar**: dialihkan ke `admin.php` dan tampil Dashboard.
4. **Membuka `login.php` saat sudah login**: langsung dialihkan ke `admin.php`.
5. **Klik Logout**: kembali ke halaman login, dan `admin.php` tidak bisa diakses lagi.

## Pengujian Artikel

Login, lalu buka menu **Article**.

1. **Tambah**: klik **Tambah Article**, isi form, lalu simpan. Artikel muncul di tabel dan di halaman utama.
2. **Edit**: klik ikon pensil. Jika gambar baru tidak dipilih, gambar lama tetap dipakai. Jika diganti, file gambar lama dihapus.
3. **Hapus**: klik ikon silang, lalu konfirmasi. Data dan file gambarnya di folder `img` ikut terhapus.
4. **File bukan gambar atau lebih dari 500 KB**: muncul pesan penolakan dan data tidak disimpan.

## Teknologi

- HTML
- PHP
- MySQL / MariaDB
- Bootstrap 5.3.8
- Bootstrap Icons
- CSS
- JavaScript

## Struktur Project

- `index.php` — Halaman utama My Daily Journal, artikelnya dibaca dari database (memuat menu `Login` pada navbar)
- `login.php` — Halaman form login beserta validasi JavaScript & autentikasi PHP
- `admin.php` — Induk halaman admin, isinya ditentukan parameter `page`, hanya bisa diakses setelah login
- `dashboard.php` — Isi menu Dashboard (jumlah artikel)
- `article.php` — Isi menu Article (tabel, modal, dan proses tambah/edit/hapus)
- `upload_foto.php` — Fungsi pengecekan dan unggah gambar
- `logout.php` — Mengakhiri session lalu kembali ke halaman login
- `koneksi.php` — Konfigurasi koneksi database
- `webdailyjournal.sql` — Struktur database, user awal, dan artikel awal
- `img/` — Aset gambar dan icon (`logo.png`, `banner.jpg`, `keg1.jpg`–`keg5.jpg`, `gal1.jpg`–`gal5.jpg`, `profile.png`)

## Database

Nama database: `webdailyjournal`, dengan dua tabel.

### Tabel `user`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `INT(11)` | Primary key, auto increment |
| `username` | `VARCHAR(50)` | Nama pengguna |
| `password` | `TEXT` | Hash md5 dari password |
| `foto` | `TEXT` | Belum dipakai (dikosongkan) |

### Tabel `article`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `INT(11)` | Primary key, auto increment |
| `judul` | `TEXT` | Judul artikel |
| `isi` | `TEXT` | Isi artikel |
| `gambar` | `TEXT` | Nama file gambar di folder `img` |
| `tanggal` | `DATETIME` | Waktu artikel terakhir disimpan |
| `username` | `VARCHAR(50)` | User yang menyimpan artikel |

> md5 dipakai mengikuti materi perkuliahan. Untuk aplikasi sungguhan, gunakan `password_hash()` dan `password_verify()`.

## Alur Login dan Session

1. Form di `login.php` mengirim username dan password dengan method POST.
2. Password di-hash dengan md5, lalu dicocokkan ke tabel `user` memakai prepared statement.
3. Jika cocok, username disimpan di `$_SESSION['username']` dan halaman dialihkan ke `admin.php`. Jika tidak, kembali ke `login.php`.
4. `admin.php` memeriksa session. Tanpa session, pengunjung dialihkan ke `login.php`.
5. `logout.php` menghancurkan session lalu mengalihkan ke `login.php`.
