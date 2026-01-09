<?php
session_start();
include "../config/database.php";

// proteksi login
if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit;
}

$data = $conn->query("
    SELECT p.*, k.nama_karyawan
    FROM produksi p
    JOIN karyawan k ON p.id_karyawan = k.id_karyawan
    ORDER BY p.bulan ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produksi</title>

    <!-- Bootstrap CSS -->
    <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Produksi</h5>

            <?php if ($_SESSION['role'] == 'admin') { ?>
                <a href="tambah.php" class="btn btn-primary btn-sm">
                    + Tambah Produksi
                </a>
            <?php } ?>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Karyawan</th>
                        <th>Bulan</th>
                        <th>Produksi</th>
                        <th>Hari Kerja</th>
                        <th>KAP</th>
                        <?php if ($_SESSION['role'] == 'admin') { ?>
                            <th width="100">Aksi</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                <?php while ($p = $data->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($p['nama_karyawan']) ?></td>
                        <td><?= htmlspecialchars($p['bulan']) ?></td>
                        <td><?= number_format($p['produksi']) ?></td>
                        <td><?= $p['hk'] ?></td>
                        <td><?= round($p['kap'], 2) ?></td>

                        <?php if ($_SESSION['role'] == 'admin') { ?>
                        <td class="text-center">
                            <a href="hapus.php?id=<?= $p['id_produksi'] ?>"
                               onclick="return confirmHapus()"
                               class="btn btn-danger btn-sm">
                               Hapus
                            </a>
                        </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

            <a href="../index.php" class="btn btn-secondary btn-sm">
                ⬅ Kembali ke Menu
            </a>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="../assets/js/script.js"></script>

</body>
</html>
