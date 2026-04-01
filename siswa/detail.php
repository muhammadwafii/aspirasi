<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aspirasi - Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <?php
    session_start();
    if (!isset($_SESSION['siswa'])) {
        header("Location: ../index.php");
        exit();
    }
    include '../config/koneksi.php';
    $nis = $_SESSION['siswa'];

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "SELECT a.*, i.*, k.ket_kategori FROM aspirasi a JOIN input_aspirasi i ON a.id_pelaporan = i.id_pelaporan JOIN kategori k ON i.id_kategori = k.id_kategori WHERE a.id_aspirasi='$id' AND i.nis='$nis'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
    }
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Siswa Panel</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="input_aspirasi.php">Input Aspirasi</a>
                <a class="nav-link" href="histori.php">Histori</a>
                <a class="nav-link" href="progres.php">Progres</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Detail Aspirasi</h2>
        <div class="card">
            <div class="card-body">
                <p><strong>Kategori:</strong> <?php echo $row['ket_kategori']; ?></p>
                <p><strong>Lokasi:</strong> <?php echo $row['lokasi']; ?></p>
                <p><strong>Keterangan:</strong> <?php echo $row['ket']; ?></p>
                <p><strong>Tanggal Lapor:</strong> <?php echo $row['tanggal_lapor']; ?></p>
                <p><strong>Status:</strong> <span class="badge bg-<?php echo $row['status']=='Menunggu'?'warning':($row['status']=='Proses'?'info':'success'); ?>"><?php echo $row['status']; ?></span></p>
                <?php if ($row['feedback']) { ?>
                <p><strong>Feedback dari Admin:</strong> <?php echo $row['feedback']; ?></p>
                <?php } ?>
                <p><strong>Terakhir Update:</strong> <?php echo $row['tanggal_update']; ?></p>
            </div>
        </div>
        <a href="histori.php" class="btn btn-secondary mt-3">Kembali</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>