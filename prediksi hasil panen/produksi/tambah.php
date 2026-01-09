<?php
session_start();
include "../config/database.php";

// proteksi admin
if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$karyawan = $conn->query("SELECT * FROM karyawan ORDER BY nama_karyawan ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Produksi</title>

    <!-- Bootstrap CSS -->
    <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Tambah Data Produksi</h5>
        </div>

        <div class="card-body">

            <form method="POST" action="simpan.php">

                <div class="mb-3">
                    <label class="form-label">Karyawan</label>
                    <select name="id_karyawan" class="form-select" required>
                        <option value="">-- Pilih Karyawan --</option>
                        <?php while ($k = $karyawan->fetch_assoc()) { ?>
                            <option value="<?= $k['id_karyawan'] ?>">
                                <?= htmlspecialchars($k['nama_karyawan']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bulan</label>
                    <input type="month" name="bulan" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Produksi (Kg)</label>
                    <input type="number" step="0.01" name="produksi" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hari Kerja (HK)</label>
                    <input type="number" step="0.01" name="hk" class="form-control" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
