<?php if (!defined('BASEPATH')) exit('No direct script acess allowed'); ?>
<?php if ($this->session->userdata('level') == 'Admin') { ?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                <?= $title_web; ?>
            </h1>
            <ol class="breadcrumb">
                <li class="active"><i class="fa fa-tag"></i>&nbsp; <?= $title_web; ?></li>
            </ol>
        </section>
        <section class="content">
            <?php if (!empty($this->session->flashdata())) {
                echo $this->session->flashdata('pesan');
            } ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="box">
                                <div class="box-header with-border">
                                    <?php if (!empty($this->input->get('id'))) { ?>
                                        <h4> Edit Kategori</h4>
                                    <?php } else { ?>
                                        <h4> Tambah Kategori</h4>
                                    <?php } ?>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <?php if (!empty($this->input->get('id'))) { ?>
                                        <form method="post" action="<?= base_url('data/katproses'); ?>">
                                            <div class="form-group">
                                                <label for="">Nama Kategori</label>
                                                <input type="text" name="kategori" value="<?= $kat->nama_kategori; ?>" id="kategori" class="form-control" placeholder="Contoh : Pemrograman Web">
                                            </div>
                                            <input type="hidden" name="edit" value="<?= $kat->id_kategori; ?>">
                                            <button type="submit" class="btn btn-primary"><i class="fa fa-edit"></i> Edit
                                                Kategori</button>
                                        </form>
                                    <?php } else { ?>

                                        <form method="post" action="<?= base_url('data/katproses'); ?>">
                                            <div class="form-group">
                                                <label for="">Nama Kategori</label>
                                                <input type="text" name="kategori" id="kategori" class="form-control" placeholder="Contoh : Baby Sitter" required>
                                            </div>
                                            <input type="hidden" name="tambah" value="tambah">
                                            <button type="submit" class="btn btn_primary"> <i class="fa fa-plus"></i> Tambah
                                                Kategori</button>
                                        </form>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="box">
                                <div class="box-header with-border">
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table id="example1" class="table table-bordered table-striped table" width="100%">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Kategori</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no = 1;
                                                foreach ($kategori->result_array() as $isi) { ?>
                                                    <tr>
                                                        <td style="width:8%;"><?= $no; ?></td>
                                                        <td><?= $isi['nama_kategori']; ?></td>
                                                        <td style="width:15%;">
                                                            <a href="<?= base_url('data/kategori?id=' . $isi['id_kategori']); ?>"><button class="btn btn-success"><i class="fa fa-edit"></i></button></a>
                                                            <a href="<?= base_url('data/katproses?kat_id=' . $isi['id_kategori']); ?>" onclick="return confirm('Anda yakin Kategori ini akan dihapus ?');">
                                                                <button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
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
                </div>
            </div>
        </section>
    </div>
<?php } ?>

<?php if ($this->session->userdata('level') == 'Pemilik') { ?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                <?= $title_web; ?>
            </h1>
            <ol class="breadcrumb">
                <li class="active"><i class="fa fa-tag"></i>&nbsp; <?= $title_web; ?></li>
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
                            <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped table" width="100%">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kategori</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        foreach ($kategori->result_array() as $isi) { ?>
                                            <tr>
                                                <td><?= $no; ?></td>
                                                <td><?= $isi['nama_kategori']; ?></td>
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