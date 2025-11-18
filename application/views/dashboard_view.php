<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php if ($this->session->userdata('level') == 'Customer') {
    redirect(base_url('data'));
} ?>

<div class="content-wrapper">
    <section class="content-header">
        <?php
        $d = $this->db->query("SELECT * FROM tbl_user WHERE id_user='$idbo'")->row();
        ?>
        <center>
            <img src="<?php echo base_url(); ?>assets/image/logo.png" alt="#" style="width:100px;margin-top:5px" />
            <h1>
                Selamat Datang <?php echo $d->level; ?>!
            </h1>
            <?php if ($this->session->userdata('level') == 'Pekerja') { ?>
            <h3>
                Perum, Jl. Taman Patra Indah Jl. Papandayan No.22, RT.06/RW.20, Perumahan Pertamina, Sidanegara,
                Kabupaten Cilacap, Jawa Tengah 53212
            </h3>
            <?php } ?>
        </center>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        </ol>
    </section>
    <!-- Main content -->
    <?php if ($this->session->userdata('level') == 'Pemilik') {
        $kategori = $this->db->query('SELECT * FROM tbl_kategori')->result();

    ?>
    <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <?php foreach ($kategori as $k) {
                        $count[] = $this->db->query("SELECT count(tbl_pekerja.id_kategori) AS total_kategori, tbl_kategori.nama_kategori FROM tbl_pekerja JOIN tbl_kategori ON tbl_pekerja.id_kategori=tbl_kategori.id_kategori WHERE tbl_pekerja.id_kategori='$k->id_kategori' ORDER BY nama_kategori DESC")->row();
                        $nama[] = $k->nama_kategori;
                     
                    }
                    $warna = array("bg-aqua", "bg-green", "bg-red", "bg-gray", "bg-blue", "bg-yellow", "bg-purple", "bg-black");
                    for ($i = 0; $i < count($count); $i++) {
                    ?>
                <div class="col-lg-3 col-xs-6">
                    <div class="small-box <?= isset($warna[$i]) ? $warna[$i] : $warna[0]; ?>">
                        <div class="inner">
                            <h3><?= $count[$i]->total_kategori; ?></h3>
                            <p><?= $nama[$i]; ?></p>
                        </div>
                        <div class="icon">
                            <i class="fa fa-user"></i>
                        </div>
                    </div>
                </div>
                <?php
                    }
                    ?>

            </div>
        </div>
    </section>
    <?php } ?>
    <?php if ($this->session->userdata('level') == 'Admin') {
        $kategori = $this->db->query('SELECT * FROM tbl_kategori')->result();

    ?>
    <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <?php foreach ($kategori as $k) {
                        $count[] = $this->db->query("SELECT count(tbl_pekerja.id_kategori) AS total_kategori, tbl_kategori.nama_kategori FROM tbl_pekerja JOIN tbl_kategori ON tbl_pekerja.id_kategori=tbl_kategori.id_kategori WHERE tbl_pekerja.id_kategori='$k->id_kategori' ORDER BY nama_kategori DESC")->row();
                        $nama[] = $k->nama_kategori;
                     
                    }
                    $warna = array("bg-aqua", "bg-green", "bg-red", "bg-gray", "bg-blue", "bg-yellow", "bg-purple", "bg-black");
                    for ($i = 0; $i < count($count); $i++) {
                    ?>
                <div class="col-lg-3 col-xs-6">
                    <div class="small-box <?= isset($warna[$i]) ? $warna[$i] : $warna[0]; ?>">
                        <div class="inner">
                            <h3><?= $count[$i]->total_kategori; ?></h3>
                            <p><?= $nama[$i]; ?></p>
                        </div>
                        <div class="icon">
                            <i class="fa fa-user"></i>
                        </div>
                    </div>
                </div>
                <?php
                    }
                    ?>

            </div>
        </div>
    </section>
    <?php } ?>
</div>
<!-- /.content -->