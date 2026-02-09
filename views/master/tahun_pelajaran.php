<?php hakAkses(['admin']) ?>
<script>
function submit(x) {
    if (x == 'add') {
        $('[name="nama_tapel"]').val("");
        $('[name="semester_tapel"]').val("");
        $('[name="status_tapel"]').val("");
        $('#tapelModal .modal-title').html('Tambah Tahun Pelajaran');
        $('[name="ubah"]').hide();
        $('[name="tambah"]').show();
    } else {
        $('#tapelModal .modal-title').html('Edit Tahun Pelajaran');
        $('[name="tambah"]').hide();
        $('[name="ubah"]').show();

        $.ajax({
            type: "POST",
            data: {
                id: x
            },
            url: '<?=base_url();?>process/view_tapel.php',
            dataType: 'json',
            success: function(data) {
                console.log(data.nama_tapel);
                $('[name="idtahun_pelajaran"]').val(data.idtahun_pelajaran);
                $('[name="nama_tapel"]').val(data.nama_tapel);
                $('[name="semester_tapel"]').val(data.semester_tapel);
                $('[name="status_tapel"]').val(data.status_tapel);
            }
        });
    }
}
</script>
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tahun Pelajaran</h1>
    </div>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="#" class="btn btn-primary btn-icon-split btn-sm" data-toggle="modal" data-target="#tapelModal" onclick="submit('add')">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Tambah</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="20">NO</th>
                            <th>TAHUN PELAJARAN</th>
                            <th>SEMESTER</th>
                            <th>STATUS</th>
                            <th width="50">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $n=1;
                        $query = mysqli_query($con,"SELECT * FROM tahun_pelajaran ORDER BY idtahun_pelajaran DESC")or die(mysqli_error($con));
                        while($row = mysqli_fetch_array($query)):
                        ?>
                        <tr>
                            <td><?= $n++; ?></td>
                            <td><?= $row['nama_tapel']; ?></td>
                            <td><?= $row['semester_tapel']; ?></td>
                            <td>
                                <?php if($row['status_tapel']==1): ?>
                                <span class="badge badge-success">Aktif</span>
                                <?php else: ?>
                                <span class="badge badge-secondary">Tidak Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="#tapelModal" data-toggle="modal"
                                    onclick="submit(<?=$row['idtahun_pelajaran'];?>)"
                                    class="btn btn-sm btn-circle btn-info" data-toggle="tooltip" data-placement="top"
                                    title="Ubah Data"><i class="fas fa-edit"></i></a>
                                <a href="<?=base_url();?>process/tahun_pelajaran.php?act=<?=encrypt('delete');?>&id=<?=encrypt($row['idtahun_pelajaran']);?>"
                                    class="btn btn-sm btn-circle btn-danger btn-hapus" data-toggle="tooltip"
                                    data-placement="top" title="Hapus Data"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<!-- Modal Tambah Tahun Pelajaran -->
<div class="modal fade" id="tapelModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="<?=base_url();?>process/tahun_pelajaran.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Tahun Pelajaran</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_tapel">Tahun Pelajaran <span class="text-danger">*</span></label>
                                <input type="hidden" name="idtahun_pelajaran">
                                <input type="text" class="form-control" id="nama_tapel" name="nama_tapel"
                                    placeholder="2020-2021" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="semester_tapel">Semester <span class="text-danger">*</span></label>
                                <select name="semester_tapel" id="semester_tapel" class="form-control">
                                    <option value="Ganjil">Ganjil</option>
                                    <option value="Genap">Genap</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="status_tapel">Status <span class="text-danger">*</span></label>
                                <select name="status_tapel" id="status_tapel" class="form-control">
                                    <option value="0">Tidak Aktif</option>
                                    <option value="1">Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr class="sidebar-divider">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal"><i class="fas fa-times"></i>
                        Batal</button>
                    <button class="btn btn-primary float-right" type="submit" name="tambah"><i class="fas fa-save"></i>
                        Tambah</button>
                    <button class="btn btn-primary float-right" type="submit" name="ubah"><i class="fas fa-save"></i>
                        Ubah</button>
                </div>
            </form>
        </div>
    </div>
</div>