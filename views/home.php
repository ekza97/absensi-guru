<?php 
// Pastikan hanya admin yang bisa akses (sesuaikan dengan helper kamu)
// hakAkses(['admin']); 

date_default_timezone_set("Asia/Jayapura");
$now = date('Y-m-d');

// --- 1. LOGIKA MENGHITUNG STATISTIK (CARD ATAS) ---

// Hitung Total Guru
$q_total = mysqli_query($con, "SELECT COUNT(*) as total FROM guru");
$d_total = mysqli_fetch_array($q_total);
$total_guru = $d_total['total'];

// Hitung Hadir Hari Ini
$q_hadir = mysqli_query($con, "SELECT COUNT(*) as total FROM absensi WHERE tanggal='$now' AND status='Hadir'");
$d_hadir = mysqli_fetch_array($q_hadir);
$jml_hadir = $d_hadir['total'];

// Hitung Izin/Sakit Hari Ini
$q_izin = mysqli_query($con, "SELECT COUNT(*) as total FROM absensi WHERE tanggal='$now' AND (status='Izin' OR status='Sakit')");
$d_izin = mysqli_fetch_array($q_izin);
$jml_izin = $d_izin['total'];

// Hitung Belum Absen / Alpa (Total Guru - (Hadir + Izin + Sakit))
$jml_alpa = $total_guru - ($jml_hadir + $jml_izin);
?>

<style>
    /* Custom Styling tetap dipertahankan */
    .card-stat { transition: transform 0.3s ease; border: none; border-radius: 15px; }
    .card-stat:hover { transform: translateY(-5px); }
    .icon-shape { width: 48px; height: 48px; background-color: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; border-radius: 12px; }
    .table thead th { background-color: #f8f9fc; border-bottom: 2px solid #e3e6f0; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.05em; color: #4e73df; }
    .badge-status { padding: 0.5em 1em; border-radius: 8px; font-weight: 600; }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Monitoring Absensi Guru</h1>
            <p class="text-muted small mb-0">Laporan kehadiran guru tanggal: <strong><?= date('d M Y', strtotime($now)); ?></strong></p>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat bg-primary text-white shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="opacity: 0.8">Total Guru</div>
                            <div class="h5 mb-0 font-weight-bold"><?= $total_guru; ?> Orang</div>
                        </div>
                        <div class="col-auto"><div class="icon-shape"><i class="fas fa-users fa-2x"></i></div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat bg-success text-white shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="opacity: 0.8">Hadir</div>
                            <div class="h5 mb-0 font-weight-bold"><?= $jml_hadir; ?> Orang</div>
                        </div>
                        <div class="col-auto"><div class="icon-shape"><i class="fas fa-check-circle fa-2x"></i></div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat bg-warning text-white shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="opacity: 0.8">Izin/Sakit</div>
                            <div class="h5 mb-0 font-weight-bold"><?= $jml_izin; ?> Orang</div>
                        </div>
                        <div class="col-auto"><div class="icon-shape"><i class="fas fa-envelope fa-2x"></i></div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat bg-danger text-white shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="opacity: 0.8">Belum Absen</div>
                            <div class="h5 mb-0 font-weight-bold"><?= $jml_alpa; ?> Orang</div>
                        </div>
                        <div class="col-auto"><div class="icon-shape"><i class="fas fa-times-circle fa-2x"></i></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Kehadiran Guru Hari Ini</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Guru</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Query LEFT JOIN: Menampilkan semua guru, meskipun belum absen
                        $query = "SELECT guru.guru_nama, guru.guru_nip, absensi.jam_masuk, absensi.jam_pulang, absensi.status, absensi.keterangan 
                                  FROM guru 
                                  LEFT JOIN absensi ON guru.idguru = absensi.id_guru AND absensi.tanggal = '$now'
                                  ORDER BY absensi.jam_masuk DESC, guru.guru_nama ASC";
                        
                        $sql = mysqli_query($con, $query);
                        $no = 1;
                        
                        while($row = mysqli_fetch_array($sql)):
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <div class="font-weight-bold text-gray-800"><?= $row['guru_nama']; ?></div>
                                <div class="small text-muted">NIP: <?= $row['guru_nip']; ?></div>
                            </td>
                            <td><?= $row['jam_masuk'] ? $row['jam_masuk'] : '-'; ?></td>
                            <td><?= $row['jam_pulang'] ? $row['jam_pulang'] : '-'; ?></td>
                            <td>
                                <?php 
                                    if($row['status'] == 'Hadir'){
                                        echo '<span class="badge badge-success badge-status">Hadir</span>';
                                    } elseif($row['status'] == 'Izin'){
                                        echo '<span class="badge badge-warning badge-status">Izin</span>';
                                    } elseif($row['status'] == 'Sakit'){
                                        echo '<span class="badge badge-info badge-status">Sakit</span>';
                                    } else {
                                        echo '<span class="badge badge-danger badge-status">Belum Absen</span>';
                                    }
                                ?>
                            </td>
                            <td><?= $row['keterangan'] ? $row['keterangan'] : '-'; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>