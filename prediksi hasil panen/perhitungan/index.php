<?php
session_start();
include "../config/database.php";

// proteksi login
if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit;
}

/* ======================
   1. DATA PRODUKSI MENTAH
====================== */
$dataMentah = $conn->query("
    SELECT 
        k.nama_karyawan,
        p.bulan,
        p.produksi,
        p.hk
    FROM produksi p
    JOIN karyawan k ON p.id_karyawan = k.id_karyawan
    ORDER BY k.nama_karyawan, p.bulan
");

/* ======================
   2. REKAP TOTAL
====================== */
$rekap = $conn->query("
    SELECT 
        k.nama_karyawan,
        SUM(p.produksi) AS total_produksi,
        SUM(p.hk) AS total_hk
    FROM produksi p
    JOIN karyawan k ON p.id_karyawan = k.id_karyawan
    GROUP BY k.id_karyawan
");

/* ======================
   3. HASIL PERHITUNGAN
====================== */
$hasil = $conn->query("
    SELECT 
        k.nama_karyawan,
        SUM(p.produksi) AS prod,
        SUM(p.hk) AS hk,
        SUM(p.produksi) / SUM(p.hk) AS kap
    FROM produksi p
    JOIN karyawan k ON p.id_karyawan = k.id_karyawan
    GROUP BY k.id_karyawan
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perhitungan KAP</title>
    <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<!-- ======================
     JUDUL
====================== -->
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Hasil Perhitungan Kapasitas Produksi (KAP)</h5>
        <a href="cetak.php" target="_blank" class="btn btn-secondary btn-sm">
            Cetak
        </a>
    </div>
</div>

<!-- ======================
     TAHAP 1
====================== -->
<div class="card mb-4">
<div class="card-header bg-primary text-white">
    1. Data Produksi (Data Mentah)
</div>
<div class="card-body">

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Karyawan</th>
<th>Bulan</th>
<th>Produksi (Kg)</th>
<th>Hari Kerja</th>
</tr>
</thead>
<tbody>
<?php while($d = $dataMentah->fetch_assoc()){ ?>
<tr>
<td><?= htmlspecialchars($d['nama_karyawan']) ?></td>
<td><?= $d['bulan'] ?></td>
<td><?= number_format($d['produksi'],2) ?></td>
<td><?= number_format($d['hk'],2) ?></td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</div>

<!-- ======================
     TAHAP 2
====================== -->
<div class="card mb-4">
<div class="card-header bg-success text-white">
    2. Rekap Total Produksi dan Hari Kerja
</div>
<div class="card-body">

<table class="table table-bordered">
<thead class="table-dark">
<tr>
<th>Karyawan</th>
<th>Total Produksi</th>
<th>Total Hari Kerja</th>
</tr>
</thead>
<tbody>
<?php while($r = $rekap->fetch_assoc()){ ?>
<tr>
<td><?= htmlspecialchars($r['nama_karyawan']) ?></td>
<td><?= number_format($r['total_produksi'],2) ?></td>
<td><?= number_format($r['total_hk'],2) ?></td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</div>

<!-- ======================
     TAHAP 3
====================== -->
<div class="card mb-4">
<div class="card-header bg-dark text-white">
    3. Hasil Perhitungan KAP
</div>
<div class="card-body">

<table class="table table-bordered">
<thead class="table-dark">
<tr>
<th>Karyawan</th>
<th>Total Produksi</th>
<th>Total HK</th>
<th>Rumus</th>
<th>KAP</th>
</tr>
</thead>
<tbody>
<?php while($h = $hasil->fetch_assoc()){ ?>
<tr>
<td><?= htmlspecialchars($h['nama_karyawan']) ?></td>
<td><?= number_format($h['prod'],2) ?></td>
<td><?= number_format($h['hk'],2) ?></td>
<td><?= number_format($h['prod'],2) ?> / <?= number_format($h['hk'],2) ?></td>
<td><?= number_format($h['kap'],2) ?></td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</div>

<a href="../index.php" class="btn btn-secondary btn-sm">
⬅ Kembali ke Menu
</a>

</div>

<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
