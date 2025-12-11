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
            <label class="control-label">NPP : </label>
            <div class="controls">
                <span class="control-value"><h4><b><?php echo $default->nik; ?></b></h4></span>
            </div>
        </div>
        <div class="control-group">
            <label class="control-label">Nama Pegawai : </label>
            <div class="controls">
                <span class="control-value"><h4><?php echo $default->nama; ?></h4></span>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Foto Pegawai</label>
            <div class="controls">
                <div class="fileupload fileupload-new" data-provides="fileupload">
                    <?php
                    if (!empty($default->foto)) {
                        $gambar = "file/foto/" . $default->foto;
                    } else {
                        $gambar = "images/no_foto.png";
                    }

                    list($width, $height) = getimagesize($gambar);
                    if ($width < $height) {
                        $panjang = '129px';
                        $lebar = '152px';
                    } else {
                        $panjang = '152px';
                        $lebar = '129px';
                    }
                    ?>
                    <div class="fileupload-new thumbnail" style="width: <?php echo $panjang ?>; height: <?php echo $lebar ?>;"> <img src="<?php echo base_url() ?><?php echo $gambar ?>"></div>
                    <div class="fileupload-preview fileupload-exists thumbnail" style="max-width: 200px; max-height: 150px; line-height: 20px;"></div>
                    <div>
                        <span class="btn btn-file">
                            <span class="fileupload-new">Select image</span>
                            <span class="fileupload-exists">Change</span>
                            <?php echo form_upload('foto', !empty($default->foto) ? $default->foto : ''); ?>
                        </span>
                        <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-actions">
            <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id)')); ?>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<script type="text/javascript">
    $(function() {
        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });

        $('.timepicker').timepicker({
            minuteStep: 1,
            showSeconds: true,
            showMeridian: false,
            defaultTime: false
        });

        $('.chosen').chosen();
        $('.uniform').uniform();

        var cache = {};
        var cache_map = {};
        $("#nama").typeahead({
            source: function(query, process) {

                states = [];
                map = {};

                if (query in cache) {
                    map = cache_map[query];
                    process(cache[query]);
                    $('.typeahead').addClass('span7').css('margin-left', 0);
                } else {
                    $.get('<?php echo $pegawai_source; ?>', {query: query}, function(data) {
                        $.each(data, function(i, state) {
                            map[state.nama] = state;
                            states.push(state.nama);
                        });
                        cache[query] = states;
                        cache_map[query] = map;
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
                selectedState = map[item].nik;
                $('#nik').val(selectedState);
                $('#temp_nama').val(item);
                return item;
            }
        });

    });
</script>