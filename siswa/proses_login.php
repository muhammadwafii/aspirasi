<?php
session_start();
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = $_POST['nis'];

    $sql = "SELECT * FROM siswa WHERE nis='$nis'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['siswa'] = $row['nis'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "NIS tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Login Siswa</title>
</head>
<body>
    <?php if (isset($error)) { echo "<script>alert('$error'); window.location='login.php';</script>"; } ?>
</body>
</html>