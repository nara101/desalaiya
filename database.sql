-- ============================================
-- DATABASE DESA LAIYA
-- ============================================

CREATE DATABASE IF NOT EXISTS desa_laiya;
USE desa_laiya;

-- TABEL ADMIN
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABEL PENGADUAN
CREATE TABLE IF NOT EXISTS pengaduan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(50) NOT NULL,
    isi TEXT NOT NULL,
    lampiran VARCHAR(255) DEFAULT NULL,
    ip_user VARCHAR(45),
    status ENUM('baru','diproses','selesai') DEFAULT 'baru',
    balasan TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABEL VISITORS
CREATE TABLE IF NOT EXISTS visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    user_agent VARCHAR(255),
    visit_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_visit_date (visit_date),
    INDEX idx_ip_date (ip_address, visit_date)
);

-- TABEL STATISTIK DESA
CREATE TABLE IF NOT EXISTS statistik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(100) NOT NULL,
    nilai INT NOT NULL DEFAULT 0,
    icon VARCHAR(10) DEFAULT '',
    warna VARCHAR(20) DEFAULT 'primary',
    urutan INT DEFAULT 0
);

-- TABEL KONTAK
CREATE TABLE IF NOT EXISTS kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipe VARCHAR(50) NOT NULL,
    label VARCHAR(100) NOT NULL,
    nilai TEXT NOT NULL,
    icon VARCHAR(50) DEFAULT '',
    urutan INT DEFAULT 0
);

-- TABEL SETTINGS (key-value untuk pengaturan umum)
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kunci VARCHAR(100) NOT NULL UNIQUE,
    nilai TEXT,
    kategori VARCHAR(50) DEFAULT 'umum'
);

-- TABEL POTENSI DESA
CREATE TABLE IF NOT EXISTS potensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    deskripsi_lengkap TEXT,
    gambar VARCHAR(255),
    daya_tarik TEXT,
    lokasi VARCHAR(255),
    akses VARCHAR(255),
    waktu_tempuh VARCHAR(100),
    tiket VARCHAR(100),
    map_embed TEXT,
    urutan INT DEFAULT 0
);

-- TABEL GALERI
CREATE TABLE IF NOT EXISTS galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gambar VARCHAR(255) NOT NULL,
    keterangan VARCHAR(255),
    potensi_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (potensi_id) REFERENCES potensi(id) ON DELETE SET NULL
);

-- TABEL CAROUSEL
CREATE TABLE IF NOT EXISTS carousel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gambar VARCHAR(255) NOT NULL,
    judul VARCHAR(200),
    subjudul TEXT,
    urutan INT DEFAULT 0,
    aktif TINYINT(1) DEFAULT 1
);

-- ============================================
-- DATA AWAL
-- ============================================

-- ADMIN DEFAULT (password: admin123)
INSERT INTO admin (username, password, nama) VALUES
('admin', '$2y$10$Rp4XhekIr.pwPGWXNcnC.um5aYgR/6kw5fo8y8ovTwuRvy7.wWCtS', 'Administrator');

-- STATISTIK DESA
INSERT INTO statistik (label, nilai, icon, warna, urutan) VALUES
('Total Penduduk', 2814, '👨‍👩‍👧‍👦', 'primary', 1),
('Laki-laki', 1395, '👨', 'success', 2),
('Perempuan', 1419, '👩', 'danger', 3),
('Kepala Keluarga', 851, '🏠', 'warning', 4);

-- KONTAK
INSERT INTO kontak (tipe, label, nilai, icon, urutan) VALUES
('email', 'Email Desa', 'desalaiya135@gmail.com', 'fas fa-envelope', 1),
('telepon', 'Nomor Telepon', '+6282188754890', 'fas fa-phone', 2),
('jam', 'Jam Layanan', 'Senin – Jumat\n08.00 – 15.00 WITA', 'fas fa-clock', 3);

-- SETTINGS
INSERT INTO settings (kunci, nilai, kategori) VALUES
('nama_desa', 'Desa Laiya', 'umum'),
('kabupaten', 'Kabupaten Maros', 'umum'),
('kecamatan', 'Kecamatan Cenrana', 'umum'),
('provinsi', 'Sulawesi Selatan', 'umum'),
('deskripsi_singkat', 'Desa Laiya merupakan desa yang terletak di Kecamatan Cenrana, Kabupaten Maros. Desa Laiya berstatus sebagai desa definitif dan tergolong pula sebagai desa swasembada. Pada awalnya Desa Laiya merupakan perkampungan yang terbentuk sebagai pertemuan tempat persinggahan para gerilyawan Perang Camba pada zaman kolonial.', 'umum'),
('deskripsi_lengkap', 'Desa Laiya merupakan sebuah desa di Kecamatan Cenrana, Kabupaten Maros, Provinsi Sulawesi Selatan, yang terletak di dataran tinggi dengan luas wilayah sekitar 63,13 km² dan dihuni oleh penduduk berbagai suku seperti Bugis dan Makassar yang menggunakan bahasa lokal dalam kehidupan sehari-hari. Desa ini memiliki jaringan administratif yang terdiri dari beberapa dusun, dilintasi oleh Jalan Nasional Poros Maros–Bone yang memudahkan akses, serta dikelilingi oleh wilayah permukiman, persawahan, dan hutan yang mendukung aktivitas pertanian sebagai mata pencaharian utama masyarakatnya. Selain itu, Desa Laiya juga dikenal memiliki potensi pariwisata alam seperti Air Terjun Lengang yang menarik pengunjung dari luar daerah.', 'umum'),
('visi', 'Terwujudnya Desa Laiya yang maju, mandiri, dan sejahtera.', 'visi_misi'),
('misi', 'Meningkatkan pelayanan publik|Penguatan ekonomi desa|Pemberdayaan masyarakat', 'visi_misi'),
('alamat', 'Desa Laiya, Kecamatan Cenrana, Kabupaten Maros, Sulawesi Selatan', 'kontak'),
('map_embed', 'https://www.google.com/maps?q=Desa%20Laiya%20Maros&output=embed', 'kontak'),
('footer_text', '© Tim IT Pemerintah Desa Laiya — Kabupaten Maros', 'umum');

-- POTENSI DESA
INSERT INTO potensi (nama, deskripsi, deskripsi_lengkap, gambar, daya_tarik, lokasi, akses, waktu_tempuh, tiket, map_embed, urutan) VALUES
('Air Terjun Lengang', 'Desa Laiya memiliki potensi wisata alam berupa air terjun yang indah dengan suasana alam yang masih asri.', 'Air Terjun Lengang merupakan salah satu potensi wisata alam unggulan yang dimiliki Desa Laiya. Air terjun ini memiliki debit air yang stabil sepanjang tahun. Suasana di sekitar lokasi masih alami dengan vegetasi hutan yang lebat serta udara yang sejuk.', 'airterju.png', 'Pemandangan alam yang asri|Air yang jernih dan sejuk|Spot fotografi alam|Potensi trekking dan camping', 'Desa Laiya, Kecamatan Cenrana', 'Jalan setapak ±1 km dari pemukiman', '±30 menit', 'Gratis', 'https://www.google.com/maps?q=Desa%20Laiya%20Maros&output=embed', 1),
('Bulu Leheka', 'Didukung oleh sektor pertanian, perkebunan, dan hasil alam yang menjadi sumber penghidupan masyarakat.', 'Bulu Leheka adalah puncak bukit yang menawarkan panorama indah perbukitan dan persawahan Desa Laiya. Lokasi ini cocok untuk pendaki pemula dan pecinta fotografi landscape.', 'puncak.png', 'Panorama perbukitan|Udara sejuk pegunungan|Spot sunrise terbaik|Jalur hiking alami', 'Desa Laiya, Kecamatan Cenrana', 'Jalur pendakian dari dusun terdekat', '±45 menit', 'Gratis', 'https://www.google.com/maps?q=Desa%20Laiya%20Maros&output=embed', 2),
('Mallarunang', 'Didukung oleh sektor pertanian, perkebunan, dan hasil alam yang menjadi sumber penghidupan masyarakat.', 'Mallarunang adalah kawasan alam yang terkenal dengan keindahan hutan dan keanekaragaman hayatinya. Tempat ini menjadi destinasi ekowisata yang menarik bagi pecinta alam.', 'mallarunang.png', 'Hutan alami yang lebat|Keanekaragaman flora dan fauna|Sungai jernih|Area camping alami', 'Desa Laiya, Kecamatan Cenrana', 'Jalan desa menuju kawasan hutan', '±1 jam', 'Gratis', 'https://www.google.com/maps?q=Desa%20Laiya%20Maros&output=embed', 3);

-- CAROUSEL
INSERT INTO carousel (gambar, judul, subjudul, urutan, aktif) VALUES
('landscape3.jpeg', 'Selamat Datang di Website Resmi Desa Laiya', 'Sumber informasi terbaru tentang pemerintahan di Desa Laiya', 1, 1),
('landscape2.jpeg', 'Desa Laiya', 'Kabupaten Maros', 2, 1);
