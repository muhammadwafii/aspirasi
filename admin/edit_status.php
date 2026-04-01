<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}
include '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT a.*, i.*, s.kelas, k.ket_kategori FROM aspirasi a JOIN input_aspirasi i ON a.id_pelaporan = i.id_pelaporan JOIN siswa s ON i.nis = s.nis JOIN kategori k ON i.id_kategori = k.id_kategori WHERE a.id_aspirasi='$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $feedback = $_POST['feedback'];

    $sql = "UPDATE aspirasi SET status='$status', feedback='$feedback' WHERE id_aspirasi='$id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: aspirasi.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Status - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Admin Panel</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="aspirasi.php">Daftar Aspirasi</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Detail & Edit Aspirasi</h2>
        <div class="card">
            <div class="card-body">
                <h5>Siswa: <?php echo $row['nis']; ?> (Kelas: <?php echo $row['kelas']; ?>)</h5>
                <p><strong>Kategori:</strong> <?php echo $row['ket_kategori']; ?></p>
                <p><strong>Lokasi:</strong> <?php echo $row['lokasi']; ?></p>
                <p><strong>Keterangan:</strong> <?php echo $row['ket']; ?></p>
                <p><strong>Tanggal Lapor:</strong> <?php echo $row['tanggal_lapor']; ?></p>
                <p><strong>Status Saat Ini:</strong> <span class="badge bg-<?php echo $row['status']=='Menunggu'?'warning':($row['status']=='Proses'?'info':'success'); ?>"><?php echo $row['status']; ?></span></p>
                <?php if ($row['feedback']) { ?>
                <p><strong>Feedback:</strong> <?php echo $row['feedback']; ?></p>
                <?php } ?>
            </div>
        </div>

        <form method="POST" class="mt-4">
            <input type="hidden" name="id" value="<?php echo $row['id_aspirasi']; ?>">
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="Menunggu" <?php if ($row['status']=='Menunggu') echo 'selected'; ?>>Menunggu</option>
                    <option value="Proses" <?php if ($row['status']=='Proses') echo 'selected'; ?>>Proses</option>
                    <option value="Selesai" <?php if ($row['status']=='Selesai') echo 'selected'; ?>>Selesai</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="feedback" class="form-label">Feedback</label>
                <textarea class="form-control" id="feedback" name="feedback" rows="3"><?php echo $row['feedback']; ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="aspirasi.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>