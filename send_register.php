<?php
include 'koneksi.php';

if (isset($_POST['REGISTER'])) {
    $username = $_POST['username'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $id_jabatan = $_POST['id_jabatan'];
    $id_cabang = trim($_POST['id_cabang']);
    $foto_kyw = $_FILES['foto_kyw']['name'];
    $tmp    = $_FILES['foto_kyw']['tmp_name'];
    $password = $_POST['password'];
    $repassword = $_POST['repassword'];

    if ($foto_kyw != "") {
        $folder = "images2/";
        $foto_baru = time().'_'.$foto_kyw;
        move_uploaded_file($tmp, $folder.$foto_baru);
    } else {
        $foto_baru = "";
    }
 $cekuser= mysqli_query($koneksi,"SELECT username FROM user WHERE username = '$username'");
    $datalogin = mysqli_fetch_array($cekuser, MYSQLI_NUM);
     // cek nilai variable
    if (empty($password)) {
        header('location: ./register.php?error=' .base64_encode('Password tidak boleh kosong'));
    }
    else if ($password != $repassword) { // jika tidak sama
        header('location: ./register.php?error=' .base64_encode('Password tidak sama'));
    }
    else if ($datalogin >0) {
        header('location: ./register.php?error=' .base64_encode('Username sudah digunakan'));
    }
    else if (empty($username)) {
        header('location: ./register.php?error=' .base64_encode('Username tidak boleh kosong'));
    }
    else if (empty($id_jabatan)) {
        header('location: ./register.php?error=' .base64_encode('Jabatan tidak boleh kosong'));
    }
    else if (empty($nama)) {
        header('location: ./register.php?error=' .base64_encode('Nama tidak boleh kosong'));
    }
    else if (empty($jk)) {
        header('location: ./register.php?error=' .base64_encode('Jenis Kelamin tidak boleh kosong'));
    }
    else if($id_cabang === "") {
    header('location: ./register.php?error=' .base64_encode('Cabang tidak boleh kosong'));
    }


    // Validasi sederhana
    if(!empty($nama) && !empty($jk) && !empty($id_jabatan) && !empty($id_cabang) && !empty($username) && !empty($password)) {
        if($password != $repassword){
            die("Password tidak sama");
        }

        $password = md5($password);
        $level = 'karyawan'; // default untuk tabel user

        // Generate nomor_induk otomatis
        $cpel = mysqli_query($koneksi,"SELECT COUNT(nomor_induk) AS JUM_K FROM karyawan");
        $dpel = mysqli_fetch_array($cpel);
        $ctk = $dpel['JUM_K'];

        $ctk = $ctk + 1; // nomor selanjutnya
        if($ctk < 10){
            $nomor_induk = "KYW000".$ctk;
        } else if($ctk < 100){
            $nomor_induk = "KYW00".$ctk;
        } else if($ctk < 1000){
            $nomor_induk = "KYW0".$ctk;
        } else {
            $nomor_induk = "KYW".$ctk;
        }

        // Insert ke tabel user
        $sqlUsr = "INSERT INTO user VALUES ('$username', '$password', '$level')";
        $insert1 = $koneksi->query($sqlUsr);

        // Insert ke tabel karyawan
        $sqlKyw = "INSERT INTO karyawan VALUES ('$nomor_induk','$username','$nama','$jk','$tanggal_masuk','$id_jabatan','$id_cabang','$foto_baru')";
        $insert2 = $koneksi->query($sqlKyw);

        if(!$insert1 || !$insert2){
            die("Terjadi kesalahan: " . mysqli_error($koneksi));
        } else {
            echo "<script>alert('Data Register sudah tersimpan. Nomor Induk: $nomor_induk');
                  window.location.href = './login.php';</script>";
        }
    } else {
        die("Semua field harus diisi!");
    }
}
?>
