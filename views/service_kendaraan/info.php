<div class="row-fluid">
    <div class="box-title">
        <?php echo (isset($title)) ? $title : 'Untitle'; ?>
    </div>
    <div class="box-content">
        <?php
        $hidden_form = array('id' => !empty($id) ? $id : '');
        echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal'), $hidden_form);
        ?>
        <div class="control-group" style="display:none;">
            <label for="select" class="control-label">NPP</label>
            <div class="controls">
                <?php echo form_input('nik', !empty($default->nik) ? $default->nik : '', 'id="nik" class="span8"'); ?>
                <?php echo form_input('temp_nama', !empty($default->nama) && !empty($default->nik) ? $default->nik . ' - ' . $default->nama : '', 'id="temp_nama" class="span8"'); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">NPP & Nama</label>
            <div class="controls">
                <?php
                $readonly = 'readonly="readonly"';
                if ($is_sdm) {
                    $readonly = '';
                }
                echo form_input('nama', !empty($default->nama) && !empty($default->nik) ? $default->nik . ' - ' . $default->nama : '', 'id="nama" class="span8" ' . $readonly);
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
                        <span id="info_penempatan">: <?php  echo!empty($default->nama_penempatan) ? $default->nama_penempatan : '-'; ?></span>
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
            <label for="select" class="control-label">Tahun</label>
            <div class="controls">
                <?php echo form_dropdown('tahun', hgenerator::list_year('--Pilih Tahun--', date('Y') - 1, date('Y') + 1), '', 'class="input-meddium" id="tahun"'); ?>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Keterangan</label>
            <div class="controls">
                <div id="content_table_info_cuti" data-source="<?php echo $ket_cuti_source; ?>"></div>
                <div>&nbsp;</div>
            </div>
        </div>

        <div class="form-actions">
            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form(this.id)')); ?>
        </div>
        <?php echo form_close(); ?>
    </div>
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

    function info_cuti() {

        var nik = $('#nik').val();
        var tahun = $('#tahun').val();

        var content = '#content_table_info_cuti';
        var link = $(content).attr('data-source');
        var data = {
            nik: nik,
            tahun: tahun
        };

        if (nik !== '' && tahun !== '') {
            $(content).html('').addClass('loading-progress');
            $.post(link, data, function(res) {
                $(content).removeClass('loading-progress').html(res.table);
                var t = tooltip();
                t();
            }, 'json');
        }
    }

</script>
<script type="text/javascript">
    $(function() {

        info_cuti();
        $('#tahun').change(function() {
            info_cuti();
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

        $('.chosen').chosen();
        $('.uniform').uniform();

        window.cache = {};
        window.cache_map = {};
        $("#nama").typeahead({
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

        $('#kd_cuti').on('change', function() {
            var kd_cuti = $(this).val();
            var show_attach;

            $('.tanggal_inputan').hide();
            if (kd_cuti === '6') {
                show_attach = true;
                $('#group_tanggal_prediksi_kelahiran').show();
            } else if (kd_cuti === '7') {
                show_attach = true;
                $('#group_tanggal_keguguran').show();
            } else {
                show_attach = false;
                $('#group_tanggal_rentang').show();
            }

            if (show_attach) {
                $('#group_surat_dokter').show();
            } else {
                $('#group_surat_dokter').hide();
            }
        });

    });
</script>