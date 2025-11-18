<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <?php
                $d = $this->db->query("SELECT * FROM tbl_user WHERE id_user='$idbo'")->row();
                $rat = $this->db->query("SELECT sum(nilai) as nilai, count(s.anggota_id) as customer FROM tbl_sewa as s join tbl_rating as r on r.id_rating=s.id_rating where anggota_id_pekerja='$d->anggota_id'");
                $n = $rat->row()->nilai;
                $jml_customer = $rat->row()->customer;
                $rating = ($n != 0) ? ($n / $jml_customer) : 0;

                if (!empty($d->foto)) {
                ?>
                <br />
                <img src="<?php echo base_url(); ?>assets_style/image/<?php echo $d->foto; ?>" alt="#" c
                    lass="user-image" style="border:2px solid #fff;height:auto;width:100%;" />
                <?php } else { ?>
                <i class="fa fa-user fa-4x" style="color:#fff;"></i>
                <?php } ?>
            </div>
            <div class="pull-left info" style="margin-top: 10px;margin-bottom:30px">
                <h4 style="margin-bottom: 0px;"><b><?php echo $d->nama; ?></b></h4>
                <?php if ($this->session->userdata('level') == 'Pemilik') { ?>
                <p><?= $d->level; ?>
                </p>
                <?php } ?>
                <?php if ($this->session->userdata('level') == 'Admin') { ?>
                <p><?= $d->level; ?>
                </p>
                <?php } ?>
                <?php if ($this->session->userdata('level') == 'Customer') { ?>
                <p><?= $d->level; ?>
                </p>
                <?php } ?>
                <?php if ($this->session->userdata('level') == 'Pekerja') { ?>
                <p><?= $d->level; ?>&nbsp(<i class="fa fa-star" aria-hidden="true"></i> <?= number_format($rating, 1)?>)
                </p>
                <?php } ?>
            </div>
            <br />
            <br />
            <br />
        </div>
        <ul class="sidebar-menu" data-widget="tree" style="color:#455173; font-size:15px;">

            <!-- ///////// ADMIN ///////// -->
            <?php if ($this->session->userdata('level') == 'Admin') {
                $notifikasi = $this->db->query("SELECT * FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
				JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran WHERE tbl_status_pembayaran.status_pembayaran != 'Lunas' AND (status_sewa = 'Bekerja' OR status_sewa = 'Menunggu')")->num_rows();
            ?>
            <li class="header">MAIN NAVIGATION</li>
            <li class="<?php if ($this->uri->uri_string() == 'dashboard') {
                                echo 'active';
                            } ?>">
                <a href="<?php echo base_url('dashboard'); ?>" style="color:#455173; font-size:15px;">
                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                </a>
            </li>
            </li>
            <li class="<?php if ($this->uri->uri_string() == 'transaksi') {
                                echo 'active';
                            } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/kembali') {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/sewa') {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/detailsewa/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/kembalisewa/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>">
                <a href="<?php echo base_url('transaksi'); ?>" class="cursor" style="color:#455173; font-size:15px;">
                    <i class="fa fa-user"></i> <span>Sewa</span></a>
            </li>
            <li class="treeview <?php if ($this->uri->uri_string() == 'data/kategori') {
                                        echo 'active';
                                    } ?>
				<?php if ($this->uri->uri_string() == 'data') {
                    echo 'active';
                } ?>
				<?php if ($this->uri->uri_string() == 'data/pekerjatambah') {
                    echo 'active';
                } ?>
				<?php if ($this->uri->uri_string() == 'data/pekerjadetail/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>
				<?php if ($this->uri->uri_string() == 'data/pekerjaedit/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>">
                <a href="#" style="color:#455173; font-size:15px;">
                    <i class="fa fa-user-plus"></i>
                    <span>Pekerja </span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="<?php if ($this->uri->uri_string() == 'data') {
                                        echo 'active';
                                    } ?>
                        <?php if ($this->uri->uri_string() == 'data/pekerjatambah') {
                            echo 'active';
                        } ?>
                        <?php if ($this->uri->uri_string() == 'data/pekerjadetail/' . $this->uri->segment('3')) {
                            echo 'active';
                        } ?>
                        <?php if ($this->uri->uri_string() == 'data/pekerjaedit/' . $this->uri->segment('3')) {
                            echo 'active';
                        } ?>">
                        <a href="<?php echo base_url("data"); ?>" class="cursor" style="color:#455173; font-size:15px;">
                            <span class="fa fa-user-circle"></span> Data Pekerja
                        </a>
                    </li>
                    <li class=" <?php if ($this->uri->uri_string() == 'data/kategori') {
                                        echo 'active';
                                    } ?>">
                        <a href="<?php echo base_url("data/kategori"); ?>" class="cursor"
                            style="color:#455173; font-size:15px;">
                            <span class="fa fa-tag"></span> Data Kategori
                        </a>
                    </li>
                </ul>
            </li>
            <li class="treeview <?php if ($this->uri->uri_string() == 'user') {
                                        echo 'active';
                                    } ?>
				<?php if ($this->uri->uri_string() == 'user') {
                    echo 'active';
                } ?>
				<?php if ($this->uri->uri_string() == 'user/tambah') {
                    echo 'active';
                } ?>
				<?php if ($this->uri->uri_string() == 'user/edit/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>">
                <a href="#" style="color:#455173; font-size:15px;">
                    <i class="fa fa-users"></i>
                    <span>Pengguna </span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="<?php if ($this->uri->uri_string() == 'user') {
                                        echo 'active';
                                    } ?>
                        <?php if ($this->uri->uri_string() == 'user/tambah') {
                            echo 'active';
                        } ?>
                        <?php if ($this->uri->uri_string() == 'user/edit/' . $this->uri->segment('3')) {
                            echo 'active';
                        } ?>">
                        <a href="<?php echo base_url("user"); ?>" class="cursor" style="color:#455173; font-size:15px;">
                            <span class="fa fa-user-circle"></span> Data Pekerja
                        </a>
                    </li>
                    <li class=" <?php if ($this->uri->uri_string() == 'user') {
                                        echo 'active';
                                    } ?>">
                        <a href="<?php echo base_url("user/customer"); ?>" class="cursor"
                            style="color:#455173; font-size:15px;">
                            <span class="fa fa-tag"></span> Data Customer
                        </a>
                    </li>
                </ul>
            </li>
            <!-- <li class="<?php if ($this->uri->uri_string() == 'user') {
                                echo 'active';
                            } ?>
                <?php if ($this->uri->uri_string() == 'user/tambah') {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'user/edit/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>">
                <a href="<?php echo base_url('user'); ?>" class="cursor" style="color:#455173; font-size:15px;">
                    <i class="fa fa-users"></i> <span>Data Pengguna</span></a>
            </li> -->
            <?php } ?>

            <!-- ///////// PEMILIK ///////// -->
            <?php if ($this->session->userdata('level') == 'Pemilik') { ?>
            <li class="header">MAIN NAVIGATION</li>
            <li class="<?php if ($this->uri->uri_string() == 'dashboard') {
                                echo 'active';
                            } ?>">
                <a href="<?php echo base_url('dashboard'); ?>" style="color:#455173; font-size:15px;">
                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                </a>
            </li>
            </li>
            <li class="<?php if ($this->uri->uri_string() == 'transaksi') {
                                echo 'active';
                            } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/kembali') {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/sewa') {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/detailsewa/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/kembalisewa/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>">
                <a href="<?php echo base_url('transaksi'); ?>" class="cursor" style="color:#455173; font-size:15px;">
                    <i class="fa fa-user"></i> <span>Sewa</span></a>
            </li>
            <li class="treeview <?php if ($this->uri->uri_string() == 'data/kategori') {
                                        echo 'active';
                                    } ?>
				<?php if ($this->uri->uri_string() == 'data') {
                    echo 'active';
                } ?>
				<?php if ($this->uri->uri_string() == 'data/pekerjatambah') {
                    echo 'active';
                } ?>
				<?php if ($this->uri->uri_string() == 'data/pekerjadetail/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>
				<?php if ($this->uri->uri_string() == 'data/pekerjaedit/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>">
                <a href="#" style="color:#455173; font-size:15px;">
                    <i class="fa fa-user-plus"></i>
                    <span>Pekerja </span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="<?php if ($this->uri->uri_string() == 'data') {
                                        echo 'active';
                                    } ?>
                        <?php if ($this->uri->uri_string() == 'data/pekerjatambah') {
                            echo 'active';
                        } ?>
                        <?php if ($this->uri->uri_string() == 'data/pekerjadetail/' . $this->uri->segment('3')) {
                            echo 'active';
                        } ?>
                        <?php if ($this->uri->uri_string() == 'data/pekerjaedit/' . $this->uri->segment('3')) {
                            echo 'active';
                        } ?>">
                        <a href="<?php echo base_url("data"); ?>" class="cursor" style="color:#455173; font-size:15px;">
                            <span class="fa fa-user-circle"></span> Data Pekerja
                        </a>
                    </li>
                    <li class=" <?php if ($this->uri->uri_string() == 'data/kategori') {
                                        echo 'active';
                                    } ?>">
                        <a href="<?php echo base_url("data/kategori"); ?>" class="cursor"
                            style="color:#455173; font-size:15px;">
                            <span class="fa fa-tag"></span> Data Kategori
                        </a>
                    </li>
                </ul>
            </li>
            <li class="<?php if ($this->uri->uri_string() == 'transaksi') {
                                echo 'active';
                            } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/kembali') {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/sewa') {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/detailsewa/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/kembalisewa/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>">
                <a href="<?php echo base_url('transaksi/kembali'); ?>" class="cursor"
                    style="color:#455173; font-size:15px;">
                    <i class="fa fa-file-text"></i> <span>Laporan Kerja</span></a>
            </li>
            <?php } ?>

            <!-- ///////// CUSTOMER ///////// -->
            <?php if ($this->session->userdata('level') == 'Customer') { 
                $kategori = $this->db->query("SELECT * FROM tbl_kategori ORDER BY nama_kategori ASC")->result();
                ?>
            <li class="<?php if ($this->uri->uri_string() == 'data') {
                                echo 'active';
                            } ?>
				<?php if ($this->uri->uri_string() == 'data/pekerjadetail/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>">
                <a href="<?php echo base_url("data"); ?>" class="cursor" style="color:#455173; font-size:15px;">
                    <i class="fa fa-search"></i> <span>Katalog Pekerja</span>
                </a>
            </li>
            <!-- <li class="treeview menu-open" style="color:#455173; font-size:15px;" <?php if ($this->uri->uri_string() == 'data') {
                                echo 'active';
                            } ?> <?php if ($this->uri->uri_string() == 'data/pekerjadetail/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>>
                <a href="#" style="color:#455173; font-size:15px;">
                    <i class="fa fa-search"></i> <span>Katalog Pekerja</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <?php foreach($kategori as $k){?>
                    <li><a href="<?php echo base_url("data/index/".$k->id_kategori); ?>"
                            style="color:#455173; font-size:15px;"><i
                                class="fa fa-circle-o"></i><?=$k->nama_kategori?></a></li>
                    <?php }?>
                </ul>
            </li> -->
            <li class="<?php if ($this->uri->uri_string() == 'transaksi') {
                                echo 'active';
                            } ?>">
                <a href="<?php echo base_url("transaksi"); ?>" class="cursor" style="color:#455173; font-size:15px;">
                    <i class="fa fa-table"></i> <span>Form Sewa </span>
                </a>
            </li>
            <li class="<?php if ($this->uri->uri_string() == 'transaksi/kembali') {
                                echo 'active';
                            } ?>">
                <a href="<?php echo base_url("transaksi/kembali"); ?>" class="cursor"
                    style="color:#455173; font-size:15px;">
                    <i class="fa fa-undo"></i> <span>History Sewa</span>
                </a>
            </li>
            <?php } ?>

            <!-- ///////// PEKERJA ///////// -->
            <?php if ($this->session->userdata('level') == 'Pekerja') {
            ?>
            <li class="header">MAIN NAVIGATION</li>
            <li class="<?php if ($this->uri->uri_string() == 'dashboard') {
                                echo 'active';
                            } ?>">
                <a href="<?php echo base_url('dashboard'); ?>" style="color:#455173; font-size:15px;">
                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                </a>
            </li>
            </li>
            <li class="<?php if ($this->uri->uri_string() == 'transaksi') {
                                echo 'active';
                            } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/kembali') {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/sewa') {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/detailsewa/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/kembalisewa/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>">
                <a href="<?php echo base_url('transaksi'); ?>" class="cursor" style="color:#455173; font-size:15px;">
                    <i class="fa fa-user"></i> <span>Sewa</span></a>
            </li>
            <li class="<?php if ($this->uri->uri_string() == 'transaksi') {
                                echo 'active';
                            } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/kembali') {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/sewa') {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/detailsewa/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>
                <?php if ($this->uri->uri_string() == 'transaksi/kembalisewa/' . $this->uri->segment('3')) {
                    echo 'active';
                } ?>">
                <a href="<?php echo base_url('transaksi/kembali'); ?>" class="cursor"
                    style="color:#455173; font-size:15px;">
                    <i class="fa fa-undo"></i> <span>History Pemesanan</span></a>
            </li>
            <?php } ?>
        </ul>
        <div class="clearfix"></div>
        <br />
        <br />
    </section>
    <!-- /.sidebar -->
</aside>