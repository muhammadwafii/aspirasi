<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Aspirasi - Siswa</title>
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

    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    $sql_total = "SELECT COUNT(*) as total FROM aspirasi a JOIN input_aspirasi i ON a.id_pelaporan = i.id_pelaporan WHERE i.nis='$nis'";
    $result_total = mysqli_query($conn, $sql_total);
    $total_records = mysqli_fetch_assoc($result_total)['total'];
    $total_pages = ceil($total_records / $limit);

    $sql = "SELECT a.*, i.*, k.ket_kategori FROM aspirasi a JOIN input_aspirasi i ON a.id_pelaporan = i.id_pelaporan JOIN kategori k ON i.id_kategori = k.id_kategori WHERE i.nis='$nis' ORDER BY i.tanggal_lapor DESC LIMIT $limit OFFSET $offset";
    $result = mysqli_query($conn, $sql);
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Siswa Panel</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="input_aspirasi.php">Input Aspirasi</a>
                <a class="nav-link" href="progres.php">Progres</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Histori Aspirasi</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id_aspirasi']; ?></td>
                    <td><?php echo $row['ket_kategori']; ?></td>
                    <td><?php echo $row['lokasi']; ?></td>
                    <td><span class="badge bg-<?php echo $row['status']=='Menunggu'?'warning':($row['status']=='Proses'?'info':'success'); ?>"><?php echo $row['status']; ?></span></td>
                    <td><?php echo $row['tanggal_lapor']; ?></td>
                    <td><a href="detail.php?id=<?php echo $row['id_aspirasi']; ?>" class="btn btn-sm btn-primary">Detail</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                    <li class="page-item"><a class="page-link" href="?page=<?php echo $page-1; ?>">Previous</a></li>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php if ($i == $page) echo 'active'; ?>"><a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                <?php endfor; ?>
                <?php if ($page < $total_pages): ?>
                    <li class="page-item"><a class="page-link" href="?page=<?php echo $page+1; ?>">Next</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>