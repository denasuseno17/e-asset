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
            <label for="select" class="control-label">Kode Golongan <span class="required">*</span></label>
            <div class="controls" >
                <?php echo form_input('golongan', !empty($default->golongan) ? $default->golongan : '', 'class="span7"') ?>
            </div>
        </div>
        
        <div class="control-group">
            <label for="select" class="control-label">Golongan Asset<span class="required">*</span></label>
            <div class="controls" >
                <?php echo form_input('nm_golongan', !empty($default->nm_golongan) ? $default->nm_golongan : '', 'class="span7"') ?>
            </div>
        </div>




        <div class="form-actions">
            <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id)')); ?>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>