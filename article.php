<div class="container">
  <!-- Button tambah data -->
  <button type="button" class="btn btn-secondary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-plus-lg"></i> Tambah Article
  </button>
  <div class="row">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th class="w-25">Judul</th>
            <th class="w-50">Isi</th>
            <th class="w-50">Gambar</th>
            <th class="w-25">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql);

          $no = 1;
          while ($row = $hasil->fetch_assoc()) {
          ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <strong><?= htmlspecialchars($row["judul"]) ?></strong>
                <br>pada : <?= $row["tanggal"] ?>
                <br>oleh : <?= htmlspecialchars($row["username"]) ?>
              </td>
              <td><?= nl2br(htmlspecialchars($row["isi"])) ?></td>
              <td>
                <?php
                if ($row["gambar"] != '') {
                    if (file_exists('img/' . $row["gambar"])) {
                        echo '<img src="img/' . htmlspecialchars($row["gambar"]) . '" class="img-fluid" alt="Gambar Artikel">';
                    }
                }
                ?>
              </td>
              <td>
                <a href="#" title="edit" class="badge rounded-pill text-bg-success" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>"><i class="bi bi-pencil"></i></a>
                <a href="#" title="delete" class="badge rounded-pill text-bg-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>"><i class="bi bi-x-circle"></i></a>

                <!-- Awal Modal Edit -->
                <div class="modal fade" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalEditLabel<?= $row["id"] ?>" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalEditLabel<?= $row["id"] ?>">Edit Article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <form method="post" action="" enctype="multipart/form-data">
                        <div class="modal-body">
                          <div class="mb-3">
                            <label for="judul<?= $row["id"] ?>" class="form-label">Judul</label>
                            <input type="hidden" name="id" value="<?= $row["id"] ?>">
                            <input type="text" class="form-control" id="judul<?= $row["id"] ?>" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= htmlspecialchars($row["judul"]) ?>" required>
                          </div>
                          <div class="mb-3">
                            <label for="isi<?= $row["id"] ?>" class="form-label">Isi</label>
                            <textarea class="form-control" id="isi<?= $row["id"] ?>" placeholder="Tuliskan Isi Artikel" name="isi" required><?= htmlspecialchars($row["isi"]) ?></textarea>
                          </div>
                          <div class="mb-3">
                            <label for="gambar<?= $row["id"] ?>" class="form-label">Ganti Gambar</label>
                            <input type="file" class="form-control" id="gambar<?= $row["id"] ?>" name="gambar">
                          </div>
                          <div class="mb-3">
                            <span class="form-label">Gambar Lama</span>
                            <?php
                            if ($row["gambar"] != '') {
                                if (file_exists('img/' . $row["gambar"])) {
                                    echo '<br><img src="img/' . htmlspecialchars($row["gambar"]) . '" class="img-fluid" alt="Gambar Artikel">';
                                }
                            }
                            ?>
                            <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($row["gambar"] ?? '') ?>">
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
                <!-- Akhir Modal Edit -->

                <!-- Awal Modal Hapus -->
                <div class="modal fade" id="modalHapus<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalHapusLabel<?= $row["id"] ?>" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalHapusLabel<?= $row["id"] ?>">Konfirmasi Hapus Article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <form method="post" action="" enctype="multipart/form-data">
                        <div class="modal-body">
                          <div class="mb-3">
                            <span class="form-label">Yakin akan menghapus artikel "<strong><?= htmlspecialchars($row["judul"]) ?></strong>"?</span>
                            <input type="hidden" name="id" value="<?= $row["id"] ?>">
                            <input type="hidden" name="gambar" value="<?= htmlspecialchars($row["gambar"] ?? '') ?>">
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
                          <input type="submit" value="hapus" name="hapus" class="btn btn-primary">
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
                <!-- Akhir Modal Hapus -->
              </td>
            </tr>
          <?php
          }
          ?>
        </tbody>
      </table>
    </div>

    <!-- Awal Modal Tambah Article -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="modalTambahLabel">Tambah Article</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="post" action="" enctype="multipart/form-data">
            <div class="modal-body">
              <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" class="form-control" id="judul" name="judul" placeholder="Tuliskan Judul Artikel" required>
              </div>
              <div class="mb-3">
                <label for="isi" class="form-label">Isi</label>
                <textarea class="form-control" id="isi" placeholder="Tuliskan Isi Artikel" name="isi" required></textarea>
              </div>
              <div class="mb-3">
                <label for="gambar" class="form-label">Gambar</label>
                <input type="file" class="form-control" id="gambar" name="gambar">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- Akhir Modal Tambah Article -->
  </div>
</div>

<?php
include "upload_foto.php";

//menghapus file gambar dari folder img, dilewati jika nama kosong atau filenya tidak ada
//basename() memastikan hanya file di dalam folder img yang bisa dihapus
function hapus_gambar($nama) {
    $file = "img/" . basename($nama);
    if ($nama != '' && is_file($file)) {
        unlink($file);
    }
}

//jika tombol simpan diklik
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'];

    //jika ada file baru yang dikirim
    if ($nama_gambar != '') {
        //panggil function upload_foto untuk cek detail file yg diupload user
        //function ini memiliki keluaran sebuah array yang berisi status dan message
        $cek_upload = upload_foto($_FILES["gambar"]);

        //cek status upload file hasilnya true/false
        if ($cek_upload['status']) {
            //jika true maka message berisi nama file gambar
            $gambar = $cek_upload['message'];
        } else {
            //jika false maka message berisi pesan error, tampilkan dalam alert
            echo "<script>
                alert('" . $cek_upload['message'] . "');
                document.location='admin.php?page=article';
            </script>";
            die;
        }
    }

    //cek apakah ada id yang dikirimkan dari form
    if (isset($_POST['id'])) {
        //jika ada id, lakukan update data dengan id tersebut
        $id = $_POST['id'];

        if ($nama_gambar == '') {
            //jika tidak ganti gambar
            $gambar = $_POST['gambar_lama'];
        }

        $stmt = $conn->prepare("UPDATE article
                                SET
                                judul = ?,
                                isi = ?,
                                gambar = ?,
                                tanggal = ?,
                                username = ?
                                WHERE id = ?");
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();

        if ($simpan && $nama_gambar != '') {
            //jika ganti gambar, hapus gambar lama
            hapus_gambar($_POST['gambar_lama']);
        }
    } else {
        //jika tidak ada id, lakukan insert data baru
        $stmt = $conn->prepare("INSERT INTO article (judul,isi,gambar,tanggal,username)
                                VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
    }

    if ($simpan) {
        echo "<script>
            alert('Simpan data sukses');
            document.location='admin.php?page=article';
        </script>";
    } else {
        echo "<script>
            alert('Simpan data gagal');
            document.location='admin.php?page=article';
        </script>";
    }

    $stmt->close();
    $conn->close();
}

//jika tombol hapus diklik
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];

    $stmt = $conn->prepare("DELETE FROM article WHERE id = ?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();

    if ($hapus) {
        //hapus file gambar dari folder img
        hapus_gambar($_POST['gambar']);

        echo "<script>
            alert('Hapus data sukses');
            document.location='admin.php?page=article';
        </script>";
    } else {
        echo "<script>
            alert('Hapus data gagal');
            document.location='admin.php?page=article';
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>
