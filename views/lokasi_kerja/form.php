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
                <?php echo form_dropdown('kd_pengguna', $jenis_options, !empty($default->kd_pengguna)? $default->kd_pengguna : '', 'class="chosen" id="kd_pengguna"'); ?>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Cabang <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('kd_cabang_bjb', $cabang_options, !empty($default->kd_cabang_bjb)? $default->kd_cabang_bjb : '', 'class="chosen" id="kd_cabang_bjb"'); ?>
            </div>
        </div>


        <div class="control-group">
            <label for="select" class="control-label">Kode Cabang <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('kd_cabang', !empty($default->kd_cabang) ? $default->kd_cabang : '', 'id="kd_cabang" class="" ' ) ?>
                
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


        $('#kd_cabang_bjb').change(function() {
            var kd_cabang_bjb = $(this).val();
            kd_pengguna = document.getElementById('kd_pengguna').value;
            //alert(kd_pengguna+kd_jabatan_induk)
            
            document.getElementById('kd_cabang').value = kd_pengguna+kd_cabang_bjb;
            var selected = '';
            //get_options('#kd_cabang_bjb', {kode: id, selected: selected}, true);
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
//                            if ($.inArray(state.nama_cabang, states) === -1) {
//                                map[state.nama_cabang] = state;
//                                states.push(state.nama_cabang);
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
//                $('#nama_cabang').val(item);
//                return item;
//            }
//        });
    
    
</script>