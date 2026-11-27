<?php
// File: C:\xampp\htdocs\ppdb_methodist\database_setup.php
// Jalankan sekali saja di browser: http://localhost/ppdb_methodist/database_setup.php

echo "<h2>PPDB Methodist - Database Setup</h2>";
echo "<style>body {font-family: Arial; padding: 20px;} .success {color: green;} .error {color: red;}</style>";

// Koneksi ke MySQL
$host = 'localhost';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("<p class='error'>❌ Koneksi MySQL gagal: " . $conn->connect_error . "</p>");
}

echo "<p>✅ Terhubung ke MySQL server</p>";

// 1. Buat database
$sql = "CREATE DATABASE IF NOT EXISTS ppdb_methodist 
        CHARACTER SET utf8 COLLATE utf8_general_ci";
        
if ($conn->query($sql) === TRUE) {
    echo "<p>✅ Database 'ppdb_methodist' berhasil dibuat/ditemukan</p>";
} else {
    echo "<p class='error'>❌ Gagal membuat database: " . $conn->error . "</p>";
}

// Pilih database
$conn->select_db('ppdb_methodist');

// 2. Buat tabel pengguna
$sql = "CREATE TABLE IF NOT EXISTS pengguna (
    id_pengguna INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','panitia','bendahara') NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    foto_profil VARCHAR(255) DEFAULT 'default.png',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pengguna)
) ENGINE=InnoDB DEFAULT CHARSET=utf8";

if ($conn->query($sql) === TRUE) {
    echo "<p>✅ Tabel 'pengguna' berhasil dibuat</p>";
} else {
    echo "<p class='error'>❌ Gagal membuat tabel pengguna: " . $conn->error . "</p>";
}

// 3. Buat tabel calon_siswa
$sql = "CREATE TABLE IF NOT EXISTS calon_siswa (
    id_calon INT(11) NOT NULL AUTO_INCREMENT,
    no_pendaftaran VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L','P') NOT NULL,
    tempat_lahir VARCHAR(50) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    agama VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    nama_ayah VARCHAR(100) NOT NULL,
    pekerjaan_ayah VARCHAR(50),
    nama_ibu VARCHAR(100) NOT NULL,
    pekerjaan_ibu VARCHAR(50),
    no_telepon VARCHAR(15),
    email VARCHAR(100),
    asal_sekolah VARCHAR(100),
    tahun_lulus YEAR,
    pilihan_jurusan VARCHAR(50),
    tanggal_daftar DATE NOT NULL,
    status ENUM('pending','diterima','ditolak','cadangan') DEFAULT 'pending',
    berkas_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_calon)
) ENGINE=InnoDB DEFAULT CHARSET=utf8";

if ($conn->query($sql) === TRUE) {
    echo "<p>✅ Tabel 'calon_siswa' berhasil dibuat</p>";
} else {
    echo "<p class='error'>❌ Gagal membuat tabel calon_siswa: " . $conn->error . "</p>";
}

// 4. Buat tabel pembayaran
$sql = "CREATE TABLE IF NOT EXISTS pembayaran (
    id_pembayaran INT(11) NOT NULL AUTO_INCREMENT,
    id_calon INT(11) NOT NULL,
    jenis_pembayaran ENUM('pendaftaran','ujian','spp','lainnya') NOT NULL,
    jumlah DECIMAL(10,2) NOT NULL,
    tanggal_bayar DATE NOT NULL,
    metode_bayar ENUM('tunai','transfer','qris') NOT NULL,
    bukti_bayar VARCHAR(255),
    status ENUM('pending','lunas','gagal') DEFAULT 'pending',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pembayaran),
    FOREIGN KEY (id_calon) REFERENCES calon_siswa(id_calon) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8";

if ($conn->query($sql) === TRUE) {
    echo "<p>✅ Tabel 'pembayaran' berhasil dibuat</p>";
} else {
    echo "<p class='error'>❌ Gagal membuat tabel pembayaran: " . $conn->error . "</p>";
}

// 5. Insert admin user (password: admin123)
$password_hash = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT IGNORE INTO pengguna (username, password, role, nama_lengkap, email) 
        VALUES ('admin', '$password_hash', 'admin', 'Administrator Sistem', 'admin@methodist.sch.id')";

if ($conn->query($sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        echo "<p>✅ User admin berhasil dibuat</p>";
        echo "<p>Username: <strong>admin</strong></p>";
        echo "<p>Password: <strong>admin123</strong></p>";
    } else {
        echo "<p>ℹ️ User admin sudah ada</p>";
    }
} else {
    echo "<p class='error'>❌ Gagal insert admin: " . $conn->error . "</p>";
}

// 6. Insert sample calon siswa
$sql = "INSERT IGNORE INTO calon_siswa 
    (no_pendaftaran, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, agama, alamat, 
     nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, no_telepon, email, 
     asal_sekolah, tahun_lulus, pilihan_jurusan, tanggal_daftar, status) 
    VALUES 
    ('PPDB2024001', 'Ahmad Fauzi', 'L', 'Medan', '2008-05-15', 'Islam', 
     'Jl. Sisingamangaraja No. 123', 'Budi Santoso', 'Wiraswasta', 'Siti Aminah', 'Ibu Rumah Tangga',
     '081234567890', 'ahmad@gmail.com', 'SMP Methodist 1', 2024, 'IPA', CURDATE(), 'pending'),
     
    ('PPDB2024002', 'Siti Rahma', 'P', 'Medan', '2009-02-20', 'Islam',
     'Jl. Gatot Subroto No. 45', 'Hendra Wijaya', 'PNS', 'Dewi Lestari', 'Guru',
     '081298765432', 'siti@gmail.com', 'SMP Negeri 5', 2024, 'IPS', CURDATE(), 'diterima')";

if ($conn->query($sql) === TRUE) {
    echo "<p>✅ Data sample calon siswa berhasil ditambahkan</p>";
} else {
    echo "<p class='error'>❌ Gagal insert sample data: " . $conn->error . "</p>";
}

$conn->close();

echo "<hr>";
echo "<h3>🎉 Setup Database Selesai!</h3>";
echo "<p>Database dan tabel telah berhasil dibuat dengan data sample.</p>";
echo "<p><a href='http://localhost/ppdb_methodist/' style='color: blue;'>Klik di sini untuk mengakses aplikasi</a></p>";
echo "<p><strong>Login dengan:</strong><br>";
echo "Username: <code>admin</code><br>";
echo "Password: <code>admin123</code></p>";
echo "<p><strong>Penting:</strong> Ganti password admin setelah login pertama!</p>";
echo "</div>";
echo "</body>";
echo "</html>";
?>