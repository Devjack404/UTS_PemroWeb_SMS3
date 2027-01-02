<?php
/*
 * Endpoint AJAX publik: kalender mood satu bulan (?bulan=2026-12). Hanya membaca database.
 * Warna tanggal = mood artikel hari itu (jika ada lebih dari satu: mood terbanyak, seri -> artikel terbaru).
 */
require_once "koneksi.php";
require_once "ai/ai_store.php";

header('Content-Type: text/html; charset=utf-8');

//validasi parameter bulan, jika salah pakai bulan ini
$bulan = $_GET['bulan'] ?? date('Y-m');
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
    $bulan = date('Y-m');
}
[$tahun, $bln] = array_map('intval', explode('-', $bulan));

$awal = sprintf('%04d-%02d-01 00:00:00', $tahun, $bln);
$akhir = date('Y-m-d H:i:s', strtotime($awal . ' +1 month'));

$stmt = $conn->prepare("SELECT a.tanggal, ai.mood, ai.mood_word, a.judul
                        FROM article a
                        JOIN article_ai ai ON ai.article_id = a.id
                        WHERE a.tanggal >= ? AND a.tanggal < ?
                        ORDER BY a.tanggal DESC");
$stmt->bind_param("ss", $awal, $akhir);
$stmt->execute();
$q = $stmt->get_result();

//kumpulkan per tanggal
$perHari = [];
while ($r = $q->fetch_assoc()) {
    $hari = (int)substr($r['tanggal'], 8, 2);
    $perHari[$hari][] = $r;
}
$stmt->close();

//tentukan mood tiap hari
$moodHari = [];
foreach ($perHari as $hari => $daftar) {
    $hitung = [];
    foreach ($daftar as $r) {
        $hitung[$r['mood']] = ($hitung[$r['mood']] ?? 0) + 1;
    }
    $maks = max($hitung);
    $pilih = $daftar[0]['mood'];           //terbaru dulu
    foreach ($daftar as $r) {
        if ($hitung[$r['mood']] === $maks) {
            $pilih = $r['mood'];
            break;
        }
    }
    $moodHari[$hari] = ['mood' => $pilih, 'jumlah' => count($daftar), 'judul' => implode(', ', array_column($daftar, 'judul'))];
}

$namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$jumlahHari = (int)date('t', strtotime($awal));
$hariPertama = (int)date('N', strtotime($awal)); //1 = Senin ... 7 = Minggu
$sebelum = date('Y-m', strtotime($awal . ' -1 month'));
$sesudah = date('Y-m', strtotime($awal . ' +1 month'));
$kelas = ['positif' => 'text-bg-success', 'netral' => 'text-bg-secondary', 'negatif' => 'text-bg-danger'];
?>
<div class="d-flex justify-content-between align-items-center mb-2">
  <button type="button" class="btn btn-sm btn-outline-danger btn-bulan" data-bulan="<?= e($sebelum) ?>" aria-label="Bulan sebelumnya"><i class="bi bi-chevron-left"></i></button>
  <strong><?= e($namaBulan[$bln] . ' ' . $tahun) ?></strong>
  <button type="button" class="btn btn-sm btn-outline-danger btn-bulan" data-bulan="<?= e($sesudah) ?>" aria-label="Bulan berikutnya"><i class="bi bi-chevron-right"></i></button>
</div>
<table class="table table-bordered text-center align-middle mb-2 mood-calendar">
  <thead>
    <tr><?php foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $h) { echo '<th class="small">' . $h . '</th>'; } ?></tr>
  </thead>
  <tbody>
    <?php
    $sel = 0;
    echo '<tr>';
    for ($i = 1; $i < $hariPertama; $i++) {
        echo '<td></td>';
        $sel++;
    }
    for ($d = 1; $d <= $jumlahHari; $d++) {
        if ($sel % 7 === 0 && $sel > 0) {
            echo '</tr><tr>';
        }
        if (isset($moodHari[$d])) {
            $m = $moodHari[$d];
            echo '<td class="' . e($kelas[$m['mood']] ?? 'text-bg-secondary') . '" title="' . e(ucfirst($m['mood']) . ': ' . $m['judul']) . '">' . $d
                . '<div class="small">' . e(substr($m['mood'], 0, 3)) . '</div></td>';
        } else {
            echo '<td class="text-body-secondary">' . $d . '</td>';
        }
        $sel++;
    }
    while ($sel % 7 !== 0) {
        echo '<td></td>';
        $sel++;
    }
    echo '</tr>';
    ?>
  </tbody>
</table>
<div class="small">
  <span class="badge text-bg-success">pos</span> positif
  <span class="badge text-bg-secondary ms-2">net</span> netral
  <span class="badge text-bg-danger ms-2">neg</span> negatif
</div>
<?php
$refleksi = ai_ambil_refleksi($conn, $bulan);
if ($refleksi && !empty($refleksi['ringkasan'])) {
?>
<div class="card text-start mt-3 border-danger-subtle">
  <div class="card-body py-2 px-3">
    <div class="small fw-semibold text-danger mb-1">
      <i class="bi bi-stars"></i> Refleksi <?= e($namaBulan[$bln] . ' ' . $tahun) ?>
      <span class="text-body-secondary fw-normal">(&middot; <?= $refleksi['sumber'] === 'ai' ? 'AI' : 'manual' ?>)</span>
    </div>
    <p class="small mb-0"><?= nl2br(e($refleksi['ringkasan'])) ?></p>
  </div>
</div>
<?php } ?>
