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
            <label for="select" class="control-label">Menu <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('kd_menu', $menu_options, !empty($default->kd_menu) ? $default->kd_menu : '', 'id="kd_menu" class="chosen"') ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Jumlah Level <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('step', !empty($default->step) ? $default->step : '', 'id="step" class="span6"') ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Jenis <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('jenis', $jenis_options, !empty($default->jenis) ? $default->jenis : '', 'id="jenis" class="chosen"') ?>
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
        $('.chosen').chosen();
    });
</script>