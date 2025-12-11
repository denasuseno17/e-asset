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
            <label for="select" class="control-label">Kode Jabatan <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('kd_jabatan', !empty($default->kd_jabatan) ? $default->kd_jabatan : '') ?>
                <?php echo form_hidden('kd_jabatan_temp', !empty($default->kd_jabatan) ? $default->kd_jabatan : '') ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Nama Jabatan <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('nama_jabatan', !empty($default->nama_jabatan) ? $default->nama_jabatan : '', 'class="span8"') ?>
            </div>
        </div>
		
		<div class="control-group">
            <label for="select" class="control-label">Kelompok Jabatan <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('kd_kelompok_jabatan', $kelompokjabatan_options, !empty($default->kd_kelompok_jabatan) ? $default->kd_kelompok_jabatan : '', 'class="chosen"') ?>
            </div>
        </div>
		
        <div class="control-group">
            <label for="select" class="control-label">Jenis Jabatan <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('id_jenis_jabatan', hgenerator::kelompok_jabatan(), !empty($default->id_jenis_jabatan) ? $default->id_jenis_jabatan : '', 'class="chosen"') ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Status <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('status', hgenerator::st_active(), !empty($default->is_active) ? $default->is_active : '', 'class="chosen"') ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Kode Klasifikasi <span class="required">*</span></label>
            <div class="controls">
            <?php echo form_dropdown('kd_klasifikasi', $kd_klasifikasi_options, !empty($default->kd_klasifikasi) ? $default->kd_klasifikasi : '', 'class="chosen"') ?>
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