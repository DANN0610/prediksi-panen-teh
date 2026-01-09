<?php
include "../config/database.php";

// validasi id
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// cek apakah karyawan memiliki data produksi
$cek = $conn->prepare("SELECT id_produksi FROM produksi WHERE id_karyawan = ?");
$cek->bind_param("i", $id);
$cek->execute();
$hasil = $cek->get_result();

if ($hasil->num_rows > 0) {
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Gagal Menghapus</title>
    <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="alert alert-danger">
        <h5>Data tidak dapat dihapus</h5>
        <p>Karyawan tidak dapat dihapus karena masih memiliki data produksi.</p>
        <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
</div>

</body>
</html>
<?php
    exit;
}

// hapus karyawan
$hapus = $conn->prepare("DELETE FROM karyawan WHERE id_karyawan = ?");
$hapus->bind_param("i", $id);
$hapus->execute();

header("Location: index.php");
exit;
