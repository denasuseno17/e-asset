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
            <label for="password" class="control-label">Nama Group <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('nama', !empty($default->nama_grup_menu) ? $default->nama_grup_menu : '', 'class="span6"'); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="password" class="control-label">Icon</label>
            <div class="controls">
                <?php echo form_dropdown('icon', hgenerator::font_awesome(), !empty($default->icon) ? $default->icon : '', 'id="sico" class="select2-me input-xlarge"'); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Urutan</label>
            <div class="controls">
                <?php echo form_input('urutan', !empty($default->urutan) ? $default->urutan : '', 'class="span2 numeric"') ?>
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
        select2_icon('sico');
    });
</script>