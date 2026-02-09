<?php
session_start();
include('../config/conn.php');

$tapel_id = $_GET['tahun_pelajaran_id'];
$guru_id  = $_GET['guru_id'];
$tgl_awal = $_GET['tgl_awal'];
$tgl_akhir= $_GET['tgl_akhir'];

// Info Filter
if(!empty($guru_id)){
    $q_guru = mysqli_query($con, "SELECT guru_nama FROM guru WHERE idguru='$guru_id'");
    $d_guru = mysqli_fetch_array($q_guru);
    $label_guru = $d_guru['guru_nama'];
    
    // Filter Query Variable
    $filter_guru_join = " AND absensi.id_guru = '$guru_id' ";
    $filter_guru_where = " WHERE guru.idguru = '$guru_id' ";
} else {
    $label_guru = "SEMUA GURU";
    $filter_guru_join = "";
    $filter_guru_where = "";
}

function tgl_indo($tanggal){
    $bulan = array (1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi Guru</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid black; padding-bottom: 10px; }
        .info-table { width: 100%; margin-bottom: 15px; }
        .table-data { width: 100%; border-collapse: collapse; }
        .table-data th, .table-data td { border: 1px solid #000; padding: 5px; text-align: center; }
        .table-data th { background-color: #f0f0f0; }
        .text-left { text-align: left !important; }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>REKAPITULASI KEHADIRAN GURU</h2>
    </div>

    <table class="info-table">
        <tr>
            <td width="15%"><b>Filter Guru</b></td>
            <td width="35%">: <?= $label_guru; ?></td>
            <td width="15%"><b>Periode</b></td>
            <td width="35%">: <?= tgl_indo($tgl_awal); ?> s/d <?= tgl_indo($tgl_akhir); ?></td>
        </tr>
    </table>

    <table class="table-data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">NIP</th>
                <th width="35%">Nama Guru</th>
                <th width="8%">Hadir</th>
                <th width="8%">Sakit</th>
                <th width="8%">Izin</th>
                <th width="8%">Alpa</th>
                <th width="8%">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT 
                        guru.guru_nip, guru.guru_nama,
                        SUM(CASE WHEN absensi.status = 'Hadir' THEN 1 ELSE 0 END) AS hadir,
                        SUM(CASE WHEN absensi.status = 'Sakit' THEN 1 ELSE 0 END) AS sakit,
                        SUM(CASE WHEN absensi.status = 'Izin' THEN 1 ELSE 0 END) AS izin,
                        SUM(CASE WHEN absensi.status = 'Alpa' THEN 1 ELSE 0 END) AS alpa
                      FROM guru
                      LEFT JOIN absensi ON guru.idguru = absensi.id_guru 
                        AND absensi.idtahun_pelajaran = '$tapel_id' 
                        $filter_guru_join
                        AND (absensi.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir')
                      $filter_guru_where
                      GROUP BY guru.idguru
                      HAVING (hadir + sakit + izin + alpa) > 0 
                      ORDER BY guru.guru_nama ASC";

            $exec = mysqli_query($con, $query);
            $no = 1;
            if(mysqli_num_rows($exec) > 0) {
                while($row = mysqli_fetch_array($exec)) {
                    $total = $row['hadir'] + $row['sakit'] + $row['izin'] + $row['alpa'];
                    echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row['guru_nip']."</td>
                        <td class='text-left'>".$row['guru_nama']."</td>
                        <td>".($row['hadir'] ?: '')."</td>
                        <td>".($row['sakit'] ?: '')."</td>
                        <td>".($row['izin'] ?: '')."</td>
                        <td>".($row['alpa'] ?: '')."</td>
                        <td><b>".$total."</b></td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='8'>Tidak ada data pada periode ini</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div style="float: right; text-align: center; margin-top: 30px;">
        Jayapura, <?= tgl_indo(date('Y-m-d')); ?><br>
        Kepala Sekolah,<br><br><br><br>
        <b>_______________________</b>
    </div>

</body>
</html>