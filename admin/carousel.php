<?php include "header.php";

$msg = '';
$uploadDir = '../uploads/carousel/';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        $gambar = '';
        if (!empty($_FILES['gambar']['name'])) {
            $gambar = time() . '_' . basename($_FILES['gambar']['name']);
            move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadDir . $gambar);
        }
        $stmt = $conn->prepare("INSERT INTO carousel (gambar, judul, subjudul, urutan, aktif) VALUES (?, ?, ?, ?, ?)");
        $aktif = isset($_POST['aktif']) ? 1 : 0;
        $stmt->bind_param("sssii", $gambar, $_POST['judul'], $_POST['subjudul'], $_POST['urutan'], $aktif);
        $stmt->execute();
        $msg = 'Slide berhasil ditambahkan!';
    }

    if ($action == 'edit') {
        if (!empty($_FILES['gambar']['name'])) {
            $gambar = time() . '_' . basename($_FILES['gambar']['name']);
            move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadDir . $gambar);
            $stmt = $conn->prepare("UPDATE carousel SET gambar=?, judul=?, subjudul=?, urutan=?, aktif=? WHERE id=?");
            $aktif = isset($_POST['aktif']) ? 1 : 0;
            $stmt->bind_param("sssiii", $gambar, $_POST['judul'], $_POST['subjudul'], $_POST['urutan'], $aktif, $_POST['id']);
        } else {
            $stmt = $conn->prepare("UPDATE carousel SET judul=?, subjudul=?, urutan=?, aktif=? WHERE id=?");
            $aktif = isset($_POST['aktif']) ? 1 : 0;
            $stmt->bind_param("ssiii", $_POST['judul'], $_POST['subjudul'], $_POST['urutan'], $aktif, $_POST['id']);
        }
        $stmt->execute();
        $msg = 'Slide berhasil diupdate!';
    }

    if ($action == 'delete') {
        $stmt = $conn->prepare("DELETE FROM carousel WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        $stmt->execute();
        $msg = 'Slide berhasil dihapus!';
    }
}

$data = mysqli_query($conn, "SELECT * FROM carousel ORDER BY urutan ASC");
?>

<div class="top-bar">
  <h4>Carousel / Slider</h4>
  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i> Tambah Slide</button>
</div>

<?php if ($msg): ?>
<div class="alert alert-success alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-4">
  <?php while ($row = mysqli_fetch_assoc($data)): ?>
  <div class="col-md-6">
    <div class="card card-stat">
      <img src="../uploads/carousel/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" style="height:200px;object-fit:cover;" alt="Slide">
      <div class="card-body">
        <h5 class="fw-bold"><?= htmlspecialchars($row['judul']) ?></h5>
        <p class="text-muted"><?= htmlspecialchars($row['subjudul']) ?></p>
        <div class="d-flex justify-content-between align-items-center">
          <span class="badge bg-<?= $row['aktif'] ? 'success' : 'secondary' ?>"><?= $row['aktif'] ? 'Aktif' : 'Nonaktif' ?></span>
          <div>
            <button class="btn btn-sm btn-outline-primary" onclick="editCarousel(<?= htmlspecialchars(json_encode($row)) ?>)"><i class="fas fa-edit"></i></button>
            <form method="POST" class="d-inline" onsubmit="return confirm('Hapus slide ini?')">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </div>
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
        <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Slide</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Gambar</label><input type="file" name="gambar" class="form-control" accept="image/*" required></div>
          <div class="mb-3"><label class="form-label">Judul</label><input type="text" name="judul" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Subjudul</label><textarea name="subjudul" class="form-control" rows="2"></textarea></div>
          <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="urutan" class="form-control" value="0"></div>
          <div class="form-check"><input type="checkbox" name="aktif" class="form-check-input" checked><label class="form-check-label">Aktif</label></div>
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
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" id="eId">
        <div class="modal-header"><h5 class="modal-title fw-bold">Edit Slide</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Gambar (kosongkan jika tidak ganti)</label><input type="file" name="gambar" class="form-control" accept="image/*"></div>
          <div class="mb-3"><label class="form-label">Judul</label><input type="text" name="judul" id="eJudul" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Subjudul</label><textarea name="subjudul" id="eSubjudul" class="form-control" rows="2"></textarea></div>
          <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="urutan" id="eUrutan" class="form-control"></div>
          <div class="form-check"><input type="checkbox" name="aktif" id="eAktif" class="form-check-input"><label class="form-check-label">Aktif</label></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Update</button></div>
      </form>
    </div>
  </div>
</div>

<script>
function editCarousel(d) {
  document.getElementById('eId').value = d.id;
  document.getElementById('eJudul').value = d.judul;
  document.getElementById('eSubjudul').value = d.subjudul;
  document.getElementById('eUrutan').value = d.urutan;
  document.getElementById('eAktif').checked = d.aktif == 1;
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php include "footer.php"; ?>
