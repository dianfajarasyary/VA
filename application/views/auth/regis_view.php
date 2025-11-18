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

<body class="bg regis-page">
    <div id="layoutAuthentication" style="padding-bottom:50px">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <h2 class="text-center" style="margin-top:60px; color:white;">SIGAJAH</h2>
                            <h5 class="text-center" style="color:white;">Sistem Informasi Tenaga Kerja Harian</h5>
                            <div class="card shadow-lg border-0 rounded-lg mt-3">
                                <center>
                                    <img src="<?php echo base_url(); ?>assets/image/logo.png" alt="#"
                                        style="width:100px;margin-top:10px" />
                                </center>
                                <div class="card-body">
                                    <form action="<?= base_url('login/registrasi'); ?>" enctype='multipart/form-data'
                                        method="POST">
                                        <?php if (!empty($this->session->flashdata())) {
                                            echo $this->session->flashdata('pesan');
                                        } ?>
                                        <?php echo validation_errors(); ?>
                                        <div class="form-floating mb-3">
                                            <div class="row">
                                                <div class="col-lg">
                                                    <input type="text" class="form-control" placeholder="Nama Lengkap"
                                                        id="name" name="name" required="required" autocomplete="off" />
                                                </div>
                                                <div class="col-lg">
                                                    <input type="text" class="form-control" placeholder="Username"
                                                        id="username" name="username" required="required"
                                                        autocomplete="off" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <div class="row">
                                                <div class="col-lg">
                                                    <input type="text" class="form-control" placeholder="Tempat Lahir"
                                                        id="tmp_lahir" name="tmp_lahir" required="required"
                                                        autocomplete="off" />
                                                </div>
                                                <div class="col-lg">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="basic-addon1">Tanggal
                                                                Lahir</span>
                                                        </div>
                                                        <input type="date" class="form-control"
                                                            placeholder="Tanggal Lahir" id="tgl_lahir" name="tgl_lahir"
                                                            required="required" autocomplete="off" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <div class="row">
                                                <div class="col-lg">
                                                    <input type="text" class="form-control" placeholder="Email"
                                                        id="email" name="email" required="required"
                                                        autocomplete="off" />
                                                </div>
                                                <div class="col-lg">
                                                    <input type="text" class="form-control" placeholder="No Telpon"
                                                        id="no_tlpn" name="no_tlpn" required="required"
                                                        autocomplete="off" onkeypress="return hanyaAngka(event)" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <textarea type="text" class="form-control" placeholder="Alamat" id="alamat"
                                                name="alamat" required="required" autocomplete="off"></textarea>
                                            <label for="inputAlamat">Alamat</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <div class="row">
                                                <div class="col-lg">
                                                    <input type="password" class="form-control" placeholder="Password"
                                                        id="password" name="password" required="required"
                                                        autocomplete="off" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                                                        title="Harus mengandung setidaknya satu angka, satu huruf besar dan kecil, dan setidaknya 8 karakter atau lebih" />
                                                </div>
                                                <div class="col-lg">
                                                    <input type="password" class="form-control"
                                                        placeholder="Repeat Password" id="passconf" name="passconf"
                                                        required="required" autocomplete="off" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label>Jenis Kelamin</label>
                                            <br />
                                            <input type="radio" name="jenkel" checked value="Laki-Laki"
                                                required="required">
                                            Laki-Laki
                                            <br />
                                            <input type="radio" name="jenkel" value="Perempuan" required="required">
                                            Perempuan
                                        </div>
                                        <div class="form-group">
                                            <label>Pas Foto</label>
                                            <input type="file" accept="image/*" name="foto" required="required">
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                            <a></a>
                                            <button type="submit" id="loding" class="btn btn-block btn-flat"
                                                style="background-color:  #c33287; color:white;">Daftar</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small"><a href="<?php echo base_url('login'); ?>"
                                            style="color:  #c33287;">Sudah memiliki akun? Masuk disini!</a></div>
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
    <script>
    function hanyaAngka(event) {
        var angka = (event.which) ? event.which : event.keyCode
        if (angka != 46 && angka > 31 && (angka < 48 || angka > 57))
            return false;
        return true;
    }
    </script>
    <script>
    var myInput = document.getElementById("psw");
    var letter = document.getElementById("letter");
    var capital = document.getElementById("capital");
    var number = document.getElementById("number");
    var length = document.getElementById("length");

    // When the user clicks on the password field, show the message box
    myInput.onfocus = function() {
        document.getElementById("message").style.display = "block";
    }

    // When the user clicks outside of the password field, hide the message box
    myInput.onblur = function() {
        document.getElementById("message").style.display = "none";
    }

    // When the user starts to type something inside the password field
    myInput.onkeyup = function() {
        // Validate lowercase letters
        var lowerCaseLetters = /[a-z]/g;
        if (myInput.value.match(lowerCaseLetters)) {
            letter.classList.remove("invalid");
            letter.classList.add("valid");
        } else {
            letter.classList.remove("valid");
            letter.classList.add("invalid");
        }

        // Validate capital letters
        var upperCaseLetters = /[A-Z]/g;
        if (myInput.value.match(upperCaseLetters)) {
            capital.classList.remove("invalid");
            capital.classList.add("valid");
        } else {
            capital.classList.remove("valid");
            capital.classList.add("invalid");
        }

        // Validate numbers
        var numbers = /[0-9]/g;
        if (myInput.value.match(numbers)) {
            number.classList.remove("invalid");
            number.classList.add("valid");
        } else {
            number.classList.remove("valid");
            number.classList.add("invalid");
        }

        // Validate length
        if (myInput.value.length >= 8) {
            length.classList.remove("invalid");
            length.classList.add("valid");
        } else {
            length.classList.remove("valid");
            length.classList.add("invalid");
        }
    }
    </script>
</body>

</html>

<style>
.regis-page {
    background-image: url(<?php echo base_url() ?>assets/image/wall2.png);
    background-size: cover;
    background-repeat: no-repeat;
}
</style>