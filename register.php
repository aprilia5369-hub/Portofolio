<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Registrasi</title>

    <link href="css/bootstrap.min-reg.css" rel="stylesheet">
    <link href="css/style-reg.css" rel="stylesheet">
</head>
<body>

<div class="col-md-4 col-md-offset-4 form-login">
<?php
/* handle error */
if (isset($_GET['error'])) :
?>
    <div class="alert alert-warning alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Warning!</strong> <?=base64_decode($_GET['error']);?>
    </div>
<?php endif; ?>

    <div class="outter-form-login">
        <div class="logo-login">
            <img src="img/logo2.png" align="center" height="28" width="40"/>
        </div>

        <form action="send_register.php" method="post" enctype="multipart/form-data">
            <h3 class="text-center title-login">Registrasi</h3>

            <div class="form-group">
                <input type="text" class="form-control" name="username" placeholder="Username(*)" required>
            </div>

            <div class="form-group">
                <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap(*)" required>
            </div>

            <div class="form-group">
                <label>Tanggal Masuk</label>
                <input type="date" class="form-control" name="tanggal_masuk" required>
            </div>


            <div class="form-group">
                <select name="jk" class="form-control" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <select name="id_jabatan" class="form-control" required>
                    <option value="">-- Jabatan --</option>
                    <?php
                    $jabatan = mysqli_query($koneksi, "SELECT * FROM jabatan");
                    while ($row = mysqli_fetch_assoc($jabatan)) {
                        echo "<option value='{$row['id_jabatan']}'>
                                {$row['nama_jabatan']}
                            </option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <select name="id_cabang" class="form-control" required>
                    <option value="">-- Cabang --</option>
                    <?php
                    $cabang = mysqli_query($koneksi, "SELECT * FROM cabang");
                    while ($row = mysqli_fetch_assoc($cabang)) {
                        echo "<option value='{$row['id_cabang']}'>
                                {$row['nama_cabang']}
                            </option>";
                    }
                    ?>
                </select>
            </div>


           <div class="form-group">
                <label>Foto</label>
                <input type="file" name="foto_kyw" class="form-control" accept="image/*" required>
            </div>


            <!--
            <div class="form-group">
                <input type="text" class="form-control" name="alamat" placeholder="Alamat(*)" required>
            </div>
            -->

            <!--
            <div class="form-group">
                <input type="number" class="form-control" name="phone" placeholder="Telepon(*)" required>
            </div>
            -->

            

            <div class="form-group">
                <input id="passwordoi" type="password" class="form-control" name="password" placeholder="Password(*)" required>
            </div>

            <div class="form-group">
                <input id="confirm_passwordoi" type="password" class="form-control" name="repassword" placeholder="Re-Password(*)" required>
            </div>

            <script>
                var password = document.getElementById("passwordoi")
                  , confirm_password = document.getElementById("confirm_passwordoi");

                function validatePassword(){
                    if(password.value != confirm_password.value) {
                        confirm_password.setCustomValidity("Re-Passwords Don't Match");
                    } else {
                        confirm_password.setCustomValidity('');
                    }
                }

                password.onchange = validatePassword;
                confirm_password.onkeyup = validatePassword;
            </script>

            <input type="submit" class="btn btn-block btn-custom-green" name="REGISTER" value="REGISTER" />

            <div class="text-center forget">
                <p>Kembali ke <a href="./Login.php">Login</a></p>
            </div>

        </form>
    </div>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
</body>
</html>
