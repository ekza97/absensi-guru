<?php hakAkses(['admin', 'wali_kelas', 'guru']) ?>
<?php
    date_default_timezone_set("Asia/Jayapura");

    // 1. CARI TAHUN PELAJARAN AKTIF
    $q_tapel_aktif = mysqli_query($con, "SELECT idtahun_pelajaran FROM tahun_pelajaran WHERE status_tapel=1 LIMIT 1");
    $d_tapel_aktif = mysqli_fetch_assoc($q_tapel_aktif);
    $id_tapel_aktif = $d_tapel_aktif['idtahun_pelajaran'] ?? '';
?>

<script>
    function tampilkan() {
        let tapel = $('#tahun_pelajaran_id').val();
        let guru = $('#guru_id').val();
        let tgl1 = $('#tgl_awal').val();
        let tgl2 = $('#tgl_akhir').val();

        if (tapel == '' || tgl1 == '' || tgl2 == '') {
            alert('Mohon lengkapi filter Tahun Pelajaran dan Tanggal');
            return;
        }

        $('#listArea').html('<tr><td colspan="8" class="text-center py-5"><div class="spinner-border text-primary"></div><br>Sedang memproses data...</td></tr>');

        $.ajax({
            type: "POST",
            url: '<?= base_url(); ?>process/view_list_laporan.php',
            data: {
                tapel_id: tapel,
                guru_id: guru,
                tgl_awal: tgl1,
                tgl_akhir: tgl2
            },
            success: function(data) {
                $('#listArea').html(data);
                $('#buttonPrint').fadeIn();
            },
            error: function() {
                $('#listArea').html('<tr><td colspan="8" class="text-center text-danger">Terjadi kesalahan koneksi</td></tr>');
            }
        });
    }
</script>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            <i class="fas fa-chalkboard-teacher text-primary mr-2"></i>Laporan Kehadiran Guru
        </h1>
    </div>

    <div class="card shadow mb-4 border-left-primary">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Data</h6>
        </div>

        <form action="<?= base_url(); ?>process/cetak_laporan.php" method="get" target="_blank">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold small text-uppercase">Tahun Pelajaran</label>
                        <input type="hidden" name="idtahun_pelajaran_aktif" value="<?= $id_tapel_aktif; ?>">
                        <select name="tahun_pelajaran_id" id="tahun_pelajaran_id" class="form-control select2" required>
                            <?= list_tapel(); ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold small text-uppercase">Pilih Guru</label>
                        <select name="guru_id" id="guru_id" class="form-control select2">
                            <option value="">-- Tampilkan Semua Guru --</option>
                            <?php
                            $q_guru = mysqli_query($con, "SELECT idguru, guru_nama FROM guru ORDER BY guru_nama ASC");
                            while ($g = mysqli_fetch_array($q_guru)) {
                                echo "<option value='" . $g['idguru'] . "'>" . $g['guru_nama'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold small text-uppercase">Dari Tanggal</label>
                        <input type="date" name="tgl_awal" id="tgl_awal" class="form-control" value="<?= date('Y-m-01'); ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold small text-uppercase">Sampai Tanggal</label>
                        <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 text-right">
                        <button class="btn btn-primary shadow-sm mr-2" type="button" onclick="tampilkan()">
                            <i class="fas fa-search fa-sm"></i> Tampilkan Data
                        </button>
                        <button type="submit" class="btn btn-success shadow-sm" id="buttonPrint" style="display:none;">
                            <i class="fas fa-print fa-sm"></i> Cetak PDF
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0" width="100%">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="15%">NIP</th>
                            <th width="35%">Nama Guru</th>
                            <th class="text-center bg-success">Hadir</th>
                            <th class="text-center bg-info">Sakit</th>
                            <th class="text-center bg-warning text-dark">Izin</th>
                            <th class="text-center bg-danger">Alpa</th>
                            <th class="text-center">Total Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody id="listArea">
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted font-italic">
                                Silakan pilih filter dan klik tombol <b>Tampilkan</b>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
