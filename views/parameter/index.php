<div class="inner_content">
    <div class="user_bar">
        <div class="row-fluid">
            <div class="float_left">
                <h3><span><?php echo (isset($title)) ? $title : 'Untitle'; ?></span></h3>
            </div>
        </div>
    </div>
    <div class="widgets_area">
        <div class="row-fluid">
            <div class="span12">
                <div id="index-content" class="well-content">

                    <?php
                    $hidden_form = array('param_key' => !empty($default->param_key) ? $default->param_key : '');
                    echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal'), $hidden_form);
                    ?>

                    <!--div class="control-group">
                        <label for="password" class="control-label">Shift Normal <span class="required">*</span></label>
                        <div class="controls">
                            
                        <?php
                        echo form_dropdown('config[shift_normal]', $shift_options, hgenerator::GetLabelFromTable($table, array('param_key'          => 'shift_normal'), 'param_value'));
                        ?>    
                            
                            <div class="text-info">Untuk menentukan referensi shift yang merupakan shift normal</div>
                            
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="password" class="control-label">Role SDM <span class="required">*</span></label>
                        <div class="controls">
                        <?php
                        echo form_dropdown('config[role_sdm]', $roles_options, hgenerator::GetLabelFromTable($table, array('param_key'          => 'role_sdm'), 'param_value'));
                        ?> 

                        </div>
                    </div>
                    <div class="control-group">
                        <label for="password" class="control-label">Unit SDM <span class="required">*</span></label>
                        <div class="controls">
                        <?php
                        echo form_dropdown('config[unit_sdm]', $unit_options, hgenerator::GetLabelFromTable($table, array('param_key'          => 'unit_sdm'), 'param_value'));
                        ?>    
                            
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="password" class="control-label">Kantor Pusat <span class="required">*</span></label>
                        <div class="controls">
                        <?php
                        echo form_dropdown('config[kantor_pusat]', $loker_options, hgenerator::GetLabelFromTable($table, array('param_key'          => 'kantor_pusat'), 'param_value'));
                        ?>    
                           
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="password" class="control-label">Step Cuti <span class="required">*</span></label>
                        <div class="controls">
                        <input type="text" class="input-small" name="config[step_cuti]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'step_cuti'), 'param_value'); ?>">
                            
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="password" class="control-label">Step Sakit <span class="required">*</span></label>
                        <div class="controls">
                        <input type="text" class="input-small" name="config[step_sakit]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'step_sakit'), 'param_value'); ?>">
                           
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="password" class="control-label">Step Izin <span class="required">*</span></label>
                        <div class="controls">
                        <input type="text" class="input-small" name="config[step_izin]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'step_izin'), 'param_value'); ?>"> 
                 
                        </div>
					</div>
                    <div class="control-group">
                        <label for="password" class="control-label">Notifikasi Masa Training <span class="required">*</span></label>
                        <div class="controls">
                        <input type="text" class="input-small" name="config[notifikasi_masa_training_habis]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'notifikasi_masa_training_habis'), 'param_value'); ?>"> Hari
                    
                        </div>
                    </div>                    
                    <div class="control-group">
                        <label for="password" class="control-label">Notifikasi MBT<span class="required">*</span></label>
                        <div class="controls">
                        <input type="text" class="input-small" name="config[notifikasi_mbt]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'notifikasi_mbt'), 'param_value'); ?>"> Hari
                        </div>
                    </div>                   
                    <div class="control-group">
                        <label for="password" class="control-label">Notifikasi MPN<span class="required">*</span></label>
                        <div class="controls">
                            <input type="text" class="input-small" name="config[notifikasi_mpn]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'notifikasi_mpn'), 'param_value'); ?>"> Hari
     
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="password" class="control-label">Notifikasi Kontrak Habis<span class="required">*</span></label>
                        <div class="controls">
                            <input type="text" class="input-small" name="config[notifikasi_kontrak_habis]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'notifikasi_kontrak_habis'), 'param_value'); ?>"> Hari
        
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="password" class="control-label">Koefisien Penilai Pertama<span class="required">*</span></label>
                        <div class="controls">
                            <input type="text" class="input-small" name="config[koefisien_penilai_1]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'koefisien_penilai_1'), 'param_value'); ?>">%
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="password" class="control-label">Koefisien Penilai Kedua<span class="required">*</span></label>
                        <div class="controls">
                            <input type="text" class="input-small" name="config[koefisien_penilai_2]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'koefisien_penilai_2'), 'param_value'); ?>">%

                        </div>
                    </div>
                    <div class="control-group">
                        <label for="password" class="control-label">Admin Diklat <span class="required">*</span></label>
                        <div class="controls">
                        <input type="text" class="span6" id="admin_diklat" name="config[admin_diklat]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'admin_diklat'), 'param_value'); ?>">
                        
                            <div class="text-info">Ketikan NPP/Nama kemudian pilih list Auto Complete</div>                                            
                            </div>
                    </div-->

                    <div class="control-group">
                        <label for="password" class="control-label">Nama Klien<span class="required">*</span></label>
                        <div class="controls">
                            <input type="text" class="span6" name="config[client_name]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'client_name'), 'param_value'); ?>">
                           
                        </div>
                    </div>

                    <div class="control-group">
                        <label for="password" class="control-label">Nama Divisi<span class="required">*</span></label>
                        <div class="controls">
                            <input type="text" class="span6" name="config[division_name]" size="50" value="<?php echo hgenerator::GetLabelFromTable($table, array('param_key' => 'division_name'), 'param_value'); ?>">
                            
                        </div>
                    </div>

                    <div class="control-group">
                        <label for="password" class="control-label">THL<span class="required">*</span></label>
                        <div class="controls">
                        <?php
                        echo form_dropdown('config[thl]', $thl_options, hgenerator::GetLabelFromTable($table, array('param_key'          => 'thl'), 'param_value'));
                        ?>    
                           
                        </div>
                    </div>

                    </div>
					<span class="required">* harus diisi</span>
                    <div class="form-actions">
                        <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
                        <?php //echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id)')); ?>
                    </div>

                    <?php echo form_close(); ?>

                </div>
            </div>
        </div>
    </div>

<script type="text/javascript">
    $(function() {
        window.cache = {};
        window.cache_map = {};
        $("#admin_diklat").typeahead({
            source: function(query, process) {

                states = [];
                map = {};

                if (query in window.cache) {
                    map = window.cache_map[query];
                    process(window.cache[query]);
                    $('.typeahead').addClass('span7').css('margin-left', 0);
                } else {
                    $.get('<?php echo base_url('cuti/search_pegawai'); ?>', {query: query}, function(data) {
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
                return item;
            }
        });
    });
</script>
