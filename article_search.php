<?php
session_start();
include "koneksi.php";

//endpoint AJAX khusus admin: tanpa login tidak boleh melihat daftar maupun form edit
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    exit;
}

$keyword = $_POST['keyword'] ?? '';

//LEFT JOIN: artikel tanpa hasil AI tetap tampil
$sql = "SELECT a.*, ai.tags, ai.mood, ai.mood_word, ai.sumber AS ai_sumber, ai.status AS ai_status
        FROM article a
        LEFT JOIN article_ai ai ON ai.article_id = a.id
        WHERE a.judul LIKE ? OR a.isi LIKE ? OR a.tanggal LIKE ? OR a.username LIKE ?
        ORDER BY a.tanggal DESC";

$stmt = $conn->prepare($sql);
$search = "%" . $keyword . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();

$hasil = $stmt->get_result();

$no = 1;
while ($row = $hasil->fetch_assoc()) {
    $safeKeyword = e($keyword);
    $judulRaw = e($row["judul"] ?? '');
    $tanggalRaw = e($row["tanggal"] ?? '');
    $usernameRaw = e($row["username"] ?? '');
    $isiRaw = e($row["isi"] ?? '');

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
              echo '<img src="img/' . e($row["gambar"]) . '" class="img-fluid" alt="Gambar Artikel">';
          }
      }
      ?>
    </td>
    <td style="min-width: 150px;">
      <?php
      $moodKelas = ['positif' => 'success', 'netral' => 'secondary', 'negatif' => 'danger'];
      if ($row["mood"]) {
          echo '<span class="badge text-bg-' . e($moodKelas[$row["mood"]] ?? 'secondary') . '">' . e($row["mood"]) . ($row["mood_word"] != '' ? ' &middot; ' . e($row["mood_word"]) : '') . '</span><br>';
          foreach (explode(',', (string)$row["tags"]) as $t) {
              if ($t !== '') {
                  echo '<span class="badge rounded-pill text-bg-light border me-1 mt-1">#' . e($t) . '</span>';
              }
          }
          echo '<div class="small text-body-secondary mt-1">' . ($row["ai_sumber"] === 'ai' ? 'oleh AI' : 'manual') . ($row["ai_status"] === 'gagal' ? ' &middot; analisis ulang gagal' : '') . '</div>';
      } else {
          echo '<span class="text-body-secondary small">Belum dianalisis</span>';
      }
      ?>
      <div class="mt-2 d-flex flex-wrap gap-1">
        <?php if (ai_aktif()) { ?>
        <button type="button" class="btn btn-sm btn-outline-danger btn-ai" data-id="<?= (int)$row["id"] ?>" data-ulang="<?= $row["mood"] ? '1' : '0' ?>">
          <i class="bi bi-stars"></i> <?= $row["mood"] ? 'Analisis ulang' : 'Analisis AI' ?>
        </button>
        <?php } ?>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalManual<?= (int)$row["id"] ?>">
          <i class="bi bi-pencil-square"></i> Manual
        </button>
      </div>

      <!-- Awal Modal Tag dan Mood Manual (jalur cadangan tanpa AI) -->
      <div class="modal fade" id="modalManual<?= (int)$row["id"] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5">Tag dan Mood Manual</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="form-manual" method="post" action="ai/manual.php">
              <div class="modal-body">
                <input type="hidden" name="article_id" value="<?= (int)$row["id"] ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                  <label class="form-label">Tag (pisahkan dengan koma, maksimal 5)</label>
                  <input type="text" class="form-control" name="tags" value="<?= e($row["tags"] ?? '') ?>" placeholder="kuliah, tugas, kelompok" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Mood</label>
                  <select class="form-select" name="mood" required>
                    <?php foreach (['positif', 'netral', 'negatif'] as $m) { ?>
                      <option value="<?= $m ?>" <?= ($row["mood"] ?? '') === $m ? 'selected' : '' ?>><?= $m ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Kata suasana (opsional)</label>
                  <input type="text" class="form-control" name="mood_word" value="<?= e($row["mood_word"] ?? '') ?>" placeholder="senang" maxlength="30">
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!-- Akhir Modal Manual -->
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
              <?= csrf_field() ?>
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
                          echo '<br><img src="img/' . e($row["gambar"]) . '" class="img-fluid" alt="Gambar Artikel">';
                      }
                  }
                  ?>
                  <input type="hidden" name="gambar_lama" value="<?= e($row["gambar"] ?? '') ?>">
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
              <?= csrf_field() ?>
              <div class="modal-body">
                <div class="mb-3">
                  <span class="form-label">Yakin akan menghapus artikel "<strong><?= $judulRaw ?></strong>"?</span>
                  <input type="hidden" name="id" value="<?= $row["id"] ?>">
                  <input type="hidden" name="gambar" value="<?= e($row["gambar"] ?? '') ?>">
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
