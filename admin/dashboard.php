<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <?php
    session_start();
    if (!isset($_SESSION['admin'])) {
        header("Location: ../index.php");
        exit();
    }
    include '../config/koneksi.php';

    // Statistik
    $total_aspirasi = mysqli_query($conn, "SELECT COUNT(*) as total FROM aspirasi");
    $total = mysqli_fetch_assoc($total_aspirasi)['total'];

    $menunggu = mysqli_query($conn, "SELECT COUNT(*) as total FROM aspirasi WHERE status='Menunggu'");
    $menunggu_count = mysqli_fetch_assoc($menunggu)['total'];

    $proses = mysqli_query($conn, "SELECT COUNT(*) as total FROM aspirasi WHERE status='Proses'");
    $proses_count = mysqli_fetch_assoc($proses)['total'];

    $selesai = mysqli_query($conn, "SELECT COUNT(*) as total FROM aspirasi WHERE status='Selesai'");
    $selesai_count = mysqli_fetch_assoc($selesai)['total'];

    // 10 aspirasi terbaru
    $recent = mysqli_query($conn, "SELECT a.*, i.nis, k.ket_kategori FROM aspirasi a JOIN input_aspirasi i ON a.id_pelaporan = i.id_pelaporan JOIN siswa s ON i.nis = s.nis JOIN kategori k ON i.id_kategori = k.id_kategori ORDER BY a.tanggal_update DESC LIMIT 10");
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Admin Panel</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="aspirasi.php">Daftar Aspirasi</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Dashboard Admin</h2>
        <div class="row">
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5>Total Aspirasi</h5>
                        <h3><?php echo $total; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5>Menunggu</h5>
                        <h3><?php echo $menunggu_count; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5>Proses</h5>
                        <h3><?php echo $proses_count; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5>Selesai</h5>
                        <h3><?php echo $selesai_count; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <h4>10 Aspirasi Terbaru</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Siswa</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($recent)) { ?>
                <tr>
                    <td><?php echo $row['id_aspirasi']; ?></td>
                    <td><?php echo $row['nis']; ?></td>
                    <td><?php echo $row['ket_kategori']; ?></td>
                    <td><span class="badge bg-<?php echo $row['status']=='Menunggu'?'warning':($row['status']=='Proses'?'info':'success'); ?>"><?php echo $row['status']; ?></span></td>
                    <td><?php echo $row['tanggal_update']; ?></td>
                    <td><a href="aspirasi.php?id=<?php echo $row['id_aspirasi']; ?>" class="btn btn-sm btn-primary">Detail</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>