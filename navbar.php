<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-custom">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="logo.png" alt="Logo Desa Laiya" height="45" class="me-2">
      <div class="lh-sm">
        <span class="fw-bold">Desa Laiya</span>
        <small class="d-block fs-6">Kabupaten Maros</small>
      </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMenu">
      <ul class="navbar-nav ms-auto gap-3">
        <li class="nav-item"><a class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage == 'profil.php' ? 'active' : '' ?>" href="profil.php">Profil Desa</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage == 'kontak.php' ? 'active' : '' ?>" href="kontak.php">Kontak Kami</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage == 'pengaduan.php' ? 'active' : '' ?>" href="pengaduan.php">Pengaduan</a></li>
      </ul>
    </div>
  </div>
</nav>
