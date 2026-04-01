<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Aspirasi - Siswa</title>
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

    $kategori = mysqli_query($conn, "SELECT * FROM kategori");

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id_kategori = $_POST['kategori'];
        $lokasi = $_POST['lokasi'];
        $ket = $_POST['ket'];

        // Insert ke input_aspirasi
        $sql_input = "INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket) VALUES ('$nis', '$id_kategori', '$lokasi', '$ket')";
        if (mysqli_query($conn, $sql_input)) {
            $id_pelaporan = mysqli_insert_id($conn);
            // Insert ke aspirasi
            $sql_aspirasi = "INSERT INTO aspirasi (id_pelaporan) VALUES ('$id_pelaporan')";
            mysqli_query($conn, $sql_aspirasi);
            $success = "Aspirasi berhasil dikirim!";
        } else {
            $error = "Gagal mengirim aspirasi!";
        }
    }
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Siswa Panel</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="histori.php">Histori</a>
                <a class="nav-link" href="progres.php">Progres</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Input Aspirasi Baru</h2>
        <?php if (isset($success)) { echo "<div class='alert alert-success'>$success</div>"; } ?>
        <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
        <form method="POST">
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori Aspirasi</label>
                <select class="form-select" id="kategori" name="kategori" required>
                    <option value="">Pilih Kategori</option>
                    <?php while ($kat = mysqli_fetch_assoc($kategori)) { ?>
                    <option value="<?php echo $kat['id_kategori']; ?>"><?php echo $kat['ket_kategori']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi Kejadian</label>
                <input type="text" class="form-control" id="lokasi" name="lokasi" required>
            </div>
            <div class="mb-3">
                <label for="ket" class="form-label">Keterangan Aspirasi</label>
                <textarea class="form-control" id="ket" name="ket" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Aspirasi</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>