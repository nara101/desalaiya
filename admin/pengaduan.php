<?php include "header.php";

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'update_status') {
        $stmt = $conn->prepare("UPDATE pengaduan SET status=?, balasan=? WHERE id=?");
        $stmt->bind_param("ssi", $_POST['status'], $_POST['balasan'], $_POST['id']);
        $stmt->execute();
        $msg = 'Status pengaduan berhasil diupdate!';
    }

    if ($action == 'delete') {
        $stmt = $conn->prepare("DELETE FROM pengaduan WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        $stmt->execute();
        $msg = 'Pengaduan berhasil dihapus!';
    }
}

$filter = $_GET['status'] ?? '';
$where = '';
if ($filter && in_array($filter, ['baru', 'diproses', 'selesai'])) {
    $where = "WHERE status = '$filter'";
}
$data = mysqli_query($conn, "SELECT * FROM pengaduan $where ORDER BY id DESC");
$countAll = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM pengaduan"))['t'];
$countBaru = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM pengaduan WHERE status='baru'"))['t'];
$countProses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM pengaduan WHERE status='diproses'"))['t'];
$countSelesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM pengaduan WHERE status='selesai'"))['t'];
?>

<div class="top-bar">
  <h4>Pengaduan Masyarakat</h4>
</div>

<?php if ($msg): ?>
<div class="alert alert-success alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<!-- FILTER -->
<div class="mb-4">
  <a href="pengaduan.php" class="btn btn-sm <?= !$filter ? 'btn-success' : 'btn-outline-secondary' ?>">Semua (<?= $countAll ?>)</a>
  <a href="pengaduan.php?status=baru" class="btn btn-sm <?= $filter=='baru' ? 'btn-danger' : 'btn-outline-danger' ?>">Baru (<?= $countBaru ?>)</a>
  <a href="pengaduan.php?status=diproses" class="btn btn-sm <?= $filter=='diproses' ? 'btn-warning' : 'btn-outline-warning' ?>">Diproses (<?= $countProses ?>)</a>
  <a href="pengaduan.php?status=selesai" class="btn btn-sm <?= $filter=='selesai' ? 'btn-success' : 'btn-outline-success' ?>">Selesai (<?= $countSelesai ?>)</a>
</div>

<?php while ($row = mysqli_fetch_assoc($data)): ?>
<div class="card card-stat mb-3">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-start mb-2">
      <div>
        <span class="badge bg-info"><?= htmlspecialchars($row['kategori']) ?></span>
        <?php
        $badge = 'secondary';
        if ($row['status'] == 'diproses') $badge = 'warning';
        if ($row['status'] == 'selesai') $badge = 'success';
        ?>
        <span class="badge bg-<?= $badge ?>"><?= ucfirst($row['status']) ?></span>
      </div>
      <small class="text-muted"><?= $row['created_at'] ?> | IP: <?= htmlspecialchars($row['ip_user'] ?? '-') ?></small>
    </div>
    <p class="mb-2"><?= nl2br(htmlspecialchars($row['isi'])) ?></p>

    <?php if ($row['lampiran']): ?>
    <p><a href="../uploads/<?= htmlspecialchars($row['lampiran']) ?>" target="_blank" class="text-primary"><i class="fas fa-paperclip"></i> Lihat Lampiran</a></p>
    <?php endif; ?>

    <?php if ($row['balasan']): ?>
    <div class="p-2 bg-light rounded mb-2">
      <small class="fw-bold text-success">Balasan Admin:</small>
      <p class="mb-0 small"><?= nl2br(htmlspecialchars($row['balasan'])) ?></p>
    </div>
    <?php endif; ?>

    <div class="d-flex gap-2 mt-2">
      <button class="btn btn-sm btn-outline-primary" onclick="tanggapi(<?= $row['id'] ?>, '<?= $row['status'] ?>', '<?= addslashes($row['balasan'] ?? '') ?>')">
        <i class="fas fa-reply"></i> Tanggapi
      </button>
      <form method="POST" class="d-inline" onsubmit="return confirm('Hapus pengaduan ini?')">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
      </form>
    </div>
  </div>
</div>
<?php endwhile; ?>

<!-- TANGGAPI MODAL -->
<div class="modal fade" id="tanggapiModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content rounded-4">
      <form method="POST">
        <input type="hidden" name="action" value="update_status">
        <input type="hidden" name="id" id="tId">
        <div class="modal-header"><h5 class="modal-title fw-bold">Tanggapi Pengaduan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Status</label>
            <select name="status" id="tStatus" class="form-select">
              <option value="baru">Baru</option>
              <option value="diproses">Diproses</option>
              <option value="selesai">Selesai</option>
            </select>
          </div>
          <div class="mb-3"><label class="form-label">Balasan</label><textarea name="balasan" id="tBalasan" class="form-control" rows="4"></textarea></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<script>
function tanggapi(id, status, balasan) {
  document.getElementById('tId').value = id;
  document.getElementById('tStatus').value = status;
  document.getElementById('tBalasan').value = balasan;
  new bootstrap.Modal(document.getElementById('tanggapiModal')).show();
}
</script>

<?php include "footer.php"; ?>
