<!--
        author : Dena Agus Suseno 
        last edited : 17.12.03 - 09.28
-->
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


                    <div class="well">

                        <div class="pull-left">
                            <?php
                            if ($this->access_right->otoritas('add')) :
                                echo hgenerator::render_button_group($button_add);
                            endif;

                            if ($this->access_right->otoritas('approve')) :
                                echo hgenerator::render_button_group($button_approve);
                            endif;
                            ?>

                        </div>
                        <div class="pull-right">
                            <?php echo hgenerator::render_button_group($print_group); ?>
                        </div>
                    </div>


                    <?php //if ($this->access_right->otoritas('add')) : ?>
                    <div class="row-fluid">
                        <div class="span12">
                            <div class="well">
                                <div class="well-content clearfix">
                                    <?php echo form_open_multipart('', array('id' => 'ffilter')); ?>
                                    <?php if ($is_sdm) : ?>
                                    <div class="form_row">
                                        <div class="pull-left span3">
                                            <div>
                                                <label>NPP & Nama</label>
                                            </div>
                                            <div>	
                                                <input type="text" class="span12 onchange" name="txtnik" id="txtnik">
                                                <div class="text-info">Ketikan NPP/Nama kemudian pilih list Auto Complete</div>                                            </div>
                                        </div>
                                        <div class="pull-left span3">
                                            <div>
                                                <label>Pangkat Baru :</label>
                                            </div>
                                            <div>
                                                <?php echo form_dropdown('select_level', $level_options, '', 'class="chosen span11 onchange"') ?>
                                            </div>
                                        </div>
                                        <div class="pull-left span3">
                                            <div>
                                                <label>Area :</label>
                                            </div>
                                            <div>
                                                <?php echo form_dropdown('select_cabang[]', $options_lokasi_kerja, '', 'id="multiple_select" multiple="multiple" class="span12 onchange"') ?>
                                            </div>
                                        </div>
                                        <div class="pull-left span3">
                                            <div>
                                                <label>Unit Kerja :</label>
                                            </div>
                                            <div>
                                                <?php echo form_dropdown('select_unit_kerja', $unitkerja_options, '', 'class="chosen span11 onchange"') ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    <?php echo form_close(); ?>
                                </div>
                            </div> 
                        </div>
                    </div>
                    <?php //endif; ?>


                    <div id="content_table_pangkat" data-source="<?php echo $data_source; ?>" data-filter="#ffilter"></div>
                    <div>&nbsp;</div>
                </div>

                <div id="form-content" class="well-content"></div>
                <div id="form-content-pangkat" class="modal fade modal-xlarge"></div>
            </div>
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

        load_table('#content_table_pangkat', 1, tooltips);

        $('.onchange').change(function () {
            load_table('#content_table_pangkat', 1, tooltips);
        });

        $('.chosen').chosen();

        // Multiple select (cluster dan area)
        $('#multiple_select').multipleSelect({
            filter: true,
            placeholder: '--Semua--',
            onClick: function () {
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

<?php
if ($apr_list) {
    echo "load_form('button-approval-pangkat-');";
}
?>
    });

    function refresh_table() {
        close_form('button-kembali-home-');
        load_table('#content_table_pangkat', 1, '');
    }
</script>