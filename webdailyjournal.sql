-- Database untuk project My Daily Journal
CREATE DATABASE IF NOT EXISTS webdailyjournal;
USE webdailyjournal;

CREATE TABLE IF NOT EXISTS user (
  id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password TEXT NOT NULL,
  foto TEXT NOT NULL,
  PRIMARY KEY (id)
);

-- user awal: admin / 123456 (password disimpan dalam bentuk md5)
INSERT INTO user (username, password, foto)
SELECT 'admin', MD5('123456'), ''
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM user WHERE username = 'admin');

CREATE TABLE IF NOT EXISTS article (
  id INT(11) NOT NULL AUTO_INCREMENT,
  judul TEXT NULL,
  isi TEXT NULL,
  gambar TEXT NULL,
  tanggal DATETIME NULL,
  username VARCHAR(50) NULL,
  PRIMARY KEY (id)
);

-- artikel awal, hanya diisi jika tabel article masih kosong
-- field gambar berisi nama file yang ada di folder img
INSERT INTO article (judul, isi, gambar, tanggal, username)
SELECT * FROM (
  SELECT 'Perpustakaan Kampus' AS judul, 'Tempat tenang dan nyaman untuk mencari referensi buku, jurnal ilmiah, dan menyelesaikan tugas-tugas perkuliahan dengan fokus.' AS isi, 'keg1.jpg' AS gambar, '2026-12-13 08:05:00' AS tanggal, 'admin' AS username
  UNION ALL
  SELECT 'Ruang Kelas', 'Suasana ruang belajar yang kondusif tempat mahasiswa berinteraksi, berdiskusi dengan dosen, dan memperoleh wawasan baru setiap harinya.', 'keg2.jpg', '2026-12-13 08:04:00', 'admin'
  UNION ALL
  SELECT 'Kelompok Belajar', 'Kolaborasi bersama teman seangkatan dalam membedah materi kuliah, bertukar ide, dan menyelesaikan proyek kelompok secara produktif.', 'keg3.jpg', '2026-12-13 08:03:00', 'admin'
  UNION ALL
  SELECT 'Laboratorium Komputer', 'Praktikum pemrograman dan eksplorasi teknologi digital dengan bimbingan asisten laboratorium untuk mengasah keterampilan teknis.', 'keg4.jpg', '2026-12-13 08:02:00', 'admin'
  UNION ALL
  SELECT 'Organisasi Mahasiswa', 'Mengembangkan soft skills kepemimpinan, komunikasi, dan relasi pertemanan melalui berbagai kepanitiaan dan komunitas kampus.', 'keg5.jpg', '2026-12-13 08:01:00', 'admin'
) AS awal
WHERE NOT EXISTS (SELECT 1 FROM article);
