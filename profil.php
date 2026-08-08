<?php
include "config.php";
$deskripsi = getSetting($conn, 'deskripsi_lengkap');
$visi = getSetting($conn, 'visi');
$misiRaw = getSetting($conn, 'misi');
$misiList = explode('|', $misiRaw);
$statistik = getStatistik($conn);
$footerText = getSetting($conn, 'footer_text');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Desa | Desa Laiya</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="prof.css">
</head>
<body>

<?php include "navbar.php"; ?>

<!-- HERO -->
<section class="hero-profil">
  <div class="overlay">
    <div class="container text-center text-white">
      <h1 class="fw-bold">Profil Desa Laiya</h1>
      <p>Kabupaten Maros</p>
    </div>
  </div>
</section>

<!-- SEKILAS DESA -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-md-6">
        <h2 class="section-title">Desa Laiya</h2>
        <p><?= htmlspecialchars($deskripsi) ?></p>
      </div>
      <div class="col-md-6 text-center">
        <img src="landscape2.jpeg" class="img-fluid rounded-4 shadow">
      </div>
    </div>
  </div>
</section>

<!-- VISI MISI -->
<section class="section bg-light">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6">
        <div class="card h-100 p-4 shadow-sm border-0 rounded-4">
          <h4 class="fw-bold">Visi</h4>
          <p><?= htmlspecialchars($visi) ?></p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card h-100 p-4 shadow-sm border-0 rounded-4">
          <h4 class="fw-bold">Misi</h4>
          <ul>
            <?php foreach ($misiList as $m): ?>
            <li><?= htmlspecialchars(trim($m)) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STRUKTUR ORGANISASI -->
<section class="org-section">
  <h2>Struktur Organisasi Pemerintah Desa</h2>
  <img src="struktur.png" alt="Struktur Organisasi Desa" class="org-img">
</section>

<!-- STATISTIK -->
<section class="section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Data Penduduk</h2>
    </div>
    <div class="row g-4 justify-content-center">
      <?php
      $cardColors = ['primary','blue','pink','green','orange'];
      foreach ($statistik as $i => $stat):
        $colorClass = $cardColors[$i % count($cardColors)];
      ?>
      <div class="col-md-2 col-6">
        <div class="stat-card <?= $colorClass ?> stat-box" data-number="<?= $stat['nilai'] ?>">
          <span class="emoji"><?= $stat['icon'] ?></span>
          <h3 class="counter">0</h3>
          <span><?= htmlspecialchars($stat['label']) ?></span>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
