<?php if (!defined('BASEPATH')) exit('No direct script acess allowed'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?= $title_web; ?>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('user'); ?>"><i class="fa fa-user"></i>&nbsp; Data User</a></li>
            <li class="active"><i class="fa fa-user-plus"></i>&nbsp; <?= $title_web; ?></li>
        </ol>
    </section>
    <section class="content">
        <?php if (!empty($this->session->flashdata())) {
            echo $this->session->flashdata('pesan');
        } ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header with-border">
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <?php echo form_open_multipart('user/add'); ?>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Nama Pengguna</label>
                                    <input type="text" class="form-control" autocomplete="off" name="nama"
                                        required="required" placeholder="Nama Pengguna">
                                </div>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" class="form-control" autocomplete="off" name="user"
                                        required="required" placeholder="Username">
                                </div>
                                <div class="form-group">
                                    <label>Tempat Lahir</label>
                                    <input type="text" class="form-control" name="lahir" required="required"
                                        placeholder="Contoh : Bekasi">
                                </div>
                                <div class="form-group">
                                    <label>Tanggal Lahir</label>
                                    <input type="date" class="form-control" name="tgl_lahir" required="required"
                                        placeholder="Contoh : 1999-05-18">
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" class="form-control" name="pass" required="required"
                                        placeholder="Password">
                                </div>
                                <div class="form-group">
                                    <label>Level</label>
                                    <input type="text" class="form-control" name="level" value="Pekerja" readonly>
                                </div>
                                <!-- <div class="form-group">
                                    <label>Level</label>
                                    <select name="level" class="form-control" required="required">
                                        <option value="Pekerja">Pekerja</option>
                                        <option value="Customer">Customer</option>
                                    </select>
                                </div> -->
                                <div class="form-group">
                                    <label>Kategori</label>
                                    <select name="kategori" class="form-control" required="required">
                                        <?php foreach ($kategori as $k) : ?>
                                        <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Tarif/Jam</label>
                                    <input type="number" class="form-control" name="tarif" required="required"
                                        placeholder="Contoh: 50000">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Jenis Kelamin</label>
                                    <br />
                                    <input type="radio" name="jenkel" value="Laki-Laki" required="required"> Laki-Laki
                                    <br />
                                    <input type="radio" name="jenkel" value="Perempuan" required="required"> Perempuan
                                </div>
                                <div class="form-group">
                                    <label>Telepon</label>
                                    <input id="uintTextBox" class="form-control" name="telepon" required="required"
                                        placeholder="Contoh : 089618173609">
                                </div>
                                <div class="form-group">
                                    <label>E-mail</label>
                                    <input type="email" class="form-control" name="email" required="required"
                                        placeholder="Contoh : fauzan1892@codekop.com">
                                </div>
                                <div class="form-group">
                                    <label>Pas Foto</label>
                                    <input type="file" accept="image/png,image/jpg,image/jpeg" name="gambar"
                                        required="required">
                                </div>
                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea class="form-control" name="alamat" required="required"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <textarea class="form-control" name="deskripsi" required="required"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="pull-right">
                            <button type="submit" class="btn btn-md"
                                style="background-color: #c33287;color:white;">Submit</button>
                            <?php echo "</form>" ?>
                            <a href="<?= base_url('user'); ?>" class="btn btn-md"
                                style="background-color: grey;color:white;">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>