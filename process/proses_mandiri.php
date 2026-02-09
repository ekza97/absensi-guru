<?php
ob_start(); // PENTING: Menahan output agar header location tetap jalan walaupun ada spasi
session_start();
include('../config/conn.php');

// Validasi akses langsung tanpa form
if (!isset($_POST['aksi'])) {
    header("Location: ../index.php?page=absensi_guru");
    exit;
}

$tanggal = date('Y-m-d');
$jam     = date('H:i:s');
$aksi    = $_POST['aksi'];

// Ambil ID Pengguna dari session login
if (!isset($_SESSION['iduser'])) {
    $_SESSION['error'] = "Sesi habis, silakan login ulang.";
    header("Location: ../login.php");
    exit;
}
$id_pengguna_login = $_SESSION['iduser'];

// Cari ID Guru yang memiliki idpengguna tersebut
$sql_guru = mysqli_query($con, "SELECT idguru FROM guru WHERE idpengguna = '$id_pengguna_login'");
$data_guru = mysqli_fetch_array($sql_guru);

if ($data_guru) {
    $id_guru = $data_guru['idguru']; 
} else {
    // JANGAN PAKAI die(), ganti dengan redirect error
    $_SESSION['error'] = "Data Guru tidak ditemukan untuk akun ini. Hubungi Admin.";
    header("Location: ../index.php?page=absensi_guru");
    exit;
}

// 1. Ambil ID Tahun Pelajaran yang sedang AKTIF
// Pastikan status di database 'Aktif' (string) atau 1 (integer). Sesuaikan dengan query di bawah.
$query_tapel = mysqli_query($con, "SELECT idtahun_pelajaran FROM tahun_pelajaran WHERE status_tapel = 1 LIMIT 1");
$tapel       = mysqli_fetch_array($query_tapel);

// Cek jika tidak ada tahun pelajaran yang aktif
if (!$tapel) {
    $_SESSION['error'] = "Gagal! Admin belum mengaktifkan Tahun Pelajaran.";
    header("Location: ../index.php?page=absensi_guru");
    exit;
}
$id_tapel = $tapel['idtahun_pelajaran'];

$query = ""; // Inisialisasi variabel query
$msg   = "";

if ($aksi == 'masuk') {
    $query = "INSERT INTO absensi (id_guru, idtahun_pelajaran, tanggal, jam_masuk, status) 
              VALUES ('$id_guru', '$id_tapel', '$tanggal', '$jam', 'Hadir')";
    $msg = "Berhasil Absen Masuk!";

} else if ($aksi == 'pulang') {
    $query = "UPDATE absensi SET jam_pulang = '$jam' 
              WHERE id_guru = '$id_guru' AND tanggal = '$tanggal'";
    $msg = "Berhasil Absen Pulang. Hati-hati di jalan!";

} else if ($aksi == 'pengajuan') { 
    $status = $_POST['status'];
    $ket    = mysqli_real_escape_string($con, $_POST['keterangan']);

    $query = "INSERT INTO absensi (id_guru, idtahun_pelajaran, tanggal, status, keterangan) 
              VALUES ('$id_guru', '$id_tapel', '$tanggal', '$status', '$ket')";
    $msg = "Pengajuan $status berhasil dikirim.";
}

// Eksekusi Query
if ($query != "") {
    if (mysqli_query($con, $query)) {
        $_SESSION['success'] = $msg;
    } else {
        $_SESSION['error'] = "Terjadi kesalahan sistem: " . mysqli_error($con);
    }
} else {
    $_SESSION['error'] = "Aksi tidak dikenali.";
}

// Redirect Akhir
header("Location: ../index.php?absensi_guru");
exit; // PENTING: Selalu akhiri script setelah header redirect
ob_end_flush(); // Kirim output buffer
?>