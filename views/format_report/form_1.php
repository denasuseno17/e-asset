
<div class="box-title">
    <h3><span><?php echo (isset($title)) ? $title : 'Untitle'; ?></span></h3>          
</div>
<div class="box-content">        
    <?php
    $hidden_form = array('id' => !empty($id) ? $id : '');
    echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal', 'data-tinymce' => 'true'), $hidden_form);
    ?>
    <div class="control-group">
        <label for="password" class="control-label">Jenis Laporan <span class="required">*</span></label>
        <div class="controls">
            <?php echo form_dropdown('jenis_laporan', $jenis_laporan_options, !empty($default->penghasilan_id) ? $default->penghasilan_id : '', "class='chosen onchange span5' disabled='disabled'") ?>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">Daftar Variabel</label>
        <div class="controls">
            <div class="info alert">
                <div style="font-weight: bold;">Berikut dafar nama variabel yang bisa digunakan:</div>
                <div>
                    {$TANGGAL_CETAK} = Tanggal Cetak
                </div>
                <div>
                    {$PERIODE} = Periode Laporan
                </div>
            </div>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">Format Nama File <span class="required">*</span></label>
        <div class="controls">
            <?php echo form_input('file_name_report', !empty($default->file_name_report) ? $default->file_name_report : '', 'class="span8"'); ?>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">Header</label>
        <div class="controls">
            <?php echo form_textarea('header_report', !empty($default->header_report) ? $default->header_report : '', 'class="span8 tinymce"'); ?>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">Footer</label>
        <div class="controls">
            <?php echo form_textarea('footer_report', !empty($default->footer_report) ? $default->footer_report : '', 'class="span8 tinymce"'); ?>
        </div>
    </div>
    <span class="required">* harus diisi</span>
    <div class="form-actions">
        <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
        <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'reload_page()')); ?>
    </div>

    <?php echo form_close(); ?>

</div>

<script type="text/javascript">
    tinymce.init({
        selector: ".tinymce",
        menubar: false,
        toolbar: " undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent",
        height: "40"
    });
</script>

<script type="text/javascript">

    function render_pkp_form() {
        $.each($('#pkp_form tr'), function(idx) {
            $(this).attr('id', 'pkp_form_' + idx);
            $('.pkp_form_row_no', this).html(parseInt(idx) + 1);
            $('.nama_pejabat_ttd_temp', this).attr('name', 'nama_pejabat_ttd[]');
            $('.nama_pejabat_ttd_temp', this).attr('rel', idx);
            $('.nik_ttd_temp', this).attr('name', 'nik_ttd[]');
            $('.nik_ttd_temp', this).attr('id', 'nik_ttd_' + idx);
            $('.keterangan_ttd_temp', this).attr('name', 'keterangan_ttd[]');
            $('.keterangan_ttd_temp', this).attr('id', 'keterangan_ttd_' + idx);
            $('.button_temp', this).attr('onclick', 'remove_pkp_form(' + idx + ')');
        });

        $(".nama_pejabat_ttd_temp").typeahead({
            source: function(query, process) {

                states = [];
                map = {};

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
                $('#nik_ttd_' + window.temp_focus).val(selectedState.nik);
                $('#keterangan_ttd_' + window.temp_focus).val(selectedState.nama_jabatan);
                return item;
            }
        });

        $('.nama_pejabat_ttd_temp').focus(function() {
            window.temp_focus = $(this).attr('rel');
        });
    }
    function add_pkp_form() {
        var temp_pkp_form = $('#temp_pkp_form').html();
        $('#pkp_form').append(temp_pkp_form);
        render_pkp_form();
    }
    function remove_pkp_form(id) {
        bootbox.setBtnClasses({
            CANCEL: '',
            CONFIRM: 'blue'
        });

        bootbox.confirm("Anda yakin akan menghapus Pejabat Penandatangan?", "Tidak", "Ya", function(e) {
            if (e) {
                $('#pkp_form_' + id).remove();
                if ($('#pkp_form tr').length === 0) {
                    add_pkp_form();
                }
                render_pkp_form();
            }
        });
    }
</script>
<script type="text/javascript">
    $(function() {
        $('.chosen').chosen();

        window.cache = {};
        window.cache_map = {};
        window.temp_focus = '';
        render_pkp_form();
    });
</script>
