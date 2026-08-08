<?php
include "auth.php";
requireLogin();
include "../config.php";
$currentAdmin = $_SESSION['admin_nama'] ?? 'Admin';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin - Desa Laiya</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <style>
    :root { --sidebar-width: 260px; }
    body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; }
    .sidebar {
      position: fixed;
      top: 0; left: 0;
      width: var(--sidebar-width);
      height: 100vh;
      background: #0f5132;
      color: #fff;
      overflow-y: auto;
      z-index: 1000;
      transition: transform 0.3s;
    }
    .sidebar-header {
      padding: 20px;
      text-align: center;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .sidebar-header h5 { margin: 10px 0 0; font-weight: 700; }
    .sidebar-header small { opacity: 0.7; }
    .sidebar-menu { padding: 15px 0; }
    .sidebar-menu a {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 24px;
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      transition: all 0.2s;
      font-size: 14px;
    }
    .sidebar-menu a:hover,
    .sidebar-menu a.active {
      background: rgba(255,255,255,0.1);
      color: #fff;
    }
    .sidebar-menu a i { width: 20px; text-align: center; }
    .sidebar-menu .divider {
      height: 1px;
      background: rgba(255,255,255,0.1);
      margin: 10px 20px;
    }
    .main-content {
      margin-left: var(--sidebar-width);
      padding: 30px;
      min-height: 100vh;
    }
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }
    .top-bar h4 { font-weight: 700; margin: 0; }
    .card-stat {
      border: none;
      border-radius: 16px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .card-stat .card-body { padding: 24px; }
    .card-stat h3 { font-weight: 700; font-size: 28px; }
    .btn-sidebar-toggle {
      display: none;
      position: fixed;
      top: 15px; left: 15px;
      z-index: 1100;
      background: #0f5132;
      color: #fff;
      border: none;
      padding: 8px 12px;
      border-radius: 8px;
    }
    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.show { transform: translateX(0); }
      .main-content { margin-left: 0; }
      .btn-sidebar-toggle { display: block; }
    }
  </style>
</head>
<body>

<button class="btn-sidebar-toggle" onclick="document.querySelector('.sidebar').classList.toggle('show')">
  <i class="fas fa-bars"></i>
</button>

<div class="sidebar">
  <div class="sidebar-header">
    <img src="../logo.png" alt="Logo" height="50">
    <h5>Desa Laiya</h5>
    <small>Panel Admin</small>
  </div>
  <div class="sidebar-menu">
    <a href="dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
      <i class="fas fa-home"></i> Dashboard
    </a>
    <div class="divider"></div>
    <a href="statistik.php" class="<?= $currentPage == 'statistik.php' ? 'active' : '' ?>">
      <i class="fas fa-chart-bar"></i> Statistik Desa
    </a>
    <a href="carousel.php" class="<?= $currentPage == 'carousel.php' ? 'active' : '' ?>">
      <i class="fas fa-images"></i> Carousel/Slider
    </a>
    <a href="potensi.php" class="<?= $currentPage == 'potensi.php' ? 'active' : '' ?>">
      <i class="fas fa-mountain"></i> Potensi Desa
    </a>
    <a href="galeri.php" class="<?= $currentPage == 'galeri.php' ? 'active' : '' ?>">
      <i class="fas fa-photo-video"></i> Galeri Foto
    </a>
    <div class="divider"></div>
    <a href="kontak.php" class="<?= $currentPage == 'kontak.php' ? 'active' : '' ?>">
      <i class="fas fa-address-book"></i> Kontak
    </a>
    <a href="pengaduan.php" class="<?= $currentPage == 'pengaduan.php' ? 'active' : '' ?>">
      <i class="fas fa-bullhorn"></i> Pengaduan
    </a>
    <div class="divider"></div>
    <a href="settings.php" class="<?= $currentPage == 'settings.php' ? 'active' : '' ?>">
      <i class="fas fa-cog"></i> Pengaturan
    </a>
    <a href="profil_admin.php" class="<?= $currentPage == 'profil_admin.php' ? 'active' : '' ?>">
      <i class="fas fa-user"></i> Profil Admin
    </a>
    <a href="logout.php" class="text-danger">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </div>
</div>

<div class="main-content">
