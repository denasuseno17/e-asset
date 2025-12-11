<!-- Edited Dena Agus Suseno (071203:16.29) -->

<script type="text/javascript">
    var hn = '<?php echo base_url() ?>';
    var msg = $('#txtnik').val();

    $('document').ready(function() {
        get_data();
        $('#txtnik').change(function() {
            get_data();
        });
        $('#lokasi_kerja').change(function() {
            get_data();
        });
        $('#txtnama').change(function() {
            get_data();
        });
        $('#unit_kerja').change(function() {
            get_data();
        });
        $('#jabatan').change(function() {
            get_data();
        });
        $('#level').change(function() {
            get_data();
        });
        $('#status').change(function() {
            get_data();
        });
        $('#gender').change(function() {
            get_data();
        });
        $('#jenjang').change(function() {
            get_data();
        });
        $('#tahun_masuk').change(function() {
            get_data();
        });
    });

    function get_data() {
        txtnik = $('#txtnik').val();
        unit_kerja = $('select#unit_kerja').val();
        lokasi_kerja = $('select#lokasi_kerja').val();
        txtnama = $('#txtnama').val();
        jabatan = $('select#jabatan').val();
        level = $('select#level').val();
        status = $('select#status').val();
        gender = $('select#gender').val();
        jenjang = $('select#jenjang').val();
        tahun_masuk = $('select#tahun_masuk').val();
        $("#content_table").html("<center><img src='" + hn + "images/loading.gif'></center>");
        $.post(hn + 'pegawai/get_data', {txtnik: txtnik, unit_kerja: unit_kerja, lokasi_kerja: lokasi_kerja, txtnama: txtnama, jabatan: jabatan, level: level, status: status, gender: gender, jenjang: jenjang, tahun_masuk: tahun_masuk}, function(data) {
            $("#content_table").html(data);
            $('#pp').pagination({
                pageNumber: 1,
                total: $('#recNum').val(),
                pageList: [10],
                showPageList: false
            });
        });
    }

    $(function() {
        $('#pp').pagination({
            total: $('#recNum').val(),
            pageList: [10],
            showPageList: true,
            onSelectPage: function(pageNumber, pageSize) {
                $('#pp').pagination({loading: true});
                var txtnik = $('#txtnik').val();
                $.post(hn + 'pegawai/get_data/ #content_table', {txtnik: txtnik, unit_kerja: unit_kerja, lokasi_kerja: lokasi_kerja, txtnama: txtnama, jabatan: jabatan, level: level, status: status, gender: gender, jenjang: jenjang, tahun_masuk: tahun_masuk, pageNumber: pageNumber}, function(data) {
                    $("#content_table").html(data);
                });
                $('#pp').pagination({loading: false});
            }
        });
    });
</script>
<script type="text/javascript">
    $('document').ready(function() {
        $("#select_cetak").hover(function() {
            $("#select_cetak").css("background-color", "#D6D6FF");
            query = $("#cetak1").val();
            $("#query_paper").val(query);
        });
    });
</script>



<?php
$adding_data = $this->session->userdata('adding_data');
$approval_data = $this->session->userdata('approval_data');
?>


<?php
$grup_id = $this->session->userdata('kd_roles');
?>

<div class="inner_content">
    <div class="user_bar">
        <div class="row-fluid">

            <div class="float_left">
                <h4><span><i class="icon-user"></i> Profil Pegawai</span></h4>
            </div>

        </div>
    </div>
    <div class="widgets_area">
        <div class="row-fluid">
            <div class="span6">
                <!-- <div class="well green2">
                    <div class="well-header">
                        <h5>DATA PROFIL PEGAWAI</h5>
                    </div> -->

                <div class="well-content no-search">
                    <div class="table_options top_options">
                        <div class="pull-left">
                            <?php
                            if ($grup_id == '4' || $grup_id == '14') {
                                $adding_data = 'y';
                            }
                            if ($adding_data == 'y') {
                                ?>
                                <div class="btn-group">
                                    <a href="<?php echo base_url(); ?>pegawai/add_employee_manual" class="btn yellow"><i class="icon-plus"></i> Tambah  Data Pegawai</a>    		       
                                </div>
                                <?php
                            }
                            if ($adding_data == 'y') {
                                ?>
                                <div class="btn-group">
                                    <a href="<?php echo base_url(); ?>pegawai/employee_seleksi" class="btn yellow "><i class="icon-plus"></i> Tambah Dari Seleksi Pegawai</a>
                                </div>    		       
                                <?php
                            }
                            if ($approve) {
                                ?>
                                <div class="btn-group">
                                    <a href="<?php echo base_url(); ?>pegawai/load_approval" class="btn yellow"><i class="icon-check"></i> Approval</a>
                                </div>
                                <?php
                            }
                            ?>
                            <div class="btn-group">
                                <a href="<?php echo base_url(); ?>pegawai/load_approval" class="btn yellow"><i class="icon-check"></i> Approval Penempatan Pegawa</a>
                            </div>


                        </div>

                        <!--<div class="span6"> -->
                        <div class="pull-right">
                            <div class="btn-group">	
                                <form name="formexport" id="formexport"  target="_blank" method="post" action="<?php echo base_url() . 'pegawai/cetak_paper' ?>" style="width:150px;">
                                    <div align="right">
                                        <table class="export">
                                            <tr>
                                                <td>
                                                    <select class="chosen" name="select_cetak" id="select_cetak" onChange="submit()">
                                                        <option>-Pilih Cetak Laporan-</option>
                                                        <option>Excel</option>
                                                        <option>Pdf</option>
                                                        <option>Konsolidasi</option>
                                                    </select>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <input type="hidden" name="query_paper" id="query_paper" >
                                </form>
                            </div>        
                        </div>
                        <!--</div> -->

                    </div>

                    <?php if ($adding_data == 'y') { ?>
                        <form name="form1" method="post" action="<?php echo base_url() . "pegawai/index" ?>">
                            <table data-filter="#filter" class="table filter_table">
                                <tr>
                                    <td>
                                        <div class="form_row span4">
                                            <label class="field_name">NIP</label>
                                            <div class="field">
                                                <input class="span7" name="txtnik" type="text" id="txtnik">
                                            </div>
                                        </div>

                                        <div class="form_row span4">
                                            <label class="field_name">Nama</label>
                                            <div class="field">
                                                <input class="span10" name="txtnama" type="text" id="txtnama">
                                            </div>
                                        </div>

                                        <div class="form_row span4">
                                            <label class="field_name">Jabatan</label>
                                            <div class="field">
                                                <?php echo form_dropdown('jabatan', $jabatan, '', 'id="jabatan"'); ?>												
                                            </div>
                                        </div>					
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form_row span4">
                                            <label class="field_name">Level</label>
                                            <div class="field">
                                                <?php echo form_dropdown('level', $level, '', 'id="level"'); ?>	
                                            </div>
                                        </div>

                                        <div class="form_row span4">
                                            <label class="field_name">Lokasi</label>
                                            <div class="field">
                                                <?php echo form_dropdown('lokasi_kerja', $combo_lokasi, '', 'id="lokasi_kerja"'); ?>
                                            </div>
                                        </div>
                                        <div class="form_row span4">
                                            <label class="field_name">Unit</label>
                                            <div class="field">
                                                <?php echo form_dropdown('unit_kerja', $combo_unit_kerja, '', 'id="unit_kerja"'); ?>
                                            </div>
                                        </div>					
                                    </td>
                                </tr>				

                                <tr>
                                    <td>
                                        <div class="form_row span4">
                                            <label class="field_name">Pendidikan</label>
                                            <div class="field">
                                                <?php echo form_dropdown('jenjang', $combo_jenjang, '', 'id="jenjang"'); ?>
                                            </div>
                                        </div>
                                        <div class="form_row span4">
                                            <label class="field_name">Gender</label>
                                            <div class="field">
                                                <?php echo form_dropdown('gender', array('' => '-Semua Gender-', 'Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan'), '', 'id="gender"'); ?>
                                            </div>
                                        </div>
                                        <div class="form_row span4">
                                            <label class="field_name">Status</label>
                                            <div class="field">
                                                <?php echo form_dropdown('status', array('' => '-Semua Status-', 'Pegawai Tetap' => 'Pegawai Tetap', 'Pegawai Kontrak' => 'Pegawai Kontrak'), '', 'id="status"'); ?>
                                            </div>
                                        </div>					
                                    </td>
                                </tr>				
                            </table>
                        </form>
                    <?php } ?>

                    <div id="content_table"></div>
                    <div id="pp"></div>

                </div>
                <!-- </div> -->
            </div>
        </div>
    </div>
</div>