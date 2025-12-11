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
            <label for="select" class="control-label">Kode Unit Kerja <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('kd_unit_kerja', !empty($default->kd_unit_kerja) ? $default->kd_unit_kerja : '') ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Nama Unit Kerja <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('nama_unit_kerja', !empty($default->nama_unit_kerja) ? $default->nama_unit_kerja : '', 'class="span7"'); ?>
                <?php echo form_hidden('nama_unit_kerja_temp', !empty($default->nama_unit_kerja) ? $default->nama_unit_kerja : '', 'class="span7"'); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Status <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('status', hgenerator::st_active(), !empty($default->is_active) ? $default->is_active : '', 'class="chosen"'); ?>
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
</script>