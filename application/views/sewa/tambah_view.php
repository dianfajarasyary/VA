<?php if (!defined('BASEPATH')) exit('No direct script acess allowed'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            </i> <?= $title_web; ?>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('dashboard'); ?>"><i class="fa fa-dashboard"></i>&nbsp; Dashboard</a></li>
            <li class="active"><i class="fa fa-plus"></i>&nbsp; <?= $title_web; ?></li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <form action="<?php echo base_url('transaksi/prosessewa'); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php
                            $d = $this->db->query("SELECT * FROM tbl_user WHERE id_user='$idbo'")->row(); ?>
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
                                                <input type="text" name="nosewa" value="<?= $nop; ?>" readonly
                                                    class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Tgl Sewa</td>
                                            <td>:</td>
                                            <td>
                                                <input type="date" value="<?= date('Y-m-d'); ?>" name="tgl"
                                                    class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Jam Mulai Sewa</td>
                                            <td>:</td>
                                            <td>
                                                <input type="time" min="09:00" max="16:00" name="jam"
                                                    class="form-control">
                                                <small>Jam sewa mulai 09:00 hingga 16:00</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>ID Anggota</td>
                                            <td>:</td>
                                            <td>
                                                <input type="text" class="form-control" required readonly
                                                    name="anggota_id" type="text" value="<?php echo $d->anggota_id; ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Lama Peminjaman (/Jam)</td>
                                            <td>:</td>
                                            <td>
                                                <select name="lama" id="lama" class="form-control" required>
                                                    <option value="">Pilih</option>
                                                    <option value="4">4 Jam</option>
                                                    <option value="8">8 Jam</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Metode Pembayaran</td>
                                            <td>:</td>
                                            <td>
                                                <input type="radio" id="cash" name="metode_pembayaran" value="Cash"
                                                    required>
                                                <label for="cash">Cash</label> &nbsp
                                                <input type="radio" id="transfer" name="metode_pembayaran"
                                                    value="Transfer">
                                                <label for="transfer">Transfer</label>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-sm-7">
                                    <table class="table table-striped">
                                        <tr style="background:darkblue">
                                            <td colspan="3" style="color:white">Sewa Pekerja</td>
                                        </tr>
                                        <tr>
                                            <td>Kode Anggota</td>
                                            <td>:</td>
                                            <td>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" autocomplete="off"
                                                        name="pekerja_id" id="pekerja-search"
                                                        placeholder="Contoh ID Anggota : AG001" type="text" value="">
                                                    <span class="input-group-btn">
                                                        <a data-toggle="modal" data-target="#TablePekerja"
                                                            class="btn btn-primary"><i class="fa fa-search"></i></a>
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Data Pekerja</td>
                                            <td>:</td>
                                            <td>
                                                <div id="result_tunggu_pekerja">
                                                    <p style="color:red">* Belum Ada Hasil</p>
                                                </div>
                                                <div id="result_pekerja"></div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="pull-right">
                                <input type="hidden" name="tambah" value="tambah">
                                <button type="submit" class="btn btn-primary btn-md">Submit</button>
                        </form>
                        <a href="<?= base_url('transaksi'); ?>" class="btn btn-danger btn-md">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
</div>
</section>
</div>
<!--modal import -->
<div class="modal fade" id="TablePekerja">
    <div class="modal-dialog" style="width:80%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Add Pekerja</h4>
            </div>
            <div id="modal_body" class="modal-body fileSelection1">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pekerja</th>
                            <th>Disewa</th>
                            <th>Tanggal Masuk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($pekerja->result_array() as $isi) { ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $isi['nama']; ?></td>
                            <td>
                                <?php
                                    $id = $isi['anggota_id'];
                                    $dd = $this->db->query("SELECT * FROM tbl_sewa WHERE anggota_id_pekerja= '$id'");

                                    if ($dd->num_rows() > 0) {
                                        echo $dd->num_rows();
                                    } else {
                                        echo '0';
                                    }
                                    ?>
                            </td>
                            <td><?= date("d-M-Y", strtotime($isi['tgl_bergabung'])); ?></td>
                            <td style="width:17%">
                                <button class="btn btn-primary" id="Select_File2" data_id="<?= $isi['anggota_id']; ?>">
                                    <i class="fa fa-check"> </i> Pilih
                                </button>
                                <a href="<?= base_url('data/pekerjadetail/' . $isi['anggota_id']); ?>" target="_blank">
                                    <button class="btn btn-success"><i class="fa fa-sign-in"></i> Detail</button></a>
                            </td>
                        </tr>
                        <?php $no++;
                        } ?>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline pull-left" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<script>
$(".fileSelection1 #Select_File2").click(function(e) {
    document.getElementsByName('pekerja_id')[0].value = $(this).attr("data_id");
    $('#TablePekerja').modal('hide');
    var lama = $('#lama').val();
    var kode_pekerja = $(this).attr("data_id");
    $.ajax({
        type: "POST",
        url: "<?php echo base_url('transaksi/pekerja'); ?>",
        data: {
            kode_pekerja: kode_pekerja,
            lama: lama
        },
        beforeSend: function() {
            $("#result_pekerja").html("");
            $("#result_tunggu_pekerja").html(
                '<p style="color:green"><blink>tunggu sebentar</blink></p>');
        },
        success: function(html) {
            $("#result_pekerja").load("<?= base_url('transaksi/pekerja_list/');?>" + lama);
            $("#result_tunggu_pekerja").html('');
        }
    });
});
</script>

<script>
// AJAX call for autocomplete 
$(document).ready(function() {
    $("#pekerja-search").keyup(function() {
        var kode_pekerja = $(this).val();
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('transaksi/pekerja'); ?>",
            data: {
                kode_pekerja: kode_pekerja
            },
            beforeSend: function() {
                $("#result_tunggu_pekerja").html(
                    '<p style="color:green"><blink>tunggu sebentar</blink></p>');
            },
            success: function(html) {
                $("#result_pekerja").load("<?= base_url('transaksi/pekerja_list'); ?>");
                $("#result_tunggu_pekerja").html('');
            }
        });
    });
});
</script>
<!--modal import -->
<div class="modal fade" id="TableAnggota">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Add Anggota</h4>
            </div>
            <div id="modal_body" class="modal-body fileSelection1">
                <table id="example3" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Jenkel</th>
                            <th>Telepon</th>
                            <th>Level</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($user as $isi) {
                            if ($isi['level'] == 'Customer') {
                        ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $isi['anggota_id']; ?></td>
                            <td><?= $isi['nama']; ?></td>
                            <td><?= $isi['jenkel']; ?></td>
                            <td><?= $isi['telepon']; ?></td>
                            <td><?= $isi['level']; ?></td>
                            <td style="width:20%;">
                                <button class="btn btn-primary" id="Select_File1" data_id="<?= $isi['anggota_id']; ?>">
                                    <i class="fa fa-check"> </i> Pilih
                                </button>
                            </td>
                        </tr>
                        <?php $no++;
                            }
                        } ?>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline pull-left" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<script>
$(".fileSelection1 #Select_File1").click(function(e) {
    document.getElementsByName('anggota_id')[0].value = $(this).attr("data_id");
    $('#TableAnggota').modal('hide');
    $.ajax({
        type: "POST",
        url: "<?php echo base_url('transaksi/result'); ?>",
        data: 'kode_anggota=' + $(this).attr("data_id"),
        beforeSend: function() {
            $("#result").html("");
            $("#result_tunggu").html('<p style="color:green"><blink>tunggu sebentar</blink></p>');
        },
        success: function(html) {
            $("#result").html(html);
            $("#result_tunggu").html('');
        }
    });
});
</script>

<script>
// AJAX call for autocomplete 
$(document).ready(function() {
    $("#search-box").keyup(function() {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('transaksi/result'); ?>",
            data: 'kode_anggota=' + $(this).val(),
            beforeSend: function() {
                $("#result").html("");
                $("#result_tunggu").html(
                    '<p style="color:green"><blink>tunggu sebentar</blink></p>');
            },
            success: function(html) {
                $("#result").html(html);
                $("#result_tunggu").html('');
            }
        });
    });
});
</script>