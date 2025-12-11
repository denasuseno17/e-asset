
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
            <?php echo form_input('nik', !empty($default->nik) ? $default->nik : '', 'id="nik" class="span8"'); ?>
            <?php echo form_input('temp_nama', !empty($default->nama) && !empty($default->nik) ? $default->nik . ' - ' . $default->nama : '', 'id="temp_nama" class="span8"'); ?>
        </div>
    </div>
    <div class="control-group">
        <label for="select" class="control-label">NPP & Nama <span class="required">*</span></label>
        <div class="controls">
            <?php
            $readonly = 'readonly="readonly"';
            if ($is_sdm) {
                $readonly = '';
            }
            echo form_input('nama', !empty($default->nama) && !empty($default->nik) ? $default->nik . ' - ' . $default->nama : '', 'id="input_nama_pegawai_form" class="span8" ' . $readonly);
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
                        <label>Pengguna</label>
                        <?php echo form_hidden('kd_pengguna', !empty($default->kd_pengguna) ? $default->kd_pengguna : '-', ' id="kd_pengguna" '); ?>
                        <span id="info_loker">: <?php  echo!empty($default->nama_pengguna) ? $default->nama_pengguna : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Cabang</label>
                        <?php echo form_hidden('kd_cabang', !empty($default->kd_cabang) ? $default->kd_cabang : '-', ' id="kd_cabang" '); ?>
                        <span id="info_cabang">: <?php echo!empty($default->nama_cabang) ? $default->nama_cabang : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Penempatan</label>
                        <?php echo form_hidden('kd_cabang_penempatan', !empty($default->kd_cabang_penempatan) ? $default->kd_cabang_penempatan : '-', ' id="kd_cabang_penempatan" '); ?>
                        <span id="info_penempatan">: <?php  echo!empty($default->nama_cabang_penempatan) ? $default->nama_cabang_penempatan : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Jabatan</label>
                        <?php echo form_hidden('kd_jabatan', !empty($default->kd_jabatan) ? $default->kd_jabatan : '-', ' id="kd_jabatan" '); ?>
                        <span id="info_jabatan">: <?php  echo!empty($default->nama_jabatan) ? $default->nama_jabatan : '-'; ?></span>
                    </div>

                </div>
        </div>
    </div>

    <div class="control-group">
        <label for="select" class="control-label">Tanggal Mulai <span class="required">*</span></label>
        <div class="controls">
            <div class="input-append date" id="dp3" style="margin-right: 30px;" data-date="<?php echo!empty($default->lembur_mulai) ? date('d-m-Y', strtotime($default->lembur_mulai)) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                <?php echo form_input('tanggal_lembur', !empty($default->tanggal_lkl) ? date('d-m-Y', strtotime($default->tanggal_lkl)) : date('d-m-Y'), 'class="span12 date" '); ?>
                <span class="add-on"><i class="icon-calendar"></i></span>
            </div>
        </div>
    </div>

    <div class="control-group">
        <label for="select" class="control-label">Jam Mulai <span class="required">*</span></label>
        <div class="controls">
            <div class="input-append bootstrap-timepicker">
                <?php echo form_input('jam_mulai', !empty($default->waktu_mulai) ? date('H:i:s', strtotime($default->waktu_mulai)) : date('H:i:s'), 'class="span5 timepicker" '); ?>
                <span class="add-on"><i class="icon-time"></i></span>
            </div>
        </div>
    </div>
    <div class="control-group">
        <label for="select" class="control-label">Jam Selesai <span class="required">*</span></label>
        <div class="controls">
            <div class="input-append bootstrap-timepicker">
                <?php echo form_input('jam_selesai', !empty($default->waktu_selesai) ? date('H:i:s', strtotime($default->waktu_selesai)) : date('H:i:s'), 'class="span5 timepicker"') ?>
                <span class="add-on"><i class="icon-time"></i></span>
            </div>
        </div>
    </div>

    <div class="control-group">
        <label for="select" class="control-label">Alasan Lembur <span class="required">*</span></label>
        <div class="controls">
            <?php echo form_textarea('lembur_alasan', !empty($default->lembur_alasan) ? $default->lembur_alasan : '', 'class="span9"'); ?>
        </div>
    </div>


    <!--div class="control-group">
        <label for="select" class="control-label">Lembar Kerja <span class="required">*</span></label>
        <div class="controls">
            <?php echo anchor(null, '<i class="icon-plus"></i> Tambah Lembar Kerja', array('class' => 'btn blue', 'onclick' => 'add_biaya_form()')); ?>
            <table class="table table-striped table-bordered table-hover datatable dataTable" style="margin-top: 10px;">
                <thead>
                    <tr>
                        <th class="span1">No</th>
                        <th class="span2">Tanggal</th>
                        <th class="span2">Jam Mulai</th>
                        <th class="span2">Jam Selesai</th>
                        <th>Alasan Lembur</th>
                        <th class="span1">Aksi</th>
                    </tr>
                </thead>
                <tbody id="lk_temp" style="display: none;">
                    <tr class="lk_tr">
                        <td class="text-center no_lk">1</td>
                        <td class="text-center">

                            <div class="input-append date" id="dp3" style="margin-right: 30px;" data-date-format="dd-mm-yyyy">
                                <?php echo form_input('', '', 'class="span12 date tanggal_lk"'); ?>
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>

                        </td>
                        <td class="text-center">
                            <div class="input-append bootstrap-timepicker">
                                <?php echo form_input('', '', 'class="span5 timepicker jam_mulai"'); ?>                            
                                <span class="add-on"><i class="icon-time"></i></span>
                            </div>
                        </td>

                        <td class="text-center">
                            <div class="input-append bootstrap-timepicker">
                                <?php echo form_input('', '', 'class="span5 timepicker jam_selesai"'); ?> 
                                <span class="add-on"><i class="icon-time"></i></span>
                            </div>
                        </td>


                        <td class="text-center">
                            <?php echo form_textarea('', '', 'class="span12 alasan_lk" rows="1" ') ?>

                        </td>
                        <td>
                            <?php echo anchor(null, '<i class="icon-minus"></i>', array('class' => 'btn transparant btn_lk')); ?>
                        </td>
                    </tr>
                </tbody>
                <tbody id="lk_list">
                    <tr id="tr_lk_1" class="lk_tr">
                        <td class="text-center no_lk">1</td>
                        <td class="text-center">
                            <div class="input-append date" id="dp3" style="margin-right: 30px;" data-date-format="dd-mm-yyyy">
                                <?php echo form_input('tanggal_lk[]', '', 'class="span12 date tanggal_lk"'); ?>
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </td>

                        <td class="text-center">
                            <div class="input-append bootstrap-timepicker">
                                <?php echo form_input('jam_mulai[]', '', 'class="span5 timepicker jam_mulai" '); ?>
                                <span class="add-on"><i class="icon-time"></i></span>
                            </div>
                        </td>

                        <td class="text-center">
                            <div class="input-append bootstrap-timepicker">
                                <?php echo form_input('jam_selesai[]', '', 'class="span5 timepicker jam_selesai"'); ?>
                                <span class="add-on"><i class="icon-time"></i></span>
                            </div>
                        </td>


                        <td class="text-center">
                           <?php echo form_textarea('alasan_lk[]', '', 'class="span12 alasan_lk" rows="1" ') ?>
                        </td>
                        <td>
                            <?php echo anchor(null, '<i class="icon-minus"></i>', array('class' => 'btn transparant btn_lk', 'onclick' => 'remove_biaya_form(1)')); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div-->
    <span class="required">* harus diisi</span>
    <div class="form-actions">
        <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
        <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form(this.id)')); ?>
    </div>
    <?php echo form_close(); ?>
</div>


<script type="text/javascript">
    function informasi_pegawai(item) {
        $('#kd_pengguna').val(item.kd_pengguna);
        $('#kd_cabang').val(item.kd_cabang);
        $('#kd_cabang_penempatan').val(item.kd_cabang_penempatan);
        $('#kd_jabatan').val(item.kd_jabatan);


        $('#info_loker').html(': ' + item.nama_pengguna);
        $('#info_cabang').html(': ' + item.nama_cabang);
        $('#info_penempatan').html(': ' + item.nama_penempatan);
        $('#info_jabatan').html(': ' + item.nama_jabatan);
    }

    function render_biaya_form() {
        var no = 0;
        $.each($('#lk_list tr.lk_tr'), function () {
            no++;
            $(this).attr('id', 'tr_lk_' + no);
            $('.no_lk', this).html(parseInt(no));
            $('.tanggal_lk', this).attr('name', 'tanggal_lk[]');
            $('.target_lk', this).attr('name', 'target_lk[]');
            $('.btn_lk', this).attr('onclick', 'remove_biaya_form(' + no + ')');
        });

        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });

        $('.timepicker').timepicker({
            minuteStep: 1,
            showSeconds: true,
            showMeridian: false,
            defaultTime: false
        });
    }

    function add_biaya_form() {
        var temp_biaya_form = $('#lk_temp').html();
        $('#lk_list').append(temp_biaya_form);
        render_biaya_form();
    }

    function remove_biaya_form(id) {
        bootbox.setBtnClasses({
            CANCEL: '',
            CONFIRM: 'blue'
        });

        bootbox.confirm("Anda yakin akan menghapus lembar kerja?", "Tidak", "Ya", function (e) {
            if (e) {
                $('#tr_lk_' + id).remove();
                if ($('#lk_list tr.lk_tr').length === 0) {
                    add_biaya_form();
                }
            }
        });
    }

</script>

<script type="text/javascript">
    $(function () {
        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });

        $('.timepicker').timepicker({
            minuteStep: 1,
            showSeconds: true,
            showMeridian: false,
            defaultTime: false
        });

        $('.chosen').chosen();

        window.cache     = {};
        window.cache_map = {};
        $("#input_nama_pegawai_form").typeahead({
            source: function (query, process) {

                states = [];
                map = {};

                if (query in window.cache) {
                    map = window.cache_map[query];
                    process(window.cache[query]);
                    $('.typeahead').addClass('span7').css('margin-left', 0);
                } else {
                    $.get('<?php echo $pegawai_source; ?>', {query: query}, function (data) {
                        $.each(data, function (i, state) {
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
            matcher: function (item) {
                if (item.toLowerCase().indexOf(this.query.trim().toLowerCase()) !== -1) {
                    return true;
                }
            },
            updater: function (item) {
                selectedState = map[item];
                $('#nik').val(selectedState.nik);
                $('#temp_nama').val(item);
                informasi_pegawai(selectedState);
                return item;
            }
        });


        $("#nama").change(function () {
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
    });
</script>