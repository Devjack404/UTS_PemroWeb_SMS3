<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit; //hentikan script supaya isi halaman tidak ikut terkirim
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>" />
  <title>My Daily Journal | Admin</title>
  <link rel="icon" href="img/logo.png" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
  />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous"
  />
</head>

<body class="min-vh-100 d-flex flex-column">
  <!-- nav begin -->
  <nav class="navbar navbar-expand-sm bg-body-tertiary sticky-top bg-danger-subtle">
    <div class="container">
      <a class="navbar-brand" target="_blank" href=".">My Daily Journal</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
          <li class="nav-item">
            <a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="admin.php?page=article">Article</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="admin.php?page=gallery">Gallery</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="admin.php?page=ailog">AI Log</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-danger fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <?= e($_SESSION['username']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- nav end -->

  <!-- content begin -->
  <section id="content" class="p-5 flex-grow-1">
    <div class="container">
      <?php
      //mengambil nilai parameter page dari url
      if (isset($_GET['page'])) {
          $page = $_GET['page'];
      } else {
          $page = "dashboard";
      }

      //hanya halaman dalam daftar ini yang boleh di-include, supaya
      //parameter page di url tidak bisa dipakai membuka file lain
      if (!in_array($page, ["dashboard", "article", "gallery", "ailog"], true)) {
          $page = "dashboard";
      }

      echo '<h4 class="lead display-6 pb-2 border-bottom border-danger-subtle">' . e($page === 'ailog' ? 'AI Log' : ucfirst($page)) . '</h4>';
      include($page . ".php");
      ?>
    </div>
  </section>
  <!-- content end -->

  <!-- footer begin -->
  <footer class="text-center p-3 bg-danger-subtle">
    <div>
      <a href="https://www.instagram.com/udinusofficial"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
      <a href="https://twitter.com/udinusofficial"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
      <a href="https://wa.me/+62812685577"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
    </div>
    <div>Juan Richard &copy; 2026</div>
  </footer>
  <!-- footer end -->

  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"
  ></script>
</body>

</html>
