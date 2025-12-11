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
                    <label class="field_name align_right">Nama Pendidikan</label>
                    <div class="field">
                        <?php echo form_input('nama_sekolah', !empty($default->nama_sekolah) ? $default->nama_sekolah : '', 'class="span6"') ?>
                    </div>
                </div>

                <div class="form_row">
                    <label class="field_name align_right">Jenjang</label>
                    <div class="field">
                        <?php echo form_dropdown('jenjang', $jenjang_options, '', 'class="span3 onchange"') ?>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">Jurusan</label>
                    <div class="field">
                        <?php echo form_input('jurusan', !empty($default->jurusan) ? $default->jurusan : '', 'class="span4"') ?>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">Tahun Masuk</label>
                    <div class="field">
                        <?php echo form_input('tahun_masuk', !empty($default->tahun_masuk) ? $default->tahun_masuk : '', 'class="span2"') ?>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">Tahun Keluar</label>
                    <div class="field">
                        <?php echo form_input('tahun_keluar', !empty($default->tahun_keluar) ? $default->tahun_keluar : '', 'class="span2"') ?>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">No.Ijazah</label>
                    <div class="field">
                        <?php echo form_input('no_ijazah', !empty($default->no_ijazah) ? $default->no_ijazah : '', 'class="span4"') ?>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">Tanggal Ijazah</label>
                    <div class="field">
                        <div class="input-append date" id="dp" data-date="<?php echo $tanggal_ijazah; ?>" data-date-format="dd-mm-yyyy">
                            <?php echo form_input('tanggal_ijazah', $tanggal_ijazah, 'class="span8 onchange" readonly=""'); ?>
                            <span class="add-on"><i class="icon-calendar"></i></span>
                        </div>
                    </div>
                </div>
				<div class="form_row">
                    <label for="select" class="field_name align_right">Attachment Ijazah</label>
                    <div class="field">xxxx
                        <div class="fileupload fileupload-new" data-provides="fileupload">
                            <?php
                            if (!empty($default->file)) {
                                $attachment2 = "file/attachment_pegawai/" . $default->file;
                            } else {
                                $attachment2 = "file/attachment_pegawai";
                            }

                           /* list($width, $height) = getimagesize($gambar);
                            if ($width < $height) {
                                $panjang = '129px';
                                $lebar = '152px';
                            } else {
                                $panjang = '152px';
                                $lebar = '129px';
                            }*/
                            ?>
                            <div class="fileupload-new thumbnail" style="width: 20px <?php //echo $panjang ?>; height: 30px <?php //echo $lebar ?>;"><?php echo base_url() ?><?php echo $attachment2 ?></div>
                            <div class="fileupload-preview fileupload-exists thumbnail" style="max-width: 200px; max-height: 150px; line-height: 20px;"></div>
                            <div>
                                <span class="btn btn-file">
                                    <span class="fileupload-new">Select Ijazah</span>
                                    <span class="fileupload-exists">Change</span>
                                    <?php echo form_upload('attachment_ijazah', !empty($default->attachment_ijazah) ? $default->attachment_ijazah : ''); ?>
                                </span>
                                <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form_row">
                    <label class="field_name align_right">Gelar Akademik</label>
                    <div class="field">
                        <?php echo form_input('gelar', !empty($default->gelar) ? $default->gelar : '', 'class="span2"') ?>
                    </div>
                </div>
				
		
                <div class="form_row">
                    <label class="field_name align_right">Nilai Akhir</label>
                    <div class="field">
                        <?php echo form_input('nilai', !empty($default->nilai) ? $default->nilai : '', 'class="span2"') ?>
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