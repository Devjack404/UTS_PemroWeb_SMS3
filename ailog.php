<?php
//halaman admin: catatan 50 panggilan AI terakhir (termasuk kegagalan)
$log = $conn->query("SELECT l.*, a.judul FROM ai_log l LEFT JOIN article a ON a.id = l.article_id ORDER BY l.id DESC LIMIT 50");
?>
<div class="mb-3">
  <span class="badge text-bg-<?= ai_aktif() ? 'success' : 'secondary' ?>">AI <?= ai_aktif() ? 'aktif' : 'dimatikan' ?></span>
  <?php if (ai_aktif()) { ?>
    <span class="text-body-secondary small ms-2">Provider: <?= e(AI_PROVIDER) ?> &middot; Model: <?= e(AI_MODEL) ?></span>
  <?php } else { ?>
    <span class="text-body-secondary small ms-2">Atur <code>AI_ENABLED</code> dan <code>AI_API_KEY</code> di config.php. Tag dan mood tetap bisa diisi manual.</span>
  <?php } ?>
</div>
<div class="table-responsive">
  <table class="table table-sm table-hover align-middle">
    <thead class="table-dark">
      <tr><th>Waktu</th><th>Artikel</th><th>Fitur</th><th>Status</th><th>HTTP</th><th>ms</th><th>Pesan</th></tr>
    </thead>
    <tbody>
      <?php if (!$log || $log->num_rows === 0) { ?>
        <tr><td colspan="7" class="text-center text-body-secondary">Belum ada panggilan AI.</td></tr>
      <?php } else { while ($r = $log->fetch_assoc()) { ?>
        <tr>
          <td class="text-nowrap"><?= e($r['created_at']) ?></td>
          <td><?= e($r['judul'] ?? '-') ?></td>
          <td><?= e($r['fitur']) ?></td>
          <td><span class="badge text-bg-<?= $r['status'] === 'ok' ? 'success' : 'danger' ?>"><?= e($r['status']) ?></span></td>
          <td><?= (int)$r['http_code'] ?></td>
          <td><?= (int)$r['durasi_ms'] ?></td>
          <td><?= e($r['pesan']) ?></td>
        </tr>
      <?php } } ?>
    </tbody>
  </table>
</div>
