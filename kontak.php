<?php
include "config.php";
$kontakList = getKontak($conn);
$alamat = getSetting($conn, 'alamat');
$mapEmbed = getSetting($conn, 'map_embed');
$footerText = getSetting($conn, 'footer_text');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kontak Desa Laiya</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .contact-hero {
      background: linear-gradient(135deg, #0f5132, #198754);
      color: white;
      padding: 140px 0 80px;
      text-align: center;
    }
    .contact-hero h1 { font-weight: 700; margin-bottom: 10px; }
    .contact-card {
      background: white;
      border-radius: 18px;
      padding: 30px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      height: 100%;
    }
    .contact-card:hover { transform: translateY(-6px); }
    .contact-icon { font-size: 32px; margin-bottom: 15px; color: #0f5132; }
    .map-wrapper {
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<?php include "navbar.php"; ?>

<!-- HEADER -->
<section class="contact-hero">
  <div class="container">
    <h1>Kontak Desa Laiya</h1>
    <p class="opacity-75">Hubungi kami untuk informasi & layanan desa</p>
  </div>
</section>

<!-- INFORMASI KONTAK -->
<section class="py-5">
  <div class="container">
    <div class="row g-4 text-center">
      <?php foreach ($kontakList as $k): ?>
      <div class="col-md-4">
        <div class="contact-card">
          <div class="contact-icon"><i class="<?= htmlspecialchars($k['icon']) ?>"></i></div>
          <h5><?= htmlspecialchars($k['label']) ?></h5>
          <p class="text-muted mb-0"><?= nl2br(htmlspecialchars($k['nilai'])) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- LOKASI -->
<section class="pb-5">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-md-5">
        <h3 class="fw-bold">Lokasi Desa</h3>
        <p class="text-muted"><?= htmlspecialchars($alamat) ?></p>
      </div>
      <div class="col-md-7">
        <div class="map-wrapper">
          <iframe src="<?= htmlspecialchars($mapEmbed) ?>" width="100%" height="320" style="border:0;" allowfullscreen loading="lazy"></iframe>
        </div>
      </div>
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
