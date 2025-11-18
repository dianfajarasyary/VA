<?php if (!defined('BASEPATH')) exit('No direct script acess allowed'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?= $title_web; ?> - <?= $user->nama; ?>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('user'); ?>"><i class="fa fa-user"></i>&nbsp; Data User</a></li>
            <li class="active"><i class="fa fa-edit"></i>&nbsp; <?= $title_web; ?></li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <?php if (!empty($this->session->flashdata())) {
                    echo $this->session->flashdata('pesan');
                } ?>

                <div class="box">
                    <div class="box-header with-border">
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <?php echo form_open_multipart('user/upd'); ?>
                        <?php 
                                $q = $this->db->query("SELECT tarif, deskripsi FROM tbl_pekerja WHERE anggota_id='$user->anggota_id'")->row();
                                ?>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Nama Pengguna</label>
                                    <input type="text" class="form-control" value="<?= $user->nama; ?>" name="nama"
                                        required="required" placeholder="Nama Pengguna">
                                    <input type="hidden" class="form-control" value="<?= $user->anggota_id; ?>"
                                        name="anggota_id" required="required" placeholder="Anggota Id">
                                </div>
                                <div class="form-group">
                                    <label>Tempat Lahir</label>
                                    <input type="text" class="form-control" name="lahir"
                                        value="<?= $user->tempat_lahir; ?>" required="required"
                                        placeholder="Contoh : Bekasi">
                                </div>
                                <div class="form-group">
                                    <label>Tanggal Lahir</label>
                                    <input type="date" class="form-control" name="tgl_lahir"
                                        value="<?= $user->tgl_lahir; ?>" required="required"
                                        placeholder="Contoh : 1999-05-18">
                                </div>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" class="form-control" readonly value="<?= $user->user; ?>"
                                        name="user" required="required" placeholder="Username">
                                </div>
                                <div class="form-group">
                                    <label>Password (opsional)</label>
                                    <input type="password" class="form-control" name="pass"
                                        placeholder="Isi Password Jika di Perlukan Ganti">
                                </div>
                                <div class="form-group">
                                    <label>Level</label>
                                    <input type="text" class="form-control" readonly value="<?= $user->level; ?>"
                                        name="level" required="required" placeholder="Level">
                                </div>
                                <div class="form-group">
                                    <label>Jenis Kelamin</label>
                                    <br />
                                    <input type="radio" name="jenkel" <?php if ($user->jenkel == 'Laki-Laki') {
                                                                            echo 'checked';
                                                                        } ?> value="Laki-Laki" required="required">
                                    Laki-Laki
                                    <br />
                                    <input type="radio" name="jenkel" <?php if ($user->jenkel == 'Perempuan') {
                                                                            echo 'checked';
                                                                        } ?> value="Perempuan" required="required">
                                    Perempuan
                                </div>
                                <?php if ($user->level == 'Pekerja') {?>
                                <div class="form-group">
                                    <label>Tarif/Jam</label>
                                    <input type="number" class="form-control" value="<?= $q->tarif; ?>" name="tarif"
                                        required="required" placeholder="Contoh: 50000">
                                </div>
                                <?php };?>
                                <div class="form-group">
                                    <label>Status</label>
                                    <br />
                                    <input type="radio" name="status" <?php if ($user->status == 'Aktif') {
                                                                            echo 'checked';
                                                                        } ?> value="Aktif" required="required">
                                    Aktif
                                    <br />
                                    <input type="radio" name="status" <?php if ($user->status == 'Non Aktif') {
                                                                            echo 'checked';
                                                                        } ?> value="Non Aktif" required="required">
                                    Non Aktif
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Telepon</label>
                                    <input id="uintTextBox" class="form-control" value="<?= $user->telepon; ?>"
                                        name="telepon" required="required" placeholder="Contoh : 089618173609">
                                </div>
                                <div class="form-group">
                                    <label>E-mail</label>
                                    <input type="email" value="<?= $user->email; ?>" readonly class="form-control"
                                        name="email" required="required" placeholder="Contoh : fauzan1892@codekop.com">
                                </div>
                                <div class="form-group">
                                    <label>Pas Foto</label>
                                    <input type="file" accept="image/*" name="gambar">

                                    <br />
                                    <img src="<?= base_url('./assets_style/image/' . $user->foto); ?>"
                                        class="img-responsive" alt="#" width="200px" height="200px">
                                </div>
                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea class="form-control" name="alamat"
                                        required="required"><?= $user->alamat; ?></textarea>
                                    <input type="hidden" class="form-control" value="<?= $user->id_user; ?>"
                                        name="id_user">
                                    <input type="hidden" class="form-control" value="<?= $user->foto; ?>" name="foto">
                                </div>
                                <?php if ($user->level == 'Pekerja') {?>
                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <textarea class="form-control" name="deskripsi"
                                        required="required"><?= $q->deskripsi; ?></textarea>
                                </div>
                                <?php };?>
                            </div>
                        </div>
                        <div class="pull-right">
                            <button type="submit" class="btn btn-md" style="background-color:#455173; color:white;">Edit
                                Data</button>
                            <?php echo "</form>" ?>
                            <a href="<?= base_url('user'); ?>" class="btn btn-md"
                                style="background-color:gray; color:white;">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>