<?php
require_once __DIR__ . '/ai/ai_store.php';

//menghitung jumlah baris data
$jumlah_article = (int)$conn->query("SELECT COUNT(*) AS n FROM article")->fetch_assoc()['n'];
$jumlah_gallery = (int)$conn->query("SELECT COUNT(*) AS n FROM gallery")->fetch_assoc()['n'];
$jumlah_ai      = (int)$conn->query("SELECT COUNT(*) AS n FROM article_ai WHERE sumber='ai' AND status='ok'")->fetch_assoc()['n'];
$jumlah_gagal   = (int)$conn->query("SELECT COUNT(*) AS n FROM ai_log WHERE status='error'")->fetch_assoc()['n'];

//bulan default untuk refleksi: bulan artikel terbaru, atau bulan ini
$bulanDefault = date('Y-m');
$qb = $conn->query("SELECT DATE_FORMAT(MAX(tanggal), '%Y-%m') AS bln FROM article");
if ($qb && ($rb = $qb->fetch_assoc()) && $rb['bln']) {
    $bulanDefault = $rb['bln'];
}
$refleksiAwal = ai_ambil_refleksi($conn, $bulanDefault);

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

<div class="card border-danger-subtle shadow-sm mt-4 mx-auto" style="max-width: 720px;">
  <div class="card-body">
    <h5 class="card-title mb-3"><i class="bi bi-journal-text text-danger"></i> Refleksi Bulanan</h5>
    <div id="refleksiNotice"></div>
    <div class="mb-3">
      <label for="refleksiBulan" class="form-label small fw-semibold">Pilih Bulan</label>
      <input type="month" id="refleksiBulan" class="form-control form-control-sm" style="max-width: 200px;" value="<?= e($bulanDefault) ?>">
    </div>
    <div class="mb-3">
      <label for="refleksiTeks" class="form-label small fw-semibold">Ringkasan Refleksi (1 paragraf)</label>
      <textarea id="refleksiTeks" class="form-control" rows="4" maxlength="1500" placeholder="Belum ada refleksi untuk bulan ini. Buat dengan AI atau tulis manual."><?= e($refleksiAwal['ringkasan'] ?? '') ?></textarea>
      <?php if ($refleksiAwal) { ?>
        <div class="form-text" id="refleksiMeta">Tersimpan (<?= $refleksiAwal['sumber'] === 'ai' ? 'AI' : 'manual' ?>) &middot; <?= e($refleksiAwal['updated_at']) ?></div>
      <?php } else { ?>
        <div class="form-text" id="refleksiMeta">Belum ada refleksi tersimpan untuk bulan ini.</div>
      <?php } ?>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <?php if (ai_aktif()) { ?>
      <button type="button" id="btnRefleksiAI" class="btn btn-sm btn-danger">
        <i class="bi bi-stars"></i> Buat Refleksi Bulanan
      </button>
      <?php } ?>
      <button type="button" id="btnRefleksiManual" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-save"></i> Simpan Manual
      </button>
    </div>
  </div>
</div>

<script>
  (function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function tampilPesanRefleksi(teks, jenis) {
      const div = document.createElement("div");
      div.className = "alert alert-" + jenis + " alert-dismissible fade show py-2 small";
      div.textContent = teks;
      const tutup = document.createElement("button");
      tutup.type = "button";
      tutup.className = "btn-close";
      tutup.setAttribute("data-bs-dismiss", "alert");
      div.appendChild(tutup);
      $("#refleksiNotice").empty().append(div);
    }

    $("#btnRefleksiAI").on("click", function () {
      const tombol = $(this);
      const bulan = $("#refleksiBulan").val();
      if (!bulan) {
        tampilPesanRefleksi("Pilih bulan terlebih dahulu.", "warning");
        return;
      }
      tombol.prop("disabled", true).html('<span class="spinner-border spinner-border-sm"></span> Merangkum...');

      $.ajax({
        url: "ai/reflect.php",
        type: "POST",
        dataType: "json",
        data: { bulan: bulan, mode: "ai", csrf_token: csrfToken },
        success: function (res) {
          if (res && res.ok && res.data) {
            $("#refleksiTeks").val(res.data.ringkasan);
            $("#refleksiMeta").text("Tersimpan (AI) untuk bulan " + res.data.bulan);
            tampilPesanRefleksi("Refleksi bulanan AI berhasil dibuat dan disimpan.", "success");
          }
        },
        error: function (xhr) {
          const pesan = xhr.responseJSON && xhr.responseJSON.pesan
            ? xhr.responseJSON.pesan
            : "Gagal membuat refleksi AI. Silakan isi dan simpan manual.";
          tampilPesanRefleksi(pesan, "warning");
        },
        complete: function () {
          tombol.prop("disabled", false).html('<i class="bi bi-stars"></i> Buat Refleksi Bulanan');
        }
      });
    });

    $("#btnRefleksiManual").on("click", function () {
      const tombol = $(this);
      const bulan = $("#refleksiBulan").val();
      const ringkasan = ($("#refleksiTeks").val() || "").trim();
      if (!bulan) {
        tampilPesanRefleksi("Pilih bulan terlebih dahulu.", "warning");
        return;
      }
      if (!ringkasan) {
        tampilPesanRefleksi("Isi teks refleksi sebelum menyimpan.", "warning");
        return;
      }
      tombol.prop("disabled", true);

      $.ajax({
        url: "ai/reflect.php",
        type: "POST",
        dataType: "json",
        data: { bulan: bulan, mode: "manual", ringkasan: ringkasan, csrf_token: csrfToken },
        success: function (res) {
          if (res && res.ok && res.data) {
            $("#refleksiMeta").text("Tersimpan (manual) untuk bulan " + res.data.bulan);
            tampilPesanRefleksi("Refleksi bulanan manual berhasil disimpan.", "success");
          }
        },
        error: function (xhr) {
          const pesan = xhr.responseJSON && xhr.responseJSON.pesan
            ? xhr.responseJSON.pesan
            : "Gagal menyimpan refleksi manual.";
          tampilPesanRefleksi(pesan, "danger");
        },
        complete: function () {
          tombol.prop("disabled", false);
        }
      });
    });
  })();
</script>
