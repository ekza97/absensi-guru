<?php
    if(isset($_GET['backup_app'])){
        include ('proses/backup_app.php');
    }
    else if(isset($_GET['backup_db'])){
        include ('proses/backup_db.php');
    }
    else if(isset($_GET['tahun_pelajaran'])){
        $master = $tahun_pelajaran = true;
        $views = 'views/master/tahun_pelajaran.php';
    }
    else if(isset($_GET['guru'])){
        $master = $guru = true;
        $views = 'views/master/guru.php';
    }
    else if(isset($_GET['pengguna'])){
        $master = $pengguna = true;
        $views = 'views/master/pengguna.php';
    }
    else if(isset($_GET['absensi'])){
        $absensi = true;
        $views = 'views/absensi.php';
    }
    else if(isset($_GET['absensi_guru'])){
        $absensi_guru = true;
        $views = 'views/absensi_guru.php';
    }
    else if(isset($_GET['laporan'])){
        $laporan = true;
        $views = 'views/laporan.php';
    }
    else{
        $home = true;
        $views = 'views/home.php';
    }
?>