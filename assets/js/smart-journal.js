/*
 * Smart Journal (halaman publik): filter artikel per tag dan kalender mood.
 * Keduanya hanya memanggil endpoint PHP milik kita sendiri (public_filter.php, mood_calendar.php)
 * yang membaca database. Tidak ada panggilan ke API AI dari browser.
 */
(function () {
  const daftarArtikel = document.getElementById("daftarArtikel");
  const kalender = document.getElementById("kalenderMood");

  // ---- filter tag ----
  function setTombolAktif(tag) {
    document.querySelectorAll(".btn-filter-tag").forEach(function (b) {
      const aktif = b.dataset.tag === tag;
      b.classList.toggle("btn-danger", aktif);
      b.classList.toggle("btn-outline-danger", !aktif);
      b.setAttribute("aria-pressed", aktif ? "true" : "false");
    });
  }

  function muatArtikel(tag) {
    if (!daftarArtikel) return;
    daftarArtikel.setAttribute("aria-busy", "true");
    fetch("public_filter.php?tag=" + encodeURIComponent(tag))
      .then(function (r) {
        if (!r.ok) throw new Error("HTTP " + r.status);
        return r.text();
      })
      .then(function (html) {
        // html dibuat server dan sudah di-escape (htmlspecialchars)
        daftarArtikel.innerHTML = html;
        setTombolAktif(tag);
      })
      .catch(function () {
        daftarArtikel.innerHTML = '<div class="col-12"><p class="text-danger">Gagal memuat artikel. Coba muat ulang halaman.</p></div>';
      })
      .finally(function () {
        daftarArtikel.removeAttribute("aria-busy");
      });
  }

  document.addEventListener("click", function (ev) {
    const tombol = ev.target.closest(".btn-filter-tag, .btn-tag");
    if (tombol) {
      muatArtikel(tombol.dataset.tag || "");
      const bagian = document.getElementById("article");
      if (bagian && tombol.classList.contains("btn-tag")) bagian.scrollIntoView({ behavior: "smooth" });
      return;
    }
    const bulan = ev.target.closest(".btn-bulan");
    if (bulan) {
      muatKalender(bulan.dataset.bulan);
    }
  });

  // ---- kalender mood ----
  function muatKalender(bulan) {
    if (!kalender) return;
    fetch("mood_calendar.php?bulan=" + encodeURIComponent(bulan))
      .then(function (r) {
        if (!r.ok) throw new Error("HTTP " + r.status);
        return r.text();
      })
      .then(function (html) {
        kalender.innerHTML = html;
      })
      .catch(function () {
        kalender.innerHTML = '<p class="text-danger">Gagal memuat kalender mood.</p>';
      });
  }

  if (kalender) muatKalender(kalender.dataset.bulan || "");
})();
