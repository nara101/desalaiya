<?php include "header.php";

$msg = '';
$uploadDir = '../uploads/potensi/';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        $gambar = '';
        if (!empty($_FILES['gambar']['name'])) {
            $gambar = time() . '_' . basename($_FILES['gambar']['name']);
            move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadDir . $gambar);
        }
        $stmt = $conn->prepare("INSERT INTO potensi (nama, deskripsi, deskripsi_lengkap, gambar, daya_tarik, lokasi, akses, waktu_tempuh, tiket, map_embed, urutan) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssssssi", $_POST['nama'], $_POST['deskripsi'], $_POST['deskripsi_lengkap'], $gambar, $_POST['daya_tarik'], $_POST['lokasi'], $_POST['akses'], $_POST['waktu_tempuh'], $_POST['tiket'], $_POST['map_embed'], $_POST['urutan']);
        $stmt->execute();
        $msg = 'Potensi desa berhasil ditambahkan!';
    }

    if ($action == 'edit') {
        if (!empty($_FILES['gambar']['name'])) {
            $gambar = time() . '_' . basename($_FILES['gambar']['name']);
            move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadDir . $gambar);
            $stmt = $conn->prepare("UPDATE potensi SET nama=?, deskripsi=?, deskripsi_lengkap=?, gambar=?, daya_tarik=?, lokasi=?, akses=?, waktu_tempuh=?, tiket=?, map_embed=?, urutan=? WHERE id=?");
            $stmt->bind_param("ssssssssssii", $_POST['nama'], $_POST['deskripsi'], $_POST['deskripsi_lengkap'], $gambar, $_POST['daya_tarik'], $_POST['lokasi'], $_POST['akses'], $_POST['waktu_tempuh'], $_POST['tiket'], $_POST['map_embed'], $_POST['urutan'], $_POST['id']);
        } else {
            $stmt = $conn->prepare("UPDATE potensi SET nama=?, deskripsi=?, deskripsi_lengkap=?, daya_tarik=?, lokasi=?, akses=?, waktu_tempuh=?, tiket=?, map_embed=?, urutan=? WHERE id=?");
            $stmt->bind_param("sssssssssii", $_POST['nama'], $_POST['deskripsi'], $_POST['deskripsi_lengkap'], $_POST['daya_tarik'], $_POST['lokasi'], $_POST['akses'], $_POST['waktu_tempuh'], $_POST['tiket'], $_POST['map_embed'], $_POST['urutan'], $_POST['id']);
        }
        $stmt->execute();
        $msg = 'Potensi desa berhasil diupdate!';
    }

    if ($action == 'delete') {
        $stmt = $conn->prepare("DELETE FROM potensi WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        $stmt->execute();
        $msg = 'Potensi desa berhasil dihapus!';
    }
}

$data = mysqli_query($conn, "SELECT * FROM potensi ORDER BY urutan ASC");
?>

<div class="top-bar">
  <h4>Potensi Desa</h4>
  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i> Tambah</button>
</div>

<?php if ($msg): ?>
<div class="alert alert-success alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-4">
  <?php while ($row = mysqli_fetch_assoc($data)): ?>
  <div class="col-md-4">
    <div class="card card-stat h-100">
      <img src="../uploads/potensi/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" style="height:180px;object-fit:cover;" alt="">
      <div class="card-body">
        <h5 class="fw-bold"><?= htmlspecialchars($row['nama']) ?></h5>
        <p class="text-muted small"><?= htmlspecialchars(substr($row['deskripsi'], 0, 100)) ?>...</p>
        <div class="d-flex gap-2">
          <button class="btn btn-sm btn-outline-primary" onclick='editPotensi(<?= json_encode($row) ?>)'><i class="fas fa-edit"></i> Edit</button>
          <form method="POST" onsubmit="return confirm('Hapus?')">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <?php endwhile; ?>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content rounded-4">
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">
        <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Potensi Desa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama</label><input type="text" name="nama" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Gambar</label><input type="file" name="gambar" class="form-control" accept="image/*"></div>
            <div class="col-12"><label class="form-label">Deskripsi Singkat</label><textarea name="deskripsi" class="form-control" rows="2"></textarea></div>
            <div class="col-12"><label class="form-label">Deskripsi Lengkap</label><textarea name="deskripsi_lengkap" class="form-control" rows="4"></textarea></div>
            <div class="col-12"><label class="form-label">Daya Tarik (pisahkan dengan |)</label><input type="text" name="daya_tarik" class="form-control" placeholder="Pemandangan|Air jernih|Camping"></div>
            <div class="col-md-6"><label class="form-label">Lokasi</label><input type="text" name="lokasi" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Akses</label><input type="text" name="akses" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Waktu Tempuh</label><input type="text" name="waktu_tempuh" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Tiket</label><input type="text" name="tiket" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Urutan</label><input type="number" name="urutan" class="form-control" value="0"></div>
            <div class="col-12"><label class="form-label">Map Embed URL</label><input type="text" name="map_embed" class="form-control"></div>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content rounded-4">
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" id="pId">
        <div class="modal-header"><h5 class="modal-title fw-bold">Edit Potensi Desa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama</label><input type="text" name="nama" id="pNama" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Gambar (kosongkan jika tidak ganti)</label><input type="file" name="gambar" class="form-control" accept="image/*"></div>
            <div class="col-12"><label class="form-label">Deskripsi Singkat</label><textarea name="deskripsi" id="pDeskripsi" class="form-control" rows="2"></textarea></div>
            <div class="col-12"><label class="form-label">Deskripsi Lengkap</label><textarea name="deskripsi_lengkap" id="pDeskripsiLengkap" class="form-control" rows="4"></textarea></div>
            <div class="col-12"><label class="form-label">Daya Tarik (pisahkan dengan |)</label><input type="text" name="daya_tarik" id="pDayaTarik" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Lokasi</label><input type="text" name="lokasi" id="pLokasi" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Akses</label><input type="text" name="akses" id="pAkses" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Waktu Tempuh</label><input type="text" name="waktu_tempuh" id="pWaktuTempuh" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Tiket</label><input type="text" name="tiket" id="pTiket" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Urutan</label><input type="number" name="urutan" id="pUrutan" class="form-control"></div>
            <div class="col-12"><label class="form-label">Map Embed URL</label><input type="text" name="map_embed" id="pMapEmbed" class="form-control"></div>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Update</button></div>
      </form>
    </div>
  </div>
</div>

<script>
function editPotensi(d) {
  document.getElementById('pId').value = d.id;
  document.getElementById('pNama').value = d.nama;
  document.getElementById('pDeskripsi').value = d.deskripsi || '';
  document.getElementById('pDeskripsiLengkap').value = d.deskripsi_lengkap || '';
  document.getElementById('pDayaTarik').value = d.daya_tarik || '';
  document.getElementById('pLokasi').value = d.lokasi || '';
  document.getElementById('pAkses').value = d.akses || '';
  document.getElementById('pWaktuTempuh').value = d.waktu_tempuh || '';
  document.getElementById('pTiket').value = d.tiket || '';
  document.getElementById('pUrutan').value = d.urutan;
  document.getElementById('pMapEmbed').value = d.map_embed || '';
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php include "footer.php"; ?>
