<?php
include "config.php";
$footerText = getSetting($conn, 'footer_text');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Forum Pengaduan Desa Laiya</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    html, body { height: 100%; }
    body { display: flex; flex-direction: column; }
    main { flex: 1; }
    .header-pengaduan {
      background: linear-gradient(135deg, #0f5132, #198754);
      color: white;
      padding: 140px 0 80px;
    }
    .complaint-toggle {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: #0f5132;
      color: #fff;
      border: none;
      padding: 12px 22px;
      border-radius: 16px;
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(0,0,0,0.25);
      z-index: 9999;
      transition: all 0.3s ease;
    }
    .complaint-toggle:hover { transform: translateY(-3px); background: #198754; }
    .complaint-widget {
      position: fixed;
      bottom: 80px;
      right: 20px;
      z-index: 9999;
    }
    .complaint-box {
      width: 360px;
      background: #fff;
      padding: 20px;
      border-radius: 18px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      display: none;
    }
    .complaint-widget.active .complaint-box { display: block; }
  </style>
</head>
<body>

<?php include "navbar.php"; ?>

<main>

<!-- HEADER -->
<section class="header-pengaduan text-center">
  <div class="container">
    <h1 class="fw-bold">Forum Pengaduan Masyarakat</h1>
    <p>Sampaikan aspirasi dan keluhan Anda secara anonim</p>
  </div>
</section>

<!-- FORUM DATA -->
<section class="py-5">
  <div class="container">
    <h3 class="fw-bold mb-4">Pengaduan Terbaru</h3>
    <div id="forumData" class="text-muted">Memuat data...</div>
  </div>
</section>

</main>

<!-- FOOTER -->
<footer class="footer text-center text-white">
  <div class="container">
    <small><?= htmlspecialchars($footerText) ?></small>
  </div>
</footer>

<!-- FORM WIDGET -->
<div class="complaint-widget" id="complaintWidget">
  <div class="complaint-box">
    <h5 class="fw-bold mb-3">Pengaduan Masyarakat</h5>
    <form id="formPengaduan" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Kategori *</label>
        <select class="form-select" name="kategori" required>
          <option value="">Pilih kategori</option>
          <option>Keamanan</option>
          <option>Infrastruktur</option>
          <option>Pelayanan Publik</option>
          <option>Lainnya</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Pengaduan *</label>
        <textarea class="form-control" name="isi" rows="4" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Lampiran</label>
        <input type="file" class="form-control" name="lampiran">
      </div>
      <div class="text-end">
        <button type="submit" class="btn btn-success px-4">Kirim</button>
      </div>
    </form>
  </div>
</div>

<button class="complaint-toggle" onclick="toggleComplaint()">📝 Tulis Pengaduan</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleComplaint() {
  document.getElementById("complaintWidget").classList.toggle("active");
}

document.getElementById("formPengaduan").addEventListener("submit", function(e) {
  e.preventDefault();
  let data = new FormData(this);
  fetch("submit_aduan.php", { method: "POST", body: data })
    .then(res => res.text())
    .then(res => {
      if (res.trim() == "success") {
        alert("Pengaduan berhasil dikirim!");
        this.reset();
        loadForum();
      } else {
        alert("Gagal mengirim pengaduan.");
      }
    });
});

function loadForum() {
  fetch("getPengaduan.php")
    .then(res => res.text())
    .then(data => document.getElementById("forumData").innerHTML = data);
}
loadForum();
</script>
<script src="script.js"></script>
</body>
</html>
