<?php include "header.php";

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key === 'action') continue;
        $stmt = $conn->prepare("UPDATE settings SET nilai=? WHERE kunci=?");
        $stmt->bind_param("ss", $value, $key);
        $stmt->execute();
        if ($stmt->affected_rows == 0) {
            $stmt2 = $conn->prepare("INSERT INTO settings (kunci, nilai, kategori) VALUES (?, ?, 'umum')");
            $stmt2->bind_param("ss", $key, $value);
            $stmt2->execute();
        }
    }
    $msg = 'Pengaturan berhasil disimpan!';
}

$settings = [];
$result = mysqli_query($conn, "SELECT * FROM settings ORDER BY kategori, id");
while ($row = mysqli_fetch_assoc($result)) {
    $settings[$row['kunci']] = $row['nilai'];
}
$s = function($key) use ($settings) { return $settings[$key] ?? ''; };
?>

<div class="top-bar">
  <h4>Pengaturan Website</h4>
</div>

<?php if ($msg): ?>
<div class="alert alert-success alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<form method="POST">
  <!-- INFORMASI UMUM -->
  <div class="card card-stat mb-4">
    <div class="card-body">
      <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2"></i>Informasi Umum</h5>
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama Desa</label><input type="text" name="nama_desa" class="form-control" value="<?= htmlspecialchars($s('nama_desa')) ?>"></div>
        <div class="col-md-6"><label class="form-label">Kabupaten</label><input type="text" name="kabupaten" class="form-control" value="<?= htmlspecialchars($s('kabupaten')) ?>"></div>
        <div class="col-md-6"><label class="form-label">Kecamatan</label><input type="text" name="kecamatan" class="form-control" value="<?= htmlspecialchars($s('kecamatan')) ?>"></div>
        <div class="col-md-6"><label class="form-label">Provinsi</label><input type="text" name="provinsi" class="form-control" value="<?= htmlspecialchars($s('provinsi')) ?>"></div>
        <div class="col-12"><label class="form-label">Deskripsi Singkat (Homepage)</label><textarea name="deskripsi_singkat" class="form-control" rows="3"><?= htmlspecialchars($s('deskripsi_singkat')) ?></textarea></div>
        <div class="col-12"><label class="form-label">Deskripsi Lengkap (Halaman Profil)</label><textarea name="deskripsi_lengkap" class="form-control" rows="4"><?= htmlspecialchars($s('deskripsi_lengkap')) ?></textarea></div>
        <div class="col-12"><label class="form-label">Footer Text</label><input type="text" name="footer_text" class="form-control" value="<?= htmlspecialchars($s('footer_text')) ?>"></div>
      </div>
    </div>
  </div>

  <!-- VISI MISI -->
  <div class="card card-stat mb-4">
    <div class="card-body">
      <h5 class="fw-bold mb-3"><i class="fas fa-bullseye me-2"></i>Visi & Misi</h5>
      <div class="mb-3"><label class="form-label">Visi</label><textarea name="visi" class="form-control" rows="2"><?= htmlspecialchars($s('visi')) ?></textarea></div>
      <div class="mb-3"><label class="form-label">Misi (pisahkan dengan |)</label><textarea name="misi" class="form-control" rows="3"><?= htmlspecialchars($s('misi')) ?></textarea></div>
    </div>
  </div>

  <!-- KONTAK & MAP -->
  <div class="card card-stat mb-4">
    <div class="card-body">
      <h5 class="fw-bold mb-3"><i class="fas fa-map-marker-alt me-2"></i>Lokasi & Peta</h5>
      <div class="mb-3"><label class="form-label">Alamat Lengkap</label><input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($s('alamat')) ?>"></div>
      <div class="mb-3"><label class="form-label">Google Maps Embed URL</label><input type="text" name="map_embed" class="form-control" value="<?= htmlspecialchars($s('map_embed')) ?>"></div>
    </div>
  </div>

  <button type="submit" class="btn btn-success btn-lg px-5"><i class="fas fa-save me-2"></i>Simpan Pengaturan</button>
</form>

<?php include "footer.php"; ?>
