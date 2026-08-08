<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kategori = $_POST["kategori"] ?? '';
    $isi = $_POST["isi"] ?? '';
    $ip = $_SERVER["REMOTE_ADDR"];

    if (empty($kategori) || empty($isi)) {
        echo "error";
        exit;
    }

    $lampiran = null;
    if (!empty($_FILES["lampiran"]["name"])) {
        $folder = "uploads/pengaduan/";
        if (!is_dir($folder)) mkdir($folder, 0755, true);

        $ext = strtolower(pathinfo($_FILES["lampiran"]["name"], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'];
        if (!in_array($ext, $allowed)) {
            echo "error";
            exit;
        }

        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES["lampiran"]["name"]);
        move_uploaded_file($_FILES["lampiran"]["tmp_name"], $folder . $fileName);
        $lampiran = "pengaduan/" . $fileName;
    }

    $stmt = $conn->prepare("INSERT INTO pengaduan (kategori, isi, lampiran, ip_user) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $kategori, $isi, $lampiran, $ip);
    $stmt->execute();

    echo "success";
}
?>
