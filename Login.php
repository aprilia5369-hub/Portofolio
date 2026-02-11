<?php
    session_start();
    if($_SESSION){
        if($_SESSION['level']=="admin")
        {
            header("Location: on-admin");
        }
        else if($_SESSION['level']=="karyawan")
        {
            header("Location: index");
        }
    }
    include('check-login.php');
    /* handle error */
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Halaman Login</title>

        <link href="css/bootstrap.min-login.css" rel="stylesheet">
        <link href="css/style-login.css" rel="stylesheet">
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
            <?php endif;?>
            <div class="outer-form-login">
                <div class="logo-login">
                    <img src="img/logo2.png" align="center" height="28" width="40"/>
                </div>
                <form action="" class="inner-login" method="post">
                    <h3 class="text-center title-login">Masuk</h3>
                    <div class="form-group">
                        <input type="text" class="form-control" name="username" placeholder="Username">
                    </div>

                    <div class="form-group">
                        <input type="password" class="form-control" name="password" placeholder="Password">
                    </div>

                    <input type="submit" class="btn btn-block btn-custom-green" name="submit" value="LOGIN">
                    <?php echo $error; ?>
                    <div class="text-center forget">
                        <p>Belum punya akun<a href="./register.php">Silahkan mendaftar.</p></a>
                    </div>
                </form>
                <div class="text-center forget">
                    <a href="index.php"><p>Kembali</p></a>
                </div>
            </div>
        </div>
    </body>
</html>
