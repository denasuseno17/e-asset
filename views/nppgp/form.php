<div class="row-fluid">
    <div class="box-title">
        <?php echo (isset($title)) ? $title : 'Untitle'; ?>
    </div>
    <div class="box-content">

        <?php
        $hidden_form = array('id' => !empty($id) ? $id : '');
        echo form_open_multipart($form_action, array('id' => 'finput-nppgp', 'class' => 'form-horizontal'), $hidden_form);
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
                echo form_input('nama', !empty($default->nama) && !empty($default->nik) ? $default->nik . ' - ' . $default->nama : '', 'id="nama" class="span8" ');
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
                        <span id="info_loker">: <?php echo!empty($default->nama_cabang) ? $default->nama_cabang : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Unit Kerja</label>
                        <?php echo form_hidden('kd_unit_kerja', !empty($default->kd_unit_kerja) ? $default->kd_unit_kerja : '-', ' id="kd_unit_kerja" '); ?>
                        <span id="info_unit_kerja">: <?php echo!empty($default->nama_unit_kerja) ? $default->nama_unit_kerja : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Jabatan</label>
                        <?php echo form_hidden('kd_jabatan', !empty($default->kd_jabatan) ? $default->kd_jabatan : '-', ' id="kd_jabatan" '); ?>
                        <span id="info_jabatan">: <?php echo!empty($default->nama_jabatan) ? $default->nama_jabatan : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Pangkat Lama</label>
                        <?php echo form_hidden('kd_level', isset($default->kd_level) ? $default->kd_level : '-', ' id="kd_level" '); ?>
                        <span id="info_level">: <?php echo !empty($default->keterangan_level) ? $default->keterangan_level : '-'; ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">No. SK/NPGP</label>
            <div class="controls">
                <?php echo form_input('no_sk', !empty($default->no_sk) ? $default->no_sk : '', 'id="no_sk" class="span5"'); ?>           
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Tanggal SK/NPGP</label>
            <div class="controls">
                <div class="input-append date" id="dp2" style="margin-right: 30px;" data-date="<?php echo!empty($default->tanggal_sk) ? date('d-m-Y', strtotime($default->tanggal_sk)) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('tanggal_sk', !empty($default->tanggal_sk) ? date('d-m-Y', strtotime($default->tanggal_sk)) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>
        <br />

        <div class="control-group">
            <div class="controls">
                <hr />
                <strong>Jabatan</strong>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Jabatan Lama</label>
            <div class="controls">
                <?php echo form_dropdown('jabatan_lama', $jabatan_options, '', 'class="span6 chosen" id="jabatan_lama"'); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Jabatan baru Baru</label>
            <div class="controls">
                <?php echo form_dropdown('jabatan_baru', $jabatan_options, '', 'class="span6 chosen" id="jabatan_baru"'); ?>
            </div>
        </div>
        <br />

        <div class="control-group">            
            <div class="controls">
                <hr />
                <strong>Penetapan Pangkat</strong>
            </div>            
        </div>   
        <div class="control-group">
            <label for="select" class="control-label">Pangkat Lama</label>
            <div class="controls">
                <?php echo form_dropdown('pangkat_lama', $level_options, !empty($default->kd_level_lama) ? $default->kd_level_lama : '', 'class="span6 chosen" id="pangkat_lama"'); ?>
            </div>
        </div>     
        <div class="control-group">
            <label for="select" class="control-label">Pangkat Baru</label>
            <div class="controls">
                <?php echo form_dropdown('pangkat_baru', $level_options, !empty($default->kd_level_baru) ? $default->kd_level_baru : '', 'class="span6 chosen" id="pangkat_baru"'); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Terhitung mulai tanggal</label>
            <div class="controls">
                <div class="input-append date" id="dp3" style="margin-right: 30px;" data-date="<?php echo!empty($default->pangkat_terhitung_mulai) ? date('d-m-Y', strtotime($default->pangkat_terhitung_mulai)) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('pangkat_terhitung_mulai', !empty($default->pangkat_terhitung_mulai) ? date('d-m-Y', strtotime($default->pangkat_terhitung_mulai)) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Kenaikan berikutnya</label>
            <div class="controls">
                <div class="input-append date" id="dp3" style="margin-right: 30px;" data-date="<?php echo!empty($default->pangkat_kenaikan_berikutnya) ? date('d-m-Y', strtotime($default->pangkat_kenaikan_berikutnya)) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('pangkat_kenaikan_berikutnya', !empty($default->pangkat_kenaikan_berikutnya) ? date('d-m-Y', strtotime($default->pangkat_kenaikan_berikutnya)) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Pangkat maksimal pada jabatan baru</label>
            <div class="controls">
                <?php echo form_dropdown('pangkat_maksimal_jabatan_baru', $level_options, !empty($default->kd_level_baru) ? $default->kd_level_baru : '', 'class="span6 chosen"'); ?>
            </div>
        </div>  
        <br />

        <div class="control-group">
            <div class="controls">
                <hr />
                <strong>Penetapan Gaji</strong>                
            </div>            
        </div>   
        <div class="control-group">
            <label for="select" class="control-label">Imbalan Kerja</label>
            <div class="controls">
                <?php echo form_dropdown('imbalan_kerja', $imbalan_kerja, !empty($default->imbalan_kerja_id) ? $default->imbalan_kerja_id : '', 'class="span6 chosen"'); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Tunjangan Kesejahteraan</label>
            <div class="controls">
                <?php echo form_dropdown('tunjangan_kesejahteraan', $tunjangan_kesejahteraan, !empty($default->tunjangan_kesejahteraan_id) ? $default->tunjangan_kesejahteraan_id : '', 'class="span6 chosen"'); ?>
            </div>
        </div> 
        <div class="control-group">
            <label for="select" class="control-label">Tunjangan Jabatan</label>
            <div class="controls">
                <?php echo form_dropdown('tunjangan_jabatan', $tunjangan_jabatan, !empty($default->ref_tunjangan_jabatan_id) ? $default->ref_tunjangan_jabatan_id : '', 'class="span6 chosen"'); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Terhitung mulai tanggal</label>
            <div class="controls">
                <div class="input-append date" id="dp3" style="margin-right: 30px;" data-date="<?php echo!empty($default->tunjangan_terhitung_mulai) ? date('d-m-Y', strtotime($default->tunjangan_terhitung_mulai)) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('tunjangan_terhitung_mulai', !empty($default->tunjangan_terhitung_mulai) ? date('d-m-Y', strtotime($default->tunjangan_terhitung_mulai)) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Kenaikan berikutnya</label>
            <div class="controls">
                <div class="input-append date" id="dp3" style="margin-right: 30px;" data-date="<?php echo!empty($default->tunjangan_kenaikan_berikutnya) ? date('d-m-Y', strtotime($default->tunjangan_kenaikan_berikutnya)) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('tunjangan_kenaikan_berikutnya', !empty($default->tunjangan_kenaikan_berikutnya) ? date('d-m-Y', strtotime($default->tunjangan_kenaikan_berikutnya)) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>        
		<span class="required">* harus diisi</span>
        <div class="form-actions">

            <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput-nppgp', '#button-back', '#form-content-modal')")); ?>
            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id, \'#form-content-modal\')')); ?>
        
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<script type="text/javascript">

    function informasi_pegawai(item) 
    {
        $('#kd_cabang').val(item.kd_cabang);
        $('#kd_unit_kerja').val(item.kd_unit_kerja);
        $('#kd_jabatan').val(item.kd_jabatan);
        $('#kd_level').val(item.kd_level);

        $('#info_loker').html(': ' + item.nama_cabang);
        $('#info_unit_kerja').html(': ' + item.nama_unit_kerja);
        $('#info_jabatan').html(': ' + item.nama_jabatan);
        $('#info_level').html(': ' + item.keterangan_level + ' ('+ item.kd_level +')');        
    }

    $(function() {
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
                
                //$('#pangkat_baru option[value='+selectedState.kd_level+']').attr('selected','selected');  
                $('#pangkat_lama').val(selectedState.kd_level);  
                // $('#pangkat_baru').val(selectedState.kd_level);          
                // $('#pangkat_baru').val(selectedState.kd_pangkat);
                ///alert(selectedState.kd_level);

                return item;
            }
        });

        $("#nama").change(function() {

            var nama        = $(this).val();
            var temp_nama   = $('#temp_nama').val();

            if (nama === '' || nama !== temp_nama) {
                var datareset = {
                    nama_cabang: '-',
                    nama_unit_kerja: '-',
                    nama_jabatan: '-',
                    keterangan_level: '-',
                    kd_level: '-'
                };

                informasi_pegawai(datareset);
            }
        });

    });
</script>