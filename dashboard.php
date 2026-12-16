<?php
//menghitung jumlah baris data
$jumlah_article = (int)$conn->query("SELECT COUNT(*) AS n FROM article")->fetch_assoc()['n'];
$jumlah_gallery = (int)$conn->query("SELECT COUNT(*) AS n FROM gallery")->fetch_assoc()['n'];
$jumlah_ai      = (int)$conn->query("SELECT COUNT(*) AS n FROM article_ai WHERE sumber='ai' AND status='ok'")->fetch_assoc()['n'];
$jumlah_gagal   = (int)$conn->query("SELECT COUNT(*) AS n FROM ai_log WHERE status='error'")->fetch_assoc()['n'];

//daftar kartu dashboard: ikon, judul, angka
$kartu = [
  ['bi-newspaper', 'Article', $jumlah_article],
  ['bi-camera', 'Gallery', $jumlah_gallery],
  ['bi-stars', 'Dianalisis AI', $jumlah_ai],
  ['bi-exclamation-triangle', 'Gagal AI', $jumlah_gagal],
];
?>
<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-4">
  <?php foreach ($kartu as $k) { ?>
  <div class="col">
    <div class="card border border-danger mb-3 shadow" style="max-width: 18rem;">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="p-3">
            <h5 class="card-title"><i class="bi <?= e($k[0]) ?>"></i> <?= e($k[1]) ?></h5>
          </div>
          <div class="p-3">
            <span class="badge rounded-pill text-bg-danger fs-2"><?= (int)$k[2] ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php } ?>
</div>
<p class="text-center text-body-secondary small">
  Status AI: <strong><?= ai_aktif() ? 'aktif' : 'dimatikan (fitur dasar tetap berjalan)' ?></strong>
</p>
