<?php if (!defined('BASEPATH')) exit('No direct script acess allowed'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?= $title_web; ?>
        </h1>
        <ol class="breadcrumb">
            <li class="active"><i class="fa fa-user"></i>&nbsp; <?= $title_web; ?></li>
        </ol>
    </section>
    <section class="content">
        <?php if (!empty($this->session->flashdata())) {
            echo $this->session->flashdata('pesan');
        } ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-body">
                        <br />
                        <div class="table-responsive">
                            <table id="example1" class="table table-bordered table-striped table" width="100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>ID</th>
                                        <th>Foto</th>
                                        <th>Nama</th>
                                        <th>User</th>
                                        <th>Jenkel</th>
                                        <th>Level</th>
                                        <th>Telepon</th>
                                        <th>Alamat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                            foreach ($customer as $isi) { ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?= $isi['anggota_id']; ?></td>
                                        <td>
                                            <center>
                                                <?php if (!empty($isi['foto'] !== "-")) { ?>
                                                <img src="<?php echo base_url(); ?>assets_style/image/<?php echo $isi['foto']; ?>"
                                                    alt="#" class="img-responsive" style="height:auto;width:50px;" />
                                                <?php } else { ?>
                                                <i class="fa fa-user fa-3x" style="color:#333;"></i>
                                                <?php } ?>
                                            </center>
                                        </td>
                                        <td><?= $isi['nama']; ?></td>
                                        <td><?= $isi['user']; ?></td>
                                        <td><?= $isi['jenkel']; ?></td>
                                        <td><?= $isi['level']; ?></td>
                                        <td><?= $isi['telepon']; ?></td>
                                        <td><?= $isi['alamat']; ?></td>
                                        <?php if ($this->session->userdata('level') == 'Admin') { ?>
                                        <td style="width:10%;">
                                            <a href="<?= base_url('user/edit/' . $isi['id_user']); ?>"><button
                                                    class="btn btn-success"><i class="fa fa-edit"></i></button></a>
                                            <a href="<?= base_url('user/del/' . $isi['id_user']); ?>"
                                                onclick="return confirm('Anda yakin user akan dihapus?');">
                                                <button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                                        </td>
                                        <?php } ?>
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