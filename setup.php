<?php
include 'config/koneksi.php';

// Fungsi untuk membuat tabel
function createTables() {
    global $conn;

    // Tabel admin
    $sql_admin = "CREATE TABLE IF NOT EXISTS admin (
        username VARCHAR(50) PRIMARY KEY,
        password VARCHAR(255) NOT NULL
    )";
    mysqli_query($conn, $sql_admin);

    // Tabel siswa
    $sql_siswa = "CREATE TABLE IF NOT EXISTS siswa (
        nis VARCHAR(10) PRIMARY KEY,
        kelas VARCHAR(20) NOT NULL
    )";
    mysqli_query($conn, $sql_siswa);

    // Hapus kolom lama jika ada
    mysqli_query($conn, "ALTER TABLE siswa DROP COLUMN IF EXISTS nama");
    mysqli_query($conn, "ALTER TABLE siswa DROP COLUMN IF EXISTS password");

    // Tabel kategori
    $sql_kategori = "CREATE TABLE IF NOT EXISTS kategori (
        id_kategori INT AUTO_INCREMENT PRIMARY KEY,
        ket_kategori VARCHAR(100) NOT NULL
    )";
    mysqli_query($conn, $sql_kategori);

    // Tabel input_aspirasi
    $sql_input = "CREATE TABLE IF NOT EXISTS input_aspirasi (
        id_pelaporan INT AUTO_INCREMENT PRIMARY KEY,
        nis VARCHAR(10) NOT NULL,
        id_kategori INT NOT NULL,
        lokasi VARCHAR(100) NOT NULL,
        ket TEXT NOT NULL,
        tanggal_lapor TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (nis) REFERENCES siswa(nis),
        FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
    )";
    mysqli_query($conn, $sql_input);

    // Tabel aspirasi
    $sql_aspirasi = "CREATE TABLE IF NOT EXISTS aspirasi (
        id_aspirasi INT AUTO_INCREMENT PRIMARY KEY,
        id_pelaporan INT NOT NULL,
        status ENUM('Menunggu', 'Proses', 'Selesai') DEFAULT 'Menunggu',
        feedback TEXT,
        tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (id_pelaporan) REFERENCES input_aspirasi(id_pelaporan)
    )";
    mysqli_query($conn, $sql_aspirasi);
}

// Fungsi untuk insert data default
function insertDefaultData() {
    global $conn;

    // Insert admin default
    $sql_admin = "INSERT IGNORE INTO admin (username, password) VALUES ('admin', '12345')";
    mysqli_query($conn, $sql_admin);

    // Insert siswa default
    $siswa_data = [
        ['001', '10A'],
        ['002', '10B'],
        ['003', '10C']
    ];
    foreach ($siswa_data as $siswa) {
        $sql_siswa = "INSERT IGNORE INTO siswa (nis, kelas) VALUES ('$siswa[0]', '$siswa[1]')";
        mysqli_query($conn, $sql_siswa);
    }

    // Insert kategori default
    $kategori_data = [
        'Fasilitas Sekolah',
        'Akademik',
        'Kesehatan',
        'Keamanan',
        'Lainnya'
    ];
    foreach ($kategori_data as $kat) {
        $sql_kat = "INSERT IGNORE INTO kategori (ket_kategori) VALUES ('$kat')";
        mysqli_query($conn, $sql_kat);
    }
}

// Jalankan setup
createTables();
insertDefaultData();

echo "✅ Setup Berhasil! Database dan tabel telah dibuat.";
?>