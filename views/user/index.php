<div class="inner_content">
    <div class="user_bar">
        <div class="row-fluid">
            <div class="float_left">
                <h3><span><?php echo (isset($title)) ? $title : 'Untitle'; ?></span></h3>
            </div>
        </div>
    </div>
    <div class="widgets_area">     
        <div class="row-fluid">
            <div class="span6">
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

                    <div class="row-fluid">
                        <div class="span12">
                            <div class="well">
                                <div class="well-content clearfix">

                                    <?php echo form_open_multipart('', array('id' => 'ffilter')); ?>
                                    <div class="form_row">
                                        <div class="pull-left span4">
                                            <label class="control-label">NPP / Nama :</label>
                                            <div class="controls">
                                                <?php echo form_input('nama', !empty($default->nama) && !empty($default->nik) ? $default->nik . ' - ' . $default->nama : '', 'id="nama" class="span12 onchange" '); ?>
                                            </div>
                                        </div>
                                        <div class="pull-left span4">
                                            <label class="control-label">Area:</label>
                                            <div class="controls">
                                                <?php echo form_dropdown('select_cabang[]', $options_lokasi_kerja, '', 'id="multiple_select" multiple="multiple" class="span12 onchange"') ?>
                                            </div>
                                        </div>
                                        <div class="pull-left span4">
                                            <label class="control-label">Unit Kerja:</label>
                                            <div class="controls">
                                                <?php echo form_dropdown('unit', $unitkerja_options, '', 'class="onchange chosen span12"'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form_row">
                                        <div class="pull-left span4">
                                            <label class="control-label">Jabatan:</label>
                                            <div class="controls">
                                                <?php echo form_dropdown('jabatan', $jabatan_options, '', 'class="onchange chosen span12"'); ?>
                                            </div>
                                        </div>
                                        <div class="pull-left span4">
                                            <label class="control-label">Role:</label>
                                            <div class="controls">
                                                <?php echo form_dropdown('role', $role_options, '', 'class="onchange chosen span12"'); ?>
                                            </div>
                                        </div>
                                         <div class="pull-left span4">
                                            <label class="control-label">Klasifikasi Jabatan:</label>
                                            <div class="controls">
                                                <?php echo form_dropdown('klasifikasi', $klasifikasi_options, '', 'class="onchange chosen span12"'); ?>
                                            </div>
                                        </div>
 
                                    </div>
                                    <?php echo form_close(); ?>

                                </div>
                            </div> 
                        </div>
                    </div>

                    <div id="content_table" data-source="<?php echo $data_source; ?>" data-filter="#ffilter"></div>
                    <div>&nbsp;</div>
                </div>

                <div id="form-content" class="well-content"></div>
            </div>
        </div>
    </div>
</div>
</div>

<script type="text/javascript">
    $(function () {

        load_table('#content_table', 1);

        $('.onchange').change(function () {
            load_table('#content_table', 1);
        });

        // Multiple select (cluster dan area)
        $('#multiple_select').multipleSelect({
            filter: true,
            placeholder: '--Semua--',
            onClick: function () {
            }
        });

        window.cache = {};
        window.cache_map = {};
        $("#nama").typeahead({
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
                return item;
            }
        });

    });


</script>