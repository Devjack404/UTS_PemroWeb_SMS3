<?php
/*
 * Menampilkan kartu artikel (dipakai index.php dan public_filter.php).
 * Halaman publik hanya MEMBACA database, tidak pernah memanggil API AI.
 * $tag (opsional): tampilkan hanya artikel yang punya tag tersebut.
 */
function tampil_kartu_artikel($conn, $tag = '')
{
    $tag = trim((string)$tag);

    if ($tag !== '') {
        $stmt = $conn->prepare("SELECT a.*, ai.tags, ai.mood, ai.mood_word, ai.ringkasan
                                FROM article a
                                JOIN article_ai ai ON ai.article_id = a.id
                                WHERE FIND_IN_SET(?, ai.tags)
                                ORDER BY a.tanggal DESC");
        $stmt->bind_param("s", $tag);
    } else {
        $stmt = $conn->prepare("SELECT a.*, ai.tags, ai.mood, ai.mood_word, ai.ringkasan
                                FROM article a
                                LEFT JOIN article_ai ai ON ai.article_id = a.id
                                ORDER BY a.tanggal DESC");
    }
    $stmt->execute();
    $hasil = $stmt->get_result();

    if ($hasil->num_rows === 0) {
        echo '<div class="col-12"><p class="text-body-secondary">Belum ada artikel dengan tag ini.</p></div>';
        $stmt->close();
        return;
    }

    $moodKelas = ['positif' => 'success', 'netral' => 'secondary', 'negatif' => 'danger'];

    while ($row = $hasil->fetch_assoc()) {
?>
        <!-- col begin -->
        <div class="col">
          <div class="card h-100 text-start">
            <?php if ($row['gambar'] != '') { ?>
            <img src="img/<?= e($row['gambar']) ?>" class="card-img-top" alt="<?= e($row['judul']) ?>" />
            <?php } ?>
            <div class="card-body">
              <h5 class="card-title"><?= e($row['judul']) ?></h5>
              <?php if (!empty($row['ringkasan'])) { ?>
              <p class="card-text fst-italic small border-start border-danger border-3 ps-2">TL;DR: <?= e($row['ringkasan']) ?></p>
              <?php } ?>
              <p class="card-text">
                <?= nl2br(e($row['isi'])) ?>
              </p>
            </div>
            <div class="card-footer">
              <?php if (!empty($row['mood'])) { ?>
              <div class="mb-1">
                <span class="badge text-bg-<?= e($moodKelas[$row['mood']] ?? 'secondary') ?>"><?= e($row['mood']) ?><?= $row['mood_word'] != '' ? ' &middot; ' . e($row['mood_word']) : '' ?></span>
                <?php foreach (explode(',', (string)$row['tags']) as $t) { if ($t === '') { continue; } ?>
                <button type="button" class="badge rounded-pill text-bg-light border btn-tag" data-tag="<?= e($t) ?>">#<?= e($t) ?></button>
                <?php } ?>
              </div>
              <?php } ?>
              <small class="text-body-secondary"><?= e($row['tanggal']) ?></small>
            </div>
          </div>
        </div>
        <!-- col end -->
<?php
    }
    $stmt->close();
}

//daftar tag unik beserta jumlah artikelnya, untuk tombol filter
function ambil_semua_tag($conn)
{
    $hitung = [];
    $q = $conn->query("SELECT tags FROM article_ai WHERE tags <> ''");
    while ($q && ($r = $q->fetch_assoc())) {
        foreach (explode(',', $r['tags']) as $t) {
            if ($t !== '') {
                $hitung[$t] = ($hitung[$t] ?? 0) + 1;
            }
        }
    }
    arsort($hitung);
    return $hitung;
}
