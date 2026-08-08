<?php
include "config.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM potensi WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$p = $result->fetch_assoc();

if (!$p) {
    header("Location: index.php");
    exit;
}

$galeri = [];
$gResult = $conn->prepare("SELECT * FROM galeri WHERE potensi_id = ?");
$gResult->bind_param("i", $id);
$gResult->execute();
$gData = $gResult->get_result();
while ($g = $gData->fetch_assoc()) {
    $galeri[] = $g;
}

$dayaTarik = $p['daya_tarik'] ? explode('|', $p['daya_tarik']) : [];
$footerText = getSetting($conn, 'footer_text');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($p['nama']) ?> - Desa Laiya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .hero-potensi {
      background: linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)),
                  url("uploads/potensi/<?= htmlspecialchars($p['gambar']) ?>") center/cover no-repeat;
      min-height: 400px;
      color: white;
      display: flex;
      align-items: center;
      padding-top: 80px;
    }
    .info-box {
      background: white;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,.08);
    }
    .gallery img {
      height: 200px;
      object-fit: cover;
      border-radius: 12px;
      width: 100%;
    }
  </style>
</head>
<body>

<?php include "navbar.php"; ?>

<!-- HERO -->
<section class="hero-potensi">
  <div class="container">
    <a href="index.php" class="btn btn-outline-light mb-3 rounded-pill">← Kembali ke Beranda</a>
    <h1 class="fw-bold"><?= htmlspecialchars($p['nama']) ?></h1>
    <p>Destinasi wisata alam Desa Laiya</p>
  </div>
</section>

<!-- KONTEN -->
<section class="container py-5">
  <div class="row g-4">
    <div class="col-md-8">
      <div class="info-box">
        <h3 class="fw-bold">Deskripsi</h3>
        <p><?= nl2br(htmlspecialchars($p['deskripsi_lengkap'])) ?></p>

        <?php if (!empty($dayaTarik)): ?>
        <h4 class="fw-bold mt-4">Daya Tarik Wisata</h4>
        <ul>
          <?php foreach ($dayaTarik as $dt): ?>
          <li><?= htmlspecialchars(trim($dt)) ?></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-md-4">
      <div class="info-box">
        <h4 class="fw-bold">Informasi Wisata</h4>
        <?php if ($p['lokasi']): ?><p><b>Lokasi:</b> <?= htmlspecialchars($p['lokasi']) ?></p><?php endif; ?>
        <?php if ($p['akses']): ?><p><b>Akses:</b> <?= htmlspecialchars($p['akses']) ?></p><?php endif; ?>
        <?php if ($p['waktu_tempuh']): ?><p><b>Waktu Tempuh:</b> <?= htmlspecialchars($p['waktu_tempuh']) ?></p><?php endif; ?>
        <?php if ($p['tiket']): ?><p><b>Tiket:</b> <?= htmlspecialchars($p['tiket']) ?></p><?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($galeri)): ?>
<section class="bg-light py-5">
  <div class="container">
    <h3 class="text-center fw-bold mb-4">Galeri</h3>
    <div class="row gallery g-3">
      <?php foreach ($galeri as $g): ?>
      <div class="col-md-3 col-6">
        <img src="uploads/galeri/<?= htmlspecialchars($g['gambar']) ?>" class="img-fluid" alt="<?= htmlspecialchars($g['keterangan'] ?? '') ?>">
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($p['map_embed']): ?>
<section class="container py-5">
  <h3 class="text-center fw-bold mb-3">Peta Lokasi</h3>
  <div class="ratio ratio-16x9 shadow rounded-4">
    <iframe src="<?= htmlspecialchars($p['map_embed']) ?>" style="border:0;" allowfullscreen loading="lazy"></iframe>
  </div>
</section>
<?php endif; ?>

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
