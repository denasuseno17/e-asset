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
            <label for="select" class="control-label">Kanwil <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('kd_kanwil', $kanwil_options, !empty($default->kd_kanwil)? $default->kd_kanwil : '', 'class="chosen" id="kd_kanwil"'); ?>
            </div>
        </div>


        <div class="control-group">
            <label for="select" class="control-label">Kode Cabang <span class="required">*</span> </label>
            <div class="controls span8" >
                <?php echo form_input('kd_cabang_bjb', !empty($default->kd_cabang_bjb) ? $default->kd_cabang_bjb : '','class="span8" id="kd_cabang_bjb" readonly') ?>
            </div>
        </div>
        
        <div class="control-group">
            <label for="select" class="control-label">Nama Cabang <span class="required">*</span> </label>
            <div class="controls span8" >
                <?php echo form_input('nama_cabang_bjb', !empty($default->nama_cabang_bjb) ? $default->nama_cabang_bjb : '','class="span8"') ?>
            </div>
        </div>


        <div class="control-group">
            <label for="select" class="control-label">Alamat </label>
            <div class="controls">
                <?php echo form_textarea('alamat', !empty($default->alamat) ? $default->alamat : '', 'class="span4"') ?>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Nomor Telepon </label>
            <div class="controls">
                <?php echo form_input('telp', !empty($default->telp) ? $default->telp : '', 'class="span4"') ?>
            </div>
        </div>
        
        <div class="control-group">
            <label for="select" class="control-label">Fax </label>
            <div class="controls">
                <?php echo form_input('fax', !empty($default->fax) ? $default->fax : '', 'class="span4"') ?>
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
            format: 'dd-mm-yyyy'
        });
    });

    $('.chosen').chosen();

        $('#kd_kanwil').change(function() {
            var id = $(this).val();
            //alert(id)
            //no_kdcbg();

   		$.ajax({url: "<?php echo base_url(); ?>cabang/cari_cabang",
     
	        type:"POST",
			dataType:"json",
            data:({id}),
			
            beforeSend:function(xhr){
                $("#search2").attr("src","<?php echo base_url();?>/image/tree_loading.gif");
            },
            success:function(data){
			    //$("#loading").dialog('close');
				$("#search2").attr("src","<?php echo base_url();?>/image/toolbar_find2.bmp");

		    $("#kd_cabang_bjb").attr("value",data.urut);
			document.getElementById('kd_cabang_bjb').focus(); 
								  
				
				//alert('No Urutan Kode Cabang Yang Disarankan : '+data.urut); 
				
				  
            }   
 		          
        });  

            var selected = '';
            //get_options('#kd_kcp', {kode: id, selected: selected}, true);
        });

    function no_kdcbg(){

	  // alert('hallo')
      
   		$.ajax({url: "<?php echo base_url(); ?>cabang/cari_cabang",
     
	        type:"POST",
			dataType:"json",
            data:({}),
			
            beforeSend:function(xhr){
                $("#search2").attr("src","<?php echo base_url();?>/image/tree_loading.gif");
            },
            success:function(data){
			    //$("#loading").dialog('close');
				$("#search2").attr("src","<?php echo base_url();?>/image/toolbar_find2.bmp");

		    $("#kd_cabang_bjb").attr("value",data.urut);
			document.getElementById('kd_cabang_bjb').focus(); 
								  
				
				//alert('No Urutan Kode Cabang Yang Disarankan : '+data.urut); 
				
				  
            }   
 		          
        });  

}     
    
    
</script>