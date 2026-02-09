<?php
session_start();
include ('../config/conn.php');
include ('../config/function.php');
//proses tambah
if(isset($_POST['tambah'])){
    $guru_nip = $_POST['guru_nip'];
    $guru_nama = $_POST['guru_nama'];

    
    $insert = mysqli_query($con,"INSERT INTO guru (guru_nip, guru_nama) VALUES ('$guru_nip','$guru_nama')") or die (mysqli_error($con));
    if($insert){
        $success = 'Berhasil menambahkan data guru';
    }else{
        $error = 'Gagal menambahkan data guru';
    }
    $_SESSION['success'] = $success;
    $_SESSION['error'] = $error;
    header('Location:../?guru');
}
//proses aktifkan akun
//proses aktifkan akun
if(isset($_POST['aktifkan-akun'])){
    $id_guru = $_POST['idguru'];
    
    // 1. Ambil data guru
    $query_guru = mysqli_query($con, "SELECT guru_nip, guru_nama FROM guru WHERE idguru='$id_guru'");
    $data_guru = mysqli_fetch_array($query_guru);

    if(!$data_guru) {
        $_SESSION['error'] = "Data guru tidak ditemukan!";
        header('Location:../?guru');
        exit;
    }

    $nip      = $data_guru['guru_nip'];
    $nama     = $data_guru['guru_nama'];
    $username = $nip; // Username otomatis menggunakan NIP
    $level    = $_POST['level'];
    $password = password_hash($nip, PASSWORD_DEFAULT); // Password default menggunakan NIP

    // 2. Cek apakah username sudah ada di tabel pengguna
    $cek = mysqli_query($con, "SELECT idpengguna FROM pengguna WHERE username='$username'");
    
    if(mysqli_num_rows($cek) == 0){
        // 3. Insert ke tabel pengguna
        $insert_user = mysqli_query($con, "INSERT INTO pengguna (nama_lengkap, username, password, level) VALUES ('$nama', '$username', '$password', '$level')");
        
        if($insert_user){
            // 4. AMBIL ID PENGGUNA YANG BARU SAJA DIBUAT
            $id_pengguna_baru = mysqli_insert_id($con);

            // 5. UPDATE TABEL GURU UNTUK MENGISI KOLOM idpengguna
            $update_guru = mysqli_query($con, "UPDATE guru SET idpengguna = '$id_pengguna_baru' WHERE idguru = '$id_guru'");

            if($update_guru){
                $_SESSION['success'] = "Akun berhasil diaktifkan! Username & Password: $username";
            } else {
                $_SESSION['error'] = "User dibuat, tapi gagal menghubungkan ke data guru: " . mysqli_error($con);
            }
        } else {
            $_SESSION['error'] = 'Gagal membuat data pengguna';
        }
    } else {
        $_SESSION['error'] = 'Gagal! NIP ini sudah memiliki akun pengguna.';
    }
    
    header('Location:../?guru');
}
//proses hapus
if(decrypt($_GET['act'])=='delete' && isset($_GET['id'])!=""){
    $id = decrypt($_GET['id']);
    $query = mysqli_query($con, "DELETE FROM guru WHERE idguru='$id'")or die(mysqli_error($con));
    if($query){
        $success = 'Berhasil menghapus data guru';
    }else{
        $error = 'Gagal menghapus data guru';
    }
    $_SESSION['success'] = $success;
    $_SESSION['error'] = $error;
    header('Location:../?guru');
}

?>