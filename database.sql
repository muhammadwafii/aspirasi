

-- Tabel admin
CREATE TABLE IF NOT EXISTS admin (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL
);

-- Tabel siswa
CREATE TABLE IF NOT EXISTS siswa (
    nis VARCHAR(10) PRIMARY KEY,
    kelas VARCHAR(20) NOT NULL
);

-- Tabel kategori
CREATE TABLE IF NOT EXISTS kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    ket_kategori VARCHAR(100) NOT NULL
);

-- Tabel input_aspirasi
CREATE TABLE IF NOT EXISTS input_aspirasi (
    id_pelaporan INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(10) NOT NULL,
    id_kategori INT NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    ket TEXT NOT NULL,
    tanggal_lapor TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nis) REFERENCES siswa(nis),
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

-- Tabel aspirasi
CREATE TABLE IF NOT EXISTS aspirasi (
    id_aspirasi INT AUTO_INCREMENT PRIMARY KEY,
    id_pelaporan INT NOT NULL,
    status ENUM('Menunggu', 'Proses', 'Selesai') DEFAULT 'Menunggu',
    feedback TEXT,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelaporan) REFERENCES input_aspirasi(id_pelaporan)
);

-- Insert data default admin
INSERT IGNORE INTO admin (username, password) VALUES ('admin', '12345');

-- Insert data default siswa
INSERT IGNORE INTO siswa (nis, kelas) VALUES
('001', '10A'),
('002', '10B'),
('003', '10C');

-- Insert data default kategori
INSERT IGNORE INTO kategori (ket_kategori) VALUES
('Fasilitas Sekolah'),
('Akademik'),
('Kesehatan'),
('Keamanan'),
('Lainnya');