<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) {
  header("location:admin.php");
  exit;
}

//menampung pesan validasi untuk ditampilkan di halaman
$pesan = "";

//check apakah ada request dengan method POST yang dilakukan
//diproses sebelum HTML supaya header() bisa mengalihkan halaman
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // ambil nilai input
  $userInput = $_POST['user'] ?? '';
  $passInput = $_POST['pass'] ?? '';

  if ($userInput == "") {
    // Cek username kosong
    $pesan = "Username tidak boleh kosong!";
  } elseif ($passInput == "") {
    // Cek password kosong
    $pesan = "Password tidak boleh kosong!";
  } else {
    //jika lolos semua validasi, cari user berdasarkan username (prepared statement)
    $stmt = $conn->prepare("SELECT id, username, password FROM user WHERE username=?");
    $stmt->bind_param("s", $userInput);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $cocok = false;
    if ($row) {
      $hash = $row['password'];
      if (password_verify($passInput, $hash)) {
        $cocok = true;
        //upgrade otomatis jika hash lama perlu diperbarui
        if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
          $baru = password_hash($passInput, PASSWORD_DEFAULT);
          $up = $conn->prepare("UPDATE user SET password=? WHERE id=?");
          $up->bind_param("si", $baru, $row['id']);
          $up->execute();
          $up->close();
        }
      } elseif (preg_match('/^[a-f0-9]{32}$/i', $hash) && hash_equals(strtolower($hash), md5($passInput))) {
        //akun lama dari database versi md5: terima sekali lalu ganti ke password_hash()
        $cocok = true;
        $baru = password_hash($passInput, PASSWORD_DEFAULT);
        $up = $conn->prepare("UPDATE user SET password=? WHERE id=?");
        $up->bind_param("si", $baru, $row['id']);
        $up->execute();
        $up->close();
      }
    }

    if ($cocok) {
      //cegah session fixation, lalu simpan username dalam session
      session_regenerate_id(true);
      $_SESSION['username'] = $row['username'];
      header("location:admin.php");
      exit;
    }
    //jika data tidak cocok, tetap di halaman login dengan pesan umum
    $pesan = "Username atau password salah!";
  }
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login | My Daily Journal</title>
  <link rel="icon" href="img/logo.png" />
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

<body class="bg-danger-subtle">
  <div class="container mt-5 pt-5">
    <div class="row">
      <div class="col-12 col-sm-8 col-md-6 m-auto">
        <div class="card border-0 shadow rounded-5">
          <div class="card-body">
            <div class="text-center mb-3">
              <i class="bi bi-person-circle h1 display-4"></i>
              <p>My Daily Journal</p>
              <hr />
            </div>
            <?php if ($pesan != "") { ?>
              <div class="alert alert-danger py-2" role="alert"><?= e($pesan) ?></div>
            <?php } ?>
            <form action="" method="post" id="loginForm">
              <input
                type="text"
                name="user"
                id="user"
                class="form-control my-4 py-2 rounded-4"
                placeholder="Username"
              />
              <input
                type="password"
                name="pass"
                id="pass"
                class="form-control my-4 py-2 rounded-4"
                placeholder="Password"
              />
              <div class="text-center my-3 d-grid">
                <button class="btn btn-danger rounded-4">Login</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.getElementById("loginForm").addEventListener("submit", function(event) {
      const user = document.getElementById("user").value.trim();
      const pass = document.getElementById("pass").value.trim();

      // Cek username kosong
      if (user === "") {
        alert("Username tidak boleh kosong!");
        event.preventDefault(); // stop submit (stop kirim data dari form ke server)
        return;
      }

      // Cek password kosong
      if (pass === "") {
        alert("Password tidak boleh kosong!");
        event.preventDefault(); // stop submit (stop kirim data dari form ke server)
        return;
      }

      // Jika lolos semua validasi, form akan submit (kirim data dari form ke server)
    });
  </script>

  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"
  ></script>
</body>

</html>
