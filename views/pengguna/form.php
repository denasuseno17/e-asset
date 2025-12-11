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
            <label for="select" class="control-label">Nama Pengguna <span class="required">*</span> </label>
            <div class="controls span8" >
                <?php echo form_input('nama_pengguna', !empty($default->nama_pengguna) ? $default->nama_pengguna : '','class="span8"') ?>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Nomor Dokumen <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('no_dokumen', !empty($default->no_dokumen) ? $default->no_dokumen : '', 'class="span5"') ?>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Tanggal Dokumen</label>
            <div class="controls">
                <div class="input-append date" id="tanggal_kontrak" data-date="<?php echo!empty($default->tanggal_kontrak) ? hgenerator::switch_tanggal($default->tanggal_kontrak) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('tanggal_kontrak', !empty($default->tanggal_kontrak) ? hgenerator::switch_tanggal($default->tanggal_kontrak) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Tanggal Jatuh Tempo</label>
            <div class="controls">
                <div class="input-append date" id="tanggal_akhir" data-date="<?php echo!empty($default->tanggal_akhir) ? hgenerator::switch_tanggal($default->tanggal_akhir) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('tanggal_akhir', !empty($default->tanggal_akhir) ? hgenerator::switch_tanggal($default->tanggal_akhir) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Jenis Dokumen <span class="required">*</span></label>
            <div class="controls">
                <?php
                //echo form_dropdown('jenis_surat', $jenis_surat, !empty($default->jenis_surat) ? $default->jenis_surat: '', 'id="select_jenis_surat" class="chosen input-xlarge" data-source="' . $jenis_surat . '"') 
                echo form_dropdown('jenis_dokumen', $jenis_dokumen    , !empty($default->jenis_dokumen) ? $default->jenis_dokumen : '', 'id="select_no_dokumen" class="chosen input-xlarge"')
                ?>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Nama Dokumen <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('nama_dokumen', !empty($default->nama_dokumen) ? $default->nama_dokumen : '', 'class="span5"') ?>
            </div>
        </div>        

        <div class="control-group">
            <label for="select" class="control-label">Dokumen Pendukung <span class="required" id="group_surat_dokter" style="display: none;">*</span></label>
            <div class="controls">
                <div class="fileupload fileupload-new" data-provides="fileupload">
                    <div class="input-append">
                        <div class="uneditable-input span3">
                            <i class="icon-file fileupload-exists"></i> <span class="fileupload-name fileupload-preview"></span>
                        </div>
                        <span class="btn btn-file">
                            <span class="fileupload-new">Select file</span>
                            <span class="fileupload-exists">Change</span>
                            <?php echo form_upload('attachment'); ?>
                        </span>
                        <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Keterangan <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_textarea('keterangan', !empty($default->keterangan) ? $default->keterangan : '', 'class="span9" rows="4"'); ?>
            </div>
        </div>  

        <div class="control-group">
            <label for="select" class="control-label">Status <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('status', hgenerator::st_active(), !empty($default->is_active) ? $default->is_active : '', 'class="chosen"') ?>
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
        
        $('.chosen').chosen();
        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });
    });

</script>