<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title><?php echo $title_web; ?> | SIGAJAH</title>
    <link href="<?php echo base_url(); ?>assets/css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>

    <!-- Ionicons -->
    <link rel="icon" type="image/jpeg" href="<?= base_url('assets'); ?>/image/logo.png">
</head>

<body class="bg login-page">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-4">
                            <h2 class="text-center" style="margin-top:60px; color:white;">SIGAJAH</h2>
                            <h5 class="text-center" style="color:white;">Sistem Informasi Tenaga Kerja Harian</h5>
                            <div class="card shadow-lg border-0 rounded-lg mt-3">
                                <center>
                                    <img src="<?php echo base_url(); ?>assets/image/logo.png" alt="#"
                                        style="width:100px;margin-top:10px" />
                                </center>
                                <div class="card-body">
                                    <form action="<?= base_url('login/auth'); ?>" method="POST">
                                        <?php if (!empty($this->session->flashdata())) {
                                            echo $this->session->flashdata('pesan');
                                        } ?>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" placeholder="Username" id="user"
                                                name="user" required="required" autocomplete="off" />
                                            <label for="inputEmail">Username</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="password" class="form-control" placeholder="Password" id="pass"
                                                name="pass" required="required" autocomplete="off" />
                                            <label for="inputPassword">Password</label>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-0 mb-0">
                                            <a></a>
                                            <button type="submit" id="loding" class="btn btn-block btn-flat"
                                                style="background-color: #c33287; color:white;">Masuk</button>
                                        </div>
                                        <div id="loadingcuy"></div>
                                    </form>
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small"><a href="<?php echo base_url('login/regis'); ?>"
                                            style="color: #c33287;">Belum punya akun? Daftar disini!</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <div id="tampilkan"></div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="<?php echo base_url(); ?>assets/js/scripts.js"></script>
</body>

</html>

<style>
.login-page {
    background-image: url(<?php echo base_url() ?>assets/image/wall.png);
    background-size: cover;
    background-repeat: no-repeat;
}
</style>