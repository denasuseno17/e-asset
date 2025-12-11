<div class="row-fluid">
    <div class="box-title">
        <?php echo (isset($title)) ? $title : 'Untitle'; ?>
    </div>
    <div class="well">

        <div class="pull-left">
            <?php echo hgenerator::render_button_group($button_group); ?>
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
                               <label>NPP & Nama</label>
                           </div>
                           <div>
							<input type="text" class="span12 onchange" name="txtnik_app" id="txtnik_app">
							<div class="text-info">Ketikan NPP/Nama kemudian pilih list Auto Complete</div>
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
        <div id="content_table_approval" data-source="<?php echo $data_source_approval; ?>" data-filter="#ffilter_pegawai" pagination="true"></div>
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
        $('.chosen').chosen();
        load_table('#content_table_approval', 1, '#ffilter_pegawai');
        $('.onchange').change(function() {
            load_table('#content_table_approval', 1, '#ffilter_pegawai');
        });
		
        window.cache = {};
        window.cache_map = {};
        $("#txtnik_app").typeahead({
            source: function(query, process) {

                states = [];
                map    = {};

                if (query in window.cache) {
                    map = window.cache_map[query];
                    process(window.cache[query]);
                    $('.typeahead').addClass('span7').css('margin-left', 0);
                } else {
                    $.get('<?php echo $pegawai_source; ?>', {query: query}, function(data) {
                        $.each(data, function(i, state) {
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
            matcher: function(item) {
                if (item.toLowerCase().indexOf(this.query.trim().toLowerCase()) !== -1) {
                    return true;
                }
            },
            updater: function(item) {
                selectedState = map[item];
                $('#nik').val(selectedState.nik);
                $('#temp_nama').val(item);
                return item;
            }
        });		
		
    });

</script>