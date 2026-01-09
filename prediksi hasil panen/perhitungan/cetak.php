<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit;
}

/* =========================
   QUERY DATA (PIVOT BULAN)
========================= */
$data = $conn->query("
SELECT 
    k.nik,
    k.nama_karyawan,

    SUM(CASE WHEN bulan='Januari' THEN hk ELSE 0 END) hk_jan,
    SUM(CASE WHEN bulan='Januari' THEN kap ELSE 0 END) kap_jan,
    SUM(CASE WHEN bulan='Januari' THEN produksi ELSE 0 END) prod_jan,

    SUM(CASE WHEN bulan='Februari' THEN hk ELSE 0 END) hk_feb,
    SUM(CASE WHEN bulan='Februari' THEN kap ELSE 0 END) kap_feb,
    SUM(CASE WHEN bulan='Februari' THEN produksi ELSE 0 END) prod_feb,

    SUM(CASE WHEN bulan='Maret' THEN hk ELSE 0 END) hk_mar,
    SUM(CASE WHEN bulan='Maret' THEN kap ELSE 0 END) kap_mar,
    SUM(CASE WHEN bulan='Maret' THEN produksi ELSE 0 END) prod_mar,

    SUM(CASE WHEN bulan='April' THEN hk ELSE 0 END) hk_apr,
    SUM(CASE WHEN bulan='April' THEN kap ELSE 0 END) kap_apr,
    SUM(CASE WHEN bulan='April' THEN produksi ELSE 0 END) prod_apr,

    SUM(CASE WHEN bulan='Mei' THEN hk ELSE 0 END) hk_mei,
    SUM(CASE WHEN bulan='Mei' THEN kap ELSE 0 END) kap_mei,
    SUM(CASE WHEN bulan='Mei' THEN produksi ELSE 0 END) prod_mei,

    SUM(CASE WHEN bulan='Juni' THEN hk ELSE 0 END) hk_jun,
    SUM(CASE WHEN bulan='Juni' THEN kap ELSE 0 END) kap_jun,
    SUM(CASE WHEN bulan='Juni' THEN produksi ELSE 0 END) prod_jun,

    SUM(CASE WHEN bulan='Juli' THEN hk ELSE 0 END) hk_jul,
    SUM(CASE WHEN bulan='Juli' THEN kap ELSE 0 END) kap_jul,
    SUM(CASE WHEN bulan='Juli' THEN produksi ELSE 0 END) prod_jul,

    SUM(CASE WHEN bulan='Agustus' THEN hk ELSE 0 END) hk_ags,
    SUM(CASE WHEN bulan='Agustus' THEN kap ELSE 0 END) kap_ags,
    SUM(CASE WHEN bulan='Agustus' THEN produksi ELSE 0 END) prod_ags,

    SUM(CASE WHEN bulan='September' THEN hk ELSE 0 END) hk_sep,
    SUM(CASE WHEN bulan='September' THEN kap ELSE 0 END) kap_sep,
    SUM(CASE WHEN bulan='September' THEN produksi ELSE 0 END) prod_sep,

    SUM(CASE WHEN bulan='Oktober' THEN hk ELSE 0 END) hk_okt,
    SUM(CASE WHEN bulan='Oktober' THEN kap ELSE 0 END) kap_okt,
    SUM(CASE WHEN bulan='Oktober' THEN produksi ELSE 0 END) prod_okt,

    SUM(CASE WHEN bulan='November' THEN hk ELSE 0 END) hk_nov,
    SUM(CASE WHEN bulan='November' THEN kap ELSE 0 END) kap_nov,
    SUM(CASE WHEN bulan='November' THEN produksi ELSE 0 END) prod_nov,

    SUM(CASE WHEN bulan='Desember' THEN hk ELSE 0 END) hk_des,
    SUM(CASE WHEN bulan='Desember' THEN kap ELSE 0 END) kap_des,
    SUM(CASE WHEN bulan='Desember' THEN produksi ELSE 0 END) prod_des

FROM produksi p
JOIN karyawan k ON p.id_karyawan = k.id_karyawan
GROUP BY k.id_karyawan
ORDER BY k.nama_karyawan
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak KAP 2026</title>

<link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">

<style>
body { font-size: 11px; }

table {
    border-collapse: collapse;
}

th, td {
    border: 1px solid black !important;
    padding: 3px;
    text-align: center;
    vertical-align: middle;
}

thead th {
    background: #f2f2f2;
    font-weight: bold;
}

tfoot td {
    background: yellow;
    font-weight: bold;
}

@media print {
    @page { size: landscape; }
    .no-print { display: none; }
}
</style>
</head>

<body>

<h6 class="text-center fw-bold">
PERHITUNGAN PREDIKSI KAPASITAS PRODUKSI (KAP)<br>
TAHUN 2026
</h6>

<table width="100%">
<thead>
<tr>
    <th rowspan="2">No</th>
    <th rowspan="2">NIK</th>
    <th rowspan="2">Nama</th>
    <?php 
    $bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
    foreach($bulan as $b){
        echo "<th colspan='3'>$b</th>";
    }
    ?>
</tr>
<tr>
<?php for($i=1;$i<=12;$i++){ ?>
    <th>Produksi</th>
    <th>HK</th>
    <th>KAP</th>
<?php } ?>
</tr>
</thead>

<tbody>
<?php
$no=1;
$total = array_fill(0,36,0);

while($d=$data->fetch_assoc()){
    $row = [
        $d['prod_jan'],$d['hk_jan'],$d['kap_jan'],    
        $d['prod_feb'],$d['hk_feb'],$d['kap_feb'],
        $d['prod_mar'],$d['hk_mar'],$d['kap_mar'],
        $d['prod_apr'],$d['hk_apr'],$d['kap_apr'],
        $d['prod_mei'],$d['hk_mei'],$d['kap_mei'],
        $d['prod_jun'],$d['hk_jun'],$d['kap_jun'],
        $d['prod_jul'],$d['hk_jul'],$d['kap_jul'],
        $d['prod_ags'],$d['hk_ags'],$d['kap_ags'],
        $d['prod_sep'],$d['hk_sep'],$d['kap_sep'],
        $d['prod_okt'],$d['hk_okt'],$d['kap_okt'],
        $d['prod_nov'],$d['hk_nov'],$d['kap_nov'],
        $d['prod_des'],$d['hk_des'],$d['kap_des']
    ];
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nik'] ?></td>
<td><?= $d['nama_karyawan'] ?></td>
<?php
$i=0;
foreach($row as $val){
    $total[$i++] += $val;
    echo "<td>".(is_numeric($val)?number_format($val,0):$val)."</td>";
}
?>
</tr>
<?php } ?>
</tbody>

<tfoot>
<tr>
<td colspan="3">JUMLAH</td>
<?php
foreach($total as $i => $t){
    // kolom ke-3 adalah KAP (index 2,5,8,...)
    if (($i + 1) % 3 == 0) {
        echo "<td>-</td>";
    } else {
        echo "<td>".number_format($t,0)."</td>";
    }
}
?>
</tr>
</tfoot>

</table>

<div class="no-print mt-3">
<button onclick="window.print()" class="btn btn-primary btn-sm">Cetak</button>
<a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
</div>

</body>
</html>
