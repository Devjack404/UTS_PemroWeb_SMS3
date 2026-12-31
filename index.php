<?php
//menyertakan code dari file koneksi
include "koneksi.php";
include "partials/article_cards.php";

//daftar tag untuk tombol filter, dan bulan terakhir yang punya data mood untuk kalender
$semuaTag = ambil_semua_tag($conn);
$bulanMood = date('Y-m');
$qb = $conn->query("SELECT DATE_FORMAT(MAX(a.tanggal), '%Y-%m') AS bln FROM article a JOIN article_ai ai ON ai.article_id = a.id");
if ($qb && ($rb = $qb->fetch_assoc()) && $rb['bln']) {
    $bulanMood = $rb['bln'];
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Daily Journal</title>
  <link rel="icon" href="img/logo.png" />
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=VT323&display=swap" rel="stylesheet" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet" />
  <style>
    .font {
      font-family: "Press Start 2P", system-ui;
      font-weight: 400;
      font-style: normal;
    }

    .font2 {
      font-family: "VT323", monospace;
      font-weight: 400;
      font-style: normal;
    }

    .gallery-carousel {
      max-width: 500px;
      margin: 0 auto;
    }

    .gallery-inner {
      height: 350px;
      overflow: hidden;
    }

    .gallery-item {
      height: 100%;
    }

    .gallery-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
    }

    @media (max-width: 576px) {
      .gallery-inner {
        height: 240px;
      }
    }
  </style>
</head>

<body>
  <!-- awal navigasi -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top border-bottom border-3 border-dark">
    <div class="container">
      <a class="font2 navbar-brand fs-3" href="#">My daily Journey</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="font2 navbar-nav ms-auto mb-2 mb-lg-0 text-dark gap-3">
          <li class="nav-item-a border border-3 border-dark">
            <a class="nav-link" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#article">Article</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#gallery">Gallery</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#mood">Mood</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="#schedule">Schedule</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#profile">Profile</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login.php" target="_blank">Login</a>
          </li>

        </ul>

        <!-- Tombol Theme Switcher -->
        <div class="d-flex ms-2">
          <button id="btnTheme" type="button" onclick="toggleTheme()" class="btn btn-sm btn-danger">
            <i class="bi bi-moon-stars-fill"></i>
          </button>
        </div>

      </div>
    </div>
  </nav>
  <!-- akhir navigasi -->

  <!-- awal hero -->
  <section id="hero" class="text-center p-5 text-sm-start bg-danger-subtle border-bottom border-3 border-dark ">
    <div class="container">
      <div class="d-sm-flex flex-sm-row-reverse align-items-center justify-content-between">
        <img src="img/karakter.png" class="img-fluid" width="300" alt="Banner" />
        <div>
          <h1 class="font2 fw-bold display-4">
            Create Memories, Save Memories, Everyday
          </h1>
          <h4 class="font2 lead display-6">
            Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
          </h4>
          <p class="mt-3 mb-0 fw-semibold">
            <i class="bi bi-calendar3 text-danger me-1"></i>
            <span id="tanggal"></span>
            &nbsp;|&nbsp;
            <i class="bi bi-clock text-danger me-1"></i>
            <span id="jam"></span>
          </p>
        </div>
      </div>
    </div>
  </section>
  <!-- akhir hero -->

  <!-- awal artikel -->
  <section id="article" class="text-center p-5 border-bottom border-3  border-dark">
    <div class="container">
      <h1 class="font2 fw-bold display-4 pb-3">Article</h1>
      <?php if (count($semuaTag) > 0) { ?>
      <!-- filter tag hasil analisis AI / input manual -->
      <div class="mb-4" role="group" aria-label="Filter artikel per tag">
        <button type="button" class="btn btn-sm btn-danger btn-filter-tag me-1 mb-1" data-tag="" aria-pressed="true">Semua</button>
        <?php foreach ($semuaTag as $tag => $jumlah) { ?>
        <button type="button" class="btn btn-sm btn-outline-danger btn-filter-tag me-1 mb-1" data-tag="<?= e($tag) ?>" aria-pressed="false">#<?= e($tag) ?> (<?= (int)$jumlah ?>)</button>
        <?php } ?>
      </div>
      <?php } ?>
      <div id="daftarArtikel" class="font2 row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php tampil_kartu_artikel($conn); ?>
      </div>
    </div>
  </section>
  <!-- akhir artikel -->

  <!-- awal galeri -->
  <section id="gallery" class="text-center p-5 bg-danger-subtle border-bottom border-3  border-dark">
    <div class="container">
      <h1 class="font2 fw-bold display-4 pb-3">Gallery</h1>
      <div id="carouselExample" class="carousel slide gallery-carousel">
        <div class="carousel-inner gallery-inner">
          <?php
          //foto galeri dibaca dari database (dikelola lewat admin)
          $qg = $conn->query("SELECT judul, gambar, alt_text FROM gallery ORDER BY tanggal DESC, id DESC");
          $adaFoto = false;
          while ($g = $qg->fetch_assoc()) {
              $adaFoto = true;
          ?>
          <div class="carousel-item gallery-item <?= $adaFoto && !isset($sudahAktif) ? 'active' : '' ?>">
            <img src="img/<?= e($g['gambar']) ?>" class="d-block w-100 gallery-img" alt="<?= e($g['alt_text'] ?: $g['judul']) ?>" />
            <div class="carousel-caption d-none d-md-block"><span class="badge text-bg-dark"><?= e($g['judul']) ?></span></div>
          </div>
          <?php $sudahAktif = true; } ?>
          <?php if (!$adaFoto) { ?>
          <div class="carousel-item gallery-item active p-5"><p class="text-body-secondary mb-0">Belum ada foto galeri.</p></div>
          <?php } ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  </section>
  <!-- akhir galeri -->

  <!-- awal kalender mood -->
  <section id="mood" class="text-center p-5 border-bottom border-3 border-dark">
    <div class="font2 container">
      <h1 class="fw-bold display-4 pb-3">Kalender Mood</h1>
      <p class="text-body-secondary">Warna tiap tanggal menunjukkan mood jurnal hari itu (hasil analisis AI atau input manual).</p>
      <div id="kalenderMood" class="mx-auto" style="max-width: 480px;" data-bulan="<?= e($bulanMood) ?>"></div>
    </div>
  </section>
  <!-- akhir kalender mood -->

  <!-- awal jadwal kuliah -->
  <section id="schedule" class="text-center border-bottom border-3 border-dark p-5 ">
    <div class="container">
      <h1 class="font2 fw-bold display-4 pb-4">Jadwal Kuliah &amp; Kegiatan Mahasiswa</h1>
      <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
        <!-- Senin -->
        <div class="col">
          <div class="card h-100 border border-3 border-dark">
            <div class="card-header bg-primary text-white fw-bold font2">Senin</div>
            <div class="card-body d-flex flex-column justify-content-center">
              <div class="mb-2">
                <h6 class="font2 fw-bold text-danger mb-1">07.00 - 09.30</h6>
                <p class="font2 mb-1 fw-medium">Logika Informatika</p>
                <small class="font2 badge bg-danger-subtle text-danger-emphasis">Ruang H.3.8</small>
              </div>
              <hr class="my-2 border-danger-subtle" />
              <div class="mb-2">
                <h6 class="font2 fw-bold text-danger mb-1">09.30 - 12.00</h6>
                <p class="font2 mb-1 fw-medium">Probabilitas dan Statistik</p>
                <small class="font2 badge bg-danger-subtle text-danger-emphasis">Ruang H.4.1</small>
              </div>
              <hr class="my-2 border-danger-subtle" />
              <div>
                <h6 class="font2 fw-bold text-danger mb-1">16.20 - 18.00</h6>
                <p class="font2 mb-1 fw-medium">Basis Data</p>
                <small class="font2 badge bg-danger-subtle text-danger-emphasis">Ruang H.4.9</small>
              </div>
            </div>
          </div>
        </div>
        <!-- Selasa -->
        <div class="col">
          <div class="card h-100 border border-3 border-dark">
            <div class="font2 card-header bg-danger text-white fw-bold">Selasa</div>
            <div class="card-body d-flex flex-column justify-content-center">
              <div class="font2">
                <h6 class="font2 fw-bold text-danger mb-1">14.10 - 15.50</h6>
                <p class="font2 mb-1 fw-medium">Pemrograman Berbasis Web</p>
                <small class="badge bg-danger-subtle text-danger-emphasis">Ruang H.7.1</small>
              </div>
            </div>
          </div>
        </div>
        <!-- Rabu -->
        <div class="col">
          <div class="card h-100 border border-3 border-dark">
            <div class="font2 card-header bg-success text-white fw-bold">Rabu</div>
            <div class="font2 card-body d-flex flex-column justify-content-center">
              <div class="mb-2">
                <h6 class="fw-bold text-danger mb-1">09.30 - 12.00</h6>
                <p class="mb-1 fw-medium">Rekayasa Perangkat Lunak</p>
                <small class="badge bg-danger-subtle text-danger-emphasis">Ruang H.5.10</small>
              </div>
              <hr class="my-2 border-danger-subtle" />
              <div>
                <h6 class="fw-bold text-danger mb-1">12.30 - 15.00</h6>
                <p class="mb-1 fw-medium">Kriptografi</p>
                <small class="badge bg-danger-subtle text-danger-emphasis">Kulino</small>
              </div>
            </div>
          </div>
        </div>
        <!-- Kamis -->
        <div class="col">
          <div class="card h-100 border border-3 border-dark">
            <div class="font2 card-header bg-info text-white fw-bold">Kamis</div>
            <div class="font2 card-body d-flex flex-column justify-content-center">
              <div class="mb-2">
                <h6 class="fw-bold text-danger mb-1">08.40 - 10.20</h6>
                <p class="mb-1 fw-medium">Basis Data</p>
                <small class="badge bg-danger-subtle text-danger-emphasis">Ruang H.7.1</small>
              </div>
              <hr class="my-2 border-danger-subtle" />
              <div>
                <h6 class="fw-bold text-danger mb-1">12.30 - 15.00</h6>
                <p class="mb-1 fw-medium">Sistem Operasi</p>
                <small class="badge bg-danger-subtle text-danger-emphasis">Ruang H.3.1</small>
              </div>
            </div>
          </div>
        </div>
        <!-- Jumat -->
        <div class="col">
          <div class="card h-100 border border-3 border-dark">
            <div class="font2 card-header bg-warning text-white fw-bold">Jumat</div>
            <div class="font2 card-body d-flex flex-column justify-content-center">
              <div>
                <h6 class="fw-bold text-danger mb-1">09.30 - 12.00</h6>
                <p class="mb-1 fw-medium">Penambangan Data</p>
                <small class="badge bg-danger-subtle text-danger-emphasis">Kulino</small>
              </div>
            </div>
          </div>
        </div>
        <!-- Sabtu -->
        <div class="col">
          <div class="card h-100 border border-3 border-dark">
            <div class="font2 card-header bg-secondary text-white fw-bold">Sabtu</div>
            <div class="card-body d-flex flex-column justify-content-center">
              <p class="font2 text-secondary mb-0 fw-semibold">Tidak Ada Jadwal</p>
            </div>
          </div>
        </div>
        <!-- Minggu -->
        <div class="col">
          <div class="card h-100 border border-3 border-dark">
            <div class="font2 card-header bg-dark text-white fw-bold">Minggu</div>
            <div class="card-body d-flex flex-column justify-content-center">
              <p class="font2 text-secondary mb-0 fw-semibold">Tidak Ada Jadwal</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- akhir jadwal kuliah -->

  <!-- awal profil -->
  <section id="profile" class="p-5 bg-danger-subtle border-bottom border-3 border-dark">
    <div class="container">
      <h1 class="font2 fw-bold display-4 pb-4 text-center">Profil Mahasiswa</h1>
      <div class="d-flex flex-column flex-md-row align-items-center justify-content-center gap-4">
        <div class="text-center">
          <img src="img/profile.png" alt="Juan Richard Samarera Sabarofek"
            class="rounded-circle shadow border border-4 border-dark img-fluid"
            style="width: 220px; height: 220px; object-fit: cover; object-position: center;" />
        </div>
        <div class="card border border-3 border-dark" style="max-width: 550px; width: 100%;">
          <div class="font2 card-body p-4">
            <h4 class="card-title fw-bold text-center text-md-start mb-1 text-danger">
              Juan Richard Samarera Sabarofek
            </h4>
            <p class="text-muted text-center text-md-start mb-3">
              Mahasiswa Teknik Informatika
            </p>
            <div class="table-responsive">
              <table class="table table-borderless align-middle mb-0">
                <tbody>
                  <tr>
                    <th scope="row" class="text-nowrap" style="width: 32%;">
                      <i class="bi bi-person-badge text-danger me-2"></i>NIM
                    </th>
                    <td style="width: 5%;">:</td>
                    <td class="fw-medium">A11.2025.16445</td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-nowrap">
                      <i class="bi bi-mortarboard text-danger me-2"></i>Program Studi
                    </th>
                    <td>:</td>
                    <td class="fw-medium">Teknik Informatika</td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-nowrap">
                      <i class="bi bi-envelope-at text-danger me-2"></i>Email
                    </th>
                    <td>:</td>
                    <td>
                      <a href="mailto:111202516445@mhs.dinus.ac.id" class="text-danger text-decoration-none fw-medium">
                        111202516445@mhs.dinus.ac.id
                      </a>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-nowrap">
                      <i class="bi bi-telephone text-danger me-2"></i>Telepon
                    </th>
                    <td>:</td>
                    <td>
                      <a href="tel:082197325132" class="text-danger text-decoration-none fw-medium">
                        082197325132
                      </a>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-nowrap">
                      <i class="bi bi-geo-alt text-danger me-2"></i>Alamat
                    </th>
                    <td>:</td>
                    <td class="fw-medium">Wasior</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- akhir profil -->

  <!-- awal footer -->
  <footer class="text-center p-5 border-top">
    <div>
      <a href="https://www.instagram.com/udinusofficial"><i class="bi bi-instagram h2 p-2 text-danger"></i></a>
      <a href="https://twitter.com/udinusofficial"><i class="bi bi-twitter-x h2 p-2 text-danger"></i></a>
      <a href="https://wa.me/+62812685577"><i class="bi bi-whatsapp h2 p-2 text-danger"></i></a>
    </div>
    <div class="text-body-secondary mt-2">
      Juan Richard &copy; 2026
    </div>
  </footer>
  <!-- akhir footer -->

  <!-- Tombol Back to Top -->
  <button
    id="backToTop"
    class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
  >
    <i class="bi bi-arrow-up" title="Back to Top"></i>
  </button>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
  <script src="assets/js/smart-journal.js"></script>

  <!-- Theme Switcher CSS -->
  <style>
    /* ===== DARK THEME ===== */
    body.dark-theme {
      background-color: #1a1a2e !important;
      color: #e0e0e0 !important;
    }

    /* Navbar */
    body.dark-theme .navbar {
      background-color: #16213e !important;
      border-bottom-color: #0f3460 !important;
    }
    body.dark-theme .navbar-brand {
      color: #e05c5c !important;
    }
    body.dark-theme .nav-link {
      color: #e0e0e0 !important;
    }
    body.dark-theme .nav-link:hover {
      color: #ffffff !important;
    }
    body.dark-theme .nav-item-a:hover .nav-link {
      color: #1a1a2e !important;
    }
    body.dark-theme .navbar-toggler {
      border-color: #c8c8c8 !important;
    }
    body.dark-theme .navbar-toggler-icon {
      filter: invert(1);
    }

    /* Section background (menimpa bg-danger-subtle agar tidak terlalu merah di dark) */
    body.dark-theme section {
      background-color: #1a1a2e !important;
      color: #e0e0e0 !important;
    }
    body.dark-theme .bg-danger-subtle {
      background-color: #1f1030 !important;
    }

    /* Judul & teks umum */
    body.dark-theme h1,
    body.dark-theme h4,
    body.dark-theme h5,
    body.dark-theme h6 {
      color: #f0f0f0 !important;
    }
    body.dark-theme p,
    body.dark-theme .lead {
      color: #cccccc !important;
    }
    body.dark-theme span {
      color: #dddddd !important;
    }

    /* Card */
    body.dark-theme .card {
      background-color: #16213e !important;
      border-color: #0f3460 !important;
      color: #e0e0e0 !important;
    }
    body.dark-theme .card-title {
      color: #f0f0f0 !important;
    }
    body.dark-theme .card-text {
      color: #c0c0c0 !important;
    }
    body.dark-theme .card-footer {
      background-color: #0f3460 !important;
      border-top: 1px solid #1a4a8a !important;
    }
    body.dark-theme .card-footer small,
    body.dark-theme .text-body-secondary {
      color: #9999bb !important;
    }

    /* Badge jadwal */
    body.dark-theme .bg-danger-subtle.text-danger-emphasis,
    body.dark-theme .badge.bg-danger-subtle {
      background-color: #3d1515 !important;
      color: #ff9999 !important;
    }

    /* Table (di profil) — override Bootstrap --bs-table-bg agar tidak putih */
    body.dark-theme .table {
      --bs-table-bg: transparent !important;
      --bs-table-striped-bg: transparent !important;
      --bs-table-hover-bg: transparent !important;
      --bs-table-color: #e0e0e0 !important;
      color: #e0e0e0 !important;
      border-color: #2a3f6a !important;
    }
    body.dark-theme .table > :not(caption) > * > * {
      background-color: transparent !important;
      color: #e0e0e0 !important;
      border-bottom-color: #2a3f6a !important;
    }
    body.dark-theme .table th {
      color: #ff9090 !important;
      font-weight: 600 !important;
    }
    body.dark-theme .table td {
      color: #e8e8e8 !important;
    }
    body.dark-theme .table td a {
      color: #ff8080 !important;
    }
    body.dark-theme .fw-medium {
      color: #e8e8e8 !important;
    }
    body.dark-theme .text-muted {
      color: #9999bb !important;
    }

    /* Link warna merah di dark mode agar tetap terbaca */
    body.dark-theme .text-danger {
      color: #ff7070 !important;
    }

    /* Footer */
    body.dark-theme footer {
      background-color: #16213e !important;
      color: #cccccc !important;
      border-top-color: #0f3460 !important;
    }

    /* Profile card */
    body.dark-theme .table-responsive {
      background-color: transparent !important;
    }
    /* Pastikan semua elemen di dalam card profil terbaca */
    body.dark-theme #profile .card-body * {
      border-color: #2a3f6a !important;
    }

    /* Jam & tanggal di hero */
    body.dark-theme #tanggal,
    body.dark-theme #jam {
      color: #f0d080 !important;
    }
    body.dark-theme .bi-calendar3,
    body.dark-theme .bi-clock {
      color: #e05c5c !important;
    }

    /* Header hari pada card jadwal kuliah tetap sama warnanya saat mode gelap */
    body.dark-theme #schedule .card-header {
      color: #ffffff !important;
    }
    body.dark-theme #schedule .card-header.bg-primary {
      background-color: var(--bs-primary) !important;
    }
    body.dark-theme #schedule .card-header.bg-danger {
      background-color: var(--bs-danger) !important;
    }
    body.dark-theme #schedule .card-header.bg-success {
      background-color: var(--bs-success) !important;
    }
    body.dark-theme #schedule .card-header.bg-info {
      background-color: var(--bs-info) !important;
    }
    body.dark-theme #schedule .card-header.bg-warning {
      background-color: var(--bs-warning) !important;
    }
    body.dark-theme #schedule .card-header.bg-secondary {
      background-color: var(--bs-secondary) !important;
    }
    body.dark-theme #schedule .card-header.bg-dark {
      background-color: var(--bs-dark) !important;
    }
  </style>

  <!-- Theme Switcher + Tanggal Jam + Scroll to Top JavaScript -->
  <script type="text/javascript">
    /* ---- THEME SWITCHER ---- */
    function toggleTheme() {
      const btnTheme = document.getElementById("btnTheme");
      const isDark = document.body.classList.toggle("dark-theme");

      if (isDark) {
        btnTheme.className = "btn btn-sm btn-warning";
        btnTheme.innerHTML = '<i class="bi bi-sun-fill"></i> ';
      } else {
        btnTheme.className = "btn btn-sm btn-danger";
        btnTheme.innerHTML = '<i class="bi bi-moon-stars-fill"></i>';
      }
    }

    /* ---- TANGGAL & JAM REAL TIME ---- */
    function tampilWaktu() {
      const waktu = new Date();

      const tanggal = waktu.getDate();
      const bulan   = waktu.getMonth();
      const tahun   = waktu.getFullYear();
      const jam     = waktu.getHours();
      const menit   = waktu.getMinutes();
      const detik   = waktu.getSeconds();

      const arrBulan = ["1","2","3","4","5","6","7","8","9","10","11","12"];

      const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
      const jam_full =
        String(jam).padStart(2,"0") + ":" +
        String(menit).padStart(2,"0") + ":" +
        String(detik).padStart(2,"0");

      document.getElementById("tanggal").innerHTML = tanggal_full;
      document.getElementById("jam").innerHTML     = jam_full;
    }
    tampilWaktu();
    setInterval(tampilWaktu, 1000);

    /* ---- SCROLL TO TOP ---- */
    const backToTop = document.getElementById("backToTop");

    backToTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });

    window.addEventListener("scroll", function () {
      if (window.scrollY > 300) {
        backToTop.classList.remove("d-none");
      } else {
        backToTop.classList.add("d-none");
      }
    });
  </script>
</body>

</html>