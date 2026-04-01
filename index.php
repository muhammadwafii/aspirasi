<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Pengaduan Aspirasi Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Dashboard Sistem Pengaduan Aspirasi</h4>
                    </div>
                    <div class="card-body text-center">
                        <a href="admin/login.php" class="btn btn-primary btn-lg">Login Admin</a>
                        <a href="siswa/login.php" class="btn btn-secondary btn-lg ms-3">Login Siswa</a>
                    </div>
                </div>

                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h4>Input Aspirasi</h4>
                    </div>
                    <div class="card-body">
                        <form action="proses_input.php" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nis" class="form-label">NIS</label>
                                    <input type="text" class="form-control" id="nis" name="nis" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="kelas" class="form-label">Kelas</label>
                                    <input type="text" class="form-control" id="kelas" name="kelas" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori</label>
                                <select class="form-select" id="kategori" name="kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php
                                    include 'config/koneksi.php';
                                    $kategori = mysqli_query($conn, "SELECT * FROM kategori");
                                    while ($row = mysqli_fetch_assoc($kategori)) {
                                        echo "<option value='{$row['id_kategori']}'>{$row['ket_kategori']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="lokasi" class="form-label">Lokasi</label>
                                <input type="text" class="form-control" id="lokasi" name="lokasi" required>
                            </div>
                            <div class="mb-3">
                                <label for="ket" class="form-label">Keterangan</label>
                                <textarea class="form-control" id="ket" name="ket" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Kirim Aspirasi</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const nisInput = document.getElementById('nis');
        const kelasInput = document.getElementById('kelas');

        nisInput.addEventListener('blur', async () => {
            const nis = nisInput.value.trim();
            if (nis) {
                try {
                    const response = await fetch(`get_kelas.php?nis=${encodeURIComponent(nis)}`);
                    const kelas = await response.text();
                    if (kelas) {
                        kelasInput.value = kelas;
                        kelasInput.disabled = true;
                    } else {
                        kelasInput.value = '';
                        kelasInput.disabled = false;
                    }
                } catch (error) {
                    console.error('Error fetching kelas:', error);
                }
            } else {
                kelasInput.value = '';
                kelasInput.disabled = false;
            }
        });
    </script>
</body>
</html>