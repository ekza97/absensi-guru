<?php
hakAkses(['guru']);
// 1. Ambil ID Pengguna dari Session
$id_pengguna_login = $_SESSION['iduser'];

// 2. Cari ID Guru yang Asli berdasarkan ID Pengguna tersebut
$cari_guru = mysqli_query($con, "SELECT idguru FROM guru WHERE idpengguna = '$id_pengguna_login'");
$data_guru_login = mysqli_fetch_array($cari_guru);

// Validasi jika akun tidak terhubung ke guru
if (!$data_guru_login) {
    echo "<div class='alert alert-danger'>Error: Akun login ini tidak terhubung dengan data Guru manapun. Hubungi Admin.</div>";
    exit; // Hentikan script
}

$id_guru_login = $data_guru_login['idguru'];
$tanggal_hari_ini = date('Y-m-d');
$jam_sekarang = date('H:i');
date_default_timezone_set("Asia/Jayapura");

// Cek data absen guru hari ini
$cek_absen = mysqli_query($con, "SELECT * FROM absensi WHERE id_guru = '$id_guru_login' AND tanggal = '$tanggal_hari_ini'");
$data_absen = mysqli_fetch_array($cek_absen);
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <h1 class="h4 text-gray-800 mb-4 font-weight-bold">Halo, <?= $_SESSION['fullname']; ?>!</h1>

            <div class="card shadow-sm border-0 mb-4 bg-gradient-primary text-white">
                <div class="card-body py-4">
                    <h2 id="liveClock" class="font-weight-bold mb-0">00:00:00</h2>
                    <p class="mb-0 small" style="opacity: 0.8;"><?= date('l, d F Y'); ?></p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-6">
                    <div class="card shadow-sm border-bottom-success">
                        <div class="card-body p-2">
                            <small class="text-muted d-block">Masuk</small>
                            <span class="font-weight-bold text-success"><?= $data_absen['jam_masuk'] ?? '--:--'; ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card shadow-sm border-bottom-danger">
                        <div class="card-body p-2">
                            <small class="text-muted d-block">Pulang</small>
                            <span class="font-weight-bold text-danger"><?= $data_absen['jam_pulang'] ?? '--:--'; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4 border-0" style="border-radius: 20px;">
                <div class="card-body py-5">
                    <?php if (!$data_absen): ?>
                        <form action="process/proses_mandiri.php" method="post">
                            <input type="hidden" name="aksi" value="masuk">
                            <button type="submit" class="btn btn-primary btn-circle btn-xl shadow-lg mb-3" style="width: 120px; height: 120px; font-size: 1.5rem;">
                                <i class="fas fa-fingerprint fa-2x"></i>
                            </button>
                            <h5 class="font-weight-bold mt-2">Absen Masuk</h5>
                            <p class="text-muted small">Klik tombol di atas untuk masuk kerja</p>
                        </form>

                        <hr class="my-4">

                        <button class="btn btn-outline-warning btn-block btn-sm" data-toggle="collapse" data-target="#formIzin">
                            <i class="fas fa-envelope"></i> Ajukan Izin / Sakit
                        </button>

                        <div id="formIzin" class="collapse mt-3 text-left">
                            <form action="process/proses_mandiri.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="aksi" value="pengajuan">
                                <div class="form-group">
                                    <label class="small font-weight-bold">Jenis Pengajuan</label>
                                    <select name="status" class="form-control" required>
                                        <option value="Izin">Izin (Ada Keperluan)</option>
                                        <option value="Sakit">Sakit (Butuh Istirahat)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="small font-weight-bold">Keterangan</label>
                                    <textarea name="keterangan" class="form-control" rows="3" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-warning btn-block shadow-sm">Kirim Pengajuan</button>
                            </form>
                        </div>

                    <?php elseif ($data_absen['status'] == 'Hadir' && !$data_absen['jam_pulang']): ?>
                        <div class="mb-4">
                            <p class="text-success font-weight-bold">Jam Masuk: <?= $data_absen['jam_masuk']; ?></p>
                        </div>
                        <form action="process/proses_mandiri.php" method="post">
                            <input type="hidden" name="aksi" value="pulang">
                            <button type="submit" class="btn btn-danger btn-circle btn-xl shadow-lg mb-3" style="width: 120px; height: 120px; font-size: 1.5rem;">
                                <i class="fas fa-sign-out-alt fa-2x"></i>
                            </button>
                            <h5 class="font-weight-bold mt-2 text-danger">Absen Pulang</h5>
                            <p class="text-muted small">Waktunya pulang? Jangan lupa absen.</p>
                        </form>

                    <?php else: ?>
                        <div class="py-3">
                            <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
                            <h5 class="font-weight-bold text-gray-800">Absensi Selesai</h5>
                            <p class="text-muted small">Status hari ini: <span class="badge badge-info"><?= $data_absen['status']; ?></span></p>
                            <p class="text-muted">Terima kasih atas dedikasinya hari ini.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function showTime() {
        var date = new Date();
        var h = date.getHours();
        var m = date.getMinutes();
        var s = date.getSeconds();
        h = (h < 10) ? "0" + h : h;
        m = (m < 10) ? "0" + m : m;
        s = (s < 10) ? "0" + s : s;
        document.getElementById("liveClock").innerText = h + ":" + m + ":" + s;
        setTimeout(showTime, 1000);
    }
    showTime();
</script>