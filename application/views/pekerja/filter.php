<?php if (!defined('BASEPATH')) exit('No direct script acess allowed'); ?>
<?php if ($this->session->userdata('level') == 'Admin' or $this->session->userdata('level') == 'Pemilik') { ?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                <?= $title_web; ?>
            </h1>
            <ol class="breadcrumb">
                <li class="active"><i class="fa fa-user-circle"></i>&nbsp; <?= $title_web; ?></li>
            </ol>
        </section>
        <section class="content">
            <?php if (!empty($this->session->flashdata())) {
                echo $this->session->flashdata('pesan');
            } ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <br />
                            <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped table" width="100%">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Disewa</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        foreach ($pekerja->result_array() as $isi) { ?>
                                            <tr>
                                                <td><?= $no; ?></td>
                                                <td><?= $id = $isi['nama']; ?></td>
                                                <td>
                                                    <?php
                                                    $id = $isi['anggota_id'];
                                                    $dd = $this->db->query("SELECT * FROM tbl_sewa JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
                                                JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran WHERE tbl_sewa.anggota_id_pekerja= '$id' AND status_sewa = 'Selesai'");
                                                    if ($dd->num_rows() > 0) {
                                                        echo $dd->num_rows();
                                                    } else {
                                                        echo '0';
                                                    }
                                                    ?>
                                                </td>
                                                <td><?= $id = $isi['status']; ?></td>
                                                <td style="width:10%;">
                                                    <a href="<?= base_url('data/pekerjadetail/' . $isi['anggota_id']); ?>">
                                                        <button class="btn btn-primary"><i class="fa fa-eye"></i></button></a>
                                                    <?php if ($this->session->userdata('level') == 'Admin') { ?>
                                                        <a href="<?= base_url('data/prosespekerja?pekerja_id=' . $isi['anggota_id']); ?>" onclick="return confirm('Anda yakin pekerja ini akan dihapus ?');">
                                                            <button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php $no++;
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
<?php } ?>

<?php if ($this->session->userdata('level') == 'Customer') { ?>
    <div class="content-wrapper">
        <section class="content-header">
            <?php
            $d = $this->db->query("SELECT * FROM tbl_user WHERE id_user='$idbo'")->row();
            ?>
            <center>
                <img src="<?php echo base_url(); ?>assets/image/logo.png" alt="#" style="width:100px;margin-top:5px" />
                <h1>
                    Selamat Datang <?php echo $d->nama; ?>!
                </h1>
            </center>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            </ol>
            <div class="col-sm-12">
                <form action="<?= site_url('data/filter') ?>" method="POST">
                    <div class="row">
                        <div class="col-sm-8"></div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <select name="filter" class="form-control" required>
                                        <Option value="" selected>Filter</Option>
                                        <?php
                                        foreach ($kategori as $k) { ?>
                                            <Option value="<?= $k->id_kategori ?>"><?= $k->nama_kategori ?></Option>
                                        <?php } ?>
                                    </select>
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-primary">Filter</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- Main content -->
        <section class="content">

            <div class="row">
                <div id="katalog">
                    <div class="col-sm-12">
                        <?php
                        foreach ($pekerja->result() as $pek) {
                            $tanggal_lahir = date('Y-m-d', strtotime($pek->tgl_lahir));
                            $birthDate = new \DateTime($tanggal_lahir);
                            $today = new \DateTime("today");
                            if ($birthDate > $today) {
                                return "0 tahun";
                            }
                            $y = $today->diff($birthDate)->y . " tahun";
                            $rat = $this->db->query("SELECT sum(nilai) as nilai, count(s.anggota_id) as customer FROM tbl_sewa as s join tbl_rating as r on r.id_rating=s.id_rating where anggota_id_pekerja='$pek->anggota_id'");
                            $n = $rat->row()->nilai;
                            $jml_customer = $rat->row()->customer;
                            $rating = ($n != 0) ? ($n / $jml_customer) : 0;


                        ?>
                            <div class="col-lg-4 col-xs-6">
                                <div class="small-box bg-aqua">
                                    <div class="inner text-center">
                                        <h4 style="font-size:27px; margin-bottom:0px;"><?= $pek->nama ?></h4>
                                        <p><?= $pek->nama_kategori ?></p>
                                        <img src="<?php echo base_url(); ?>assets_style/image/<?php echo $pek->foto; ?>" alt="#" style="width:35%;" />
                                    </div>
                                    <left>
                                        <p class="small-box-footer">
                                            <b>Usia : </b><?= $y ?><br>
                                            <b>Jenis Kelamin :</b> <?= $pek->jenkel ?><br>
                                            <b>Bekerja Sejak : </b><?= date("d-M-Y", strtotime($pek->tgl_bergabung)) ?><br>
                                            <b>Deskripsi : </b><?= $pek->deskripsi ?><br>
                                            <b>Tarif/Jam : </b><?= "Rp " . number_format($pek->tarif, 2, ",", "."); ?><br>
                                            <b>Rating :</b><i class="fa fa-star" aria-hidden="true"></i> <?= number_format($rating, 1) . ' dari ' . $jml_customer . ' customer' ?>
                                        </p>
                                    </left>
                                </div>
                                <div style="margin-bottom: 20px;" align="center">
                                    <a href="<?= site_url('transaksi/sewa') ?>" class="btn btn-primary">Sewa Pekerja</a>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
<?php } ?>

<style>
    .small-box-footer {
        background-color: white;
        color: black;
        padding-left: 10px;
        padding-top: 5px;
        padding-bottom: 10px;
    }
</style>