<?php if (!defined('BASEPATH')) exit('No direct script acess allowed'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?= $title_web; ?>
        </h1>
        <ol class="breadcrumb">
            <li class="active"><i class="fa fa-bell"></i>&nbsp; <?= $title_web; ?></li>
        </ol>
    </section>
    <section class="content">
        <?php if (!empty($this->session->flashdata())) {
            echo $this->session->flashdata('pesan');
        } ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <?php if ($this->session->userdata('level') == 'Customer') { ?>
                        <div class="box-header with-border">
                            <a href="transaksi/sewa"><button class="btn btn-primary">
                                    <i class="fa fa-plus"> </i> Tambah Sewa</button></a>
                        </div>
                    <?php } ?>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <br />
                        <div class="table-responsive">
                            <table id="example1" class="table table-bordered table-striped table" width="100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No Sewa</th>
                                        <th>Tanggal Sewa</th>
                                        <th style="width:10%">Status Sewa</th>
                                        <th style="width:10%">Status Pembayaran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($sewa->result_array() as $isi) {

                                        $sewa_id = $isi['sewa_id'];
                                    ?>
                                        <tr>
                                            <td><?= $no; ?></td>
                                            <td><?= $isi['sewa_id']; ?></td>
                                            <td><?= $isi['tgl_sewa']; ?></td>
                                            <td><?= $isi['status_sewa']; ?></td>
                                            <td><?= $isi['status_pembayaran']; ?></td>
                                            <td style="text-align:center;">
                                                <?php if ($this->session->userdata('level') == 'Customer') {
                                                ?>
                                                    <?php if ($isi['status_pembayaran'] != 'Belum Dibayar') { ?>

                                                        <?php if ($isi['status_sewa'] == 'Bekerja') { ?>
                                                            <a href="<?= base_url('transaksi/kembalisewa/' . $isi['sewa_id']); ?>" class="btn btn-danger btn-sm" title="pekerjaan selesai">
                                                                <i class="fa fa-sign-out"></i> Kembalikan</a>
                                                        <?php } elseif(!empty($isi['tgl_kembali'])){ ?>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-sm" title="pekerjaan selesai">
                                                                <i class="fa fa-check"></i> Dikembalikan</a>
                                                    <?php }
                                                    } ?>
                                                    <a href="<?= base_url('transaksi/detailsewa/' . $isi['sewa_id'] . '?sewa=yes'); ?>" class="btn btn-primary btn-sm" title="detail sewa"><i class="fa fa-eye"></i> Detail</button></a>
                                                    <?php if ($isi['status_sewa'] == 'Menunggu') { ?>
                                                        <a href="<?= base_url('transaksi/hapussewa?sewa_id=' . $isi['sewa_id']); ?>" onclick="return confirm('Anda yakin peminjaman ini akan batalkan ?');" class="btn btn-warning btn-sm" title="batal sewa">
                                                            <i class="fa fa-times"></i></a>
                                                    <?php } ?>
                                                <?php } else { ?>
                                                    <a href="<?= base_url('transaksi/detailsewa/' . $isi['sewa_id']); ?>" class="btn btn-primary btn-sm" title="detail sewa">
                                                        <i class="fa fa-eye"></i></a>
                                                   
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