-- Database untuk project Smart Journal (Web Daily Journal + fitur AI)
-- Aman di-import berulang: tabel dibuat hanya jika belum ada, data awal hanya jika kosong.
-- CREATE DATABASE IF NOT EXISTS webdailyjournal CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE webdailyjournal;

-- ===== user =====
CREATE TABLE IF NOT EXISTS user (
  id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password TEXT NOT NULL,
  foto TEXT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- akun demo: admin / Admin#2026 (disimpan dengan password_hash, bukan md5)
-- akun lama bermd5 tetap bisa login dan otomatis di-upgrade ke password_hash saat login pertama
INSERT INTO user (username, password)
SELECT 'admin', '$2y$10$GiFRGh4p30GmWOQVCPn/c.q0Ow5l5351q4EXj1UiMTWpIfaQkAQR6'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM user WHERE username = 'admin');

-- ===== article =====
CREATE TABLE IF NOT EXISTS article (
  id INT(11) NOT NULL AUTO_INCREMENT,
  judul TEXT NULL,
  isi TEXT NULL,
  gambar TEXT NULL,
  tanggal DATETIME NULL,
  username VARCHAR(50) NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- artikel awal, hanya diisi jika tabel article masih kosong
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

-- ===== gallery (baru) =====
CREATE TABLE IF NOT EXISTS gallery (
  id INT(11) NOT NULL AUTO_INCREMENT,
  judul VARCHAR(150) NOT NULL,
  gambar VARCHAR(255) NOT NULL,
  alt_text VARCHAR(255) NULL,
  tanggal DATETIME NULL,
  username VARCHAR(50) NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- foto galeri awal (gambar bawaan di folder img), hanya jika tabel masih kosong
INSERT INTO gallery (judul, gambar, alt_text, tanggal, username)
SELECT * FROM (
  SELECT 'Galeri 1' AS judul, 'gal1.jpg' AS gambar, 'Foto kegiatan 1' AS alt_text, '2026-12-13 09:05:00' AS tanggal, 'admin' AS username
  UNION ALL SELECT 'Galeri 2', 'gal2.jpg', 'Foto kegiatan 2', '2026-12-13 09:04:00', 'admin'
  UNION ALL SELECT 'Galeri 3', 'gal3.jpg', 'Foto kegiatan 3', '2026-12-13 09:03:00', 'admin'
  UNION ALL SELECT 'Galeri 4', 'gal4.jpg', 'Foto kegiatan 4', '2026-12-13 09:02:00', 'admin'
  UNION ALL SELECT 'Galeri 5', 'gal5.jpg', 'Foto kegiatan 5', '2026-12-13 09:01:00', 'admin'
) AS awal
WHERE NOT EXISTS (SELECT 1 FROM gallery);

-- ===== article_ai (baru): hasil analisis AI atau input manual, satu baris per artikel =====
CREATE TABLE IF NOT EXISTS article_ai (
  id INT(11) NOT NULL AUTO_INCREMENT,
  article_id INT(11) NOT NULL,
  tags VARCHAR(255) NOT NULL DEFAULT '',
  mood ENUM('positif','netral','negatif') NOT NULL,
  mood_word VARCHAR(30) NOT NULL DEFAULT '',
  ringkasan TEXT NULL,
  sumber ENUM('ai','manual') NOT NULL DEFAULT 'ai',
  status ENUM('ok','gagal','pending') NOT NULL DEFAULT 'ok',
  model VARCHAR(50) NOT NULL DEFAULT '',
  updated_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_article (article_id),
  CONSTRAINT fk_article_ai_article FOREIGN KEY (article_id) REFERENCES article (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- contoh hasil untuk artikel awal (sumber 'manual', supaya filter tag dan kalender mood bisa dicoba tanpa AI)
INSERT INTO article_ai (article_id, tags, mood, mood_word, ringkasan, sumber, status, model, updated_at)
SELECT a.id, d.tags, d.mood, d.mood_word, d.ringkasan, 'manual', 'ok', '', NOW()
FROM article a
JOIN (
  SELECT 'Perpustakaan Kampus' AS judul, 'kuliah,perpustakaan,tugas' AS tags, 'positif' AS mood, 'fokus' AS mood_word, 'Mencari referensi dan mengerjakan tugas di perpustakaan kampus.' AS ringkasan
  UNION ALL SELECT 'Ruang Kelas', 'kuliah,diskusi,dosen', 'positif', 'antusias', 'Belajar dan berdiskusi dengan dosen di ruang kelas.'
  UNION ALL SELECT 'Kelompok Belajar', 'kuliah,kelompok,proyek', 'netral', 'sibuk', 'Membedah materi dan mengerjakan proyek bersama teman.'
  UNION ALL SELECT 'Laboratorium Komputer', 'kuliah,praktikum,pemrograman', 'netral', 'penasaran', 'Praktikum pemrograman bersama asisten laboratorium.'
  UNION ALL SELECT 'Organisasi Mahasiswa', 'organisasi,kepanitiaan,teman', 'positif', 'senang', 'Aktif di kepanitiaan dan komunitas kampus.'
) d ON d.judul = a.judul
WHERE NOT EXISTS (SELECT 1 FROM article_ai x WHERE x.article_id = a.id);

-- ===== ai_log (baru): catatan semua panggilan AI, termasuk kegagalan =====
CREATE TABLE IF NOT EXISTS ai_log (
  id INT(11) NOT NULL AUTO_INCREMENT,
  article_id INT(11) NULL,
  fitur VARCHAR(30) NOT NULL,
  status ENUM('ok','error') NOT NULL,
  http_code INT(11) NOT NULL DEFAULT 0,
  pesan TEXT NULL,
  durasi_ms INT(11) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== monthly_reflection (baru): refleksi bulanan hasil AI atau input manual =====
CREATE TABLE IF NOT EXISTS monthly_reflection (
  id INT(11) NOT NULL AUTO_INCREMENT,
  bulan CHAR(7) NOT NULL,
  ringkasan TEXT NOT NULL,
  sumber ENUM('ai','manual') NOT NULL DEFAULT 'ai',
  model VARCHAR(50) NOT NULL DEFAULT '',
  updated_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_bulan (bulan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
