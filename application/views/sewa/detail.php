<?php if (!defined('BASEPATH')) exit('No direct script acess allowed'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?= $title_web; ?>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('transaksi'); ?>"><i class="fa fa-bell"></i>&nbsp; Data Sewa</a></li>
            <li class="active"><i class="fa fa-edit"></i>&nbsp; <?= $title_web; ?></li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header with-border">
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <?php if (!empty($this->session->flashdata())) {
                            echo $this->session->flashdata('pesan');
                        } ?>
                        <div class="row">
                            <div class="col-sm-5">
                                <table class="table table-striped">
                                    <tr style="background:darkblue">
                                        <td colspan="3" style="color:white">Data Transaksi</td>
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
                                    <tr>
                                        <td>Jam Mulai Sewa</td>
                                        <td>:</td>
                                        <td>
                                            <?= $sewa->jam_mulai; ?>
                                        </td>
                                    </tr>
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
                                    <?php
                                    $rekening = $this->db->query("SELECT rekening FROM tbl_user where level='Pemilik'");
                                    $total_bayar = $this->db->query("SELECT sum(total_bayar) as total_bayar FROM tbl_sewa where sewa_id='$sewa->sewa_id'")->row()->total_bayar;
                                    $total = "Rp " . number_format($total_bayar, 2, ',', '.');
                                    if ($sewa->metode_pembayaran == 'Transfer') { ?>
                                        <tr>
                                            <td>Keterangan</td>
                                            <td>:</td>
                                            <td>
                                                Silahkan transfer sejumlah <b><?= $total ?></b> ke Rekening
                                                <b><?= $rekening->row()->rekening ?></b><br>
                                                Jika sudah transfer, silahkan <b>upload</b> bukti transfer.
                                            </td>
                                        </tr>
                                    <?php } else { ?>
                                        <tr>
                                            <td>Keterangan</td>
                                            <td>:</td>
                                            <td>
                                                Silahkan lakukan pembayaran Secara Cash sejumlah <?= $total ?> kepada Pekerja
                                                setelah semua pekerjaan selesai.
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            </div>
                            <div class="col-sm-7">
                                <table class="table table-striped">
                                    <tr style="background:darkblue">
                                        <td colspan="3" style="color:white">Sewa Pekerja</td>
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
                                            if ($sewa->status_sewa == 'Dibatalkan') {
                                                echo '<p style="color:red;">Dibatalkan</p>';
                                            } else {
                                                if ($sewa->tgl_kembali == '0') {
                                                    echo '<p style="color:red;">belum selesai kerja</p>';
                                                } else {
                                                    echo $sewa->tgl_kembali;
                                                }
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Data Pekerja</td>
                                        <td>:</td>
                                        <td>
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>ID Anggota</th>
                                                        <th>Nama Pekerja</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $no = 1;

                                                    $qw = $this->db->query("SELECT anggota_id_pekerja, nama from tbl_sewa as s join tbl_user as u on u.anggota_id=s.anggota_id_pekerja WHERE s.sewa_id='" . $sewa->sewa_id . "'")->result();
                                                    foreach ($qw as $isi) {
                                                    ?>
                                                        <tr>
                                                            <td><?= $no; ?></td>
                                                            <td><?= $isi->anggota_id_pekerja; ?></td>
                                                            <td><?= $isi->nama ?></td>
                                                        </tr>
                                                    <?php $no++;
                                                    } ?>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    <?php $q = $this->db->query("SELECT saran, metode_pembayaran, kritik, rating FROM tbl_sewa JOIN tbl_rating ON tbl_rating.id_rating = tbl_sewa.id_rating WHERE sewa_id = '$sewa->sewa_id'")->result_array(); ?>
                                    <?php
                                    if (count($q) > 0) {
                                        foreach ($q as $x) { ?>
                                            <tr>
                                                <td>Rating Pekerja</td>
                                                <td>:</td>
                                                <td>
                                                    <?= $x['rating'] ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Kritik</td>
                                                <td>:</td>
                                                <td>
                                                    <?= $x['kritik']; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Saran</td>
                                                <td>:</td>
                                                <td>
                                                    <?= $x['saran']; ?>
                                                </td>
                                            </tr>

                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td>Rating Pekerja</td>
                                            <td>:</td>
                                            <td>-</td>
                                        </tr>
                                        <tr>
                                            <td>Kritik</td>
                                            <td>:</td>
                                            <td>-</td>
                                        </tr>
                                        <tr>
                                            <td>Saran</td>
                                            <td>:</td>
                                            <td>-</td>
                                        </tr>

                                    <?php } ?>
                                    <?php
                                    if ($this->session->userdata('level') == 'Admin') {
                                        $status_pembayaran = $this->db->query("SELECT * FROM tbl_status_pembayaran")->result_array();
                                        $status_sewa = $this->db->query("SELECT * FROM tbl_status_sewa")->result_array();

                                    ?>
                                        <form method="post" id="frm" action="<?= site_url('transaksi/update_sewa') ?>">
                                            <tr>
                                                <td>Status Pembayaran</td>
                                                <td>:</td>
                                                <td>
                                                    <select class="form-control" name="id_status_pembayaran">
                                                        <?php foreach ($status_pembayaran as $pemb) { ?>
                                                            <option value="<?= $pemb['id_status_pembayaran'] ?>" <?php echo ($pemb['id_status_pembayaran'] == $sewa->id_status_pembayaran) ? 'selected' : ''; ?>>
                                                                <?= $pemb['status_pembayaran'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Status Sewa</td>
                                                <td>:</td>
                                                <td>
                                                    <select class="form-control" name="id_status_sewa">
                                                        <?php
                                                        foreach ($status_sewa as $sw) {
                                                        ?>
                                                            <option value="<?= $sw['id_status_sewa'] ?>" <?php echo ($sw['id_status_sewa'] == $sewa->id_status_sewa) ? 'selected' : ''; ?>>
                                                                <?= $sw['status_sewa'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Keterangan</td>
                                                <td>:</td>
                                                <td><input type="text" name="keterangan_pembayaran" class="form-control" value="<?= $sewa->keterangan_pembayaran ?>" /></td>
                                                <input type="hidden" name="sewa_id" class="form-control" value="<?= $sewa->sewa_id ?>" />
                                            </tr>
                                            <tr>
                                                <td>Bukti Pembayaran</td>
                                                <td>:</td>
                                                <?php 
                                                if (!empty($sewa->bukti_bayar)) { ?>
                                                    <td><a href="<?= base_url() ?>assets_style/image/buktitransfer/<?= $sewa->bukti_bayar ?>" target="_blank"><b>Lihat Bukti</b></a>
                                                    </td>
                                                <?php } else { ?>
                                                    <td>-</td>
                                                <?php } ?>
                                            </tr>
                                        </form>
                                    <?php } else { ?>
                                        <tr>
                                            <td>Status Pembayaran</td>
                                            <td>:</td>
                                            <td><?= $sewa->status_pembayaran ?></td>
                                        </tr>
                                        <tr>
                                            <td>Keterangan</td>
                                            <td>:</td>
                                            <td><?= $sewa->keterangan_pembayaran ?></td>
                                        </tr>
                                        <?php if ($sewa->metode_pembayaran == 'Cash') { ?>
                                            <tr>
                                                <td>Metode Pembayaran</td>
                                                <td>:</td>
                                                <td><?= $sewa->metode_pembayaran ?></td>
                                            </tr>
                                        <?php } elseif ($sewa->metode_pembayaran == 'Transfer' and ($sewa->status_pembayaran == 'Belum Dibayar' or $sewa->status_pembayaran == 'Gagal')) { ?>
                                            <tr>
                                                <td>Metode Pembayaran</td>
                                                <td>:</td>
                                                <td><?= $sewa->metode_pembayaran ?></td>
                                            </tr>
                                            <form enctype="multipart/form-data" class="form-control" action="<?= site_url('transaksi/uploadbukti/') ?>" method="post">
                                                <tr>
                                                    <td>Upload Bukti Transfer</td>
                                                    <td>: <input type="hidden" class="form-control" value="<?= $sewa->sewa_id ?>" name="id_sewa"></td>
                                                    <td><input type="file" class="form-control" accept="image/png,image/jpg,image/jpeg" required name="bukti"></td>
                                                </tr>

                                            <?php } ?>
                                        <?php } ?>
                                </table>
                            </div>
                        </div>
                        <div class="pull-right">
                            <?php if ($this->session->userdata('level') == 'Admin') { ?>
                                <button type="submit" id="submit" class="btn btn-primary btn-md">Simpan</button>
                            <?php } elseif (($this->session->userdata('level') == 'Customer') and $sewa->metode_pembayaran == 'Transfer' and ($sewa->status_pembayaran == 'Belum Dibayar' or $sewa->status_pembayaran == 'Gagal')) { ?>
                                <button type="submit" class="btn btn-primary btn-md">Upload Bukti</button>
                            <?php } ?>
                            </form>
                            <?php if ($sewa->tgl_kembali != 0) { ?>
                                <a href="<?= base_url('transaksi/buktikembali/?sewa=' . $sewa->sewa_id); ?>" target="_blank" class="btn btn-primary btn-md">Cetak Bukti</a>
                            <?php } ?>
                            <a href="<?= base_url('transaksi'); ?>" class="btn btn-md" style="background-color:gray; color:white;">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    $(document).ready(function() {
        $(function() {
            $('#submit').click(function(e) {
                e.preventDefault();
                $("#frm").submit();
            });

        });
    });
</script>