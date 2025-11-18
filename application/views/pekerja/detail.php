<?php if (!defined('BASEPATH')) exit('No direct script acess allowed'); ?>
<?php
$idkat = $pekerja->id_kategori;
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?= $title_web; ?>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('data'); ?>"><i class="fa fa-user-circle"></i>&nbsp; Data Pekerja</a></li>
            <li class="active"><i class="fa fa-info"></i>&nbsp; <?= $title_web; ?></li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header with-border">
                        <!-- <h4><?= $pekerja->nama; ?></h4> -->
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table class="table table-striped table-bordered">
                            <tr>
                                <td>Nama Pekerja</td>
                                <td><?= $pekerja->nama; ?></td>
                            </tr>
                            <tr>
                                <td>Kategori</td>
                                <td><?= $pekerja->nama_kategori; ?></td>
                            </tr>
                            <tr>
                                <td>Data Penyewa</td>
                                <td>
                                    <a data-toggle="modal" data-target="#TableAnggota" class="btn btn-primary btn-xs"
                                        style="margin-left:1pc;">
                                        <i class="fa fa-sign-in"></i> Detail Sewa</a>
                                </td>
                            </tr>
                        </table>
                        <div class="pull-right" style="margin-top:10px">
                            <a href="<?= base_url('data'); ?>" class="btn btn-md"
                                style="background-color:gray; color:white;">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!--modal import -->
<div class="modal fade" id="TableAnggota">
    <div class="modal-dialog" style="width:70%">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"> Customer yang menyewa pekerja</h4>
            </div>
            <div id="modal_body" class="modal-body fileSelection1">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Jenkel</th>
                            <th>Telepon</th>
                            <th>Tgl Sewa</th>
                            <th>Lama Sewa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
						$no = 1;
						$anggota_id = $pekerja->anggota_id;
						$pin = $this->db->query("SELECT * FROM tbl_sewa 
                                                JOIN tbl_status_sewa ON tbl_status_sewa.id_status_sewa=tbl_sewa.id_status_sewa 
                                				JOIN tbl_status_pembayaran ON tbl_status_pembayaran.id_status_pembayaran=tbl_sewa.id_status_pembayaran    
                                                WHERE anggota_id_pekerja ='$anggota_id' AND status_sewa = 'Selesai'")->result_array();
                        foreach ($pin as $si) {
							$isi = $this->M_Admin->get_tableid_edit('tbl_user', 'anggota_id', $si['anggota_id']);
							if ($isi->level == 'Customer') {
						?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $isi->anggota_id; ?></td>
                            <td><?= $isi->nama; ?></td>
                            <td><?= $isi->jenkel; ?></td>
                            <td><?= $isi->telepon; ?></td>
                            <td><?= $si['tgl_sewa']; ?></td>
                            <td><?= $si['lama_sewa']; ?> Jam</td>
                        </tr>
                        <?php $no++;
							}
						} ?>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-right" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->