<?php
include "config.php";

$result = mysqli_query($conn, "SELECT * FROM pengaduan ORDER BY id DESC LIMIT 20");

if (mysqli_num_rows($result) == 0) {
    echo '<p class="text-muted">Belum ada pengaduan.</p>';
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $kategori = htmlspecialchars($row['kategori']);
        $isi = htmlspecialchars($row['isi']);
        $waktu = $row['created_at'];
        $status = $row['status'];

        $badgeClass = 'secondary';
        if ($status == 'diproses') $badgeClass = 'warning';
        if ($status == 'selesai') $badgeClass = 'success';

        echo '<div class="card mb-3 shadow-sm">';
        echo '<div class="card-body">';
        echo '<div class="d-flex justify-content-between align-items-center mb-2">';
        echo '<span class="badge bg-info">' . $kategori . '</span>';
        echo '<span class="badge bg-' . $badgeClass . '">' . ucfirst($status) . '</span>';
        echo '</div>';
        echo '<p class="mb-2">' . nl2br($isi) . '</p>';
        echo '<small class="text-muted">' . $waktu . '</small>';

        if (!empty($row['lampiran'])) {
            echo ' <a href="uploads/' . htmlspecialchars($row['lampiran']) . '" target="_blank" class="ms-2"><small>Lihat Lampiran</small></a>';
        }

        if (!empty($row['balasan'])) {
            echo '<div class="mt-2 p-2 bg-light rounded"><small class="text-success fw-bold">Balasan:</small> <small>' . htmlspecialchars($row['balasan']) . '</small></div>';
        }

        echo '</div></div>';
    }
}
?>
