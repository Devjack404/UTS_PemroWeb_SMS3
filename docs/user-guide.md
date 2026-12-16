# User Guide: Smart Journal

> Tambahkan screenshot ke folder `docs/img/` lalu ganti setiap baris *[Screenshot: ...]* dengan `![keterangan](img/nama-file.png)`.

## 1. Halaman publik

Buka URL aplikasi. Dari atas ke bawah: Hero, **Article**, **Gallery**, **Kalender Mood**, Jadwal, Profil.

- **Filter tag**: di atas daftar artikel ada tombol `#tag (jumlah)`. Klik satu tag untuk menampilkan artikel dengan tag itu; klik **Semua** untuk kembali. Klik tag di kartu artikel juga memfilter.
- **Badge mood**: tiap kartu yang sudah dianalisis menampilkan mood (hijau positif, abu netral, merah negatif) dan kata suasana. Jika ada ringkasan, tampil sebagai *TL;DR*.
- **Kalender Mood**: warna tanggal = mood jurnal hari itu. Panah kiri/kanan berpindah bulan; arahkan kursor ke tanggal untuk melihat judul artikelnya.

*[Screenshot: halaman publik dengan filter tag dan kalender mood]*

## 2. Login admin

Klik **Login** di menu, masukkan username dan password (akun demo: `admin` / `Admin#2026`). Setelah masuk, menu admin: **Dashboard**, **Article**, **Gallery**, **AI Log**, dan nama pengguna (Logout).

*[Screenshot: halaman login]*

## 3. Mengelola artikel

Menu **Article**: tombol **Tambah Article** (judul, isi, gambar opsional maks 500 KB), ikon pensil untuk edit, ikon silang untuk hapus, dan kolom pencarian (minimal 3 karakter).

*[Screenshot: tabel artikel]*

## 4. Menganalisis dengan AI

1. Di tabel **Article**, kolom **Tag & Mood (AI)**, klik **Analisis AI** pada artikel yang diinginkan.
2. Tunggu beberapa detik. Tag, mood, dan kata suasana muncul sebagai badge; label kecil menunjukkan "oleh AI".
3. Untuk menganalisis ulang, klik **Analisis ulang**.

Tombol Analisis AI hanya muncul jika AI aktif di `config.php`. Hasil tersimpan di database dan langsung dipakai halaman publik.

*[Screenshot: kolom Tag & Mood setelah analisis]*

## 5. Jika AI gagal atau dimatikan

Jika analisis gagal (kuota habis, jaringan, respons tidak sesuai), muncul pesan peringatan dan **form manual** terbuka otomatis. Form manual juga bisa dibuka kapan saja lewat tombol **Manual**:

1. Isi tag (pisahkan dengan koma, maksimal 5).
2. Pilih mood (positif, netral, negatif) dan isi kata suasana (opsional).
3. Klik **Simpan**. Label berubah menjadi "manual".

Filter tag dan kalender mood bekerja sama untuk hasil AI maupun manual.

*[Screenshot: modal Tag dan Mood Manual]*

## 6. Mengelola galeri

Menu **Gallery**: **Tambah Foto** (judul, teks alternatif untuk aksesibilitas, foto JPG/PNG/GIF maks 500 KB), edit (ganti judul/teks/foto), dan hapus. Foto tampil di carousel halaman publik.

*[Screenshot: halaman Gallery admin]*

## 7. Memantau AI

- **Dashboard** menampilkan jumlah artikel, galeri, artikel yang dianalisis AI, dan jumlah kegagalan AI.
- **AI Log** menampilkan 50 panggilan terakhir: waktu, artikel, status, kode HTTP, durasi, dan pesan. Gunakan ini untuk mencari penyebab jika analisis gagal.

*[Screenshot: AI Log]*

## 8. Logout

Klik nama pengguna di pojok kanan atas, lalu **Logout**.
