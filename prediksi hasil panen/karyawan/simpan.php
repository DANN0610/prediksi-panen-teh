<?php
include "../config/database.php";

$nik  = $_POST['nik'];
$nama = $_POST['nama'];

$conn->query("INSERT INTO karyawan (nik, nama_karyawan)
              VALUES ('$nik', '$nama')");

header("Location: index.php");
