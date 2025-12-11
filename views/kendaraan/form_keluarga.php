
<div class="box-title">
    <?php echo (isset($title)) ? $title : 'Untitle'; ?>
</div>
<div class="box-content">
    <?php
    $hidden_form = array('id' => !empty($id) ? $id : '');
    echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal'), $hidden_form);
    ?>
    <div class="form_row">
        <label class="field_name align_right">Status Keluarga</label>
        <div class="field">
            <?php echo form_dropdown('keluarga_status', $keluargastatus_options, '', 'class="span4 onchange"') ?>
        </div>
    </div>

    <div class="form_row">
        <label class="field_name align_right">Nama Keluarga</label>
        <div class="field">
            <?php echo form_input('keluarga_nama', !empty($default->keluarga_nama) ? $default->keluarga_nama : '', 'class="span7"') ?>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Jenis Keluarga</label>
        <div class="field">
            <?php echo form_dropdown('keluarga_jenis', array('' => '--Pilih Jenis Status--', 'Kandung' => 'Kandung', 'Angkat' => 'Angkat'), '', 'class="span3 onchange" id="keluarga_jenis"'); ?>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Akte Keluarga</label>
        <div class="field">
            <?php echo form_input('keluarga_akte', !empty($default->keluarga_akte) ? $default->keluarga_akte : '') ?>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Pendidikan</label>
        <div class="field">
            <?php echo form_dropdown('jenjang', $jenjang_options, '', 'class="span3 onchange"') ?>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Status Pernikahan</label>
        <div class="field">
            <?php echo form_dropdown('status_nikah', array('' => '--Pilih Status Pernikahan--', 'BN' => 'Belum Nikah', 'N' => 'Nikah', 'J' => 'Janda', 'D' => 'Duda'), '', 'class="span4 onchange" id="status_nikah"'); ?>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Keterangan</label>
        <div class="field">
            <?php echo form_textarea('keluarga_keterangan', !empty($default->keluarga_keterangan) ? $default->keluarga_keterangan : '', 'class="span5" rows="4"'); ?>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Tempat Lahir</label>
        <div class="field">
            <?php echo form_input('keluarga_tempat_lahir', !empty($default->keluarga_tempat_lahir) ? $default->keluarga_tempat_lahir : '', 'class="span6"') ?>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Tanggal Lahir</label>
        <div class="field">
            <div class="input-append date" id="dp" data-date="<?php echo $keluarga_tanggal_lahir; ?>" data-date-format="dd-mm-yyyy">
                <?php echo form_input('keluarga_tanggal_lahir', $keluarga_tanggal_lahir, 'class="span8 onchange" readonly=""'); ?>
                <span class="add-on"><i class="icon-calendar"></i></span>
            </div>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Alamat</label>
        <div class="field">
            <?php echo form_textarea('keluarga_alamat', !empty($default->keluarga_alamat) ? $default->keluarga_alamat : '', 'class="span5" rows="4"'); ?>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Agama</label>
        <div class="field">
            <?php echo form_dropdown('keluarga_agama', array('' => '--Pilih Agama--', 'Islam' => 'Islam', 'Kristen Katolik' => 'Kristen Katolik', 'Kristen Protestan' => 'Kristen Protestan', 'Hindu' => 'Hindu', 'Budha' => 'Budha', 'Konghuchu' => 'Konghuchu'), '', 'class="span3 onchange" id="keluarga_agama"'); ?>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Jenis Kelamin</label>
        <div class="field">
            <label class="radio">
                <input type="radio" class="uniform" name="keluarga_gender" value="Laki-laki"> Laki-laki
            </label>
            <label class="radio">
                <input type="radio" class="uniform" name="keluarga_gender" value="Perempuan"> Perempuan
            </label>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Expired</label>
        <div class="field">
            <?php echo form_dropdown('keluarga_expired', array('' => '--Pilih Kebangsaan--', 'WNI' => 'WNI', 'WNA' => 'WNA'), '', 'class="span4 onchange" id="kebangsaan"'); ?>
        </div>
    </div>
    <div class="form_row">
        <label class="field_name align_right">Kebangsaan</label>
        <div class="field">
            <?php echo form_dropdown('kebangsaan', array('' => '--Pilih Kebangsaan--', 'WNI' => 'WNI', 'WNA' => 'WNA'), '', 'class="span4 onchange" id="kebangsaan"'); ?>
        </div>
    </div>

    <div class="form-actions">
        <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
        <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id)')); ?>
    </div>
    <?php echo form_close(); ?>
</div>

<script type="text/javascript">
    $(function() {
        $('.date').datepicker({
            format: 'dd-mm-yyyy',
        });
    });
</script>