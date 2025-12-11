<!--
        author : Dena Agus Suseno
        
-->

<?php
$adding_data = $this->session->userdata('adding_data');
$approval_data = $this->session->userdata('approval_data');
$grup_id = $this->session->userdata('kd_roles');
?>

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




                    <div class="row-fluid">
                        <div class="span12">
                            <div class="well">
                                <div class="well-content clearfix">
                                    <?php echo form_open_multipart('', array('id' => 'ffilter')); ?>
                                    <?php if ($is_sdm) : ?>
                                        <div class="form_row">
                                            <div class="pull-left span3">
                                                <div>
                                                    <label>NPP / Nama</label>
                                                </div>
                                                <div>	
                                                    <?php echo form_input('txtnik', '', 'id="txtnik" class="span12 onchange" '); ?>
                                                    <div class="text-info" >Ketikan NPP/Nama kemudian pilih list Auto Complete</div>                                            
                                                </div>
                                            </div>

                                            <div class="pull-left span3">
                                                <div>
                                                    <label>Pengguna :</label>
                                                </div>
                                                <div>
                                                    <?php echo form_dropdown('select_wilayah', $lokasikerja_options, !empty($default->kd_wilayah) ? $default->kd_wilayah : '', 'id="select_wilayah" class="chosen span12 onchange"') ?>
                                                </div>
                                            </div>
                                            <div class="pull-left span3">
                                                <div>
                                                    <label>Kantor Cabang :</label>
                                                </div>
                                                <div>
                                                     <?php echo form_dropdown('select_cabang', $lokasicabang_options, !empty($default->kd_cabang) ? $default->kd_cabang : '', 'id="select_cabang" class="chosen span12 onchange" data-source="' . $cabang_source . '"') ?>
                                                </div>
                                            </div>

                                            <div class="pull-left span3">
                                                <div>
                                                    <label>Penempatan :</label>
                                                </div>
                                                <div>
                                                    <?php echo form_dropdown('select_lokasi_penempatan', array('' => 'NULL'), !empty($default->kd_cabang_penempatan) ? $default->kd_cabang_penempatan : '', 'id="select_lokasi_penempatan" class="chosen span12 onchange" data-source="' . $penempatan_source . '"') ?>

                                                </div>
                                            </div>


                                        </div> 

                                        <div class="form_row">
                                            <div class="pull-left span3">
                                                <div>
                                                    <label>Jabatan :</label>
                                                </div>
                                                <div>
                                                    <?php echo form_dropdown('select_jabatan', $jabatan_options, '', 'id="select_jabatan" class="chosen span12 onchange" data-source="' . $jabatan_source . '"') ?>
                                                </div>
                                            </div>


                                          
                                        </div>
                                        <div class="form_row">
            
                                          
                                       


          
                                            
                                        </div>
                                    <?php endif; ?>
                                    <?php echo form_close(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="content_table" data-source="<?php echo $data_source; ?>" data-filter="#ffilter"></div>
                    <div>&nbsp;</div>
                </div>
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

        get_options('#select_cabang', {kode: '<?php echo!empty($default->kd_pengguna) ? $default->kd_pengguna : ''; ?>', selected: '<?php echo!empty($default->kd_cabang) ? $default->kd_cabang : ''; ?>'}, true);
        $('#select_wilayah').change(function() {
            var id = $(this).val();
            //alert(id)
            var selected = '';
            get_options('#select_cabang', {kode: id, selected: selected}, true);
        });

        get_options('#select_lokasi_penempatan', {kode: '<?php echo!empty($default->kd_cabang_induk) ? $default->kd_cabang_induk : ''; ?>', selected: '<?php echo!empty($default->kd_cabang) ? $default->kd_cabang : ''; ?>'}, true);
        $('#select_cabang').change(function() {
            var id = $(this).val();
            //alert(id)
            var selected = '';
            get_options('#select_lokasi_penempatan', {kode: id, selected: selected}, true);
        });

        get_options('#select_jabatan', {kode: '<?php echo!empty($default->kd_pengguna) ? $default->kd_pengguna : ''; ?>', selected: '<?php echo!empty($default->kd_cabang) ? $default->kd_cabang : ''; ?>'}, true);
        $('#select_wilayah').change(function() {
            var id = $(this).val();
            //alert(id)
            var selected = '';
            get_options('#select_jabatan', {kode: id, selected: selected}, true);
        });


        load_table('#content_table', 1, tooltips);

        $('.onchange').change(function () {
            load_table('#content_table', 1, tooltips);
        });

        $('.chosen').chosen();

        select2_image('dropdown_print');

        $('#dropdown_print').change(function () {
            var id = $(this).attr('id');
            var val = $(this).val();

            if (val !== '') {
                $(this).attr('data-source', val);
                do_print(id, '#ffilter');
            }
        });

        window.cache = {};
        window.cache_map = {};
        $("#txtnik").typeahead({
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

        // Multiple select (cluster dan area)
        $('#multiple_select').multipleSelect({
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

        // Multiple select (cluster dan area)
        $('#multiple_select3').multipleSelect({
            filter: true,
            placeholder: '--Semua--',
            onClick: function () {
            }
        });
    });
</script>
