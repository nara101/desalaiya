<?php include "header.php";

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        $stmt = $conn->prepare("INSERT INTO statistik (label, nilai, icon, warna, urutan) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sissi", $_POST['label'], $_POST['nilai'], $_POST['icon'], $_POST['warna'], $_POST['urutan']);
        $stmt->execute();
        $msg = 'Data statistik berhasil ditambahkan!';
    }

    if ($action == 'edit') {
        $stmt = $conn->prepare("UPDATE statistik SET label=?, nilai=?, icon=?, warna=?, urutan=? WHERE id=?");
        $stmt->bind_param("sissii", $_POST['label'], $_POST['nilai'], $_POST['icon'], $_POST['warna'], $_POST['urutan'], $_POST['id']);
        $stmt->execute();
        $msg = 'Data statistik berhasil diupdate!';
    }

    if ($action == 'delete') {
        $stmt = $conn->prepare("DELETE FROM statistik WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        $stmt->execute();
        $msg = 'Data statistik berhasil dihapus!';
    }
}

$data = mysqli_query($conn, "SELECT * FROM statistik ORDER BY urutan ASC");
?>

<div class="top-bar">
  <h4>Statistik Desa</h4>
  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i> Tambah</button>
</div>

<?php if ($msg): ?>
<div class="alert alert-success alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="card card-stat">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead><tr><th>Urutan</th><th>Icon</th><th>Label</th><th>Nilai</th><th>Warna</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($data)): ?>
          <tr>
            <td><?= $row['urutan'] ?></td>
            <td style="font-size:24px"><?= $row['icon'] ?></td>
            <td><?= htmlspecialchars($row['label']) ?></td>
            <td><strong><?= number_format($row['nilai'], 0, ',', '.') ?></strong></td>
            <td><span class="badge bg-<?= $row['warna'] ?>"><?= $row['warna'] ?></span></td>
            <td>
              <button class="btn btn-sm btn-outline-primary" onclick="editStat(<?= htmlspecialchars(json_encode($row)) ?>)"><i class="fas fa-edit"></i></button>
              <form method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content rounded-4">
      <form method="POST">
        <input type="hidden" name="action" value="add">
        <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Statistik</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Label</label><input type="text" name="label" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Nilai</label><input type="number" name="nilai" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Icon (emoji)</label><input type="text" name="icon" class="form-control"></div>
          <div class="mb-3"><label class="form-label">Warna</label>
            <select name="warna" class="form-select">
              <option value="primary">Primary (Biru)</option>
              <option value="success">Success (Hijau)</option>
              <option value="danger">Danger (Merah)</option>
              <option value="warning">Warning (Kuning)</option>
              <option value="info">Info (Cyan)</option>
            </select>
          </div>
          <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="urutan" class="form-control" value="0"></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content rounded-4">
      <form method="POST">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" id="editId">
        <div class="modal-header"><h5 class="modal-title fw-bold">Edit Statistik</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Label</label><input type="text" name="label" id="editLabel" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Nilai</label><input type="number" name="nilai" id="editNilai" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Icon (emoji)</label><input type="text" name="icon" id="editIcon" class="form-control"></div>
          <div class="mb-3"><label class="form-label">Warna</label>
            <select name="warna" id="editWarna" class="form-select">
              <option value="primary">Primary (Biru)</option>
              <option value="success">Success (Hijau)</option>
              <option value="danger">Danger (Merah)</option>
              <option value="warning">Warning (Kuning)</option>
              <option value="info">Info (Cyan)</option>
            </select>
          </div>
          <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="urutan" id="editUrutan" class="form-control"></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Update</button></div>
      </form>
    </div>
  </div>
</div>

<script>
function editStat(d) {
  document.getElementById('editId').value = d.id;
  document.getElementById('editLabel').value = d.label;
  document.getElementById('editNilai').value = d.nilai;
  document.getElementById('editIcon').value = d.icon;
  document.getElementById('editWarna').value = d.warna;
  document.getElementById('editUrutan').value = d.urutan;
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php include "footer.php"; ?>
