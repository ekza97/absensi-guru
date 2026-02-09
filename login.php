<?php 
session_start();
include ('config/conn.php');
$base_url= ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
$base_url.= "://".$_SERVER['HTTP_HOST'];
$base_url.= str_replace(basename($_SERVER['SCRIPT_NAME']),"",$_SERVER['SCRIPT_NAME']);

// ... (Logika PHP tetap sama seperti kode Anda sebelumnya) ...
if(isset($_POST['cek_login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(empty($username) && empty($password)){
        $error = 'Harap isi username dan password';
    }else{
        $user = mysqli_query($con,"SELECT * FROM pengguna WHERE username='$username'") or die(mysqli_error($con));
        if(mysqli_num_rows($user)!=0){
            $data = mysqli_fetch_array($user);
                if(password_verify($password,$data['password'])){
                    $_SESSION['iduser'] = $data['idpengguna'];
                    $_SESSION['username'] = $data['username'];
                    $_SESSION['fullname'] = $data['nama_lengkap'];
                    $_SESSION['level'] = $data['level'];
                    header("Location:".$base_url);
                }else{
                    $error = 'Password anda salah';
                }
        }else{
            $error= 'Username tidak terdaftar';
        }
    }
    $_SESSION['error'] = $error;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Absensi Sekolah - Login</title>

    <link href="<?=$base_url;?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,600,700" rel="stylesheet">
    <link href="<?=$base_url;?>assets/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .card {
            border-radius: 20px;
            overflow: hidden;
        }
        .btn-login {
            background: linear-gradient(to right, #667eea, #764ba2);
            border: none;
            color: white;
            transition: 0.3s;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: #fff;
        }
        .form-control-user {
            border-radius: 10px !important;
            padding: 25px 15px !important;
        }
        .login-image {
            background-color: #f8f9fc;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-image img {
            max-width: 80%;
            height: auto;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10 col-md-12">
                <div class="card o-hidden border-0 shadow-2xl my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-5 d-none d-lg-flex login-image">
                                <img src="<?=$base_url;?>assets/img/login.png" alt="Login Illustration">
                            </div>
                            <div class="col-lg-7">
                                <div class="p-5">
                                    <?php if(isset($_SESSION['success'])):?>
                                        <div class="flash-data-berhasil" data-berhasil="<?= $_SESSION['success']; ?>"></div>
                                    <?php endif; unset($_SESSION['success']);?>
                                    
                                    <?php if(isset($_SESSION['error'])):?>
                                        <div class="flash-data-gagal" data-gagal="<?= $_SESSION['error']; ?>"></div>
                                    <?php endif; unset($_SESSION['error']);?>

                                    <div class="text-left mb-4">
                                        <h1 class="h3 text-gray-900 font-weight-bold">Selamat Datang!</h1>
                                        <p class="text-muted">Silahkan masuk ke akun Anda</p>
                                    </div>

                                    <form class="user" method="post" action="">
                                        <div class="form-group">
                                            <label class="small ml-1">Username</label>
                                            <input type="text" name="username" class="form-control form-control-user"
                                                placeholder="Contoh: admin123" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="small ml-1">Password</label>
                                            <input type="password" name="password"
                                                class="form-control form-control-user" placeholder="••••••••" required>
                                        </div>
                                        <div class="my-4"></div>
                                        <button type="submit" class="btn btn-login btn-block" name="cek_login">
                                            Masuk Sekarang
                                        </button>
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <small class="text-muted">&copy; 2024 Absensi Sekolah - All Rights Reserved</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?=$base_url;?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?=$base_url;?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?=$base_url;?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="<?=$base_url;?>assets/vendor/sweet-alert/sweetalert2.all.min.js"></script>
    <script src="<?=$base_url;?>assets/js/sb-admin-2.min.js"></script>
    <script src="<?=$base_url;?>assets/js/demo/sweet-alert.js"></script>
</body>
</html>