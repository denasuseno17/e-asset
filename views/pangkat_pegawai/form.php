<div class="row-fluid">
    <div class="box-title">
        <?php echo (isset($title)) ? $title : 'Untitle'; ?>
    </div>
    <div class="box-content">
        <?php
        $hidden_form = array('id' => !empty($id) ? $id : '');
        echo form_open_multipart($form_action, array('id' => 'finput-pangkat', 'class' => 'form-horizontal'), $hidden_form);
        ?>
        <div class="control-group" style="display:none;">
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
                echo form_input('nama', !empty($default->nama) && !empty($default->nik) ? $default->nik . ' - ' . $default->nama : '', 'id="nama" class="span8" ' . $readonly);
                // echo form_input('nama', !empty($default->nama) && !empty($default->nik) ? $default->nik . ' - ' . $default->nama : '', 'id="nama" class="span8" ');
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
                        <label>Area</label>
                        <?php echo form_hidden('kd_cabang', !empty($default->kd_cabang) ? $default->kd_cabang : '-', ' id="kd_cabang" '); ?>
                        <span id="info_loker">: <?php  echo!empty($default->nama_cabang) ? $default->nama_cabang : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Unit Kerja</label>
                        <?php echo form_hidden('kd_unit_kerja', !empty($default->kd_unit_kerja) ? $default->kd_unit_kerja : '-', ' id="kd_unit_kerja" '); ?>
                        <span id="info_unit_kerja">: <?php  echo!empty($default->nama_unit_kerja) ? $default->nama_unit_kerja : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Jabatan</label>
                        <?php echo form_hidden('kd_jabatan', !empty($default->kd_jabatan) ? $default->kd_jabatan : '-', ' id="kd_jabatan" '); ?>
                        <span id="info_jabatan">: <?php  echo!empty($default->nama_jabatan) ? $default->nama_jabatan : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Pangkat Lama</label>
                        <?php echo form_hidden('kd_level', isset($default->kd_level) ? $default->kd_level : '-', ' id="kd_level" '); ?>
                        <span id="info_level">: <?php echo!empty($default->keterangan_level) ? $default->keterangan_level : '-'; ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Pangkat Baru <span class="required">*</span></label>
            <div class="controls">

                <?php echo form_dropdown('pangkat_baru', $level_options, !empty($default->kd_level) ? $default->kd_level : '', 'class="span6 chosen"'); ?>

            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">No. Surat <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('no_sk', !empty($default->no_sk) ? $default->no_sk : '', 'id="no_sk" class="span6"'); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Tanggal Surat <span class="required">*</span></label>
            <div class="controls">
                <div class="input-append date" id="dp2" style="margin-right: 30px;" data-date="<?php echo!empty($default->tanggal_sk) ? date('d-m-Y', strtotime($default->tanggal_sk)) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('tanggal_sk', !empty($default->tanggal_sk) ? date('d-m-Y', strtotime($default->tanggal_sk)) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Tanggal Mulai Berlaku <span class="required">*</span></label>
            <div class="controls">
                <div class="input-append date" id="dp3" style="margin-right: 30px;" data-date="<?php echo!empty($default->tanggal_mulai_berlaku) ? date('d-m-Y', strtotime($default->tanggal_mulai_berlaku)) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('tanggal_mulai_berlaku', !empty($default->tanggal_mulai_berlaku) ? date('d-m-Y', strtotime($default->tanggal_mulai_berlaku)) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Lampiran</label>
            <div class="controls">
                <div class="fileupload fileupload-new" data-provides="fileupload">
                    <div class="input-append">
                        <div class="uneditable-input span3">
                            <i class="icon-file fileupload-exists"></i> <span class="fileupload-name fileupload-preview"></span>
                        </div>
                        <span class="btn btn-file">
                            <span class="fileupload-new">Select file</span>
                            <span class="fileupload-exists">Change</span>
                            <?php echo form_upload('attachment'); ?>
                        </span>
                        <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Keterangan</label>
            <div class="controls">
                <?php echo form_textarea('keterangan', !empty($default->keterangan) ? $default->keterangan : '', 'class="span9" rows="4"'); ?>
            </div>
        </div>

        <div class="form_row">
                    <label class="field_name align_right">Pangkat Aktif Saat ini</label>
                    <div class="field">
                        <input class="change" type="checkbox" name="flag_aktif" id="flag_aktif" value="1" <?php echo (!empty($default->flag_aktif) && $default->flag_aktif) == "1" ? "checked" : "" ?>>
                    </div>
        </div>    


        <span class="required">* harus diisi</span>
        <div class="form-actions">
            <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput-pangkat', '#button-back', '#form-content-pangkat')")); ?>
            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id, \'#form-content-pangkat\')')); ?>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<script type="text/javascript">

    function informasi_pegawai(item) {
        $('#kd_cabang').val(item.kd_cabang);
        $('#kd_unit_kerja').val(item.kd_unit_kerja);
        $('#kd_jabatan').val(item.kd_jabatan);
        $('#kd_level').val(item.kd_level);

        $('#info_loker').html(': ' + item.nama_cabang);
        $('#info_unit_kerja').html(': ' + item.nama_unit_kerja);
        $('#info_jabatan').html(': ' + item.nama_jabatan);
        $('#info_level').html(': ' + item.keterangan_level + ' (' + item.kd_level + ')');
    }

</script>
<script type="text/javascript">
    function informasi_pegawai(item) {
        $('#kd_cabang').val(item.kd_cabang);
        $('#kd_unit_kerja').val(item.kd_unit_kerja);
        $('#kd_jabatan').val(item.kd_jabatan);
        $('#kd_level').val(item.kd_level);
        $('#status_kepegawaian_lama').val(item.status_kerja);

        $('#info_loker').html(': ' + item.nama_cabang);
        $('#info_unit_kerja').html(': ' + item.nama_unit_kerja);
        $('#info_jabatan').html(': ' + item.nama_jabatan);
        $('#info_level').html(': ' + item.keterangan_level + ' ('+ item.kd_level +')');
        $('#info_status_kepegawaian').html(': ' + item.status_kepegawaian);

    }

    $(function() {
        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });
        
 
        // Menampilkan data tanggal akhir SK jika ceklis 'SK Aktif' terceklis
        if($('#sk_aktif').is(':checked')) {
        $(".tgl_akhir").hide();
            }

        $('#sk_aktif').click(function () {
        if ($(this).is(':checked')) {
            $(".tgl_akhir").hide();
        } else {
            $(".tgl_akhir").show();
        }
        });

        $('.timepicker').timepicker({
            minuteStep: 1,
            showSeconds: true,
            showMeridian: false,
            defaultTime: false
        });

        $('.chosen').chosen();
        $('.uniform').uniform();

        var cache = {};
        var cache_map = {};
        $("#nama").typeahead({
            source: function(query, process) {

                states = [];
                map = {};

                if (query in cache) {
                    map = cache_map[query];
                    process(cache[query]);
                    $('.typeahead').addClass('span7').css('margin-left', 0);
                } else {
                    $.get('<?php echo $pegawai_source; ?>', {query: query}, function(data) {
                        $.each(data, function(i, state) {
                            map[state.nama] = state;
                            states.push(state.nama);
                        });
                        cache[query] = states;
                        cache_map[query] = map;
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
                    keterangan_level: '-',
                    kd_level: '-',
                    kode_status_kepegawaian: '-'
                };
                informasi_pegawai(datareset);
            }
        });
    });
</script>