<?php include "header.php";

$msg = '';
$uploadDir = '../uploads/galeri/';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        if (!empty($_FILES['gambar']['name'])) {
            $gambar = time() . '_' . basename($_FILES['gambar']['name']);
            move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadDir . $gambar);
            $potensiId = !empty($_POST['potensi_id']) ? (int)$_POST['potensi_id'] : null;
            $stmt = $conn->prepare("INSERT INTO galeri (gambar, keterangan, potensi_id) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $gambar, $_POST['keterangan'], $potensiId);
            $stmt->execute();
            $msg = 'Foto berhasil ditambahkan!';
        }
    }

    if ($action == 'delete') {
        $stmt = $conn->prepare("SELECT gambar FROM galeri WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        if ($r && file_exists($uploadDir . $r['gambar'])) {
            unlink($uploadDir . $r['gambar']);
        }
        $stmt = $conn->prepare("DELETE FROM galeri WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        $stmt->execute();
        $msg = 'Foto berhasil dihapus!';
    }
}

$data = mysqli_query($conn, "SELECT g.*, p.nama as potensi_nama FROM galeri g LEFT JOIN potensi p ON g.potensi_id = p.id ORDER BY g.id DESC");
$potensiList = mysqli_query($conn, "SELECT id, nama FROM potensi ORDER BY nama");
?>

<div class="top-bar">
  <h4>Galeri Foto</h4>
  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i> Tambah Foto</button>
</div>

<?php if ($msg): ?>
<div class="alert alert-success alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-3">
  <?php while ($row = mysqli_fetch_assoc($data)): ?>
  <div class="col-md-3 col-6">
    <div class="card card-stat h-100">
      <img src="../uploads/galeri/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" style="height:180px;object-fit:cover;" alt="">
      <div class="card-body p-3">
        <small class="text-muted"><?= htmlspecialchars($row['keterangan'] ?? '') ?></small>
        <?php if ($row['potensi_nama']): ?>
        <br><span class="badge bg-info mt-1"><?= htmlspecialchars($row['potensi_nama']) ?></span>
        <?php endif; ?>
        <form method="POST" class="mt-2" onsubmit="return confirm('Hapus foto ini?')">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> Hapus</button>
        </form>
      </div>
    </div>
  </div>
  <?php endwhile; ?>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content rounded-4">
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">
        <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Foto</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Foto</label><input type="file" name="gambar" class="form-control" accept="image/*" required></div>
          <div class="mb-3"><label class="form-label">Keterangan</label><input type="text" name="keterangan" class="form-control"></div>
          <div class="mb-3"><label class="form-label">Potensi Terkait (opsional)</label>
            <select name="potensi_id" class="form-select">
              <option value="">Tidak ada</option>
              <?php
              mysqli_data_seek($potensiList, 0);
              while ($p = mysqli_fetch_assoc($potensiList)): ?>
              <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Upload</button></div>
      </form>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
