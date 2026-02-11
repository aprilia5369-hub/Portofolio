<?php
$error='';
include "koneksi.php";
date_default_timezone_set('Asia/Jakarta');

if(isset($_POST['submit'])){
    $username   = $_POST['username'];
    $password   = md5($_POST['password']);

    if (empty($username) and empty($password) ) {
        header('location: ./login.php?error=' .base64_encode('username & password tidak boleh kosong'));
    }
    else if (empty($username) or empty($password) ) {

        if (empty($username)) {
            header('location: ./login.php?error=' .base64_encode('username tidak boleh kosong'));
        }
        else if (empty($password)) {
            header('location: ./login.php?error=' .base64_encode('password tidak boleh kosong'));
        }
    }
    else{
        $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");

        if(mysqli_num_rows($query) == 0){
            header('location: ./login.php?error=' .base64_encode('username or password is invalid'));
            //$error = "Username or Password is invalid";
        }
        else{
            $row = mysqli_fetch_assoc($query);
            $_SESSION['username']=$row['username'];

            $_SESSION['level'] = $row['type'];
            $_SESSION['user_login'] = $row['type'];

            if($row['type'] == "admin"){
                //header('Location: on-admin');
                $query1 = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username'");
                $dataA = mysqli_fetch_assoc($query1);
                $_SESSION['sess_id'] = $dataA['user'];
                header('location:on-' . $_SESSION['user_login']);
                $check_log->close();
            }
            else if($row['type'] == "karyawan"){
                $query2 = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE username='$username'");
                $dataC = mysqli_fetch_assoc($query2);
                $_SESSION['username']       = $dataC['username'];
                $_SESSION['nama']           = $dataC['nama'];
                $_SESSION['jk']             = $dataC['jk'];
                $_SESSION['tanggal_masuk']  = $dataC['tanggal_masuk'];
                $_SESSION['id_jabatan']     = $dataC['id_jabatan'];
                $_SESSION['id_cabang']      = $dataC['id_cabang'];
                $_SESSION['foto_kyw']       = $dataC['foto'];

                header("Location: ./index.php");
                $check_log->close();
            }
            else{
                $error = "Failed Login";
            }
        }
    }
}
?>
