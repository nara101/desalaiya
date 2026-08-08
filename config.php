<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "desa_laiya";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

function getSetting($conn, $kunci) {
    $stmt = $conn->prepare("SELECT nilai FROM settings WHERE kunci = ?");
    $stmt->bind_param("s", $kunci);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row ? $row['nilai'] : '';
}

function getStatistik($conn) {
    $result = mysqli_query($conn, "SELECT * FROM statistik ORDER BY urutan ASC");
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

function getKontak($conn) {
    $result = mysqli_query($conn, "SELECT * FROM kontak ORDER BY urutan ASC");
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

function getPotensi($conn) {
    $result = mysqli_query($conn, "SELECT * FROM potensi ORDER BY urutan ASC");
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

function getCarousel($conn) {
    $result = mysqli_query($conn, "SELECT * FROM carousel WHERE aktif = 1 ORDER BY urutan ASC");
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}
?>
