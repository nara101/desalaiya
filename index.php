<?php
include "config.php";
$statistik = getStatistik($conn);
$potensi = getPotensi($conn);
$carousel = getCarousel($conn);
$deskripsi = getSetting($conn, 'deskripsi_singkat');
$footerText = getSetting($conn, 'footer_text');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Desa Laiya</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<?php include "navbar.php"; ?>

<!-- HERO CAROUSEL -->
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
  <div class="carousel-inner">
    <?php foreach ($carousel as $i => $slide): ?>
    <div class="carousel-item <?= $i === 0 ? 'active' : '' ?> hero-slide"
      style="background-image:url('uploads/carousel/<?= htmlspecialchars($slide['gambar']) ?>');">
      <div class="hero-overlay">
        <div class="container text-center text-white">
          <h1 class="fw-bold display-5"><?= htmlspecialchars($slide['judul']) ?></h1>
          <p class="mt-3"><?= htmlspecialchars($slide['subjudul']) ?></p>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- TENTANG DESA -->
<section id="tentang" class="py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h2 class="fw-bold mb-3">Sekilas Tentang Desa</h2>
        <p class="text-muted tentang-desa"><?= htmlspecialchars($deskripsi) ?></p>
        <a href="profil.php" class="btn-desa-primary">Lihat Lebih Banyak</a>
      </div>
      <div class="col-md-6">
        <img src="landscape1.jpeg" alt="Foto Desa" class="img-fluid rounded-4 mt-4 mt-md-0">
      </div>
    </div>
  </div>
</section>

<!-- STATISTIK -->
<section id="statistik" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Statistik Desa</h2>
      <p class="text-muted">Data penduduk Desa Laiya</p>
    </div>
    <div class="row text-center g-4">
      <?php
      $colors = ['primary', 'success', 'danger', 'warning', 'info'];
      foreach ($statistik as $i => $stat):
        $color = $stat['warna'] ?: $colors[$i % count($colors)];
      ?>
      <div class="col-md-3 col-6">
        <div class="p-4 bg-white rounded-4 shadow-sm">
          <h3 class="fw-bold text-<?= $color ?>"><?= number_format($stat['nilai'], 0, ',', '.') ?></h3>
          <p class="mb-0"><?= htmlspecialchars($stat['label']) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- POTENSI DESA -->
<section id="potensi" class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Potensi Desa</h2>
      <p class="text-muted">Potensi unggulan yang dimiliki desa</p>
    </div>
    <div class="row g-4 justify-content-center">
      <?php foreach ($potensi as $p): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm rounded-4">
          <img src="uploads/potensi/<?= htmlspecialchars($p['gambar']) ?>" class="card-img-top rounded-top-4" alt="<?= htmlspecialchars($p['nama']) ?>" style="height:220px;object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title fw-bold"><?= htmlspecialchars($p['nama']) ?></h5>
            <p class="card-text text-muted"><?= htmlspecialchars($p['deskripsi']) ?></p>
            <div class="text-end">
              <a href="potensi_detail.php?id=<?= $p['id'] ?>" class="btn btn-more">
                Lihat Lebih Banyak <span>→</span>
              </a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer text-center text-white">
  <div class="container">
    <small><?= htmlspecialchars($footerText) ?></small>
  </div>
</footer>

<!-- VISITOR WIDGET -->
<div class="visitor-widget" id="visitorWidget">
  <div class="visitor-box" id="visitorBox">
    <h5 class="mb-3 fw-bold">Jumlah Kunjungan</h5>
    <div class="visitor-row"><span>Hari Ini</span><span id="vHariIni">-</span></div>
    <div class="visitor-row"><span>Kemarin</span><span id="vKemarin">-</span></div>
    <div class="visitor-row"><span>Minggu Ini</span><span id="vMingguIni">-</span></div>
    <div class="visitor-row"><span>Minggu Lalu</span><span id="vMingguLalu">-</span></div>
    <div class="visitor-row"><span>Bulan Ini</span><span id="vBulanIni">-</span></div>
    <div class="visitor-row"><span>Bulan Lalu</span><span id="vBulanLalu">-</span></div>
    <div class="visitor-row border-0 fw-bold"><span>Total Kunjungan</span><span id="vTotal">-</span></div>
  </div>
  <button class="visitor-toggle" onclick="toggleVisitor()">
    <div class="icon-box">👤</div>
    <div class="text-box">
      <small>Kunjungan</small>
      <strong id="vToggleCount">- Hari Ini</strong>
    </div>
    <div class="arrow">⌄</div>
  </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
