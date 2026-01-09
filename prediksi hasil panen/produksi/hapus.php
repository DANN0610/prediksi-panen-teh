<?php
session_start();
include "../config/database.php";

// proteksi login & role
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// validasi parameter id
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// hapus data produksi (prepared statement)
$stmt = $conn->prepare("DELETE FROM produksi WHERE id_produksi = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
exit;
