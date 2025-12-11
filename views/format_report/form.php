
<div class="box-title">
    <h3><span><?php echo (isset($title)) ? $title : 'Untitle'; ?></span></h3>          
</div>
<div class="box-content">        
    <?php
    $hidden_form = array('id' => !empty($id) ? $id : '');
    echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal', 'data-tinymce' => 'true'), $hidden_form);
    ?>
    <div class="control-group">
        <label for="password" class="control-label">Jenis Laporan <span class="required">*</span></label>
        <div class="controls">
            <?php echo form_dropdown('jenis_laporan', $jenis_laporan_options, !empty($default->penghasilan_id) ? $default->penghasilan_id : '', "class='chosen onchange span5' disabled='disabled'") ?>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">NO. REK / G/L</label>
        <div class="controls">
            <?php echo form_input('no_rek_gl', !empty($default->no_rek_gl) ? $default->no_rek_gl : '', 'class="span8"'); ?>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">Daftar Variabel</label>
        <div class="controls">
            <div class="info alert">
                <div style="font-weight: bold;">Berikut dafar nama variabel yang bisa digunakan:</div>
                <div>
                    {$TANGGAL_CETAK} = Tanggal Cetak
                </div>
                <div>
                    {$PERIODE} = Periode Laporan
                </div>
            </div>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">Format Nama File <span class="required">*</span></label>
        <div class="controls">
            <?php echo form_input('file_name_report', !empty($default->file_name_report) ? $default->file_name_report : '', 'class="span8"'); ?>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">Header</label>
        <div class="controls">
            <?php echo form_textarea('header_report', !empty($default->header_report) ? $default->header_report : '', 'class="span8 tinymce"'); ?>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">Footer</label>
        <div class="controls">
            <?php echo form_textarea('footer_report', !empty($default->footer_report) ? $default->footer_report : '', 'class="span8 tinymce"'); ?>
        </div>
    </div>
    <span class="required">* harus diisi</span>
    <div class="form-actions">
        <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
        <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'reload_page()')); ?>
    </div>

    <?php echo form_close(); ?>

</div>

<script type="text/javascript">
    tinymce.init({
        selector: ".tinymce",
        menubar: false,
        toolbar: " undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent",
        height: "40"
    });
</script>

<script type="text/javascript">
    $(function() {
        $('.chosen').chosen();
    });
</script>
