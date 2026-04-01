<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Aspirasi - Admin</title>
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

    $filter = "";
    if (isset($_GET['nis'])) $filter .= " AND i.nis='".$_GET['nis']."'";
    if (isset($_GET['kategori'])) $filter .= " AND i.id_kategori='".$_GET['kategori']."'";
    if (isset($_GET['status'])) $filter .= " AND a.status='".$_GET['status']."'";
    if (isset($_GET['bulan'])) $filter .= " AND MONTH(i.tanggal_lapor)='".$_GET['bulan']."'";

    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    $sql_total = "SELECT COUNT(*) as total FROM aspirasi a JOIN input_aspirasi i ON a.id_pelaporan = i.id_pelaporan WHERE 1 $filter";
    $result_total = mysqli_query($conn, $sql_total);
    $total_records = mysqli_fetch_assoc($result_total)['total'];
    $total_pages = ceil($total_records / $limit);

    $sql = "SELECT a.*, i.*, k.ket_kategori FROM aspirasi a JOIN input_aspirasi i ON a.id_pelaporan = i.id_pelaporan JOIN siswa s ON i.nis = s.nis JOIN kategori k ON i.id_kategori = k.id_kategori WHERE 1 $filter ORDER BY i.tanggal_lapor DESC LIMIT $limit OFFSET $offset";
    $result = mysqli_query($conn, $sql);

    $kategori_list = mysqli_query($conn, "SELECT * FROM kategori");
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Admin Panel</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Daftar Aspirasi</h2>

        <form method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-3">
                    <input type="text" name="nis" class="form-control" placeholder="NIS Siswa" value="<?php echo $_GET['nis']??''; ?>">
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php while ($kat = mysqli_fetch_assoc($kategori_list)) { ?>
                        <option value="<?php echo $kat['id_kategori']; ?>" <?php if (isset($_GET['kategori']) && $_GET['kategori']==$kat['id_kategori']) echo 'selected'; ?>><?php echo $kat['ket_kategori']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" <?php if (isset($_GET['status']) && $_GET['status']=='Menunggu') echo 'selected'; ?>>Menunggu</option>
                        <option value="Proses" <?php if (isset($_GET['status']) && $_GET['status']=='Proses') echo 'selected'; ?>>Proses</option>
                        <option value="Selesai" <?php if (isset($_GET['status']) && $_GET['status']=='Selesai') echo 'selected'; ?>>Selesai</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="month" name="bulan" class="form-control" value="<?php echo $_GET['bulan']??''; ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-2">Filter</button>
        </form>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Siswa</th>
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
                    <td><?php echo $row['nis']; ?></td>
                    <td><?php echo $row['ket_kategori']; ?></td>
                    <td><?php echo $row['lokasi']; ?></td>
                    <td><span class="badge bg-<?php echo $row['status']=='Menunggu'?'warning':($row['status']=='Proses'?'info':'success'); ?>"><?php echo $row['status']; ?></span></td>
                    <td><?php echo $row['tanggal_lapor']; ?></td>
                    <td><a href="edit_status.php?id=<?php echo $row['id_aspirasi']; ?>" class="btn btn-sm btn-primary">Edit</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                    <li class="page-item"><a class="page-link" href="?page=<?php echo $page-1; ?>&nis=<?php echo $_GET['nis']??''; ?>&kategori=<?php echo $_GET['kategori']??''; ?>&status=<?php echo $_GET['status']??''; ?>&bulan=<?php echo $_GET['bulan']??''; ?>">Previous</a></li>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php if ($i == $page) echo 'active'; ?>"><a class="page-link" href="?page=<?php echo $i; ?>&nis=<?php echo $_GET['nis']??''; ?>&kategori=<?php echo $_GET['kategori']??''; ?>&status=<?php echo $_GET['status']??''; ?>&bulan=<?php echo $_GET['bulan']??''; ?>"><?php echo $i; ?></a></li>
                <?php endfor; ?>
                <?php if ($page < $total_pages): ?>
                    <li class="page-item"><a class="page-link" href="?page=<?php echo $page+1; ?>&nis=<?php echo $_GET['nis']??''; ?>&kategori=<?php echo $_GET['kategori']??''; ?>&status=<?php echo $_GET['status']??''; ?>&bulan=<?php echo $_GET['bulan']??''; ?>">Next</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>