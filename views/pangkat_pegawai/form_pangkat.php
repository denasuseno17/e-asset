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
            <label for="select" class="control-label">Pangkat Barku</label>
            <div class="controls">
                <?php echo form_dropdown('pangkat_baru', $level_options, !empty($default->kd_level) ? $default->kd_level : '', 'class="span3 chosen"'); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">No. SK</label>
            <div class="controls">
                <?php echo form_input('no_sk', !empty($default->no_sk) ? $default->no_sk : '', 'id="no_sk" class="span5"'); ?>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Tanggal SK</label>
            <div class="controls">
                <div class="input-append date" id="dp2" style="margin-right: 30px;" data-date="<?php echo!empty($default->tanggal_sk) ? date('d-m-Y', strtotime($default->tanggal_sk)) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('tanggal_sk', !empty($default->tanggal_sk) ? date('d-m-Y', strtotime($default->tanggal_sk)) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Tanggal Mulai Berlaku</label>
            <div class="controls">
                <div class="input-append date" id="dp3" style="margin-right: 30px;" data-date="<?php echo!empty($default->tanggal_mulai_berlaku) ? date('d-m-Y', strtotime($default->tanggal_mulai_berlaku)) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('tanggal_mulai_berlaku', !empty($default->tanggal_mulai_berlaku) ? date('d-m-Y', strtotime($default->tanggal_mulai_berlaku)) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>
        <div class="control-group">
            <label for="select" class="control-label">Keterangan</label>
            <div class="controls">
                <?php echo form_textarea('keterangan', !empty($default->keterangan) ? $default->keterangan : '', 'class="span6" rows="4"'); ?>
            </div>
        </div>
        <div class="widgets_area">
            <div class="well-content">
                <div class="well">
                    <div class="pull-left">
                        <?php echo hgenerator::render_button_group($button_group); ?>
                    </div>
                </div>
                <table id="table_list_pegawai" class="table table-striped table-bordered table-hover datatable dataTable">
                    <thead>
                        <tr>
                            <th>NPP</th>
                            <th>Nama</th>
                            <th>Area</th>
                            <th>Unit Kerja</th>
                            <th>Pangkat Lama</th>
                            <th>Pangkat Baru</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="default_row_select">
                            <td colspan="7" align="center">Data masih kosong.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="form-actions">
            <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form(this.id)')); ?>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<div id="form-content-modal-pegawai" class="modal fade modal-xxlarge"></div>

<script type="text/javascript">
    window.list_pegawai_id = [];
    
    $(function() {
        $('.chosen').chosen();
        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });
    });

    function delete_row_temp(id) {
        var target = $('#' + id).attr('target-remove');
        $('#table_list_pegawai #content_row_select_' + target).remove();
        window.list_pegawai_id.splice(window.list_pegawai_id.indexOf(target), 1);

        if (window.list_pegawai_id.length === 0)
            $('#table_list_pegawai tbody').html('<tr id="default_row_select"><td colspan="7" align="center">Data masih kosong.</td></tr>');

    }
</script>