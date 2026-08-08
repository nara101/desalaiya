<?php include "header.php"; ?>

<?php
$totalPenduduk = 0;
$statResult = mysqli_query($conn, "SELECT nilai FROM statistik WHERE label LIKE '%Total%' LIMIT 1");
$s = mysqli_fetch_assoc($statResult);
if ($s) $totalPenduduk = $s['nilai'];

$totalPengaduan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM pengaduan"))['t'];
$pengaduanBaru = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM pengaduan WHERE status='baru'"))['t'];
$totalVisitor = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM visitors"))['t'];
$visitorHariIni = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM visitors WHERE visit_date = CURDATE()"))['t'];
$totalPotensi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM potensi"))['t'];

$recentPengaduan = mysqli_query($conn, "SELECT * FROM pengaduan ORDER BY id DESC LIMIT 5");
?>

<div class="top-bar">
  <h4>Dashboard</h4>
  <span class="text-muted">Selamat datang, <?= htmlspecialchars($currentAdmin) ?></span>
</div>

<!-- STATS -->
<div class="row g-4 mb-4">
  <div class="col-md-3 col-6">
    <div class="card card-stat">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <p class="text-muted mb-1">Total Penduduk</p>
            <h3 class="text-primary"><?= number_format($totalPenduduk, 0, ',', '.') ?></h3>
          </div>
          <i class="fas fa-users fa-2x text-primary opacity-50"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card card-stat">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <p class="text-muted mb-1">Pengaduan Baru</p>
            <h3 class="text-danger"><?= $pengaduanBaru ?></h3>
          </div>
          <i class="fas fa-bullhorn fa-2x text-danger opacity-50"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card card-stat">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <p class="text-muted mb-1">Pengunjung Hari Ini</p>
            <h3 class="text-success"><?= $visitorHariIni ?></h3>
          </div>
          <i class="fas fa-eye fa-2x text-success opacity-50"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card card-stat">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <p class="text-muted mb-1">Potensi Desa</p>
            <h3 class="text-warning"><?= $totalPotensi ?></h3>
          </div>
          <i class="fas fa-mountain fa-2x text-warning opacity-50"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- VISITOR CHART -->
<div class="row g-4 mb-4">
  <div class="col-md-8">
    <div class="card card-stat">
      <div class="card-body">
        <h5 class="fw-bold mb-3">Pengunjung 7 Hari Terakhir</h5>
        <canvas id="visitorChart" height="100"></canvas>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card card-stat">
      <div class="card-body">
        <h5 class="fw-bold mb-3">Statistik Pengunjung</h5>
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span>Total Keseluruhan</span>
          <strong><?= number_format($totalVisitor, 0, ',', '.') ?></strong>
        </div>
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span>Hari Ini</span>
          <strong><?= $visitorHariIni ?></strong>
        </div>
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span>Total Pengaduan</span>
          <strong><?= $totalPengaduan ?></strong>
        </div>
        <div class="d-flex justify-content-between py-2">
          <span>Pengaduan Baru</span>
          <strong class="text-danger"><?= $pengaduanBaru ?></strong>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- RECENT PENGADUAN -->
<div class="card card-stat">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold mb-0">Pengaduan Terbaru</h5>
      <a href="pengaduan.php" class="btn btn-sm btn-outline-success">Lihat Semua</a>
    </div>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead><tr><th>Kategori</th><th>Isi</th><th>Status</th><th>Waktu</th></tr></thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($recentPengaduan)): ?>
          <tr>
            <td><span class="badge bg-info"><?= htmlspecialchars($row['kategori']) ?></span></td>
            <td><?= htmlspecialchars(substr($row['isi'], 0, 80)) ?>...</td>
            <td>
              <?php
              $badge = 'secondary';
              if ($row['status'] == 'diproses') $badge = 'warning';
              if ($row['status'] == 'selesai') $badge = 'success';
              ?>
              <span class="badge bg-<?= $badge ?>"><?= ucfirst($row['status']) ?></span>
            </td>
            <td><small class="text-muted"><?= $row['created_at'] ?></small></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php
$labels = [];
$values = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('d M', strtotime($date));
    $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM visitors WHERE visit_date = '$date'"));
    $values[] = (int)$r['t'];
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('visitorChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{
      label: 'Pengunjung',
      data: <?= json_encode($values) ?>,
      borderColor: '#0f5132',
      backgroundColor: 'rgba(15,81,50,0.1)',
      fill: true,
      tension: 0.4,
      borderWidth: 2
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
  }
});
</script>

<?php include "footer.php"; ?>
