<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $title_web; ?> | SIGAJAH</title>

    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/assets/bower_components/bootstrap/dist/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/assets/bower_components/font-awesome/css/font-awesome.min.css">

    <!-- Select2 -->
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/assets/bower_components/select2/dist/css/select2.min.css">

    <!-- Ionicons -->
    <link rel="icon" type="image/jpeg" href="<?= base_url('assets'); ?>/image/logo.png">

    <!-- Theme style -->
    <link href="<?php echo base_url(); ?>assets/assets/plugins/summernote/summernote-lite.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/assets/dist/css/AdminLTE.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/assets/dist/css/responsive.css">

    <!-- Bootstrap time Picker -->
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/assets/plugins/timepicker/bootstrap-timepicker.min.css">

    <!-- bootstrap datepicker -->
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">

    <!-- AdminLTE Skins. Choose a skin from the css/skins folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/assets/dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/assets/plugins/pace/pace.min.css">

    <!-- jQuery 3 -->
    <script src="<?php echo base_url(); ?>assets/assets/bower_components/jquery/dist/jquery.min.js"></script>

    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

    <!-- offline -->
    <script type="text/javascript">
    $(document).ajaxStart(function() {
        Pace.restart();
    });
    </script>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <header class="main-header" style="background-color: #455173;">

            <!-- Logo -->
            <a href="<?php echo base_url('index.php/dashboard'); ?>" class="logo">
                <!-- mini logo for sidebar mini 50x50 pixels -->
                <span class="logo-mini" style="color: white;"><b>SAP</b></span>
                <!-- logo for regular state and mobile devices -->
                <span class="logo-lg" style="color: white;">SIGAJAH</span>
            </a>
            <!-- Header Navbar: style can be found in header.less -->
            <nav class="navbar navbar-static-top">
                <!-- Sidebar toggle button-->
                <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button" style="color: white;">
                    <span class="sr-only">Toggle navigation</span>
                </a>
                <!-- Navbar Right Menu -->
                <?php
        $anggota_id = $this->session->userdata('anggota_id');
        if ($this->session->userdata('level') == 'Admin') {
          $notifikasi = $this->db->query("SELECT * FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
                  JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran WHERE tbl_status_pembayaran.status_pembayaran != 'Lunas' AND notif='admin' AND (status_sewa = 'Bekerja' OR status_sewa = 'Menunggu') GROUP BY sewa_id");
        } elseif ($this->session->userdata('level') == 'Customer') {
          $notifikasi = $this->db->query("SELECT * FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
                    JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran WHERE tbl_sewa.anggota_id='$anggota_id' AND tbl_status_pembayaran.status_pembayaran != 'Lunas' AND notif='customer' AND (status_sewa = 'Bekerja' OR status_sewa = 'Menunggu') GROUP BY sewa_id");
        } elseif ($this->session->userdata('level') == 'Pekerja') {
          $notifikasi = $this->db->query("SELECT * FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
                  JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran WHERE (tbl_status_pembayaran.status_pembayaran = 'Pembayaran Cash' OR tbl_status_pembayaran.status_pembayaran = 'Lunas') AND (status_sewa = 'Bekerja')");
        } 
        ?>
                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">
                        <?php  if ($this->session->userdata('level') != 'Pemilik') {?>
                        <li class="dropdown notifications-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-bell" style="color:white"></i>
                                <span class="label label-warning"><?= $notifikasi->num_rows() ?></span>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="header">Kamu menerima <?= $notifikasi->num_rows() ?> notifikasi</li>
                                <li>
                                    <ul class="menu">
                                        <?php foreach ($notifikasi->result() as $notf) { ?>
                                        <?php if ($this->session->userdata('level') == 'Pekerja') { ?>
                                        <li>
                                            <a href="#">
                                                <i class="fa fa-envelope text-aqua"></i> Informasi sewa terbaru
                                                <?= $notf->sewa_id ?>
                                            </a>
                                        </li>
                                        <?php } elseif ($this->session->userdata('level') == 'Customer') { ?>
                                        <li>
                                            <a href="<?=site_url('transaksi/detailsewa/').$notf->sewa_id?>">
                                                <i class="fa fa-envelope text-aqua"></i><?=$notf->sewa_id?>
                                                <?= $notf->status_pembayaran == 'Gagal' ? ' Verifikasi'. $notf->status_pembayaran .' Silahkan upload ulang' : $notf->status_pembayaran ?>
                                            </a>
                                        </li>
                                        <?php } elseif ($this->session->userdata('level') == 'Admin') {
                      } ?>
                                        <?php } ?>
                                    </ul>
                                </li>
                                <li class="footer"><a href="<?= site_url('transaksi') ?>">Lihat Semua</a></li>
                            </ul>
                        </li>
                        <?php }?>
                        <li>
                            <?php
              $d = $this->db->query("SELECT * FROM tbl_user WHERE id_user = '$idbo'")->row();
              ?>
                            <a href="<?= base_url('user/edit/' . $idbo); ?>" style="color: white;">
                                Welcome , <?php echo $d->nama; ?> <i class="fa fa-edit"></i> </a>
                        </li>
                        <li>
                            <a href="<?php echo base_url(); ?>login/logout" style="color: white;">Sign out <i
                                    class="fa fa-sign-out"></i></a>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <!--loading-->
        <!-- Left side column. contains the logo and sidebar -->
        <script type="text/javascript">
        $(function() {
            function notif() {
                $('#notif').html('');
                $.ajax({
                    url: '<?= site_url() ?>transaksi/cek_notif',
                    success: function(data) {
                        if (data.length > 0) {
                            $('#notif').html(data);
                        }
                    }
                });
            }

            // Update friends list every 5 seconds.
            setInterval(notif, 5000);

        });
        </script>