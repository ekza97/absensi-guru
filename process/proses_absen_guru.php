<?php
session_start();
include('../config/conn.php');
date_default_timezone_set("Asia/Jayapura");

if (isset($_POST['simpan_absen'])) {
    $jenis_absen = $_POST['jenis_absen'];
    $tanggal = date('Y-m-d');
    $waktu_sekarang = date('H:i:s');
    
    // Ambil Tahun Pelajaran Aktif
    $q_tapel = mysqli_query($con, "SELECT idtahun_pelajaran FROM tahun_pelajaran WHERE status_tapel=1 LIMIT 1");
    $d_tapel = mysqli_fetch_assoc($q_tapel);
    $id_tapel = $d_tapel['idtahun_pelajaran'];

    if (empty($id_tapel)) {
        $_SESSION['error'] = "Gagal: Tahun Pelajaran aktif tidak ditemukan.";
        header("Location: ../index.php?absensi");
        exit;
    }

    $success_count = 0;

    // --- LOGIKA ABSEN MASUK ---
    if ($jenis_absen == 'masuk') {
        $status_array = $_POST['status']; 
        $keterangan_array = $_POST['keterangan']; 

        foreach ($status_array as $id_guru => $status) {
            $keterangan = mysqli_real_escape_string($con, $keterangan_array[$id_guru]);
            $jam_masuk = ($status == 'Hadir') ? $waktu_sekarang : NULL;
            
            // Insert Data Baru
            $query = "INSERT INTO absensi (id_guru, idtahun_pelajaran, tanggal, jam_masuk, status, keterangan) 
                      VALUES ('$id_guru', '$id_tapel', '$tanggal', '$jam_masuk', '$status', '$keterangan')";
            
            if (mysqli_query($con, $query)) {
                $success_count++;
            }
        }
        $msg = "Berhasil mencatat Masuk untuk $success_count guru.";
    } 
    
    // --- LOGIKA ABSEN PULANG ---
    else if ($jenis_absen == 'pulang') {
        if(isset($_POST['id_guru_pulang'])){
            $guru_pulang_ids = $_POST['id_guru_pulang']; // Array ID Guru
            
            foreach ($guru_pulang_ids as $id_guru) {
                // Update Data yang sudah ada (status Hadir)
                $query = "UPDATE absensi SET jam_pulang = '$waktu_sekarang' 
                          WHERE id_guru = '$id_guru' AND tanggal = '$tanggal' AND status = 'Hadir'";
                
                if (mysqli_query($con, $query)) {
                    $success_count++;
                }
            }
            $msg = "Berhasil mencatat Pulang untuk $success_count guru.";
        } else {
            $msg = "Tidak ada guru yang dipilih untuk pulang.";
        }
    }

    if ($success_count > 0) {
        $_SESSION['success'] = $msg;
    } else {
        $_SESSION['info'] = "Tidak ada data yang disimpan/diubah.";
    }

    // Redirect kembali ke tab yang sesuai
    header("Location: ../index.php?absensi&jenis=" . $jenis_absen); 
} else {
    header("Location: ../index.php");
}
?>