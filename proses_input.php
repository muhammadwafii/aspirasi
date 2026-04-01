<?php
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = $_POST['nis'];
    $kelas_input = $_POST['kelas'];
    $id_kategori = $_POST['kategori'];
    $lokasi = $_POST['lokasi'];
    $ket = $_POST['ket'];

    // Cek apakah NIS sudah ada
    $sql_check = "SELECT kelas FROM siswa WHERE nis='$nis'";
    $result = mysqli_query($conn, $sql_check);
    if (mysqli_num_rows($result) > 0) {
        // NIS sudah ada, ambil kelas dari DB
        $row = mysqli_fetch_assoc($result);
        $kelas_db = $row['kelas'];
        if ($kelas_input != $kelas_db) {
            $error = "Kelas tidak cocok dengan data siswa yang ada!";
        } else {
            // Lanjut insert aspirasi
            insertAspirasi($nis, $id_kategori, $lokasi, $ket);
        }
    } else {
        // NIS belum ada, insert siswa baru
        $sql_insert_siswa = "INSERT INTO siswa (nis, kelas) VALUES ('$nis', '$kelas_input')";
        if (mysqli_query($conn, $sql_insert_siswa)) {
            // Lanjut insert aspirasi
            insertAspirasi($nis, $id_kategori, $lokasi, $ket);
        } else {
            $error = "Gagal menambahkan siswa!";
        }
    }
}

function insertAspirasi($nis, $id_kategori, $lokasi, $ket) {
    global $conn;
    // Insert ke input_aspirasi
    $sql_input = "INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket) VALUES ('$nis', '$id_kategori', '$lokasi', '$ket')";
    if (mysqli_query($conn, $sql_input)) {
        $id_pelaporan = mysqli_insert_id($conn);
        // Insert ke aspirasi
        $sql_aspirasi = "INSERT INTO aspirasi (id_pelaporan) VALUES ('$id_pelaporan')";
        mysqli_query($conn, $sql_aspirasi);
        $GLOBALS['success'] = "Aspirasi berhasil dikirim!";
    } else {
        $GLOBALS['error'] = "Gagal mengirim aspirasi!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Input Aspirasi</title>
</head>
<body>
    <?php
    if (isset($success)) {
        echo "<script>alert('$success'); window.location='index.php';</script>";
    } elseif (isset($error)) {
        echo "<script>alert('$error'); window.location='index.php';</script>";
    }
    ?>
</body>
</html>