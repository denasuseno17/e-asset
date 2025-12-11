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
                    <label class="field_name align_right">Nama Perusahaan</label>
                    <div class="field">
                        <?php echo form_input('nama_perusahaan', !empty($default->nama_perusahaan) ? $default->nama_perusahaan : '', 'class="span6"') ?>
                    </div>
                </div>

                <div class="form_row">
                    <label class="field_name align_right">Nama Pekerjaan</label>
                    <div class="field">
                        <?php echo form_input('nama_pekerjaan', !empty($default->nama_pekerjaan) ? $default->nama_pekerjaan : '', 'class="span6"') ?>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">Jabatan Terakhir</label>
                    <div class="field">
                        <?php echo form_input('jabatan_terakhir', !empty($default->jabatan_terakhir) ? $default->jabatan_terakhir : '', 'class="span6"') ?>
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
                    <label class="field_name align_right">Gaji Terakhir</label>
                    <div class="field">
                        <div class="span6 input-prepend">
                            <span class="add-on">Rp.</span>
                        <?php echo form_input('gaji', !empty($default->gaji) ? $default->gaji : '', 'class="span6"') ?>
                        </div>

                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">Alasan Keluar</label>
                    <div class="field">
                        <?php echo form_textarea('alasan_keluar', !empty($default->alasan_keluar) ? $default->alasan_keluar : '', 'class="span5" rows="4"'); ?>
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