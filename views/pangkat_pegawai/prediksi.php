<div class="row-fluid">
    <!--    <div class="box-title">
    <?php //echo (isset($title)) ? $title : 'Untitle'; ?>
        </div>-->
    <div class="box-content">
        <!--        <div class="well">
                    <div class="pull-left">
        </div>-->
        <div class="form-actions">
            <?php echo anchor(null, '<i class="icon-plus"></i> Tambah', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "tambah_data()")); ?>
            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id, \'#form-content-modal-pegawai\')')); ?>
        </div>
    </div>


    <div class="row-fluid ">
        <div class="span12">
            <div class="well">
                <div class="well-content clearfix">
                    <?php echo form_open_multipart('', array('id' => 'ffilter_pegawai')); ?>
                    <div class="form_row">

                        <div class="pull-left span4">
                            <div>
                                <label>Nama :</label>
                            </div>
                            <div>
                                <?php echo form_input('input_nama', '', 'class="span11 onchange"') ?>
                            </div>
                        </div>

                        <div class="pull-left span4">
                            <div>
                                <label>Tanggal Akhir Perhitungan :</label>
                            </div>
                            <div>
                                <div class="input-append date" id="dp" data-date="<?php echo!empty($default->select_tanggal) ? hgenerator::switch_tanggal($default->select_tanggal) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                                    <?php echo form_input('select_tanggal', !empty($default->select_tanggal) ? hgenerator::switch_tanggal($default->select_tanggal) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                                    <span class="add-on"><i class="icon-calendar"></i></span>
                                </div>

                            </div>
                        </div>

                        <div class="pull-left span4">
                            <div>
                                <label>Jenis Penghargaan :</label>
                            </div>
                            <div>
                                <?php //echo form_dropdown('select_penghargaan', $jenispenghargaan_options, '', 'class="chosen span11 onchange"') ?>
                            </div>
                        </div>

                    </div>

                    <div class="form_row">

                        <div class="pull-left span4">
                            <div>
                                <label>Jabatan :</label>
                            </div>
                            <div>
                                <?php echo form_dropdown('select_jabatan', $jabatan_options, '', 'class="chosen span11 onchange"') ?>
                            </div>
                        </div>

                        <div class="pull-left span4">
                            <div>
                                <label>Area :</label>
                            </div>
                            <div>
                                <?php echo form_dropdown('select_cabang', $lokasikerja_options, '', 'class="chosen span11 onchange"') ?>
                            </div>
                        </div>
                        <div class="pull-left span4">
                            <div>
                                <label>Unit Kerja :</label>
                            </div>
                            <div>
                                <?php echo form_dropdown('select_unit_kerja', $unitkerja_options, '', 'class="chosen span11 onchange"') ?>
                            </div>
                        </div>

                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div> 
        </div>
    </div>

    <div style="margin:5px;">
        <div id="content_table_pegawai" data-source="<?php echo $data_source; ?>" data-filter="#ffilter_pegawai" pagination="false"></div>
        <div>&nbsp;</div>
    </div>

</div>



</div>


<script type="text/javascript">
    $(function() {
        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });
    });
    $(function() {
        //$('.chosen').chosen();
        load_table('#content_table_pegawai', 1, '#ffilter');
        $('.onchange').change(function() {
            load_table('#content_table_pegawai', 1, '#ffilter');
        });
    });
    function tambah_data() {
        var count = 0;
        $.each($('.cb_select'), function() {
            if ($(this).is(':checked')) {
                count++;
                var val = $(this).val();
                var content = $('#content_row_' + val).html();
                if ($.inArray(val, window.list_pegawai_id) === -1) {
                    window.list_pegawai_id.push(val);
                    var row = '<tr id="content_row_select_' + val + '">' + content + '</tr>';

                    if (window.list_pegawai_id.length === 1) {
                        $('#table_list_pegawai tbody #default_row_select').replaceWith(row);
                    } else {
                        $('#table_list_pegawai tbody').append(row);
                    }

                    $('#content_row_select_' + val + ' .cb_select').replaceWith('<a href="javascript:void(0)" id="btn-remove-temp-' + val + '" target-remove="' + val + '" class="btn" onclick="delete_row_temp(this.id)"><i class="icon-trash"></i></a>');
                }
            }
        });
        close_form_modal('', '#form-content-modal-pegawai');
    }
</script>