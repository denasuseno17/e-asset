<div class="row-fluid">
    <div class="box-title">
        <?php echo (isset($title)) ? $title : 'Untitle'; ?>
    </div>
    <div class="box-content">
        <?php
        $hidden_form = array('id' => !empty($id) ? $id : '');
        echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal'), $hidden_form);
        ?>
        <table cellspacing="0" cellpadding="0" border="0" class="table table-striped table-bordered table-hover datatable dataTable" id="daftar_lembur_lembar_kerja9">
            <thead>
                <tr>
                    <th rowspan="2" class="cell-first">NO</th>
                    <th rowspan="2">Hari</th>
                    <th rowspan="2">Tanggal</th>
                    <th rowspan="2">Target Kerja Lembur</th>
                    <th colspan="2">Total Waktu Yang Diperlukan</th>
                    <th rowspan="2">Pencapaian Target Kerja Lembur</th>
                </tr>
                <tr class="no-top">
                    <th style="width: 14%;">Mulai</th>
                    <th style="width: 14%;">Selesai</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 0;
                foreach ($data_lkl->result() as $value) :
                    $no++;
                    ?>
                    <tr>
                        <td style="text-align:center;" class="cell-first">
                            <?php
                            echo $no;
                            echo form_hidden('lkl_id[]', $value->lkl_id);
                            ?>
                        </td>
                        <td align="center" cell="hari"><?php echo hgenerator::nama_hari(date('D', strtotime($value->tanggal_lkl))); ?></td>
                        <td align="center" cell="tanggal_lkl"><?php echo hgenerator::switch_tanggal($value->tanggal_lkl); ?></td>
                        <td cell="target"><?php echo $value->target; ?></td>
                        <td align="center" cell="waktu_mulai">
                            <div class="input-append bootstrap-timepicker">
                                <?php echo form_input('jam_mulai[]', !empty($default->lembur_mulai) ? date('H:i:s', strtotime($default->lembur_mulai)) : date('H:i:s'), 'class="span8 timepicker" '); ?>
                                <span class="add-on"><i class="icon-time"></i></span>
                            </div>
                        </td>
                        <td align="center" cell="waktu_selesai">
                            <div class="input-append bootstrap-timepicker">
                                <?php echo form_input('jam_selesai[]', !empty($default->lembur_mulai) ? date('H:i:s', strtotime($default->lembur_mulai)) : date('H:i:s'), 'class="span8 timepicker" '); ?>
                                <span class="add-on"><i class="icon-time"></i></span>
                            </div>
                        </td>
                        <td cell="pencapaian">
                            <?php echo form_textarea('pencapaian[]', '', 'class="span12"'); ?>
 							                    
                        </td>
                    </tr>
                    <?php
                endforeach;
                ?>
            </tbody>
        </table>
        <div class="form-actions">
            <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#form-content-lkl')")); ?>
            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id, \'#form-content-lkl\')')); ?>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        $('.timepicker').timepicker({
            minuteStep: 1,
            showSeconds: true,
            showMeridian: false,
            defaultTime: false
        });
    });
</script>