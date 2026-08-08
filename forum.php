<?php
include "config.php";
$data = mysqli_query($conn, "SELECT * FROM pengaduan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Forum Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <h2>Forum Pengaduan Masyarakat</h2>

        <?php while ($row = mysqli_fetch_assoc($data)): ?>
            <div class="card my-3">
                <div class="card-body">
                    <span class="badge bg-secondary"><?= $row["kategori"] ?></span>
                    <p class="mt-2"><?= htmlspecialchars($row["isi"]) ?></p>
                    <small class="text-muted"><?= $row["created_at"] ?></small>

                    <?php if ($row["lampiran"]): ?>
                        <div><a href="uploads/<?= $row["lampiran"] ?>" target="_blank">Lampiran</a></div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>

    </div>
</body>

</html>