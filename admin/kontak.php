<?php include "header.php";

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        $stmt = $conn->prepare("INSERT INTO kontak (tipe, label, nilai, icon, urutan) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $_POST['tipe'], $_POST['label'], $_POST['nilai'], $_POST['icon'], $_POST['urutan']);
        $stmt->execute();
        $msg = 'Kontak berhasil ditambahkan!';
    }

    if ($action == 'edit') {
        $stmt = $conn->prepare("UPDATE kontak SET tipe=?, label=?, nilai=?, icon=?, urutan=? WHERE id=?");
        $stmt->bind_param("ssssii", $_POST['tipe'], $_POST['label'], $_POST['nilai'], $_POST['icon'], $_POST['urutan'], $_POST['id']);
        $stmt->execute();
        $msg = 'Kontak berhasil diupdate!';
    }

    if ($action == 'delete') {
        $stmt = $conn->prepare("DELETE FROM kontak WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        $stmt->execute();
        $msg = 'Kontak berhasil dihapus!';
    }
}

$data = mysqli_query($conn, "SELECT * FROM kontak ORDER BY urutan ASC");
?>

<div class="top-bar">
  <h4>Informasi Kontak</h4>
  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i> Tambah</button>
</div>

<?php if ($msg): ?>
<div class="alert alert-success alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="card card-stat">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead><tr><th>Urutan</th><th>Icon</th><th>Tipe</th><th>Label</th><th>Nilai</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($data)): ?>
          <tr>
            <td><?= $row['urutan'] ?></td>
            <td><i class="<?= htmlspecialchars($row['icon']) ?>"></i></td>
            <td><span class="badge bg-secondary"><?= htmlspecialchars($row['tipe']) ?></span></td>
            <td><?= htmlspecialchars($row['label']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['nilai'])) ?></td>
            <td>
              <button class="btn btn-sm btn-outline-primary" onclick="editKontak(<?= htmlspecialchars(json_encode($row)) ?>)"><i class="fas fa-edit"></i></button>
              <form method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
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
        <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Kontak</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Tipe</label>
            <select name="tipe" class="form-select"><option>email</option><option>telepon</option><option>jam</option><option>alamat</option><option>sosmed</option></select>
          </div>
          <div class="mb-3"><label class="form-label">Label</label><input type="text" name="label" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Nilai</label><textarea name="nilai" class="form-control" rows="2" required></textarea></div>
          <div class="mb-3"><label class="form-label">Icon (class Font Awesome)</label><input type="text" name="icon" class="form-control" placeholder="fas fa-envelope"></div>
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
        <input type="hidden" name="id" id="kId">
        <div class="modal-header"><h5 class="modal-title fw-bold">Edit Kontak</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Tipe</label>
            <select name="tipe" id="kTipe" class="form-select"><option>email</option><option>telepon</option><option>jam</option><option>alamat</option><option>sosmed</option></select>
          </div>
          <div class="mb-3"><label class="form-label">Label</label><input type="text" name="label" id="kLabel" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Nilai</label><textarea name="nilai" id="kNilai" class="form-control" rows="2" required></textarea></div>
          <div class="mb-3"><label class="form-label">Icon</label><input type="text" name="icon" id="kIcon" class="form-control"></div>
          <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="urutan" id="kUrutan" class="form-control"></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Update</button></div>
      </form>
    </div>
  </div>
</div>

<script>
function editKontak(d) {
  document.getElementById('kId').value = d.id;
  document.getElementById('kTipe').value = d.tipe;
  document.getElementById('kLabel').value = d.label;
  document.getElementById('kNilai').value = d.nilai;
  document.getElementById('kIcon').value = d.icon;
  document.getElementById('kUrutan').value = d.urutan;
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php include "footer.php"; ?>
