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
            <label for="password" class="control-label">Kode <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('kode', !empty($default->kd_level) ? $default->kd_level : '', 'class="span3"'); ?>
                <?php echo form_hidden('kode_temp', !empty($default->kd_level) ? $default->kd_level : ''); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="password" class="control-label">Keterangan Pangkat <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('keterangan', !empty($default->keterangan) ? $default->keterangan : '', 'class="span6"'); ?>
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