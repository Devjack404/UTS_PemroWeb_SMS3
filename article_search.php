<?php
include "koneksi.php";

$keyword = $_POST['keyword'] ?? '';

$sql = "SELECT * FROM article
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC";

$stmt = $conn->prepare($sql);
$search = "%" . $keyword . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();

$hasil = $stmt->get_result();

$no = 1;
while ($row = $hasil->fetch_assoc()) {
    $safeKeyword = htmlspecialchars($keyword);
    $judulRaw = htmlspecialchars($row["judul"] ?? '');
    $tanggalRaw = htmlspecialchars($row["tanggal"] ?? '');
    $usernameRaw = htmlspecialchars($row["username"] ?? '');
    $isiRaw = htmlspecialchars($row["isi"] ?? '');

    if ($safeKeyword !== '') {
        $highlight = '<span class="bg-danger-subtle">' . $safeKeyword . '</span>';
        $judul = str_ireplace($safeKeyword, $highlight, $judulRaw);
        $tanggal = str_ireplace($safeKeyword, $highlight, $tanggalRaw);
        $username = str_ireplace($safeKeyword, $highlight, $usernameRaw);
        $isi = nl2br(str_ireplace($safeKeyword, $highlight, $isiRaw));
    } else {
        $judul = $judulRaw;
        $tanggal = $tanggalRaw;
        $username = $usernameRaw;
        $isi = nl2br($isiRaw);
    }
?>
  <tr>
    <td><?= $no++ ?></td>
    <td>
      <strong><?= $judul ?></strong>
      <br>pada : <?= $tanggal ?>
      <br>oleh : <?= $username ?>
    </td>
    <td><?= $isi ?></td>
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
                  <input type="text" class="form-control" id="judul<?= $row["id"] ?>" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= $judulRaw ?>" required>
                </div>
                <div class="mb-3">
                  <label for="isi<?= $row["id"] ?>" class="form-label">Isi</label>
                  <textarea class="form-control" id="isi<?= $row["id"] ?>" placeholder="Tuliskan Isi Artikel" name="isi" required><?= $isiRaw ?></textarea>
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
                  <span class="form-label">Yakin akan menghapus artikel "<strong><?= $judulRaw ?></strong>"?</span>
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
$stmt->close();
$conn->close();
?>
