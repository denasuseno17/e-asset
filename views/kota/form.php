
<div class="box-title">
    <h3><span><?php echo (isset($title)) ? $title : 'Untitle'; ?></span></h3>          
</div>
<div class="box-content">        
    <?php
    $hidden_form = array('id' => !empty($id) ? $id : '');
    echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal'), $hidden_form);
    ?>

        <div class="control-group">
            <label for="select" class="control-label">Nama Kota <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_input('nama_kota', !empty($default->nama_kota) ? $default->nama_kota : '',"class = 'span6'") ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Nama Provinsi <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_dropdown('kd_propinsi', $propinsi_options, !empty($default->kd_propinsi) ? $default->kd_propinsi : '',"class='chosen'") ?>
            </div>
        </div>



    <div class="control-group">
        <label for="password" class="control-label">UMK <span class="required">*</span></label>
        <div class="controls">
            <?php echo anchor(null, '<i class="icon-plus"></i> Tambah UMK', array('onclick' => 'add_umk_form()', 'class' => 'blue btn')); ?>

            <div style="margin-top: 5px;">
                <table class="table table-striped table-bordered table-hover datatable dataTable">
                    <thead>
                        <tr>
                            <th class="span1">No</th>
                            <th class="span3">Tahun</th>
                            <th class="span3">Nilai</th>
                            <th>Keterangan</th>
                            <th class="span1">Aksi</th>
                        </tr>
                    </thead>
                    <tbody style="display: none;" id="temp_umk_form">
                        <tr>
                            <td class="text-center umk_form_row_no">1</td>
                            <td class="text-center">
                               
                                    <?php echo form_input('tahun_temp', '', 'class="span10 text-right  tahun_temp"'); ?>
                               
                            </td>
                            <td class="text-center">
                                <div class="input-prepend">
                                    <span class="add-on">Rp</span>
                                    <?php echo form_input('umk_temp', '', 'class="span10 text-right numeric umk_temp"'); ?>
                                </div>
                            </td>
                            <td>
                                <?php echo form_textarea('keterangan_temp', '', 'class="span12 keterangan_temp"'); ?>
                            </td>
                            <td class="text-center">
                                <?php
                                echo anchor(null, '<i class="icon-minus"></i>', array('class' => 'btn transparant button_temp'));
                                ?>
                            </td>
                        </tr>
                    </tbody>
                    <tbody id="umk_form">
                        <?php
                        if (count($data_umk) > 0) :
                            $idx = 0;
                            foreach ($data_umk as $value) :
                                $idx++;
                                ?>
                                <tr id="pkp_form_<?php echo $idx; ?>">
                                    <td class="text-center pkp_form_row_no"><?php echo $idx; ?></td>
                                    <td class="text-center">
                                        
                                            
                                            <?php echo form_input('tahun_form[]', $value->tahun, 'class="span10 text-right  tahun_temp"'); ?>
                                       
                                    </td>
                                    <td class="text-center">
                                        <div class="input-prepend">
                                            <span class="add-on">Rp</span>
                                            <?php echo form_input('umk_form[]', $value->umk, 'class="span10 text-right autoNumeric umk_temp"'); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php echo form_textarea('keterangan_form[]', $value->keterangan, 'class="span12 keterangan_temp"'); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        echo anchor(null, '<i class="icon-minus"></i>', array('class' => 'btn transparant button_temp', 'onclick' => 'remove_umk_form(' . $idx . ')'));
                                        ?>
                                    </td>
                                </tr>
                                <?php
                            endforeach;
                        else :
                            ?>
                            <tr id="umk_form_1">
                                <td class="text-center umk_form_row_no">1</td>
                                <td class="text-center">
                                
                                        <?php echo form_input('tahun_form[]', '', 'class="span10 text-right  tahun_temp"'); ?>
                                
                                </td>
                                <td class="text-center">
                                    <div class="input-prepend">
                                        <span class="add-on">Rp</span>
                                        <?php echo form_input('umk_form[]', '', 'class="span10 text-right autoNumeric umk_temp"'); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php echo form_textarea('keterangan_form[]', '', 'class="span12 keterangan_temp"'); ?>
                                </td>
                                <td class="text-center">
                                    <?php
                                    echo anchor(null, '<i class="icon-minus"></i>', array('class' => 'btn transparant button_temp', 'onclick' => 'remove_pkp_form(1)'));
                                    ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            <?php echo anchor(null, '<i class="icon-plus"></i> Tambah UMK', array('onclick' => 'add_umk_form()', 'class' => 'blue btn')); ?>
            </div>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">Status <span class="required">*</span></label>
        <div class="controls">
            <?php echo form_dropdown('status', hgenerator::st_active(), !empty($default->status) ? $default->status : '',"class='chosen'"); ?>
        </div>
    </div>
    <span class="required">* harus diisi</span>
    <div class="form-actions">
        <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
        <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form(this.id)')); ?>
    </div>

    <?php echo form_close(); ?>

</div>

<script type="text/javascript">
    function render_umk_form() {
        $.each($('#umk_form tr'), function(idx) {
            $(this).attr('id', 'umk_form_' + idx);
            $('.umk_form_row_no', this).html(parseInt(idx) + 1);
            $('.tahun_temp', this).attr('name', 'tahun_form[]');
            $('.umk_temp', this).attr('name', 'umk_form[]');
            $('.keterangan_temp', this).attr('name', 'keterangan_form[]');
            $('.button_temp', this).attr('onclick', 'remove_umk_form(' + idx + ')');
        });
        $('.umk_temp').autoNumeric({aSep: '.', dGroup: '2', aDec: ','});
    }
    function add_umk_form() {
        var temp_umk_form = $('#temp_umk_form').html();
        $('#umk_form').append(temp_umk_form);
        render_umk_form();
    }
    function remove_umk_form(id) {
        bootbox.setBtnClasses({
            CANCEL: '',
            CONFIRM: 'blue'
        });

        bootbox.confirm("Anda yakin akan menghapus lapisan UMR?", "Tidak", "Ya", function(e) {
            if (e) {
                $('#umk_form_' + id).remove();
                if ($('#umk_form tr').length === 0) {
                    add_umk_form();
                }
                render_umk_form();
            }
        });
    }
</script>
<script type="text/javascript">
    $('.numeric').numeric();
    $('.autoNumeric').autoNumeric({aSep: '.', dGroup: '2', aDec: ','});
    $('.umk_temp').autoNumeric({aSep: '.', dGroup: '2', aDec: ','});

    $('.date').datepicker({
        format: 'dd-mm-yyyy'
    });

    $('.chosen').chosen();
</script>