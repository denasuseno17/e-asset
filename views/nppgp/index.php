<?php
$adding_data = $this->session->userdata('adding_data');
$approval_data = $this->session->userdata('approval_data');
$grup_id = $this->session->userdata('kd_roles');
?>

<div class="inner_content"> 
    <div class="widgets_area">
        <div class="row-fluid">

            <!-- TAB MENU -->
            <div class="navbar-inner">
                <ul class="nav nav-tabs" id="myTabs">
                    <li class="active"><a href="#tabs-1" data-toggle="tab">List NPPGP</a></li>  
                    <li class=""><a href="#tabs-2" data-toggle="tab">NPPGP Menunggu Approval</a></li>
                </ul>
            </div>
            <!-- TAB MENU -->

            <div class="tab-content">

                <!-- TAB 1 -->
                <div class="tab-pane no_padding active" id="tabs-1">
                    <div class="span12">
                        <div id="index-content" class="well-content">

                            <?php if ($this->access_right->otoritas('print')) : ?>

                                <div class="well">                                   
                                    <div class="pull-right">
                                        <?php echo hgenerator::render_button_group($print_group); ?>
                                    </div>
                                </div>

                            <?php endif; ?>

                            <?php if ($this->access_right->otoritas('add') || $this->access_right->otoritas('delete')) : ?>

                                <div class="row-fluid">
                                    <div class="span12">
                                        <div class="well">
                                            <div class="well-content clearfix">
                                                <?php echo form_open_multipart('', array('id' => 'ffilter1')); ?>
                                                <div class="form_row">
                                                    <div class="pull-left span3">
                                                        <div>
                                                            <label>NPP / Nama</label>
                                                        </div>
                                                        <div>	
                                                            <?php echo form_input('txtnik', !empty($default->nama) && !empty($default->nik) ? $default->nik . ' - ' . $default->nama : '', 'id="txtnik1" class="span12 onchange1" '); ?>
                                                            <div class="text-info" style="display: none;">Ketikan NPP/Nama kemudian pilih list Auto Complete</div>                                            
                                                        </div>
                                                    </div>
                                                    <div class="pull-left span3">
                                                        <label class="control-label">Pangkat :</label>
                                                        <div class="controls">
                                                            <?php echo form_dropdown('select_level', $level_options, '', 'class="chosen  onchange1 span12"') ?>
                                                        </div>
                                                    </div>
                                                    <div class="pull-left span3">
                                                        <div>
                                                            <label>Area :</label>
                                                        </div>
                                                        <div>
                                                            <?php echo form_dropdown('select_cabang[]', $options_lokasi_kerja, '', 'id="multiple_select1" multiple="multiple" class="span12 onchange1"') ?>
                                                        </div>
                                                    </div>
                                                    <div class="pull-left span3">
                                                        <div>
                                                            <label>Unit Kerja :</label>
                                                        </div>
                                                        <div>
                                                            <?php echo form_dropdown('select_unit_kerja', $unitkerja_options, '', 'class="chosen span12 onchange1"') ?>
                                                        </div>
                                                    </div>
                                                </div> 

                                                <div class="form_row">
                                                    <div class="pull-left span3">
                                                        <div>
                                                            <label>Jabatan :</label>
                                                        </div>
                                                        <div>
                                                            <?php echo form_dropdown('select_jabatan', $jabatan_options, '', 'class="chosen span12 onchange1"') ?>
                                                        </div>
                                                    </div>
                                                    <div class="pull-left span3">										
                                                        <div>
                                                            <label>Status Pegawai :</label>
                                                        </div>
                                                        <div>
                                                            <?php echo form_dropdown('status', $status_options, ($this->input->get('trainee') == 't' ? '03' : ''), 'class="chosen span12 onchange1" id="status"'); ?>
                                                        </div>
                                                    </div>   
                                                    <div class="pull-left span3">
                                                        <div>
                                                            <label>Jenis Kelamin :</label>
                                                        </div>
                                                        <div>
                                                            <?php echo form_dropdown('gender', hgenerator::opsi_gender('', '--Semua--'), '', 'class="chosen span12 onchange1" id="gender"'); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div id="content_table_1" data-source="<?php echo $data_source_1; ?>" data-filter="#ffilter1"></div>
                            <div>&nbsp;</div>
                        </div>
                    </div>
                </div>
                <!-- TAB 1 -->

                <!-- TAB 2 -->
                <div class="tab-pane no_padding" id="tabs-2">
                    <div class="span12">
                        <div id="index-content" class="well-content">

                            <?php if ($this->access_right->otoritas('add') || $this->access_right->otoritas('print')) : ?>

                                <div class="well">
                                    <div class="pull-left">
                                        <?php echo hgenerator::render_button_group($button_group); ?>
                                    </div>
                                    <div class="pull-right">
                                        <?php echo hgenerator::render_button_group($print_group); ?>
                                    </div>
                                </div>

                            <?php endif; ?>

                            <?php if ($this->access_right->otoritas('add') || $this->access_right->otoritas('delete')) : ?>

                                <div class="row-fluid">
                                    <div class="span12">
                                        <div class="well">
                                            <div class="well-content clearfix">
                                                <?php echo form_open_multipart('', array('id' => 'ffilter2')); ?>
                                                <div class="form_row">
                                                    <div class="pull-left span3">
                                                        <div>
                                                            <label>NPP / Nama</label>
                                                        </div>
                                                        <div>   
                                                            <?php echo form_input('txtnik', !empty($default->nama) && !empty($default->nik) ? $default->nik . ' - ' . $default->nama : '', 'id="txtnik2" class="span12 onchange2" '); ?>
                                                            <div class="text-info" style="display: none;">Ketikan NPP/Nama kemudian pilih list Auto Complete</div>                                            
                                                        </div>
                                                    </div>
                                                    <div class="pull-left span3">
                                                        <label class="control-label">Pangkat :</label>
                                                        <div class="controls">
                                                            <?php echo form_dropdown('select_level', $level_options, '', 'class="chosen  onchange2 span12"') ?>
                                                        </div>
                                                    </div>
                                                    <div class="pull-left span3">
                                                        <div>
                                                            <label>Area :</label>
                                                        </div>
                                                        <div>
                                                            <?php echo form_dropdown('select_cabang[]', $options_lokasi_kerja, '', 'id="multiple_select2" multiple="multiple" class="span12 onchange2"') ?>
                                                        </div>
                                                    </div>
                                                    <div class="pull-left span3">
                                                        <div>
                                                            <label>Unit Kerja :</label>
                                                        </div>
                                                        <div>
                                                            <?php echo form_dropdown('select_unit_kerja', $unitkerja_options, '', 'class="chosen span12 onchange2"') ?>
                                                        </div>
                                                    </div>
                                                </div> 

                                                <div class="form_row">
                                                    <div class="pull-left span3">
                                                        <div>
                                                            <label>Jabatan :</label>
                                                        </div>
                                                        <div>
                                                            <?php echo form_dropdown('select_jabatan', $jabatan_options, '', 'class="chosen span12 onchange2"') ?>
                                                        </div>
                                                    </div>
                                                    <div class="pull-left span3">                                       
                                                        <div>
                                                            <label>Status Pegawai :</label>
                                                        </div>
                                                        <div>
                                                            <?php echo form_dropdown('status', $status_options, ($this->input->get('trainee') == 't' ? '03' : ''), 'class="chosen span12 onchange2" id="status"'); ?>
                                                        </div>
                                                    </div>   
                                                    <div class="pull-left span3">
                                                        <div>
                                                            <label>Jenis Kelamin :</label>
                                                        </div>
                                                        <div>
                                                            <?php echo form_dropdown('gender', hgenerator::opsi_gender('', '--Semua--'), '', 'class="chosen span12 onchange2" id="gender"'); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div id="content_table_2" data-source="<?php echo $data_source_2; ?>" data-filter="#ffilter2"></div>
                            <div id="form-content-modal" class="modal fade modal-xlarge"></div>
                            <div>&nbsp;</div>
                        </div>
                    </div>
                </div>
                <!-- TAB 2 -->

            </div>
            <div id="form-content" class="well-content" style="width: 98.5%;"></div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function () {

        var tooltips = function () {
            $('a.btn-tooltip').mouseenter(function () {
                $(this).tooltip('show');
            }).mouseleave(function () {
                $(this).tooltip('hide');
            });
        };

        // Multiple select (cluster dan area)
        $('#multiple_select1').multipleSelect({
            filter: true,
            placeholder: '--Semua--',
            onClick: function () {
            }
        });

        // Multiple select (cluster dan area)
        $('#multiple_select2').multipleSelect({
            filter: true,
            placeholder: '--Semua--',
            onClick: function () {
            }
        });

        load_table('#content_table_1', 1, tooltips);
        load_table('#content_table_2', 1, tooltips);

        $('.onchange1').change(function () {
            load_table('#content_table_1', 1, tooltips);
        });

        $('.onchange2').change(function () {
            load_table('#content_table_2', 1, tooltips);
        });


        $('.chosen').chosen();

        window.cache = {};
        window.cache_map = {};
        $("#txtnik1, #txtnik2, #txtnik3").typeahead({
            source: function (query, process) {

                states = [];
                map = {};

                if (query in window.cache) {
                    map = window.cache_map[query];
                    process(window.cache[query]);
                    $('.typeahead').addClass('span7').css('margin-left', 0);
                } else {
                    $.get('<?php echo $pegawai_source; ?>', {query: query}, function (data) {
                        $.each(data, function (i, state) {
                            if ($.inArray(state.nama, states) === -1) {
                                map[state.nama] = state;
                                states.push(state.nama);
                            }
                        });

                        window.cache[query] = states;
                        window.cache_map[query] = map;
                        process(states);
                        $('.typeahead').addClass('span7').css('margin-left', 0);
                    }, 'json');
                }
            },
            minLength: 3,
            matcher: function (item) {
                if (item.toLowerCase().indexOf(this.query.trim().toLowerCase()) !== -1) {
                    return true;
                }
            },
            updater: function (item) {
                selectedState = map[item];
                $('#nik').val(selectedState.nik);
                $('#temp_nama').val(item);
                return item;
            }
        });

    });
</script>
