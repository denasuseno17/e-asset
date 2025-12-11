<div class="inner_content">

    <div class="widgets_area">


        <div class="row-fluid">
            <div class="box-title">
                <?php echo (isset($title)) ? $title : 'Untitle'; ?>
            </div>
            <div class="box-content">
                <?php
                $hidden_form = array('id' => !empty($id) ? $id : '');
                echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal'), $hidden_form);
                ?>
                <div class="form_row">
                    <label class="field_name align_right">Nama Kursus</label>
                    <div class="field">
                        <?php echo form_input('nama_kursus', !empty($default->nama_kursus) ? $default->nama_kursus : '', 'class="span6"') ?>
                    </div>
                </div>

                <div class="form_row">
                    <label class="field_name align_right">Lembaga</label>
                    <div class="field">
                        <?php echo form_input('lembaga', !empty($default->lembaga) ? $default->lembaga : '', 'class="span6"') ?>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">Alamat</label>
                    <div class="field">
                        <?php echo form_textarea('alamat', !empty($default->alamat) ? $default->alamat : '', 'class="span5" rows="4"'); ?>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">Tanggal Masuk</label>
                    <div class="field">
                        <div class="input-append date" id="dp1" data-date="<?php echo $tanggal_masuk; ?>" data-date-format="dd-mm-yyyy">
                            <?php echo form_input('tanggal_masuk', $tanggal_masuk, 'class="span8 onchange" readonly=""'); ?>
                            <span class="add-on"><i class="icon-calendar"></i></span>
                        </div>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">Tanggal Keluar</label>
                    <div class="field">
                        <div class="input-append date" id="dp2" data-date="<?php echo $tanggal_keluar; ?>" data-date-format="dd-mm-yyyy">
                            <?php echo form_input('tanggal_keluar', $tanggal_keluar, 'class="span8 onchange" readonly=""'); ?>
                            <span class="add-on"><i class="icon-calendar"></i></span>
                        </div>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">No.Sertifikat</label>
                    <div class="field">
                        <?php echo form_input('no_sertifikat', !empty($default->no_sertifikat) ? $default->no_sertifikat : '', 'class="span4"') ?>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">Tanggal Sertifikat</label>
                    <div class="field">
                        <div class="input-append date" id="dp5" data-date="<?php echo $tanggal_sertifikat; ?>" data-date-format="dd-mm-yyyy">
                            <?php echo form_input('tanggal_sertifikat', $tanggal_sertifikat, 'class="span8 onchange" readonly=""'); ?>
                            <span class="add-on"><i class="icon-calendar"></i></span>
                        </div>
                    </div>
                </div>
				<div class="form_row">
                    <label class="field_name align_right">Nomer SK</label>
                    <div class="field">
                        <?php echo form_input('no_sk', !empty($default->no_sk) ? $default->no_sk : '', 'class="span3"') ?>
                    </div>
                </div>
				
				 
                <div class="form-actions">
                    <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
                    <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id)')); ?>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>      
    </div>
</div>

<script type="text/javascript">
    $(function() {
        $('.date').datepicker({
            format: 'dd-mm-yyyy',
        });
    });
</script>