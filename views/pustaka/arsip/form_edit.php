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
            <label for="select" class="control-label">Kode arsip <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('txtkd_arsip', !empty($default->kd_arsip) ? $default->kd_arsip : '', 'class="span7"'); ?>
                
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Nama arsip <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('nama_arsip', !empty($default->nama_arsip) ? $default->nama_arsip : '', 'class="span7"'); ?>

            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Unit Kerja <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('kd_unit_kerja', $unit_options, !empty($default->kd_unit_kerja)? $default->kd_unit_kerja : '', 'class="chosen" id="kd_unit_kerja"'); ?>
                
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Jenis Dokumen<span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('jenis_dok', $jenisdok_options, !empty($default->id_jenis_dok)? $default->id_jenis_dok : '', 'class="chosen" id="id_jenis_dok"'); ?>
                
            </div>
        </div>
            <div class="control-group">
                <label for="select" class="control-label">Tanggal Dokumen </label>
                <div class="controls">
                    <div class="input-append date" id="dp" data-date="<?php echo!empty($default->tanggal) ? hgenerator::switch_tanggal($default->tanggal) : ''; ?>" data-date-format="dd-mm-yyyy">
                        <?php echo form_input('tanggal', !empty($default->tanggal) ? hgenerator::switch_tanggal($default->tanggal) : '', 'class="span12 onchange date" readonly=""'); ?>
                        <span class="add-on"><i class="icon-calendar"></i></span>
                    </div>
                </div>
            </div>
            <div class="control-group">
            <label for="select" class="control-label">lampiran <span class="required">*</span></label>
                <div class="controls">
                    <input type="file" name="file_dok" class="span4">  
                     <?php echo '<font color="#FFA500">' . (!empty($default->dokumen) ? anchor('file/dokumen/' . $default->dokumen, $default->dokumen, array('target' => '_blank')) : '-') . '</font>'; ?>    
                </div>

        <div class="control-group">
            <label for="select" class="control-label">Publish</label>
            <div class="controls">
             <?php echo form_checkbox('persekot', 'p', !empty($default->status) && $default->status == 'p' ? true : false); ?> Ya

            </div>
        </div>
                <!--?php
                if ($default->dokumen != "") {
                ?>

 
               <a href="javascript:void(0);" id="button-dok" onclick="tampilkan_file('<?php echo $default->kd_arsip; ?>', 'dokumen')">
              <i class="icon-zoom-in"></i> Tampilkan eksisting file Dokumen
              </a>

              <!--?php
              }
               ?-->

            </div>


            <!-- frame pop-up untuk file foto, ktp, npwp dan jamsostek -->
            <div id="form-content-preview-file" class="modal fade modal-xlarge"></div>
            <div id="tempbutton"></div>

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


    var CI_ROOT = "<?php echo base_url() ?>";



        $.ajax({
            type: "PUT",
            url: CI_ROOT + "arsip/get_code/",
            success: function (hasil) {
                $('#txtkd_arsip').val(hasil);
                
            }

        });

    });
	
	$('.chosen').chosen();
 
    function tampilkan_file(nik, status)
    {
     
        var url = '<?php echo base_url(); ?>arsip/foto/' + nik + '/' + status;
        //alert(url)
        var button = '<input type="hidden" id="btn_jamsostek" data-source="' + url + '">';

        $('#tempbutton').html(button);
        load_form_modal('btn_jamsostek', '#form-content-preview-file');
    }    
    
    
</script>