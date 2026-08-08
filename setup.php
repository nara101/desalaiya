<?php
$host = "localhost";
$user = "root";
$pass = "";

$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = file_get_contents(__DIR__ . '/database.sql');

mysqli_multi_query($conn, $sql);
do {
    if ($result = mysqli_store_result($conn)) {
        mysqli_free_result($result);
    }
} while (mysqli_next_result($conn));

if (mysqli_errno($conn)) {
    echo "<h3 style='color:red'>Error: " . mysqli_error($conn) . "</h3>";
} else {
    echo "<h2 style='color:green; font-family:sans-serif;'>Database 'desa_laiya' berhasil dibuat!</h2>";
    echo "<p style='font-family:sans-serif;'>Tabel yang dibuat: admin, pengaduan, visitors, statistik, kontak, settings, potensi, galeri, carousel</p>";
    echo "<p style='font-family:sans-serif;'><b>Login Admin:</b> username: <code>admin</code> | password: <code>admin123</code></p>";
    echo "<p style='font-family:sans-serif;'><a href='index.php'>Buka Website</a> | <a href='admin/index.php'>Buka Admin Panel</a></p>";
}

mysqli_close($conn);
?>
