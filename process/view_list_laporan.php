<?php
session_start();
include('../config/conn.php');

if(isset($_POST['tapel_id'])) {
    $tapel_id = $_POST['tapel_id'];
    $guru_id  = $_POST['guru_id'];
    $tgl_awal = $_POST['tgl_awal'];
    $tgl_akhir= $_POST['tgl_akhir'];

    // LOGIKA FILTER DINAMIS UNTUK GURU
    $filter_guru_join = "";
    $filter_guru_where = "";

    if(!empty($guru_id)){
        // Jika satu guru dipilih (sesuai request query Anda)
        $filter_guru_join = " AND absensi.id_guru = '$guru_id' ";
        $filter_guru_where = " WHERE guru.idguru = '$guru_id' ";
    }

    // Query Updated (Sesuai request + GROUP BY agar valid)
    $query = "SELECT 
                guru.idguru, guru.guru_nip, guru.guru_nama,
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
    
    if(mysqli_num_rows($exec) > 0) {
        $no = 1;
        while($row = mysqli_fetch_assoc($exec)) {
            $total = $row['hadir'] + $row['sakit'] + $row['izin'] + $row['alpa'];
            ?>
            <tr>
                <td align="center"><?= $no++; ?></td>
                <td align="center"><?= $row['guru_nip']; ?></td>
                <td>
                    <span class="font-weight-bold text-dark"><?= $row['guru_nama']; ?></span>
                </td>
                
                <td align="center"><?= $row['hadir'] > 0 ? "<span class='badge badge-success'>{$row['hadir']}</span>" : "-"; ?></td>
                <td align="center"><?= $row['sakit'] > 0 ? "<span class='badge badge-info'>{$row['sakit']}</span>" : "-"; ?></td>
                <td align="center"><?= $row['izin'] > 0 ? "<span class='badge badge-warning'>{$row['izin']}</span>" : "-"; ?></td>
                <td align="center"><?= $row['alpa'] > 0 ? "<span class='badge badge-danger'>{$row['alpa']}</span>" : "-"; ?></td>
                <td align="center" class="font-weight-bold"><?= $total; ?></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8" class="text-center text-danger py-4">Tidak ada data absensi guru ditemukan pada periode ini.</td></tr>';
    }
}
?>