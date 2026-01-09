<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Dashboard Sistem Produksi</h4>
        <a class="btn btn-danger btn-sm" href="auth/logout.php">Logout</a>
    </div>

    <hr>

    <!-- INFO LOGIN -->
    <div class="alert alert-info">
        Login sebagai <b><?= strtoupper($_SESSION['role']) ?></b>
    </div>

    <!-- MENU -->
    <div class="row g-3">

        <?php if ($_SESSION['role'] == 'admin') { ?>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Data Karyawan</h5>
                    <p class="text-muted">Kelola data karyawan</p>
                    <a href="karyawan/index.php" class="btn btn-primary btn-sm">
                        Masuk
                    </a>
                </div>
            </div>
        </div>

        <?php } ?>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Data Produksi</h5>
                    <p class="text-muted">
                        <?php if ($_SESSION['role'] == 'admin') { ?>
                        Kelola dan lihat produksi
                        <?php } else { ?>
                        Lihat data produksi
                        <?php } ?>
                    </p>
                    <a href="produksi/index.php" class="btn btn-success btn-sm">
                        Masuk
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Perhitungan KAP</h5>
                    <p class="text-muted">Hasil perhitungan & cetak laporan</p>
                    <a href="perhitungan/index.php" class="btn btn-warning btn-sm">
                        Masuk
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
