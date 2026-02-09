<?php
function session_timeout(){
    //lama waktu 30 menit = 1800
    if(isset($_SESSION['LAST_ACTIVITY'])&&(time()-$_SESSION['LAST_ACTIVITY']>1800)){
        session_unset();
        session_destroy();
        header("Location:".$base_url."login.php");
    }$_SESSION['LAST_ACTIVITY']=time();
}
function delMask( $str ) {
    return (int)implode('',explode('.',$str));
}
function hakAkses( array $a){
    $akses = $_SESSION['level'];
    if(!in_array($akses,$a)){
        // header('Location:?');
        echo '<script>window.location = "?#";</script>';
    }
}
function bulan($bln){
    $bulan = [
        1 =>   'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

    return $bulan[$bln];
}
function tahun(){
    return [
        '2020','2021','2022','2023','2024','2025'
    ];
}

function list_kelas(){
    include ('conn.php');
    $query = mysqli_query($con,"SELECT * FROM kelas ORDER BY kelas_nama ASC");
    $opt = "";
    while($row = mysqli_fetch_array($query)){
        $opt .= "<option value=\"".$row['idkelas']."\">".$row['kelas_kode']." - ".$row['kelas_nama']."</option>";
    }  
    return $opt; 
}

function list_guru(){
    include ('conn.php');
    $query = mysqli_query($con,"SELECT * FROM guru ORDER BY guru_nama ASC");
    $opt = "";
    while($row = mysqli_fetch_array($query)){
        $opt .= "<option value=\"".$row['idguru']."\">".$row['guru_nip']." - ".$row['guru_nama']."</option>";
    }  
    return $opt; 
}

function list_tapel(){
    include ('conn.php');
    $query = mysqli_query($con,"SELECT * FROM tahun_pelajaran ORDER BY idtahun_pelajaran DESC");
    $opt = "";
    while($row = mysqli_fetch_array($query)){
        $opt .= "<option value=\"".$row['idtahun_pelajaran']."\">".$row['nama_tapel']."/".$row['semester_tapel']."</option>";
    }  
    return $opt; 
}

function list_mapel(){
    include ('conn.php');
    $mapel = mysqli_query($con,"SELECT * FROM mata_pelajaran x JOIN kelas x1 ON x.kelas_id=x1.idkelas JOIN guru x2 ON x.guru_id=x2.idguru ORDER BY mapel_nama ASC");
    $opt = "";
    while($row2 = mysqli_fetch_array($mapel)){
        $opt .= "<option value=\"".$row2['idmata_pelajaran']."\">".$row2['mapel_kode']." - ".$row2['mapel_nama']." - ".$row2['kelas_kode']."</option>";
    } 
    return $opt; 
}

function list_mapel_by_guru(){
    include ('conn.php');
    $guru = mysqli_fetch_array(mysqli_query($con,"SELECT idguru FROM guru WHERE guru_nip='".$_SESSION['username']."'"));
    $mapel = mysqli_query($con,"SELECT * FROM mata_pelajaran x JOIN kelas x1 ON x.kelas_id=x1.idkelas JOIN guru x2 ON x.guru_id=x2.idguru WHERE x2.idguru='".$guru['idguru']."' ORDER BY mapel_nama ASC");
    $opt = "";
    while($row2 = mysqli_fetch_array($mapel)){
        $opt .= "<option value=\"".$row2['idmata_pelajaran']."\">".$row2['mapel_kode']." - ".$row2['mapel_nama']." - ".$row2['kelas_kode']."</option>";
    } 
    return $opt; 
}

function encrypt($str) {
return base64_encode($str);
}
function decrypt($str) {
return base64_decode($str);
}

function base_url(){
    $base_url= ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
    $base_url.= "://".$_SERVER['HTTP_HOST'];
    $base_url.= str_replace(basename($_SERVER['SCRIPT_NAME']),"",$_SERVER['SCRIPT_NAME']);
    return $base_url;
}
?>