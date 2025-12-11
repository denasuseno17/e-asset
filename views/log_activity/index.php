<!--
        author : Dena Agus Suseno 
        last edited : 13.12.03 - 15.29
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
                    <!--div class="well">
                        <div class="pull-left">
                    <?php // echo hgenerator::render_button_group($button_group); ?>
                        </div>
                    </div-->

                    <div class="row-fluid">
                        <div class="span12">
                            <div class="well">
                                <div class="well-content clearfix">
                                    <?php echo form_open_multipart('', array('id' => 'ffilter')); ?>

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
                                                <label>Activity</label>
                                            </div>
                                            <div>	

                                                <?php echo form_input('activity', '', 'id="activity" class="span12 onchange" '); ?>
                                                <!--<div class="text-info" >Ketikan Aktivitas </div>-->       
                                            </div>
                                        </div>

                                        <div class="pull-left span3">
                                            <div>
                                                <label>Mulai Tanggal :</label>
                                            </div>
                                            <div>
                                                <div class="pull-left span12" style="margin-right: 15px;">
                                                    <div class="input-append date dp" data-date="" data-date-format="dd-mm-yyyy">
                                                        <?php echo form_input('range1', '', 'class="span10 onchange" readonly=""'); ?>

                                                        <span class="add-on"><i class="icon-calendar"></i></span>

                                                    </div>
                                                    <!--<div class="text-info" >Cari Berdasarkan Tanggal</div>-->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pull-left span3">
                                            <div>
                                                <label>Sampai Dengan :</label>
                                            </div>
                                            <div>
                                                <div class="pull-left span12" style="margin-right: 15px;">
                                                    <div class="input-append date dp" data-date="" data-date-format="dd-mm-yyyy">
                                                        <?php echo form_input('range2', '', 'class="span10 onchange" readonly=""'); ?>
                                                        <span class="add-on"><i class="icon-calendar"></i></span>
                                                    </div>
                                                </div>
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

                <div id="form-content" class="modal fade modal-xlarge"></div>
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

        load_table('#content_table', 1);

        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });

        $('.onchange').change(function () {
            load_table('#content_table', 1);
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
    });
</script>
