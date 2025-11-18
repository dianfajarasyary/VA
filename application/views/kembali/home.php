<?php if (!defined('BASEPATH')) exit('No direct script acess allowed'); ?>
<?php
$bulan_tes = array(
    '01' => "Januari",
    '02' => "Februari",
    '03' => "Maret",
    '04' => "April",
    '05' => "Mei",
    '06' => "Juni",
    '07' => "Juli",
    '08' => "Agustus",
    '09' => "September",
    '10' => "Oktober",
    '11' => "November",
    '12' => "Desember"
);
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?= $title_web; ?>
        </h1>
        <ol class="breadcrumb">
            <li class="active"><i class="fa fa-file-text"></i>&nbsp; <?= $title_web; ?></li>
        </ol>
    </section>
    <section class="content">
        <?php if (!empty($this->session->flashdata())) {
            echo $this->session->flashdata('pesan');
        } ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <?php if ($this->session->userdata('level') == 'Pemilik') { ?>
                    <div class="box-header with-border">
                        <form action="<?= site_url('transaksi/filterlaporan') ?>" method="POST">
                            <div class="col-md-2">
                                <select class="form-control" name="bulan" required>
                                    <option value="">Pilih Bulan</option>
                                    <?php foreach ($bulan_tes as $x => $val) { ?>
                                    <option value="<?= $x ?>"><?= $val ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="form-control" name="tahun" required>
                                    <option value="">Pilih tahun</option>
                                    <?php $q = $this->db->query("SELECT YEAR(tgl_kembali) as tahun FROM tbl_sewa WHERE YEAR(tgl_kembali) IS NOT NULL AND YEAR(tgl_kembali)!=0 GROUP BY tahun")->result();
                                    foreach ($q as $tahun) { ?>
                                    <option value="<?= $tahun->tahun ?>"><?= $tahun->tahun ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </div>
                        </form>
                    </div>
                    <?php } ?>
                    <?php if ($this->session->userdata('level') == 'Customer') { ?>
                    <div class="box-header with-border">
                        <form action="<?= site_url('transaksi/filterlaporan') ?>" method="POST">
                            <div class="col-md-2">
                                <select class="form-control" name="bulan" required>
                                    <option value="">Pilih Bulan</option>
                                    <?php foreach ($bulan_tes as $x => $val) { ?>
                                    <option value="<?= $x ?>"><?= $val ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="form-control" name="tahun" required>
                                    <option value="">Pilih tahun</option>
                                    <?php $q = $this->db->query("SELECT YEAR(tgl_kembali) as tahun FROM tbl_sewa WHERE YEAR(tgl_kembali) IS NOT NULL AND YEAR(tgl_kembali)!=0 GROUP BY tahun")->result();
                                    foreach ($q as $tahun) { ?>
                                    <option value="<?= $tahun->tahun ?>"><?= $tahun->tahun ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </div>
                        </form>
                    </div>
                    <?php } ?>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered table-striped table" width="100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Lengkap</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Umur</th>
                                        <th>Total Job</th>
                                        <?php if ($this->session->userdata('level') == 'Pemilik') { ?>
                                        <th>Kategori</th>
                                        <?php } ?>
                                        <th>Tanggal Selesai</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($sewa->result_array() as $isi) {
                                        $sewa_id = $isi['sewa_id'];

                                        $tanggal_lahir = $isi['tgl_lahir'];
                                        $birthDate = new \DateTime($tanggal_lahir);
                                        $today = new \DateTime("today");
                                        if ($birthDate > $today) {
                                            return "0 tahun";
                                        }
                                        $y = $today->diff($birthDate)->y;
                                        $anggota = $isi['anggota_id_pekerja'];
                                        $total_job  = $this->db->query("SELECT count(sewa_id) as total FROM tbl_sewa where anggota_id_pekerja='$anggota'")->row();
                                        $kategori  = $this->db->query("SELECT nama_kategori FROM tbl_kategori JOIN tbl_pekerja ON tbl_pekerja.id_kategori=tbl_kategori.id_kategori where anggota_id='$anggota'")->row();
                                    ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?= $isi['nama']; ?></td>
                                        <td><?= $isi['jenkel']; ?></td>
                                        <td><?= $y; ?></td>
                                        <td><?= $total_job->total; ?></td>
                                        <?php if ($this->session->userdata('level') == 'Pemilik') { ?>
                                        <td><?= $kategori->nama_kategori; ?></td>
                                        <?php } ?>
                                        <td>
                                            <?php
                                                if ($isi['status_sewa'] == 'Dibatalkan') {
                                                    echo '<p style="color:red;">Dibatalkan</p>';
                                                } else {
                                                    if ($isi['tgl_kembali']  == '0') {
                                                        echo '<p style="color:red;">belum selesai kerja</p>';
                                                    } else {
                                                        echo $isi['tgl_kembali'];
                                                    }
                                                }
                                                ?>
                                        </td>
                                        <td>
                                            <?php if ($this->session->userdata('level') == 'Admin') { ?>
                                            <a href="<?= base_url('transaksi/detailsewa/' . $isi['sewa_id']); ?>"
                                                class="btn btn-primary btn-sm" title="detail sewa">
                                                <i class="fa fa-eye"></i></button></a>
                                            <a href="<?= base_url('transaksi/prosessewa?sewa_id=' . $isi['sewa_id']); ?>"
                                                onclick="return confirm('Anda yakin Peminjaman Ini akan dihapus ?');"
                                                class="btn btn-danger btn-sm" title="hapus sewa">
                                                <i class="fa fa-trash"></i></a>
                                            <?php } else { ?>
                                            <a href="<?= base_url('transaksi/detailsewa/' . $isi['sewa_id']); ?>"
                                                class="btn btn-primary btn-sm" title="detail sewa">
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
<?php if ($this->session->userdata('level') == 'Pemilik') { ?>
<script>
$(document).ready(function() {
    $('#example').DataTable({
        dom: 'Bfrtip',
        buttons: [{
            extend: 'print',
            exportOptions: {
                columns: [0, 1, 2, 3, 4, 5] //Your Column value those you want
            }
        }, ],

    });
});
</script>
<?php } ?>