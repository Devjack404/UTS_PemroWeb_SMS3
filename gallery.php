<?php
include_once "upload_foto.php";

//hapus file gambar unggahan dari folder img. File bawaan (gal1.jpg dst.) tidak pernah dihapus.
function hapus_gambar_galeri($nama)
{
    $nama = basename((string)$nama);
    if (preg_match('/^\d{14}/', $nama) && is_file("img/" . $nama)) {
        unlink("img/" . $nama);
    }
}

//menyimpan hasil proses untuk ditampilkan di atas halaman
$notif = null;

//jika tombol simpan diklik (tambah atau edit)
if (isset($_POST['simpan_galeri'])) {
    csrf_wajib();
    $judul = trim($_POST['judul'] ?? '');
    $alt = trim($_POST['alt_text'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $nama_gambar = $_FILES['gambar']['name'] ?? '';
    $gambar = '';
    $lanjut = true;

    if ($judul === '') {
        $notif = ['danger', 'Judul tidak boleh kosong.'];
        $lanjut = false;
    } elseif ($id === 0 && $nama_gambar == '') {
        $notif = ['danger', 'Foto wajib dipilih untuk galeri baru.'];
        $lanjut = false;
    }

    if ($lanjut && $nama_gambar != '') {
        $cek = upload_foto($_FILES['gambar']);
        if ($cek['status']) {
            $gambar = $cek['message'];
        } else {
            $notif = ['danger', $cek['message']];
            $lanjut = false;
        }
    }

    if ($lanjut) {
        if ($id > 0) {
            //edit: jika tidak ganti foto, pakai foto lama
            $lama = $conn->prepare("SELECT gambar FROM gallery WHERE id = ?");
            $lama->bind_param("i", $id);
            $lama->execute();
            $baris = $lama->get_result()->fetch_assoc();
            $lama->close();
            if (!$baris) {
                $notif = ['danger', 'Data galeri tidak ditemukan.'];
            } else {
                $fotoLama = $baris['gambar'];
                if ($gambar === '') {
                    $gambar = $fotoLama;
                }
                $stmt = $conn->prepare("UPDATE gallery SET judul = ?, gambar = ?, alt_text = ?, tanggal = ?, username = ? WHERE id = ?");
                $stmt->bind_param("sssssi", $judul, $gambar, $alt, $tanggal, $username, $id);
                if ($stmt->execute()) {
                    if ($gambar !== $fotoLama) {
                        hapus_gambar_galeri($fotoLama);
                    }
                    $notif = ['success', 'Foto galeri berhasil diperbarui.'];
                } else {
                    $notif = ['danger', 'Simpan data gagal.'];
                }
                $stmt->close();
            }
        } else {
            $stmt = $conn->prepare("INSERT INTO gallery (judul, gambar, alt_text, tanggal, username) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss", $judul, $gambar, $alt, $tanggal, $username);
            $notif = $stmt->execute() ? ['success', 'Foto galeri berhasil ditambahkan.'] : ['danger', 'Simpan data gagal.'];
            $stmt->close();
        }
    }
}

//jika tombol hapus diklik
if (isset($_POST['hapus_galeri'])) {
    csrf_wajib();
    $id = (int)($_POST['id'] ?? 0);
    $lama = $conn->prepare("SELECT gambar FROM gallery WHERE id = ?");
    $lama->bind_param("i", $id);
    $lama->execute();
    $baris = $lama->get_result()->fetch_assoc();
    $lama->close();

    $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute() && $baris) {
        hapus_gambar_galeri($baris['gambar']);
        $notif = ['success', 'Foto galeri berhasil dihapus.'];
    } else {
        $notif = ['danger', 'Hapus data gagal.'];
    }
    $stmt->close();
}

$hasil = $conn->query("SELECT * FROM gallery ORDER BY tanggal DESC, id DESC");
?>
<div class="container">
  <?php if ($notif) { ?>
    <div class="alert alert-<?= e($notif[0]) ?> alert-dismissible fade show" role="alert">
      <?= e($notif[1]) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php } ?>

  <button type="button" class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahGaleri">
    <i class="bi bi-plus-lg"></i> Tambah Foto
  </button>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Foto</th>
          <th>Judul</th>
          <th>Teks alternatif</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while ($row = $hasil->fetch_assoc()) { ?>
        <tr>
          <td><?= $no++ ?></td>
          <td style="width: 160px;">
            <?php if (is_file('img/' . basename($row['gambar']))) { ?>
              <img src="img/<?= e($row['gambar']) ?>" class="img-fluid rounded" alt="<?= e($row['alt_text'] ?: $row['judul']) ?>">
            <?php } ?>
          </td>
          <td>
            <strong><?= e($row['judul']) ?></strong>
            <br><small class="text-body-secondary"><?= e($row['tanggal']) ?> oleh <?= e($row['username']) ?></small>
          </td>
          <td><?= e($row['alt_text']) ?></td>
          <td>
            <a href="#" title="edit" class="badge rounded-pill text-bg-success" data-bs-toggle="modal" data-bs-target="#modalEditGaleri<?= (int)$row['id'] ?>"><i class="bi bi-pencil"></i></a>
            <a href="#" title="delete" class="badge rounded-pill text-bg-danger" data-bs-toggle="modal" data-bs-target="#modalHapusGaleri<?= (int)$row['id'] ?>"><i class="bi bi-x-circle"></i></a>

            <!-- Awal Modal Edit -->
            <div class="modal fade" id="modalEditGaleri<?= (int)$row['id'] ?>" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h1 class="modal-title fs-5">Edit Foto Galeri</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <form method="post" action="" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                    <div class="modal-body">
                      <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="judul" value="<?= e($row['judul']) ?>" maxlength="150" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Teks alternatif (deskripsi foto untuk aksesibilitas)</label>
                        <input type="text" class="form-control" name="alt_text" value="<?= e($row['alt_text']) ?>" maxlength="255">
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Ganti foto (opsional)</label>
                        <input type="file" class="form-control" name="gambar" accept="image/jpeg,image/png,image/gif">
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <input type="submit" value="simpan" name="simpan_galeri" class="btn btn-primary">
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <!-- Akhir Modal Edit -->

            <!-- Awal Modal Hapus -->
            <div class="modal fade" id="modalHapusGaleri<?= (int)$row['id'] ?>" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h1 class="modal-title fs-5">Konfirmasi Hapus Foto</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <form method="post" action="">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                    <div class="modal-body">
                      Yakin akan menghapus foto "<strong><?= e($row['judul']) ?></strong>"?
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
                      <input type="submit" value="hapus" name="hapus_galeri" class="btn btn-primary">
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <!-- Akhir Modal Hapus -->
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <!-- Awal Modal Tambah -->
  <div class="modal fade" id="modalTambahGaleri" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5">Tambah Foto Galeri</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="post" action="" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Judul</label>
              <input type="text" class="form-control" name="judul" maxlength="150" placeholder="Judul foto" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Teks alternatif (deskripsi foto untuk aksesibilitas)</label>
              <input type="text" class="form-control" name="alt_text" maxlength="255" placeholder="Contoh: mahasiswa berdiskusi di perpustakaan">
            </div>
            <div class="mb-3">
              <label class="form-label">Foto (JPG, PNG, GIF, maksimal 500 KB)</label>
              <input type="file" class="form-control" name="gambar" accept="image/jpeg,image/png,image/gif" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <input type="submit" value="simpan" name="simpan_galeri" class="btn btn-primary">
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- Akhir Modal Tambah -->
</div>
