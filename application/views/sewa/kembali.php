<?php if (!defined('BASEPATH')) exit('No direct script acess allowed'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            </i> <?= $title_web; ?>
        </h1>
        <ol class="breadcrumb">
            <li class="active"><i class="fa fa-file-text"></i>&nbsp; <?= $title_web; ?></li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-warning">
                    <div class="box-header with-border">
                        <?php if (!empty($this->input->get('id'))) { ?>
                        <h4> Simpan</h4>
                        <?php } ?>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="row">
                            <div class="col-sm-5">
                                <table class="table table-striped">
                                    <tr style="background:aqua">
                                        <td colspan="3">Data Transaksi</td>
                                    </tr>
                                    <tr>
                                        <td>No Sewa</td>
                                        <td>:</td>
                                        <td>
                                            <?= $sewa->sewa_id; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Tgl Sewa</td>
                                        <td>:</td>
                                        <td>
                                            <?= $sewa->tgl_sewa; ?>
                                        </td>
                                    </tr>
                                    <!-- <tr>
                                        <td>Tgl pengembalian</td>
                                        <td>:</td>
                                        <td>
                                            <?= $sewa->tgl_balik; ?>
                                        </td>
                                    </tr> -->
                                    <tr>
                                        <td>ID Anggota</td>
                                        <td>:</td>
                                        <td>
                                            <?= $sewa->anggota_id; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Biodata</td>
                                        <td>:</td>
                                        <td>
                                            <?php
											$user = $this->M_Admin->get_tableid_edit('tbl_user', 'anggota_id', $sewa->anggota_id);
											error_reporting(0);
											if ($user->nama != null) {
												echo '<table class="table table-striped">
															<tr>
																<td>Nama Anggota</td>
																<td>:</td>
																<td>' . $user->nama . '</td>
															</tr>
															<tr>
																<td>Telepon</td>
																<td>:</td>
																<td>' . $user->telepon . '</td>
															</tr>
															<tr>
																<td>E-mail</td>
																<td>:</td>
																<td>' . $user->email . '</td>
															</tr>
															<tr>
																<td>Alamat</td>
																<td>:</td>
																<td>' . $user->alamat . '</td>
															</tr>
															<tr>
																<td>Level</td>
																<td>:</td>
																<td>' . $user->level . '</td>
															</tr>
														</table>';
											} else {
												echo 'Anggota Tidak Ditemukan !';
											}
											?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Lama Sewa</td>
                                        <td>:</td>
                                        <td>
                                            <?= $sewa->lama_sewa; ?> Jam
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-sm-7">
                                <table class="table table-striped">
                                    <tr style="background:aqua">
                                        <td colspan="3">Sewa Pekerja</td>
                                    </tr>
                                    <tr>
                                        <td>Status</td>
                                        <td>:</td>
                                        <td>
                                            <?= $sewa->status_sewa; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Tgl Kembali</td>
                                        <td>:</td>
                                        <td>
                                            <?php
											if ($sewa->tgl_kembali == '0') {
												echo '<p style="color:red;">belum dikembalikan</p>';
											} else {
												echo $sewa->tgl_kembali;
											}

											?>
                                        </td>
                                    </tr>
                                    <!-- <tr>
                                        <td>Kode Anggota</td>
                                        <td>:</td>
                                        <td>
                                            <?php
											$pin = $this->M_Admin->get_tableid('tbl_sewa', 'sewa_id', $sewa->sewa_id);
											$no = 1;
											foreach ($pin as $isi) {
												$pekerja = $this->M_Admin->get_tableid_edit('tbl_pekerja', 'anggota_id', $isi['anggota_id']);
												echo $no . '. ' . $isi['anggota_id_pekerja'] . '<br/>';
												$no++;
											}

											?>
                                        </td>
                                    </tr> -->
                                    <tr>
                                        <td>Data Pekerja</td>
                                        <td>:</td>
                                        <td>
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Kode Anggota</th>
                                                        <th>Nama Pekerja</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
													$no = 1;
													foreach ($pin as $isi) {
														//$pekerja = $this->M_Admin->get_tableid_edit('tbl_pekerja', 'anggota_id', $isi['anggota_id']);
                                                        $q = $this->db->query("SELECT nama FROM tbl_user as u right join tbl_pekerja as p on u.anggota_id=p.anggota_id WHERE p.anggota_id='".$isi['anggota_id_pekerja']."'")->row();
													?>
                                                    <tr>
                                                        <td><?= $no; ?></td>
                                                        <td><?= $isi['anggota_id_pekerja']; ?></td>
                                                        <td><?= $q->nama; ?></td>
                                                    </tr>
                                                    <?php $no++;
													} ?>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="pull-right">
                            <a data-toggle="modal" data-target="#TableKembali" class="btn btn-warning btn-md"
                                style="margin-left:1pc;">
                                <i class="fa fa-sign-in"></i> Kembalikan</a>
                            <a href="<?= base_url('transaksi'); ?>" class="btn btn-danger btn-md">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!--modal import -->
<div class="modal fade" id="TableKembali">
    <div class="modal-dialog" style="width:70%">
        <div class="modal-content">
            <form action="<?=site_url()?>transaksi/prosessewa" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"> Pengembalian Pekerja</h4>
                </div>
                <div id="modal_body" class="modal-body fileSelection1">
                    <table class="table table-striped">
                        <tr style="background:aqua">
                            <td colspan="3">Data Sewa Pekerja</td>
                        </tr>
                        <tr>
                            <td>No Sewa</td>
                            <td>:</td>
                            <td>
                                <?= $sewa->sewa_id; ?>
                            </td>
                        </tr>
                        <tr>
                            <td>Tgl Sewa</td>
                            <td>:</td>
                            <td>
                                <?= $sewa->tgl_sewa; ?>
                            </td>
                        </tr>
                        <!-- <tr>
                            <td>Tgl pengembalian</td>
                            <td>:</td>
                            <td>
                                <?= $sewa->tgl_balik; ?>
                            </td>
                        </tr> -->
                        <tr>
                            <td>ID Anggota</td>
                            <td>:</td>
                            <td>
                                <?= $sewa->anggota_id; ?>
                                <?php
								$user = $this->M_Admin->get_tableid_edit('tbl_user', 'anggota_id', $sewa->anggota_id);
								error_reporting(0);
								if ($user->nama != null) {
									echo ' ( ' . $user->nama . ' )';
								}
								?>
                            </td>
                        </tr>
                        <tr>
                            <td>Lama Sewa</td>
                            <td>:</td>
                            <td>
                                <?= $sewa->lama_sewa; ?> Jam
                            </td>
                        </tr>
                        <tr>
                            <td>Tanggal Pengembalian</td>
                            <td>:</td>
                            <td>
                                <?= date('Y-m-d'); ?> ( Sekarang )
                            </td>
                        </tr>
                        <!-- <tr>
                            <td>Terlewat Masa Pengembalian</td>
                            <td>:</td>
                            <td>
                                <?php

								$date1 = date('Ymd');
								$date2 = preg_replace('/[^0-9]/', '', $sewa->tgl_balik);
								$diff = $date1 - $date2;
								if ($diff > 0) {
									echo abs($diff);
								} else {
									echo '0';
								}
								?> Jam
                            </td>
                        </tr> -->
                        <tr>
                            <td>Detail Pekerja</td>
                            <td>:</td>
                            <td>
                                <?php
								$pin = $this->M_Admin->get_tableid('tbl_sewa', 'sewa_id', $sewa->sewa_id);
								$no = 1;
								foreach ($pin as $isi) {
                                    $qq = $this->db->query("SELECT nama FROM tbl_user as u right join tbl_pekerja as p on u.anggota_id=p.anggota_id WHERE p.anggota_id='".$isi['anggota_id_pekerja']."'")->row();
									$pekerja = $this->M_Admin->get_tableid_edit('tbl_pekerja', 'anggota_id', $isi['anggota_id']);
									echo $no . '. ' . $qq->nama . ' ( ' . $pekerja->title . ' )<br/>';
									$no++;
								}

								?>
                            </td>
                        </tr>
                        <tr>
                            <td>Rating</td>
                            <td>:</td>
                            <td>
                                <select name="rating" class="form-control" required>
                                    <option value="" selected>Pilih</option>
                                    <?php foreach($rating as $k){?>
                                    <option value="<?=$k['id_rating']?>"><?=$k['rating']?></option>
                                    <?php }?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Kritik</td>
                            <td>:</td>
                            <td><textarea name="kritik" rows="4" cols="90" required></textarea></td>
                        </tr>
                        <tr>
                            <td>Saran</td>
                            <td>:</td>
                            <td><textarea name="saran" rows="4" cols="90" required></textarea></td>
                        </tr>
                        <?php if($sewa->metode_pembayaran=='Cash'){ ?>
                        <tr>
                            <td>Upload Bukti Bayar</td>
                            <td>:</td>
                            <td><input type="file" accept="image/png,image/jpg,image/jpeg" name="bukti_bayar" class="form-control" required></td>
                        </tr>
                        <?php }?>
                    </table>
                </div>
                <div class="modal-footer">
                    <div class="pull-right">
                        <input type="hidden" class="form-control" name="email" value="<?= $user->email ?>">
                        <input type="hidden" class="form-control" name="id_sewa" value="<?= $sewa->sewa_id ?>">
                        <input type="hidden" class="form-control" name="kembali" value="kembali">
                        <button class="btn btn-warning" type="submit"> Proses Pengembalian</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
                <input type="hidden" name="anggota_id_pekerja" value="<?=$isi['anggota_id_pekerja']?>">
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<style>
.simpan {
    position: relative;
    margin-left: 475px;
    margin-bottom: 10px;
}
</style>