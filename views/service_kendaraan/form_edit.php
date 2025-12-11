<div class="row-fluid">
    <div class="box-title">
        <?php echo (isset($title)) ? $title : 'Untitle'; ?>
    </div>
    <div class="box-content">
        <?php
        $hidden_form = array('id' => !empty($id) ? $id : '');
        echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal'), $hidden_form);
        ?>
        <div class="control-group" style="display: none;">
            <label for="select" class="control-label">NPP</label>
            <div class="controls">
                <?php echo form_input('nik', !empty($default->nik_pelamar) ? $default->nik_pelamar : '', 'id="nik" class="span8"'); ?>
                <?php echo form_input('temp_nama', !empty($default->nama_backup) && !empty($default->nik_pelamar) ? $default->nik_pelamar . ' - ' . $default->nama_backup : '', 'id="temp_nama" class="span8"'); ?>

            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Pegawai Backup <span class="required">*</span></label>
            <div class="controls">
                <?php
                echo form_input('nama', !empty($default->nama_backup) && !empty($default->nik_pelamar) ? $default->nik_pelamar . ' - ' . $default->nama_backup : '', 'id="input_nama_pegawai_form" class="span8" ');
                ?>
                <div class="text-info">Ketikan NPP/Nama kemudian pilih list Auto Complete</div>
            </div>
        </div>
    <div class="control-group" id="informasi_pegawai">
        <label for="select" class="control-label">&nbsp;</label>
        <div class="controls">
                <div class="alert alert-info">
                    <strong><u>Informasi Pegawai : </u></strong>
                    <div class="small-row-information">
                        <label>Rekening</label>
                        <?php echo form_hidden('rekening', !empty($default->rekening) ? $default->rekening : '-', ' id="rekening" '); ?>
                        <span id="info_rekening">: <?php  echo!empty($default->rekening) ? $default->rekening : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Jumlah Backup</label>
                        <?php echo form_hidden('total', !empty($default->total) ? $default->total : '-', ' id="jumlah_backup" '); ?>
                        <span id="info_total">: <?php echo!empty($default->total) ? $default->total : '-'; ?></span>
                    </div>

                </div>
        </div>
    </div>

        <div class="form_row">
                    <label class="field_name align_right">Penempatan Backup</label>
                    <div class="field">
                    <input class="change" type="checkbox" name="penempatan_backup" id="penempatan_backup" value="1" <?php echo ((!empty($default->penempatan_backup) ) ? 'checked' : ''); ?>> 
                    </div>
        </div>


        <div class="control-group test3">
            <label for="select" class="control-label">Pengguna<span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('select_cabang', $lokasikerja_options, !empty($default->kd_pengguna_backup) ? $default->kd_pengguna_backup : '', 'id="select_cabangx" class="chosen span5"') ?>
            </div>
        </div>

        <div class="control-group test3">
            <label for="select" class="control-label">Kantor Cabang <span class="required">*</span></label>
            <div class="controls">
                 <?php echo form_dropdown('select_cabang_pengguna', $lokasicabang_options, !empty($default->kd_cabang_backup) ? $default->kd_cabang_backup : '', 'id="select_cabang_penggunax" class="chosen span5" data-source="' . $cabang_source . '"') ?>
            </div>
        </div>

        <div class="control-group test3">
            <label for="select" class="control-label">Penempatan<span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('lokasi_penempatan', array('' => 'NULL'), !empty($default->kd_cabang_penempatan_backup) ? $default->kd_cabang_penempatan_backup : '', 'id="parentx" class="chosen span5" data-source="' . $penempatan_source . '"') ?>
            </div>
        </div>

        <div class="control-group test3">
            <label for="select" class="control-label">Jabatan<span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('select_jabatan', $jabatan_options, !empty($default->kd_jabatan_backup) ? $default->kd_jabatan_backup : '', 'id="select_jabatanx" class="chosen span5" data-source="' . $jabatan_source . '"') ?>
            </div>
        </div>

        <div class="form_row">
                    <label class="field_name align_right">Ada yang diganti</label>
                    <div class="field">
                    <input class="change" type="checkbox" name="backup_manual" id="backup_manual" value="1" <?php echo ((!empty($default->backup_manual) ) ? 'checked' : ''); ?>> 
                    </div>
        </div>





        <div class="control-group" style="display: none;">
            <label for="select" class="control-label">NPP</label>
            <div class="controls">
                <?php echo form_input('nik_backup', !empty($default->nik_backup) ? $default->nik_backup : '', 'id="nik_backup" class="span8"'); ?>
                <?php echo form_input('temp_nama_backup', !empty($default->petugas_pengganti) && !empty($default->nik_backup) ? $default->nik_backup . ' - ' . $default->petugas_pengganti : '', 'id="temp_nama_backup" class="span8"'); ?>
                <?php echo form_input('tanggal_absensi', !empty($default->tgl_absensi) ? hgenerator::switch_tanggal($default->tgl_absensi) : '', 'class="span8"'); ?>
            </div>
        </div>

        <div class="control-group test1">
            <label for="select" class="control-label">Pegawai Yang Diganti<span class="required">*</span></label>
            <div class="controls">
                <?php
                echo form_input('nama_backup', !empty($default->petugas_pengganti) && !empty($default->niks) ? $default->niks . ' - ' . $default->petugas_pengganti : '', 'id="nama_backup" class="span8" ');
                ?>
                <div class="text-info">Ketikan NPP/Nama kemudian pilih list Auto Complete</div>
            </div>
        </div>
        <div class="control-group test1" id="informasi_pegawai_backup">
            <label for="select" class="control-label">&nbsp;</label>
            <div class="controls">
                <div class="alert alert-info">
                    <strong><u>Informasi Pegawai : </u></strong>

                    <div class="small-row-information">
                        <label>Pengguna</label>
                        <?php echo form_hidden('kd_cabang_backup', !empty($default->kd_pengguna_backup) ? $default->kd_pengguna_backup : '-', ' id="kd_cabang_backup" '); ?>
                        <span id="info_loker_backup">: <?php echo!empty($default->nama_pengguna_backup) ? $default->nama_pengguna_backup : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Cabang</label>
                        <?php echo form_hidden('kd_cabang_pengguna_backup', !empty($default->kd_cabang_backup) ? $default->kd_cabang_backup : '-', ' id="kd_cabang_pengguna_backup" '); ?>
                        <span id="info_unit_kerja_backup">: <?php echo!empty($default->nama_cabang_backup) ? $default->nama_cabang_backup : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Penempatan</label>
                        <?php echo form_hidden('kd_cabang_penempatan_backup', !empty($default->kd_cabang_penempatan_backup) ? $default->kd_cabang_penempatan_backup : '-', ' id="kd_cabang_penempatan_backup" '); ?>
                        <span id="info_penempatan_backup">: <?php echo!empty($default->nama_cabang_penempatan_backup) ? $default->nama_cabang_penempatan_backup : '-'; ?></span>
                    </div>

                    <div class="small-row-information">
                        <label>Jabatan</label>
                        <?php echo form_hidden('kd_jabatan_backup', !empty($default->kd_jabatan_backup) ? $default->kd_jabatan_backup : '-', ' id="kd_jabatan_backup" '); ?>
                        <span id="info_jabatan_backup">: <?php echo!empty($default->nama_jabatan_backup) ? $default->nama_jabatan_backup : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Jenis Peg</label>
                        <?php echo form_hidden('jenis_peg_backup', !empty($default->jenis_peg_backup) ? $default->jenis_peg_backup : '-', ' id="jenis_peg_backup" '); ?>
                        <span id="info_peg_backup">: <?php echo!empty($default->jenis_kepegawaian_backup) ? $default->jenis_kepegawaian_backup : '-'; ?></span>
                    </div>


                </div>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Tanggal Absen</label>
            <div class="controls">
                <div class="input-append date" id="tanggal_absen" data-date="<?php echo!empty($default->tanggal_absen) ? hgenerator::switch_tanggal($default->tanggal_absen) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('tanggal_absen', !empty($default->tanggal_absen) ? hgenerator::switch_tanggal($default->tanggal_absen) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>

        <div class="control-group ">
            <label for="select" class="control-label">Ket Absen<span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('kd_leave', $refleave_options, !empty($default->kd_leave) ? $default->kd_leave : '', 'id="kd_leave" class="chosen"') ?>
            </div>
        </div>


        <div class="control-group cuti" id="informasi_cuti">
            <label for="select" class="control-label">&nbsp;</label>
            <div class="controls" id="info-jatah-cuti">
                <div class="alert alert-info">
                    <strong><u>Informasi Cuti (Tahun Berjalan): </u></strong>


                    <div class="small-row-information">
                        <label>Jatah Cuti</label>
                        <span id="info_loker">:</span>
                    </div>
                    <div class="small-row-information">
                        <label>Sisa Cuti</label>
                        <span id="info_loker">:</span>
                    </div>
                    <div class="small-row-information">
                        <label>Status</label>
                        <span id="info_loker">: </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="control-group ">
            <label for="select" class="control-label">Bulan Pemotongan Gaji<span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('periode_bulan', hgenerator::bulan_options(), !empty($default->bulan_pot_gaji) ? $default->bulan_pot_gaji : '', 'id="periode_bulan" class="chosen input-xlarge"') ?>
                <?php echo form_dropdown('periode_tahun', hgenerator::list_year(), !empty($default->tahun_pot_gaji) ? $default->tahun_pot_gaji : '', 'id="periode_tahun" class="chosen input-xlarge"') ?>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Jenis Pengguna <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('jns_pengguna', hgenerator::jns_pengguna(), !empty($default->jns_pengguna) ? $default->jns_pengguna : '', 'id="jns_pengguna" class="chosen span5 input-xlarge"') ?>
            </div>
        </div>




        <div class="control-group">
            <label for="select" class="control-label">Jenis Backup <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('jenis_backup', hgenerator::jns_backup(), !empty($default->jenis_backup) ? $default->jenis_backup : '', 'id="jenis_backup" class="chosen span5 input-xlarge"') ?>
            </div>
        </div>


        <div class="control-group ">
            <label for="select" class="control-label">Beban Biaya <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('beban_biaya', hgenerator::st_backup(), !empty($default->beban_biaya) ? $default->beban_biaya : '', 'id="beban_biaya" class="chosen span5 input-xlarge"') ?>
            </div>
        </div>
        <div class="control-group ">
            <label for="select" class="control-label">COA <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('id_coa', !empty($default->id_coa) ? $default->id_coa : '', 'id="id_coa" class="span6"'); ?>
            </div>
        </div>

        <div class="control-group">
        <label class="control-label">Edit Nominal</label>
        <div class="controls">
            <input class="change" type="checkbox" name="is_edit" id="is_edit" value="1" <?php echo ((!empty($default->is_edit) ) ? 'checked' : ''); ?>>                                 
        </div>
        </div>
        
        <div class="control-group nilai_manual">
            <label for="select" class="control-label">Nominal <span class="required">*</span></label>
            <div class="controls">
                <div class="input-prepend">
                    <span class="add-on">Rp.</span>
                    <?php echo form_input('nilai', !empty($default->nominal) ? $default->nominal : '', 'class="span12 text-right" id="nilai" data-a-dec="," data-a-sep="."'); ?>
                </div>
            </div>
        </div>




        <div class="control-group ">
            <label for="select" class="control-label">Tanggal Input</label>
            <div class="controls">
                <div class="input-append date" id="add_tgl" data-date="<?php echo!empty($default->add_tgl) ? hgenerator::switch_tanggal($default->add_tgl) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('add_tgl', !empty($default->add_tgl) ? hgenerator::switch_tanggal($default->add_tgl) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>

        <div class="control-group ">
        <label class="control-label">Pembayaran <span class="required">*</span></label>
        <div class="controls">
             <?php echo form_dropdown('st_bayar', hgenerator::st_bayar(), !empty($default->st_bayar) ? $default->st_bayar : '2016', 'id="st_bayar" class="chosen input-xlarge"') ?>                                   
        </div>
        </div>
        
        <div class="form_row" id="rekening">
            <label for="select" class="control-label">Rekening<span class="required">*</span></label>
            <div class="controls">
             <?php echo form_dropdown('opsi_rekening', hgenerator::opsi_rekening(), !empty($default->opsi_rekening) ? $default->opsi_rekening : '', 'id="opsi_rekening" class="chosen input-xlarge"') ?>                                   
            </div>
        </div>

        <div class="form_row" id="koordinator">
            <label for="select" class="control-label">Koordinator<span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('nik_transfer1', $backup_options, !empty($default->nik_transfer) ? $default->nik_transfer : '',"id='nik_transfer1' class='span6 chosen'") ?>
            </div>
        </div>


        <div class="form_row" id="transfer">
            <label for="select" class="control-label">Daftar Transfer<span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('nik_transfer2', $daftar_options, !empty($default->nik_transfer) ? $default->nik_transfer : '',"id='nik_transfer2' class='span6 chosen'") ?>
            </div>
        </div>



    <!--div class="control-group">
        <label for="select" class="control-label">Jam Masuk <span class="required">*</span></label>
        <div class="controls">
            <div class="input-append bootstrap-timepicker">
                <?php echo form_input('jam_mulai', !empty($default->waktu_masuk) ? date('H:i:s', strtotime($default->waktu_masuk)) : date('H:i:s'), 'class="span5 timepicker" '); ?>
                <span class="add-on"><i class="icon-time"></i></span>
            </div>
        </div>
    </div>
    <div class="control-group">
        <label for="select" class="control-label">Jam Pulang <span class="required">*</span></label>
        <div class="controls">
            <div class="input-append bootstrap-timepicker">
                <?php echo form_input('jam_selesai', !empty($default->waktu_pulang) ? date('H:i:s', strtotime($default->waktu_pulang)) : date('H:i:s'), 'class="span5 timepicker"') ?>
                <span class="add-on"><i class="icon-time"></i></span>
            </div>
        </div>
    </div-->

        <div class="control-group">
            <label for="select" class="control-label">Keterangan <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_textarea('keterangan', !empty($default->keterangan) ? $default->keterangan : 'Back Up', 'class="span9" rows="4" readonly=""'); ?>
            </div>
        </div>     
       

        <span class="required">* harus diisi</span>
        <div class="form-actions">
            <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form(this.id)')); ?>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<script type="text/javascript">


    function informasi_pegawai(item) {
        $('#rekening').val(item.rekening);
        $('#total').val(item.total);

        $('#info_rekening').html(': ' + item.rekening);
        $('#info_total').html(': ' + item.total);


        


    }


    function informasi_pegawai_backup(itemx) {
        $('#kd_cabang_backup').val(itemx.kd_pengguna);
        $('#kd_cabang_pengguna_backup').val(itemx.kd_cabang);
        $('#kd_cabang_penempatan_backup').val(itemx.kd_cabang_penempatan);
        $('#kd_jabatan_backup').val(itemx.kd_jabatan);
        $('#jenis_peg_backup').val(itemx.jenis_peg);

        $('#info_loker_backup').html(': ' + itemx.nama_pengguna);
        $('#info_unit_kerja_backup').html(': ' + itemx.nama_cabang);
        $('#info_penempatan_backup').html(': ' + itemx.nama_penempatan);
        $('#info_jabatan_backup').html(': ' + itemx.nama_jabatan);
        $('#info_peg_backup').html(': ' + itemx.jenis_kepegawaian);
        


    }


    $(function() {
        $('.date').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
        });

        $('.timepicker').timepicker({
            minuteStep: 1,
            showSeconds: true,
            showMeridian: false,
            defaultTime: false
        });



        $('.chosen').chosen();
        $('#nilai').autoNumeric('init');
        //('#nominal').autoNumeric('init');
//        
        $(".nilai_manual").hide();
        if($('#is_edit').is(':checked')) {
        $(".nilai_manual").show();
            }
 
        $('#is_edit').click(function () {
        if ($(this).is(':checked')) {
            $(".nik_backup_manual").hide();
            $(".nilai_manual").show();

            
        } else {
            $(".nik_backup_manual").show();
            $(".nilai_manual").hide();

        }
        });

        $(".transfer").hide();
        


        if ($('#opsi_rekening').val() == 'K') {
            $('div#transfer').hide();
            $("div#koordinator").show();
        }else if($('#opsi_rekening').val() == 'D'){
            $('div#transfer').show();
            $("div#koordinator").hide();
        }else{
            $('div#transfer').hide();
            $("div#koordinator").hide();
        }       
        

    //$('div#transfer').hide();
    //$('div#koordinator').hide();
     $(".cuti").hide();

    $('select#kd_leave').change(function () {
        $val = $(this).val();
         
        if (($val == '8')) {
            $(".cuti").hide();
        }else {
            $('.cuti').hide();
        }
    });




     $("div#rekening").show();
    $('select#st_bayar').change(function () {
        $val = $(this).val();
        $('div#rekening').show();
        //alert($val)
        

         
        if (($val == 'T')) {
            $("div#rekening").show();
        }
        else {
            $("div#rekening").show();
            $('div#transfer').hide();
            $('div#koordinator').hide();
        }
    });


    $('select#opsi_rekening').change(function () {
        $val = $(this).val();
        $('div#transfer').hide();
        $('div#koordinator').hide();
        //alert($val)
        


        if ($val == 'S') {
            $('div#transfer').hide();
            $('div#koordinator').hide();
        }
        else if ($val == 'K') {
            $('div#transfer').hide();
            $('div#koordinator').show();
        }else{
            $('div#transfer').show();
            $('div#koordinator').hide(); 
        }
    });


//     $(".backup").hide();
//     var jenis_peg = $('#jenis_peg').val();
//     alert(jenis_peg)

        // Menampilkan data petugas penganti input manual atau combos
        
        //$(".nik_backup_manual").show();
        $(".test1").hide();
        $(".test2").hide();
        if($('#backup_manual').is(':checked')) {
        $(".test1").show();
            }

        $('#backup_manual').click(function () {
        if ($(this).is(':checked')) {
          //  $(".nik_backup_manual").hide();
            $(".test1").show();
            $(".test2").show();
            
        } else {
            //$(".nik_backup_manual").show();
            $(".test1").hide();
            $(".test2").hide();
        }
        });

        $(".test3").hide();

        if($('#penempatan_backup').is(':checked')) {
        $(".test3").show();
            }
        
        
        $('#penempatan_backup').click(function () {
        if ($(this).is(':checked')) {

            $(".test3").show();
            
        } else {
            $(".test3").hide();

        }
        });


    

        window.cache = {};
        window.cache_map = {};
        $("#input_nama_pegawai_form").typeahead({
            source: function(query, process) {

                states = [];
                map = {};

                if (query in window.cache) {
                    map = window.cache_map[query];
                    process(window.cache[query]);
                    $('.typeahead').addClass('span7').css('margin-left', 0);
                } else {
                    $.get('<?php echo $backup_source; ?>', {query: query}, function(data) {
                        $.each(data, function(i, state) {
                            if ($.inArray(state.nama, states) === -1) {
                                map[state.nama] = state;
                                states.push(state.nama);
                            }
                        });

                        window.cache[query] = states;
                        window.cache_map[query] = map;
                        process(states);
                        $('.typeahead').addClass('span7').css('margin-left', 0);
                    }, 'json');
                }
            },
            minLength: 3,
            matcher: function(item) {
                if (item.toLowerCase().indexOf(this.query.trim().toLowerCase()) !== -1) {
                    return true;
                }
            },
            updater: function(item) {
                selectedState = map[item];
                $('#nik').val(selectedState.nik);
                $('#temp_nama').val(item);
                informasi_pegawai(selectedState);
                return item;
            }
        });


        $("#nama").change(function() {
            var nama = $(this).val();
            var temp_nama = $('#temp_nama').val();
            if (nama === '' || nama !== temp_nama) {
                var datareset = {
                    nama_cabang: '-',
                    nama_unit_kerja: '-',
                    nama_jabatan: '-',
                    keterangan_level: '-'
                };
                informasi_pegawai(datareset);
            }
        });





        window.cache = {};
        window.cache_map = {};
        $("#nama_backup").typeahead({
            source: function(query, process) {

                states = [];
                map = {};

                if (query in window.cache) {
                    map = window.cache_map[query];
                    process(window.cache[query]);
                    $('.typeahead').addClass('span7').css('margin-left', 0);
                } else {
                    $.get('<?php echo $pegawai_source; ?>', {query: query}, function(data) {
                        $.each(data, function(i, state) {
                            if ($.inArray(state.nama, states) === -1) {
                                map[state.nama] = state;
                                states.push(state.nama);
                            }
                        });

                        window.cache[query] = states;
                        window.cache_map[query] = map;
                        process(states);
                        $('.typeahead').addClass('span7').css('margin-left', 0);
                    }, 'json');
                }
            },
            minLength: 3,
            matcher: function(itemx) {
                if (itemx.toLowerCase().indexOf(this.query.trim().toLowerCase()) !== -1) {
                    return true;
                }
            },
            updater: function(itemx) {
                selectedState = map[itemx];

                $('#nik_backup').val(selectedState.nik);
                $('#temp_nama_backup').val(itemx);
                informasi_pegawai_backup(selectedState);
                return itemx;
            }
        });

        
        $("#nama_backup").change(function() {
            var nama_backup = $(this).val();
            var temp_nama_backup = $('#temp_nama_backup').val();
            if (nama_backup === '' || nama_backup !== temp_nama_backup) {
                var datareset2 = {
                    nama_cabang: '-',
                    nama_unit_kerja: '-',
                    nama_jabatan: '-',
                    keterangan_level: '-'
                };
                informasi_pegawai_backup(datareset2);
            }
        });



        get_options('#select_cabang_penggunax', {kode: '<?php echo!empty($default->kd_pengguna_backup) ? $default->kd_pengguna_backup : ''; ?>', selected: '<?php echo!empty($default->kd_cabang_backup) ? $default->kd_cabang_backup : ''; ?>'}, true);
        $('#select_cabangx').change(function() {
            var id = $(this).val();
            //alert(id)
            var selected = '';
            get_options('#select_cabang_penggunax', {kode: id, selected: selected}, true);
        });


        get_options('#parentx', {kode: '<?php echo!empty($default->kd_cabang_backup) ? $default->kd_cabang_backup : ''; ?>', selected: '<?php echo!empty($default->kd_cabang_penempatan_backup) ? $default->kd_cabang_penempatan_backup : ''; ?>'}, true);
        $('#select_cabang_penggunax').change(function() {
            var id = $(this).val();
            //alert(id)
            var selected = '';
            get_options('#parentx', {kode: id, selected: selected}, true);
        });


        get_options('#select_jabatanx', {kode: '<?php echo!empty($default->kd_pengguna_backup) ? $default->kd_pengguna_backup : ''; ?>', selected: '<?php echo!empty($default->kd_jabatan_backup) ? $default->kd_jabatan_backup : ''; ?>'}, true);
        $('#select_cabangx').change(function() {
            var id = $(this).val();
            //alert(id)
            var selected = '';
            get_options('#select_jabatanx', {kode: id, selected: selected}, true);
        });



    });
    

</script>


