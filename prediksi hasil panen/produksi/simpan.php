<?php
session_start();
include "../config/database.php";

if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$id_karyawan = $_POST['id_karyawan'];
$bulan       = $_POST['bulan'];
$produksi    = $_POST['produksi'];
$hk          = $_POST['hk'];

$kap = $produksi / $hk;

$stmt = $conn->prepare("
    INSERT INTO produksi (id_karyawan, bulan, produksi, hk, kap)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("isddd", $id_karyawan, $bulan, $produksi, $hk, $kap);
$stmt->execute();

header("Location: index.php");
