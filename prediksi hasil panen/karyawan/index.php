<?php
include "../config/database.php";
$data = $conn->query("SELECT * FROM karyawan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Karyawan</title>

    <!-- Bootstrap CSS -->
    <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Karyawan</h5>
            <a href="tambah.php" class="btn btn-primary btn-sm">
                + Tambah Karyawan
            </a>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th width="50">No</th>
                        <th>NIK</th>
                        <th>Nama Karyawan</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $no = 1;
                while($k = $data->fetch_assoc()){ 
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($k['nik']) ?></td>
                        <td><?= htmlspecialchars($k['nama_karyawan']) ?></td>
                        <td class="text-center">
                            <a href="hapus.php?id=<?= $k['id_karyawan'] ?>"
                               onclick="return confirmHapus()"
                               class="btn btn-danger btn-sm">
                               Hapus
                            </a>
                        </td>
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
