<?php
session_start();
include ('../config/conn.php');
include ('../config/function.php');

// Fungsi pembantu untuk menonaktifkan semua tapel jika status baru adalah 'Aktif'
function handleStatusAktif($con, $status_baru) {
    if ($status_baru == 1) {
        // Set semua tahun pelajaran menjadi Tidak Aktif terlebih dahulu
        mysqli_query($con, "UPDATE tahun_pelajaran SET status_tapel=0");
    }
}

// proses tambah
if(isset($_POST['tambah'])){
    $nama_tapel = $_POST['nama_tapel'];
    $semester_tapel = $_POST['semester_tapel'];
    $status_tapel = $_POST['status_tapel'];

    // 1. Cek duplikasi Nama Tapel dan Semester
    $cek_duplikat = mysqli_query($con, "SELECT * FROM tahun_pelajaran WHERE nama_tapel='$nama_tapel' AND semester_tapel='$semester_tapel'");
    
    if(mysqli_num_rows($cek_duplikat) > 0){
        $_SESSION['error'] = "Gagal! Tahun Pelajaran $nama_tapel Semester $semester_tapel sudah ada.";
    } else {
        // 2. Jika statusnya Aktif, nonaktifkan yang lain
        handleStatusAktif($con, $status_tapel);

        $insert = mysqli_query($con,"INSERT INTO tahun_pelajaran (nama_tapel, semester_tapel, status_tapel) VALUES ('$nama_tapel','$semester_tapel','$status_tapel')");
        
        if($insert){
            $_SESSION['success'] = 'Berhasil menambahkan data tahun pelajaran';
        } else {
            $_SESSION['error'] = 'Gagal menambahkan data ke database';
        }
    }
    header('Location:../?tahun_pelajaran');
}

// proses ubah
if(isset($_POST['ubah'])){
    $id = $_POST['idtahun_pelajaran'];
    $nama_tapel = $_POST['nama_tapel'];
    $semester_tapel = $_POST['semester_tapel'];
    $status_tapel = $_POST['status_tapel'];

    // 1. Cek duplikasi (kecuali untuk ID ini sendiri)
    $cek_duplikat = mysqli_query($con, "SELECT * FROM tahun_pelajaran WHERE nama_tapel='$nama_tapel' AND semester_tapel='$semester_tapel' AND idtahun_pelajaran != '$id'");
    
    if(mysqli_num_rows($cek_duplikat) > 0){
        $_SESSION['error'] = "Gagal! Tahun Pelajaran $nama_tapel Semester $semester_tapel sudah ada.";
    } else {
        // 2. Jika status diubah jadi Aktif, nonaktifkan yang lain
        handleStatusAktif($con, $status_tapel);

        $update = mysqli_query($con,"UPDATE tahun_pelajaran SET nama_tapel='$nama_tapel', semester_tapel='$semester_tapel', status_tapel='$status_tapel' WHERE idtahun_pelajaran='$id'");
        
        if($update){
            $_SESSION['success'] = 'Berhasil mengubah data tahun pelajaran';
        } else {
            $_SESSION['error'] = 'Gagal mengubah data tahun pelajaran';
        }
    }
    header('Location:../?tahun_pelajaran');
}

// proses hapus
if(isset($_GET['act']) && decrypt($_GET['act'])=='delete' && isset($_GET['id'])!=""){
    $id = decrypt($_GET['id']);
    
    // Opsional: Cek apakah yang dihapus adalah yang sedang aktif
    $cek_status = mysqli_fetch_array(mysqli_query($con, "SELECT status_tapel FROM tahun_pelajaran WHERE idtahun_pelajaran='$id'"));
    
    if($cek_status['status_tapel'] == 1){
        $_SESSION['error'] = 'Peringatan: Anda menghapus Tahun Pelajaran yang Aktif. Harap aktifkan periode lain!';
    }else{
        $query = mysqli_query($con, "DELETE FROM tahun_pelajaran WHERE idtahun_pelajaran='$id'");
        if($query){
            $_SESSION['success'] = 'Berhasil menghapus data tahun pelajaran';
        }else{
            $_SESSION['error'] = 'Gagal menghapus data tahun pelajaran';
        }
    }
    header('Location:../?tahun_pelajaran');
}
?>