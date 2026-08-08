<?php include "header.php";

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'update_profil') {
        $stmt = $conn->prepare("UPDATE admin SET nama=? WHERE id=?");
        $stmt->bind_param("si", $_POST['nama'], $_SESSION['admin_id']);
        $stmt->execute();
        $_SESSION['admin_nama'] = $_POST['nama'];
        $msg = 'Profil berhasil diupdate!';
    }

    if ($action == 'ganti_password') {
        $stmt = $conn->prepare("SELECT password FROM admin WHERE id=?");
        $stmt->bind_param("i", $_SESSION['admin_id']);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if (!password_verify($_POST['password_lama'], $admin['password'])) {
            $error = 'Password lama salah!';
        } elseif ($_POST['password_baru'] !== $_POST['konfirmasi_password']) {
            $error = 'Konfirmasi password tidak cocok!';
        } elseif (strlen($_POST['password_baru']) < 6) {
            $error = 'Password minimal 6 karakter!';
        } else {
            $hash = password_hash($_POST['password_baru'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE admin SET password=? WHERE id=?");
            $stmt->bind_param("si", $hash, $_SESSION['admin_id']);
            $stmt->execute();
            $msg = 'Password berhasil diganti!';
        }
    }
}

$stmt = $conn->prepare("SELECT * FROM admin WHERE id=?");
$stmt->bind_param("i", $_SESSION['admin_id']);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
?>

<div class="top-bar">
  <h4>Profil Admin</h4>
</div>

<?php if ($msg): ?>
<div class="alert alert-success alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show"><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-4">
  <!-- UPDATE PROFIL -->
  <div class="col-md-6">
    <div class="card card-stat">
      <div class="card-body">
        <h5 class="fw-bold mb-3"><i class="fas fa-user me-2"></i>Informasi Profil</h5>
        <form method="POST">
          <input type="hidden" name="action" value="update_profil">
          <div class="mb-3"><label class="form-label">Username</label><input type="text" class="form-control" value="<?= htmlspecialchars($admin['username']) ?>" disabled></div>
          <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($admin['nama']) ?>" required></div>
          <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </div>

  <!-- GANTI PASSWORD -->
  <div class="col-md-6">
    <div class="card card-stat">
      <div class="card-body">
        <h5 class="fw-bold mb-3"><i class="fas fa-lock me-2"></i>Ganti Password</h5>
        <form method="POST">
          <input type="hidden" name="action" value="ganti_password">
          <div class="mb-3"><label class="form-label">Password Lama</label><input type="password" name="password_lama" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password_baru" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Konfirmasi Password Baru</label><input type="password" name="konfirmasi_password" class="form-control" required></div>
          <button type="submit" class="btn btn-warning">Ganti Password</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
