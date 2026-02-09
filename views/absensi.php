<?php 
// Pastikan sesi dimulai dan akses dicek di file parent/index
hakAkses(['admin']); 
date_default_timezone_set("Asia/Jayapura"); 

$tgl_hari_ini = date('Y-m-d');

// Tentukan Mode: 'masuk' atau 'pulang' (Default: masuk)
$jenis_absen = (isset($_GET['jenis']) && $_GET['jenis'] == 'pulang') ? 'pulang' : 'masuk';
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Input Absensi Guru (<?= ucfirst($jenis_absen); ?>)</h1>
        <div class="text-right">
            <span class="badge badge-primary p-2">
                <i class="fas fa-calendar-alt"></i> <?= date('d F Y'); ?>
            </span>
            <span class="badge badge-dark p-2" id="clock"></span>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body p-2">
            <ul class="nav nav-pills nav-fill">
                <li class="nav-item">
                    <a class="nav-link <?= ($jenis_absen == 'masuk') ? 'active font-weight-bold' : ''; ?>" href="?absensi&jenis=masuk">
                        <i class="fas fa-sign-in-alt mr-2"></i>Absen Masuk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($jenis_absen == 'pulang') ? 'active font-weight-bold' : ''; ?>" href="?absensi&jenis=pulang">
                        <i class="fas fa-sign-out-alt mr-2"></i>Absen Pulang
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="card border-left-info shadow mb-4">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Informasi</div>
                    <div class="h6 mb-0 text-gray-800">
                        <?php if($jenis_absen == 'masuk'): ?>
                            Guru yang ditampilkan adalah yang <b>belum melakukan absen masuk</b> hari ini.
                        <?php else: ?>
                            Guru yang ditampilkan adalah yang statusnya <b>Hadir</b> namun <b>belum absen pulang</b>.
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-info-circle fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <form action="<?=base_url();?>process/proses_absen_guru.php" method="post">
            <input type="hidden" name="jenis_absen" value="<?= $jenis_absen; ?>">

            <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Guru</h6>
                <?php if($jenis_absen == 'masuk'): ?>
                <div>
                    <button type="button" class="btn btn-sm btn-info mr-2" onclick="setAll('Hadir')">Set Semua Hadir</button>
                    <button class="btn btn-primary btn-icon-split shadow-sm" type="submit" name="simpan_absen">
                        <span class="icon text-white-50"><i class="fas fa-save"></i></span>
                        <span class="text">Simpan Masuk</span>
                    </button>
                </div>
                <?php else: ?>
                    <button class="btn btn-success btn-icon-split shadow-sm" type="submit" name="simpan_absen">
                        <span class="icon text-white-50"><i class="fas fa-check-circle"></i></span>
                        <span class="text">Simpan Pulang (Semua)</span>
                    </button>
                <?php endif; ?>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered" width="100%" cellspacing="0">
                        <thead class="bg-light text-center text-uppercase small font-weight-bold">
                            <tr>
                                <th width="50">No</th>
                                <th>NIP</th>
                                <th>Nama Guru</th>
                                <?php if($jenis_absen == 'masuk'): ?>
                                    <th width="350">Status Kehadiran</th>
                                    <th>Keterangan</th>
                                <?php else: ?>
                                    <th>Jam Masuk</th>
                                    <th>Status Pulang</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            
                            if ($jenis_absen == 'masuk') {
                                // QUERY MASUK: 
                                // Ambil semua guru KECUALI yang ID-nya sudah ada di tabel absensi hari ini
                                $query_sql = "SELECT * FROM guru 
                                              WHERE idguru NOT IN (
                                                  SELECT id_guru FROM absensi WHERE tanggal = '$tgl_hari_ini'
                                              ) 
                                              ORDER BY guru_nama ASC";
                            } else {
                                // QUERY PULANG:
                                // Ambil guru yang SUDAH absen hari ini, Statusnya HADIR, tapi Jam Pulang masih Kosong/Null
                                $query_sql = "SELECT guru.*, absensi.jam_masuk 
                                              FROM guru 
                                              JOIN absensi ON guru.idguru = absensi.id_guru
                                              WHERE absensi.tanggal = '$tgl_hari_ini' 
                                              AND absensi.status = 'Hadir' 
                                              AND (absensi.jam_pulang IS NULL OR absensi.jam_pulang = '00:00:00')
                                              ORDER BY guru.guru_nama ASC";
                            }

                            $query_guru = mysqli_query($con, $query_sql);
                            
                            // Cek ketersediaan data
                            if(mysqli_num_rows($query_guru) > 0):
                                while($g = mysqli_fetch_array($query_guru)): 
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= $g['guru_nip']; ?></td>
                                <td class="font-weight-bold"><?= $g['guru_nama']; ?></td>
                                
                                <?php if($jenis_absen == 'masuk'): ?>
                                    <td>
                                        <div class="d-flex justify-content-around">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="hadir<?= $g['idguru']; ?>" name="status[<?= $g['idguru']; ?>]" value="Hadir" class="custom-control-input radio-hadir" checked>
                                                <label class="custom-control-label text-success" for="hadir<?= $g['idguru']; ?>">Hadir</label>
                                            </div>
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="sakit<?= $g['idguru']; ?>" name="status[<?= $g['idguru']; ?>]" value="Sakit" class="custom-control-input">
                                                <label class="custom-control-label text-warning" for="sakit<?= $g['idguru']; ?>">Sakit</label>
                                            </div>
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="izin<?= $g['idguru']; ?>" name="status[<?= $g['idguru']; ?>]" value="Izin" class="custom-control-input">
                                                <label class="custom-control-label text-info" for="izin<?= $g['idguru']; ?>">Izin</label>
                                            </div>
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="alpa<?= $g['idguru']; ?>" name="status[<?= $g['idguru']; ?>]" value="Alpa" class="custom-control-input">
                                                <label class="custom-control-label text-danger" for="alpa<?= $g['idguru']; ?>">Alpa</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" name="keterangan[<?= $g['idguru']; ?>]" class="form-control form-control-sm" placeholder="Catatan...">
                                    </td>
                                <?php else: ?>
                                    <td class="text-center"><?= $g['jam_masuk']; ?></td>
                                    <td class="text-center">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="pulang<?= $g['idguru']; ?>" name="id_guru_pulang[]" value="<?= $g['idguru']; ?>" checked>
                                            <label class="custom-control-label text-success font-weight-bold" for="pulang<?= $g['idguru']; ?>">
                                                Set Pulang Sekarang
                                            </label>
                                        </div>
                                    </td>
                                <?php endif; ?>

                            </tr>
                            <?php endwhile; 
                            else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted font-italic">
                                        <?php if($jenis_absen == 'masuk'): ?>
                                            <i class="fas fa-check-circle text-success mb-2" style="font-size:2rem;"></i><br>
                                            Semua guru sudah melakukan absen masuk hari ini.
                                        <?php else: ?>
                                            <i class="fas fa-home text-info mb-2" style="font-size:2rem;"></i><br>
                                            Tidak ada guru yang perlu absen pulang (atau semua sudah pulang).
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Realtime Clock
    function updateClock() {
        var now = new Date();
        var hours = now.getHours().toString().padStart(2, '0');
        var minutes = now.getMinutes().toString().padStart(2, '0');
        var seconds = now.getSeconds().toString().padStart(2, '0');
        document.getElementById('clock').innerHTML = '<i class="fas fa-clock"></i> ' + hours + ":" + minutes + ":" + seconds;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Helper: Set Semua status jadi Hadir (Hanya untuk mode masuk)
    function setAll(status) {
        if(status === 'Hadir') {
            $('.radio-hadir').prop('checked', true);
        }
    }
</script>