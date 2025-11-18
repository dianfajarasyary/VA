<!DOCTYPE html>
<html lang="en">

<head>
    <!-- basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <!-- site metas -->
    <title><?php echo $title_web; ?> | SIGAJAH</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- bootstrap css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>frontend/css/bootstrap.min.css">
    <!-- style css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>frontend/css/style.css">
    <!-- Responsive-->
    <link rel="stylesheet" href="<?php echo base_url(); ?>frontend/css/responsive.css">
    <!-- fevicon -->
    <link rel="icon" href="<?php echo base_url(); ?>frontend/images/fevicon.png" type="image/gif" />
    <!-- Scrollbar Custom CSS -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>frontend/css/jquery.mCustomScrollbar.min.css">
    <!-- Tweaks for older IEs-->
    <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
    <!-- fonts -->
    <link href="https://fonts.googleapis.com/css?family=Lato:400,700|Poppins:400,700&display=swap" rel="stylesheet">
    <!-- owl stylesheets -->
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesoeet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css"
        media="screen">
    <!-- Ionicons -->
    <link rel="icon" type="image/jpeg" href="<?= base_url('assets'); ?>/image/logo.png">
</head>

<body>
    <!--header section start -->
    <div class="header_section">
        <div class="container-fluid">
            <div class="row">
                <!-- <div class="col-sm-2 col-6">
                    <a class="logo" href="#"><img src="<?= base_url('assets'); ?>/image/logo.png"></a>
                </div> -->
                <div class="col-sm-9 col-6">
                </div>
                <div class="col-sm-3 col-6">
                    <div class="header_social_icon">
                        <ul>
                            <li><a href="#"><img src="<?php echo base_url(); ?>frontend/images/facebook-icon.png"
                                        width="35px"></a>
                            </li>
                            <li><a href="#"><img src="<?php echo base_url(); ?>frontend/images/tw-icon.png"
                                        width="35px"></a>
                            </li>
                            <li><a href="#"><img src="<?php echo base_url(); ?>frontend/images/ig-icon.png"
                                        width="35px"></a>
                            </li>
                            <li><a href="<?php echo base_url('login'); ?>"><img
                                        src="<?php echo base_url(); ?>frontend/images/login-icon.png" width="35px"></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- banner section start -->
        <div class="banner_section layout_padding">
            <div class="container">
                <div id="main_slider" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <h1 class="banner_taital">SIGAJAH AIRA PATRA </h1>
                            <p class="banner_text">Sistem Informasi Tenaga Kerja Harian CV AIRA PATRA</p>
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#main_slider" role="button" data-slide="prev">
                        <i class="fa fa-angle-left"></i>
                    </a>
                    <a class="carousel-control-next" href="#main_slider" role="button" data-slide="next">
                        <i class="fa fa-angle-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <!-- banner section end -->
    </div>
    <!-- header section end -->
    <!-- gallery section start -->
    <div class="gallery_section layout_padding">
        <div class="container">
            <h1 class="gallery_taital">Galeri</h1>
            <p class="gallery_text">Galeri foto pekerja Aira Patra</p>
            <div class="story_section_2">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="ram">
                            <div class="images_6">
                                <img src="<?php echo base_url(); ?>frontend/images/gallery/ART.jpeg" class="image"
                                    style="width:100%">
                            </div>
                            <div class="middle">
                                <div class="text">Asisten Rumah Tangga</div>
                            </div>
                        </div>
                        <div class="ram">
                            <div class="images_6">
                                <img src="<?php echo base_url(); ?>frontend/images/gallery/jk.jpeg" class="image"
                                    style="width:100%">
                            </div>
                            <div class="middle">
                                <div class="text">Tukang Kebun</div>
                            </div>
                        </div>
                        <div class="ram">
                            <div class="images_6">
                                <img src="<?php echo base_url(); ?>frontend/images/gallery/lansia.jpg" class="image"
                                    style="width:100%">
                            </div>
                            <div class="middle">
                                <div class="text">Perawatan Lansia</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="ram">
                            <div class="images_6">
                                <img src="<?php echo base_url(); ?>frontend/images/gallery/tb.jpg" class="image"
                                    style="width:100%">
                            </div>
                            <div class="middle">
                                <div class="text">Tukang Bangunan</div>
                            </div>
                        </div>
                        <div class="ram">
                            <div class="images_6">
                                <img src="<?php echo base_url(); ?>frontend/images/gallery/art2.jpg" class="image"
                                    style="width:100%">
                            </div>
                            <div class="middle">
                                <div class="text">Asisten Rumah Tangga</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="ram">
                            <div class="images_6">
                                <img src="<?php echo base_url(); ?>frontend/images/gallery/elektronik.jpeg" class="image"
                                    style="width:100%">
                            </div>
                            <div class="middle">
                                <div class="text">Teknisi Elektronik</div>
                            </div>
                        </div>
                        <div class="ram">
                            <div class="images_6">
                                <img src="<?php echo base_url(); ?>frontend/images/gallery/8.png" class="image"
                                    style="width:100%">
                            </div>
                            <div class="middle">
                                <div class="text">Tukang Kebun</div>
                            </div>
                        </div>
                        <div class="ram">
                            <div class="images_6">
                                <img src="<?php echo base_url(); ?>frontend/images/gallery/art3.jpg" class="image"
                                    style="width:100%">
                            </div>
                            <div class="middle">
                                <div class="text">Asisten Rumah Tangga</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- gallery section end -->
    <!-- footer section start -->
    <div class="footer_section layout_padding" style="background-color:#455173">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-sm">
                    <h2 class="useful_text">Metode Pembayaran</h2>
                    <p class="lorem_text">Metode Pembayaran Transfer </p>
                    <p class="lorem_text">Metode Pembayaran Cash </p>
                    <div class="social_icon">
                        <ul>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-sm">
                    <h2 class="useful_text">Jenis Pekerjaan </h2>
                    <div class="footer_menu">
                        <ul>
                        <p class="lorem_text">Asisten Rumah Tangga</p>
                        <p class="lorem_text">Teknisi Elektronik</p>
                        <p class="lorem_text">Tukang Kebun</p>
                        <p class="lorem_text">Jasa Catering</p>
                        <p class="lorem_text">Jasa Jaga Rumah Sakit</p>   
                        <p class="lorem_text">Jasa Perawatan Lansia</p>
                        <p class="lorem_text">Babysitter</p>
                        <p class="lorem_text">Tukang Bangunan</p>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-sm">
                    <h2 class="useful_text">Hubungi Kami</h2>
                    <p class="lorem_text">Lokasi : Perum Taman Patra Indah Jl.Papandayan No.22 RT 06/RW 20 Kabupaten Cilacap, Jawa Tengah
                    <p class="lorem_text">Whatsapp : 08818640577</p>
                    <p class="lorem_text">Email : sigajah.aira@gmail.com</p>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- footer section end -->
    <!-- copyright section start -->
    <div class="copyright_section" style="background-color:#455173">
        <div class="container">
            <p class="copyright_text">Copyright 2023 All Rights Reserved.<a href="https://instagram.com"> Sigajah</a>
                Design By <a href="https://instagram.com">Sosha Septiana Rosmalinda</a></p>
        </div>
    </div>
    <!-- copyright section end -->
    <!-- Javascript files-->
    <script src="<?php echo base_url(); ?>frontend/<?php echo base_url(); ?>frontend/js/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>frontend/<?php echo base_url(); ?>frontend/js/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>frontend/<?php echo base_url(); ?>frontend/js/bootstrap.bundle.min.js">
    </script>
    <script src="<?php echo base_url(); ?>frontend/<?php echo base_url(); ?>frontend/js/jquery-3.0.0.min.js"></script>
    <script src="<?php echo base_url(); ?>frontend/<?php echo base_url(); ?>frontend/js/plugin.js"></script>
    <!-- sidebar -->
    <script
        src="<?php echo base_url(); ?>frontend/<?php echo base_url(); ?>frontend/js/jquery.mCustomScrollbar.concat.min.js">
    </script>
    <script src="<?php echo base_url(); ?>frontend/<?php echo base_url(); ?>frontend/js/custom.js"></script>
    <!-- javascript -->
    <script src="<?php echo base_url(); ?>frontend/<?php echo base_url(); ?>frontend/js/owl.carousel.js"></script>
    <script
        src="<?php echo base_url(); ?>frontend/https:cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.js">
    </script>
</body>

</html>

<style>
.header_section {
    width: 100%;
    float: left;
    background-image: url(<?php echo base_url() ?>frontend/images/gajah.png) !important;
    height: 800px;
    background-size: 100%;
    background-repeat: no-repeat;
    padding: 20px 0px;
}
</style>