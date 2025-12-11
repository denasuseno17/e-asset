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
                <?php echo form_dropdown('kd_cabang', array('' => 'NULL'), !empty($default->kd_cabang_induk) ? $default->kd_cabang_induk : '', 'id="kd_cabang" class="chosen" data-source="' . $cabang_source . '"') ?>
              </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Penempatan <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('kd_kcp', $kcp_options, !empty($default->kd_kcp)? $default->kd_kcp : '', 'class="chosen" id="kd_kcp" data-source="' . $penempatan_source . '"'); ?>
              </div>
        </div>


        <div class="control-group">
            <label for="select" class="control-label">Kode Cabang Penempatan <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('kd_cabang_penempatan', !empty($default->kd_cabang_penempatan) ? $default->kd_cabang_penempatan : '', 'id="kd_cabang_penempatan" class="onchange"') ?>
            </div>
        </div>


        <div class="control-group">
            <label for="select" class="control-label">Beban Biaya <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('beban_biaya', hgenerator::beban_biaya(), !empty($default->beban_biaya) ? $default->beban_biaya : '', 'id="beban_biaya" class="chosen span5 input-xlarge"') ?>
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




        get_options('#kd_cabang', {kode: '<?php echo!empty($default->kd_pengguna) ? $default->kd_pengguna : ''; ?>', selected: '<?php echo!empty($default->kd_cabang_bjb) ? $default->kd_cabang_bjb : ''; ?>'}, true);
        $('#kd_pengguna').change(function() {
            var id = $(this).val();
            //alert(id)
            var selected = '';
            get_options('#kd_cabang', {kode: id, selected: selected}, true);
        });


        get_options('#kd_kcp', {kode: '<?php echo!empty($default->kd_cabang_bjb) ? $default->kd_cabang_bjb : ''; ?>', selected: '<?php echo!empty($default->kd_kcp) ? $default->kd_kcp : ''; ?>'}, true);
        $('#kd_cabang').change(function() {
            var id = $(this).val();
            //alert(id)
            var selected = '';
            get_options('#kd_kcp', {kode: id, selected: selected}, true);
        });



        $('#kd_kcp').change(function() {
            var kd_kcp = $(this).val();
            kd_pengguna = document.getElementById('kd_pengguna').value;
            //alert(kd_pengguna+kd_jabatan_induk)
            
            document.getElementById('kd_cabang_penempatan').value = kd_pengguna+kd_kcp;
            var selected = '';
            //get_options('#kd_jabatan', {kode: id, selected: selected}, true);
        });



//        $('#kd_cabang').change(function() {
//            var kd_cabang = $(this).val();
//            //alert(id)
//            document.getElementById('kd_cabang_penempatan').value = kd_cabang;
//            var selected = '';
//            //get_options('#kd_cabang', {kode: id, selected: selected}, true);
//        });

//        window.cache = {};
//        window.cache_map = {};
//        $("#kd_cabang_penempatan").typeahead({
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
//                            if ($.inArray(state.nama_cabang_penempatan, states) === -1) {
//                                map[state.nama_cabang_penempatan] = state;
//                                states.push(state.nama_cabang_penempatan);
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
//                $('#kd_cabang_penempatan').val(selectedState.kd_cabang_penempatan);
//                //document.getElementById('kd_cabang').value = selectedState.kd_cabang;
//                $('#nama_cabang_penempatan').val(item);
//                return item;
//            }
//        });


    $('.chosen').chosen();
</script>