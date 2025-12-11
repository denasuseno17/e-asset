<div class="row-fluid">
	<div class="box-title">
        Preview foto <?php echo $status; ?> E-Asset
    </div>
    <div class="box-content" style="text-align:center;">    	
    	<img src="<?php echo base_url(); ?>file/<?php echo $status; ?>/<?php echo $foto; ?>" style="width:400px;">
    </div>
    <div class="form-actions">
        <?php echo anchor(null, '<i class="icon-circle-cross"></i> Tutup', array('id' => 'button-back-eksternal', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id, \'#form-content-preview-file\')')); ?>
    </div>
</div>