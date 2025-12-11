<div class="span12">
    <div id="index-content" class="well-content">

        <div class="row-fluid">
            <div class="span12">
                <div class="well">
                    <div class="well-content clearfix">
                        <?php echo form_open_multipart('', array('id' => 'ffilter_' . $function_name)); ?>
                        <div class="form_row">
                            <?php if ($type_filter == 'type1'): ?>
                                <div class="pull-left span2 no-search">
                                    <div>  <label>Jenis Grafik :</label> </div>
                                    <div> <?php echo form_dropdown('jenis_grafik', hgenerator::jenis_grafik(), 'column', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                    </div>
                                </div>
                                <div class="pull-left span3 no-search">
                                    <div>  <label>Pilih Data Filter :</label> </div>
                                    <div> <?php echo form_dropdown('waktu', $filter_options, '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                    </div>
                                </div>
                                <div class="pull-left span5">
                                    <div id="box-tanggal-<?php echo $function_name; ?>" class='waktu-<?php echo $function_name; ?>'>
                                        <div>
                                            <label>Sampai dengan tanggal:</label>
                                        </div>
                                        <div class="form_row">
                                            <div class="pull-left span4">
                                                <div>
                                                    <div class="input-append date span9" id="dp" data-date="" data-date-format="dd-mm-yyyy">
                                                        <?php echo form_input('tanggal1', $tanggal1, 'class="span12 onchange-' . $function_name . '"'); ?>
                                                        <span class="add-on"><i class="icon-calendar"></i></span>
                                                    </div>
                                                </div>  
                                            </div>
                                            <div class="pull-left span4" style="display:none;">
                                                <div>
                                                    <div class="input-append date span9" id="dp2" data-date="" data-date-format="dd-mm-yyyy">
                                                        <?php echo form_input('tanggal2', $tanggal2, 'class="span12 onchange-' . $function_name . '"'); ?>
                                                        <span class="add-on"><i class="icon-calendar"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="box-bulan-<?php echo $function_name; ?>" class='waktu-<?php echo $function_name; ?>' style="display:none;">
                                        <div>
                                            <label>Bulanan:</label>
                                        </div>
                                        <div class="form_row">
                                            <div class="pull-left span4">
                                                <div>
                                                    <?php echo form_dropdown('bulanan', $bulan_options, '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                                </div>
                                            </div>

                                            <div class="pull-left span3">
                                                <div>
                                                    <?php echo form_dropdown('bulananth', $tahun_options, '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="box-tahun-<?php echo $function_name; ?>" class='waktu-<?php echo $function_name; ?>' style="display:none;">
                                        <div>
                                            <label>Sampai dengan tahun:</label>
                                        </div>
                                        <div class="form_row">
                                            <div class="pull-left span3">
                                                <div>
                                                    <?php echo form_dropdown('tahun', $tahun_options, !empty($default->meeting_created) ? $default->meeting_created : '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php elseif ($type_filter == 'type2') : ?>
                                <div class="pull-left span2 no-search">
                                    <div>  <label>Jenis Grafik :</label> </div>
                                    <div> <?php echo form_dropdown('waktu', hgenerator::jenis_grafik(''), 'column', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                    </div>
                                </div>

                                <div class="pull-left span3">
                                    <div>  <label>Pengguna :</label> </div>
                                    
                                    <div> 
                                    <?php echo form_dropdown('pengguna', $lokasikerja_options, !empty($default->kd_wilayah) ? $default->kd_wilayah : '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                    </div>
                                </div>

                                <div class="pull-left span2 no-search">
                                    <div>  <label>Pilih Data Filter :</label> </div>
                                    <div> <?php echo form_dropdown('waktu', $filter_options2, '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                    </div>
                                </div>

                                <div class="pull-left span5">
                                    <div id="box-tanggal-<?php echo $function_name; ?>" class='waktu-<?php echo $function_name; ?>'>
                                        <div>
                                            <label>Sampai dengan tanggal:</label>
                                        </div>
                                        <div class="form_row">
                                            <div class="pull-left span4">
                                                <div>
                                                    <div class="input-append date span9" id="dp" data-date="" data-date-format="dd-mm-yyyy">
                                                        <?php echo form_input('tanggal1', $tanggal1, 'class="span12 onchange-' . $function_name . '"'); ?>
                                                        <span class="add-on"><i class="icon-calendar"></i></span>
                                                    </div>
                                                </div>  
                                            </div>
                                            <div class="pull-left span4" style="display:none;">
                                                <div>
                                                    <div class="input-append date span9" id="dp2" data-date="" data-date-format="dd-mm-yyyy">
                                                        <?php echo form_input('tanggal2', $tanggal2, 'class="span12 onchange-' . $function_name . '"'); ?>
                                                        <span class="add-on"><i class="icon-calendar"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="box-bulan-<?php echo $function_name; ?>" class='waktu-<?php echo $function_name; ?>' style="display:none;">
                                        <div>
                                            <label>Bulanan:</label>
                                        </div>
                                        <div class="form_row">
                                            <div class="pull-left span4">
                                                <div>
                                                    <?php echo form_dropdown('bulanan', $bulan_options, '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                                </div>
                                            </div>

                                            <div class="pull-left span3">
                                                <div>
                                                    <?php echo form_dropdown('bulananth', $tahun_options, '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="box-tahun-<?php echo $function_name; ?>" class='waktu-<?php echo $function_name; ?>' style="display:none;">
                                        <div>
                                            <label>Sampai dengan tahun:</label>
                                        </div>
                                        <div class="form_row">
                                            <div class="pull-left span3">
                                                <div>
                                                    <?php echo form_dropdown('tahun', $tahun_options, !empty($default->meeting_created) ? $default->meeting_created : '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php else : ?>
                                <div class="pull-left span2 no-search">
                                    <div>  <label>Jenis Grafik :</label> </div>
                                    <div> <?php echo form_dropdown('waktu', hgenerator::jenis_grafik(''), 'column', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                    </div>
                                </div>

                                <div class="pull-left span3">
                                    <div>  <label>Pengguna :</label> </div>
                                    
                                    <div> 
                                    <?php echo form_dropdown('pengguna', $lokasikerja_options, !empty($default->kd_wilayah) ? $default->kd_wilayah : '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                    </div>
                                </div>

                                <div class="pull-left span2 no-search">
                                    <div>  <label>Pilih Data Filter :</label> </div>
                                    <div> <?php echo form_dropdown('waktu', $filter_options2, '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                    </div>
                                </div>
                                <div class="pull-left span5">
                                    <div id="box-tanggal-<?php echo $function_name; ?>" class='waktu-<?php echo $function_name; ?>'>
                                        <div>
                                            <label>Rentang tanggal:</label>
                                        </div>
                                        <div class="form_row">
                                            <div class="pull-left span4">
                                                <div>
                                                    <div class="input-append date span9" id="dp" data-date="" data-date-format="dd-mm-yyyy">
                                                        <?php echo form_input('tanggal1', $tanggal1, 'class="span12 onchange-' . $function_name . '"'); ?>
                                                        <span class="add-on"><i class="icon-calendar"></i></span>
                                                    </div>
                                                </div>  
                                            </div>
                                            <div class="pull-left" style="padding-top: 9px;">s/d</div>
                                            <div class="pull-left span4">
                                                <div>
                                                    <div class="input-append date span9" id="dp2" data-date="" data-date-format="dd-mm-yyyy">
                                                        <?php echo form_input('tanggal2', $tanggal2, 'class="span12 onchange-' . $function_name . '"'); ?>
                                                        <span class="add-on"><i class="icon-calendar"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="box-bulan-<?php echo $function_name; ?>" class='waktu-<?php echo $function_name; ?>' style="display:none;">
                                        <div>
                                            <label>Bulan:</label>
                                        </div>
                                        <div class="form_row">
                                            <div class="pull-left span4">
                                                <div>
                                                    <?php echo form_dropdown('bulanan', $bulan_options, '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                                </div>
                                            </div>

                                            <div class="pull-left span3">
                                                <div>
                                                    <?php echo form_dropdown('bulananth', $tahun_options, '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="box-tahun-<?php echo $function_name; ?>" class='waktu-<?php echo $function_name; ?>' style="display:none;">
                                        <div>
                                            <label>Tahun:</label>
                                        </div>
                                        <div class="form_row">
                                            <div class="pull-left span3">
                                                <div>
                                                    <?php echo form_dropdown('tahun', $tahun_options, !empty($default->meeting_created) ? $default->meeting_created : '', 'class="span12 chosen onchange-' . $function_name . '"'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php endif; ?>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div> 
            </div>
        </div>
        <div id="chartContainer_<?php echo $function_name; ?>" style="height: 500px; width: 100%;" data-filter="#ffilter_<?php echo $function_name; ?>" data-source="<?php echo $data_source; ?>"></div>
        <!--div style="border-top: 1px dashed #ccc;padding: 10px 0 0 0;">
            <div class="well">
                <div class="header_detail_grafik pull-left">Detail Grafik</div>
                <div class="pull-right"><?php echo hgenerator::render_button_group($print_group); ?></div>
            </div>
            <div id="view_table_<?php echo $function_name; ?>" data-filter="#ffilter_<?php echo $function_name; ?>" data-source="<?php echo $data_source; ?>/table"></div>
        </div-->
        <div>&nbsp;</div>
    </div>
</div>

<script type="text/javascript">
    $(function() {
        $('select[name=waktu]').change(function() {
            var val = $(this).val();
            $('.waktu-<?php echo $function_name; ?>').hide();
            $('#' + val + '-<?php echo $function_name; ?>').show();
        });

        GraphRender('chartContainer_<?php echo $function_name; ?>');
        load_detail_ev('view_table_<?php echo $function_name; ?>');
        $('.onchange-<?php echo $function_name; ?>').change(function() {
            GraphRender('chartContainer_<?php echo $function_name; ?>');
            load_detail_ev('view_table_<?php echo $function_name; ?>');
        });

        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });

        $('.chosen').chosen();
    });
</script>