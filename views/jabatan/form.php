<div class="row-fluid">
    <div class="box-title">
        <?php echo (isset($title)) ? $title : 'Untitle'; ?>
    </div>
    <div class="box-content">
        <?php
        $hidden_form = array('id' => !empty($id) ? $id : '');
        echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal'), $hidden_form);
        ?>
        <div class="control-group">
            <label for="select" class="control-label">Pengguna <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('kd_pengguna', $jenis_options, !empty($default->kd_pengguna)? $default->kd_pengguna : '', 'id="kd_pengguna" class="chosen" '); ?>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Jabatan <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('kd_jabatan_induk', $jabatan_options, !empty($default->kd_jabatan_induk)? $default->kd_jabatan_induk : '', 'id="kd_jabatan_induk" class="chosen" '); ?>
            </div>
        </div>


        <div class="control-group">
            <label for="select" class="control-label">Kode Jabatan <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('kd_jabatan', !empty($default->kd_jabatan) ? $default->kd_jabatan : '', 'id="kd_jabatan" class="" ' ) ?>
                
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Status <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('status', hgenerator::st_active(), !empty($default->is_active) ? $default->is_active : 'f', 'id="status" class="chosen input-xlarge"') ?>
            </div>
        </div>


        <span class="required">* harus diisi</span>
        <div class="form-actions">
            <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id)')); ?>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<script type="text/javascript">
    $(function() {
        $('.date').datepicker({
            format: 'dd-mm-yyyy',
        });
    });

    $('.chosen').chosen();




        $('#kd_jabatan_induk').change(function() {
            var kd_jabatan_induk = $(this).val();
            kd_pengguna = document.getElementById('kd_pengguna').value;
            //alert(kd_pengguna+kd_jabatan_induk)
            
            document.getElementById('kd_jabatan').value = kd_pengguna+kd_jabatan_induk;
            var selected = '';
            get_options('#kd_jabatan', {kode: id, selected: selected}, true);
        });



 //       window.cache = {};
//        window.cache_map = {};
//        $("#kd_cabang").typeahead({
//            source: function (query, process) {
//
//                states = [];
//                map = {};
//
//                if (query in window.cache) {
//                    map = window.cache_map[query];
//                    process(window.cache[query]);
//                    $('.typeahead').addClass('span7').css('margin-left', 0);
//                } else {
//                    $.get('<?php echo $lokasi_source; ?>', {query: query}, function (data) {
//                        $.each(data, function (i, state) {
//                            if ($.inArray(state.nama_jabatan, states) === -1) {
//                                map[state.nama_jabatan] = state;
//                                states.push(state.nama_jabatan);
//                            }
//                        });
//
//                        window.cache[query] = states;
//                        window.cache_map[query] = map;
//                        process(states);
//                        $('.typeahead').addClass('span7').css('margin-left', 0);
//                    }, 'json');
//                }
//            },
//            minLength: 3,
//            matcher: function (item) {
//                if (item.toLowerCase().indexOf(this.query.trim().toLowerCase()) !== -1) {
//                    return true;
//                }
//            },
//            updater: function (item) {
//                selectedState = map[item];
//                $('#kd_cabang').val(selectedState.kd_cabang);
//                //document.getElementById('kd_cabang').value = selectedState.kd_cabang;
//                $('#nama_jabatan').val(item);
//                return item;
//            }
//        });
    
    
</script>