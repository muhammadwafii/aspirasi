<?php
include 'config/koneksi.php';

$nis = $_GET['nis'] ?? '';

if ($nis) {
    $sql = "SELECT kelas FROM siswa WHERE nis='$nis'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo $row['kelas'];
    } else {
        echo '';
    }
} else {
    echo '';
}
?>