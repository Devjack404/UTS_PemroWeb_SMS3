<div class="container">
  <div class="row mb-2">
    <div class="col-md-6">
      <!-- Button tambah data -->
      <button type="button" class="btn btn-secondary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah Article
      </button>
    </div>
    <div class="col-md-6">
      <div class="input-group">
        <input type="text" id="search" class="form-control" placeholder="Ketikkan minimal 3 karakter untuk pencarian..">
        <span class="input-group-text">
          <i class="bi bi-search"></i>
        </span>
      </div>
    </div>
  </div>
  <div id="aiNotice"></div>
  <div class="row">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th class="w-25">Judul</th>
            <th class="w-50">Isi</th>
            <th>Gambar</th>
            <th>Tag &amp; Mood (AI)</th>
            <th class="w-25">Aksi</th>
          </tr>
        </thead>
        <tbody id="result">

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
            <?= csrf_field() ?>
            <div class="modal-body">
              <?php if (ai_aktif()) { ?>
              <div class="mb-3 p-2 border rounded bg-body-tertiary">
                <label for="poinDraf" class="form-label small fw-semibold mb-1"><i class="bi bi-stars text-danger"></i> Poin singkat (opsional, untuk Draf AI)</label>
                <textarea class="form-control form-control-sm mb-2" id="poinDraf" rows="2" placeholder="Contoh: pagi kuliah basis data, siang diskusi kelompok, sore olahraga"></textarea>
                <button type="button" class="btn btn-sm btn-outline-danger" id="btnBuatDraf"><i class="bi bi-stars"></i> Buat Draf AI</button>
                <div id="draftNotice" class="small mt-2"></div>
              </div>
              <?php } ?>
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

<script>
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

  function loadData(keyword = '') {
    $.ajax({
      url: "article_search.php",
      type: "POST",
      data: {
        keyword: keyword,
        csrf_token: csrfToken
      },
      success: function(data) {
        $("#result").html(data);
      }
    });
  }

  // load awal
  loadData();

  // event pencarian
  $("#search").on("keyup", function() {
    let keyword = $(this).val();

    if (keyword.length >= 3 || keyword.length === 0) {
      loadData(keyword);
    }
  });

  // tombol Buat Draf AI di modal Tambah Article
  $("#btnBuatDraf").on("click", function() {
    const tombol = $(this);
    const notice = document.getElementById("draftNotice");
    const poin = ($("#poinDraf").val() || "").trim();

    if (poin.length < 5) {
      notice.className = "small mt-2 text-warning";
      notice.textContent = "Tuliskan poin singkat minimal 5 karakter.";
      return;
    }

    tombol.prop("disabled", true).html('<span class="spinner-border spinner-border-sm"></span> Menyusun draf...');
    notice.textContent = "";

    $.ajax({
      url: "ai/draft.php",
      type: "POST",
      dataType: "json",
      data: { poin: poin, csrf_token: csrfToken },
      success: function(res) {
        if (res && res.ok && res.data) {
          $("#judul").val(res.data.judul);
          $("#isi").val(res.data.isi);
          notice.className = "small mt-2 text-success";
          notice.textContent = "Draf AI berhasil diisi. Silakan tinjau atau edit sebelum menyimpan.";
        }
      },
      error: function(xhr) {
        const pesan = xhr.responseJSON && xhr.responseJSON.pesan
          ? xhr.responseJSON.pesan
          : "Gagal membuat draf AI. Silakan tulis secara manual.";
        notice.className = "small mt-2 text-danger";
        notice.textContent = pesan;
      },
      complete: function() {
        tombol.prop("disabled", false).html('<i class="bi bi-stars"></i> Buat Draf AI');
      }
    });
  });

  // tampilkan pesan di atas tabel (teks biasa, bukan HTML, supaya aman)
  function tampilPesan(teks, jenis) {
    const div = document.createElement("div");
    div.className = "alert alert-" + jenis + " alert-dismissible fade show";
    div.textContent = teks;
    const tutup = document.createElement("button");
    tutup.type = "button";
    tutup.className = "btn-close";
    tutup.setAttribute("data-bs-dismiss", "alert");
    div.appendChild(tutup);
    $("#aiNotice").empty().append(div);
  }

  // tombol Analisis AI (delegasi event karena baris tabel dimuat lewat AJAX)
  $("#result").on("click", ".btn-ai", function() {
    const tombol = $(this);
    const id = tombol.data("id");
    const ulang = tombol.data("ulang") ? "1" : "0";
    tombol.prop("disabled", true).html('<span class="spinner-border spinner-border-sm"></span> Menganalisis...');

    $.ajax({
      url: "ai/analyze.php",
      type: "POST",
      dataType: "json",
      data: { article_id: id, ulang: ulang, csrf_token: csrfToken },
      success: function(res) {
        tampilPesan(res.dari_cache ? "Hasil AI sudah ada, ditampilkan dari database." : "Analisis AI berhasil disimpan.", "success");
        loadData($("#search").val());
      },
      error: function(xhr) {
        let pesan = "Analisis AI gagal. Silakan isi tag dan mood secara manual.";
        if (xhr.responseJSON && xhr.responseJSON.pesan) {
          pesan = xhr.responseJSON.pesan;
        }
        tampilPesan(pesan, "warning");
        // jalur cadangan: buka form manual untuk artikel ini
        const modal = document.getElementById("modalManual" + id);
        if (modal) {
          bootstrap.Modal.getOrCreateInstance(modal).show();
        }
        tombol.prop("disabled", false).html('<i class="bi bi-stars"></i> Coba lagi');
      }
    });
  });

  // simpan tag dan mood manual
  $("#result").on("submit", ".form-manual", function(ev) {
    ev.preventDefault();
    const form = $(this);
    const modalEl = form.closest(".modal")[0];
    $.ajax({
      url: form.attr("action"),
      type: "POST",
      dataType: "json",
      data: form.serialize(),
      success: function() {
        modalEl.addEventListener("hidden.bs.modal", function() {
          tampilPesan("Tag dan mood manual tersimpan.", "success");
          loadData($("#search").val());
        }, { once: true });
        bootstrap.Modal.getInstance(modalEl).hide();
      },
      error: function(xhr) {
        const pesan = xhr.responseJSON && xhr.responseJSON.pesan ? xhr.responseJSON.pesan : "Gagal menyimpan.";
        tampilPesan(pesan, "danger");
      }
    });
  });
</script>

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
    csrf_wajib();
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
                alert(" . json_encode($cek_upload['message']) . ");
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
    csrf_wajib();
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
