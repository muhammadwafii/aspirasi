# Dokumentasi Sistem Pengaduan Aspirasi Sekolah

## Teknologi yang Digunakan
- **Backend**: PHP (untuk logika server-side, query database, session management)
- **Database**: MySQL (untuk penyimpanan data relasional)
- **Frontend**: HTML, CSS (dengan Bootstrap untuk styling responsif), JavaScript (untuk interaksi dinamis seperti auto-fill kelas)
- **Server**: XAMPP (Apache, MySQL, PHP stack untuk development lokal)

## Struktur Database
Database bernama `aspirasi` dengan tabel-tabel berikut:

### Tabel Admin
- `username`: VARCHAR(50) PRIMARY KEY - Menyimpan username admin (contoh: 'admin')
- `password`: VARCHAR(255) - Menyimpan password admin (hashed atau plain, tergantung implementasi)

### Tabel Siswa
- `nis`: VARCHAR(10) PRIMARY KEY - Nomor Induk Siswa (contoh: '001')
- `kelas`: VARCHAR(20) - Kelas siswa (contoh: '10A')

### Tabel Kategori
- `id_kategori`: INT AUTO_INCREMENT PRIMARY KEY - ID unik kategori (contoh: 1)
- `ket_kategori`: VARCHAR(100) - Keterangan kategori (contoh: 'Fasilitas Sekolah')

### Tabel Input_Aspirasi
- `id_pelaporan`: INT AUTO_INCREMENT PRIMARY KEY - ID unik pelaporan (contoh: 1)
- `nis`: VARCHAR(10) FOREIGN KEY -> siswa.nis - Referensi ke siswa
- `id_kategori`: INT FOREIGN KEY -> kategori.id_kategori - Referensi ke kategori
- `lokasi`: VARCHAR(100) - Lokasi aspirasi (contoh: 'Ruang Kelas 1')
- `ket`: TEXT - Keterangan detail aspirasi
- `tanggal_lapor`: TIMESTAMP DEFAULT CURRENT_TIMESTAMP - Waktu pelaporan otomatis

### Tabel Aspirasi
- `id_aspirasi`: INT AUTO_INCREMENT PRIMARY KEY - ID unik aspirasi (contoh: 1)
- `id_pelaporan`: INT FOREIGN KEY -> input_aspirasi.id_pelaporan - Referensi ke input_aspirasi
- `status`: ENUM('Menunggu', 'Proses', 'Selesai') DEFAULT 'Menunggu' - Status aspirasi
- `feedback`: TEXT - Feedback dari admin
- `tanggal_update`: TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP - Waktu update otomatis

## Tipe Data yang Digunakan
Sistem ini menggunakan tipe data SQL standar untuk efisiensi dan integritas data:

- **VARCHAR(n)**: String dengan panjang maksimal n karakter. Digunakan untuk data teks pendek seperti username, NIS, kelas, lokasi. Contoh: `nis VARCHAR(10)` menyimpan hingga 10 karakter.
- **INT**: Bilangan bulat. Digunakan untuk ID auto-increment dan foreign key. Contoh: `id_kategori INT` untuk ID kategori.
- **TEXT**: Teks panjang tanpa batas karakter tetap. Digunakan untuk deskripsi seperti keterangan aspirasi atau feedback. Contoh: `ket TEXT` untuk detail aspirasi.
- **ENUM**: Pilihan terbatas dari nilai string. Digunakan untuk status yang predefined. Contoh: `status ENUM('Menunggu', 'Proses', 'Selesai')` membatasi nilai status.
- **TIMESTAMP**: Tanggal dan waktu. Digunakan untuk tracking waktu pelaporan dan update. Contoh: `tanggal_lapor TIMESTAMP` menyimpan waktu saat insert.

## Contoh Penggunaan Tipe Data di Kode
Berikut contoh bagaimana tipe data digunakan dalam kode PHP:

### 1. Insert Siswa Baru (proses_input.php)
```php
$nis = $_POST['nis']; // VARCHAR(10)
$kelas_input = $_POST['kelas']; // VARCHAR(20)
$sql_insert_siswa = "INSERT INTO siswa (nis, kelas) VALUES ('$nis', '$kelas_input')";
// Menggunakan VARCHAR untuk nis dan kelas
```

### 2. Query Daftar Aspirasi (admin/aspirasi.php)
```php
$sql = "SELECT a.*, i.nis, k.ket_kategori FROM aspirasi a 
        JOIN input_aspirasi i ON a.id_pelaporan = i.id_pelaporan 
        JOIN kategori k ON i.id_kategori = k.id_kategori 
        WHERE 1 $filter ORDER BY i.tanggal_lapor DESC LIMIT $limit OFFSET $offset";
// Menggunakan INT untuk join (id_pelaporan, id_kategori), VARCHAR untuk nis dan ket_kategori, TIMESTAMP untuk tanggal_lapor
```

### 3. Update Status Aspirasi (admin/edit_status.php)
```php
$status = $_POST['status']; // ENUM ('Menunggu', 'Proses', 'Selesai')
$feedback = $_POST['feedback']; // TEXT
$id = $_POST['id']; // INT
$sql = "UPDATE aspirasi SET status='$status', feedback='$feedback' WHERE id_aspirasi='$id'";
// Menggunakan ENUM untuk status, TEXT untuk feedback, INT untuk id_aspirasi
```

### 4. Cek Kelas Siswa (get_kelas.php)
```php
$nis = $_GET['nis']; // VARCHAR(10)
$sql = "SELECT kelas FROM siswa WHERE nis='$nis'";
// Menggunakan VARCHAR untuk nis dan kelas
```

## Struktur Data
- **Relasi Database**: 
  - Siswa (1) -> Input_Aspirasi (many): Satu siswa bisa memiliki banyak aspirasi.
  - Input_Aspirasi (1) -> Aspirasi (1): Setiap input aspirasi memiliki satu record status.
  - Kategori (1) -> Input_Aspirasi (many): Satu kategori bisa digunakan oleh banyak aspirasi.
- **Session Management**: Menggunakan PHP $_SESSION untuk menyimpan login (admin: username, siswa: nis).
- **Form Handling**: 
  - POST untuk submit data (login, input aspirasi, update status).
  - GET untuk filter (nis, kategori, status, bulan) dan pagination (page).
- **Pagination**: Menggunakan LIMIT dan OFFSET di query untuk membagi data menjadi halaman (10 item per halaman).
- **Validation**: Cek NIS dan kelas di proses_input.php untuk mencegah duplikasi atau kesalahan input.

## Arsitektur Web
- **Model-View-Controller (MVC-like)**: 
  - Model: Database MySQL dengan query di PHP.
  - View: HTML dengan Bootstrap untuk UI responsif.
  - Controller: PHP files menangani logic (proses_login.php, proses_input.php).
- **Security**: Menggunakan mysqli untuk query (disarankan upgrade ke prepared statements untuk mencegah SQL injection). Session untuk autentikasi.
- **Responsiveness**: Bootstrap grid system untuk layout yang adaptif di desktop/mobile.
- **AJAX-like**: JavaScript fetch di index.php untuk auto-fill kelas berdasarkan NIS tanpa reload halaman.
- **Error Handling**: Alert JavaScript untuk error, redirect untuk success.

## Lain-lain
- **Setup**: Jalankan `setup.php` untuk membuat tabel dan insert data default.
- **Default Data**: Admin (username: 'admin', password: '12345'), Siswa (NIS: '001'-'003', Kelas: '10A'-'10C'), Kategori (5 kategori default).
- **Pengembangan**: Kode menggunakan PHP procedural, bisa di-upgrade ke OOP atau framework seperti Laravel untuk skalabilitas.
- **Testing**: Jalankan di XAMPP, akses via localhost/aspirasi.

Dokumentasi ini dapat diperluas dengan diagram ERD atau flowchart proses.

ERD
https://www.figma.com/board/aThDMOPAdUtBH3eBt4caHS/erd-pak-wahyu?t=dZrIpqhNwauONCl2-6

php versi 8 
mariadb 10
phpmyadmin 5
INSERT INTO admin (username, password) VALUES ('admin2', '12345');
