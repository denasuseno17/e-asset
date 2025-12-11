
<div class="box-title">
    <?php echo (isset($title)) ? $title : 'Untitle'; ?>
</div>
<div class="box-content">
    <?php
    $hidden_form = array('id' => !empty($id) ? $id : '');
    echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal'), $hidden_form);
    ?>


        <div class="control-group" style="display: none;">
            <label for="select" class="control-label">NPP</label>
            <div class="controls">
                <?php echo form_input('nopol', !empty($default->nopol) ? $default->nopol : '', 'id="nopol" class="span8"'); ?>
                <?php echo form_input('temp_nopol', !empty($default->nama_type) && !empty($default->nopol) ? $default->nopol . ' - ' . $default->nama_type : '', 'id="temp_nopol" class="span8"'); ?>
                
            </div>
        </div>

        <div class="control-group test1">
            <label for="select" class="control-label">Kendaraan<span class="required">*</span></label>
            <div class="controls">
                <?php
                echo form_input('nama_kendaraan', !empty($default->nama_type) && !empty($default->nopol) ? $default->nopol . ' - ' . $default->nama_type : '', 'id="nama_kendaraan" class="span8" ');
                ?>
                <div class="text-info">Ketikan Nopol/Type Kendaraan kemudian pilih list Auto Complete</div>
            </div>
        </div>
        <div class="control-group test1" id="informasi_kendaraan">
            <label for="select" class="control-label">&nbsp;</label>
            <div class="controls">
                <div class="alert alert-info">
                    <strong><u>Informasi Kendaraan : </u></strong>

                    <div class="small-row-information">
                        <label>Pengguna</label>
                        <?php echo form_hidden('kd_pengguna', !empty($default->kd_pengguna) ? $default->kd_pengguna : '-', ' id="kd_pengguna" '); ?>
                        <span id="info_pengguna">: <?php echo!empty($default->nama_pengguna) ? $default->nama_pengguna : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Merk</label>
                        <?php echo form_hidden('kd_merk', !empty($default->kd_merk) ? $default->kd_merk : '-', ' id="kd_merk" '); ?>
                        <span id="nfo_merk">: <?php echo!empty($default->nama_merk) ? $default->nama_merk : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Type</label>
                        <?php echo form_hidden('kd_type', !empty($default->kd_type) ? $default->kd_type : '-', ' id="kd_type" '); ?>
                        <span id="info_type">: <?php echo!empty($default->nama_type) ? $default->nama_type : '-'; ?></span>
                    </div>
                    <div class="small-row-information">
                        <label>Tahun</label>
                        <?php echo form_hidden('thn_buat', !empty($default->thn_buat) ? $default->thn_buat : '-', ' id="thn_buat" '); ?>
                        <span id="info_tahun">: <?php echo!empty($default->thn_buat) ? $default->thn_buat : '-'; ?></span>
                    </div>



                </div>
            </div>
        </div>





        <div class="control-group ">
            <label for="select" class="control-label">Tanggal Service</label>
            <div class="controls">
                <div class="input-append date" id="add_tgl" data-date="<?php echo!empty($default->add_tgl) ? hgenerator::switch_tanggal($default->add_tgl) : date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy">
                    <?php echo form_input('add_tgl', !empty($default->add_tgl) ? hgenerator::switch_tanggal($default->add_tgl) : date('d-m-Y'), 'class="span12 onchange date" readonly=""'); ?>
                    <span class="add-on"><i class="icon-calendar"></i></span>
                </div>
            </div>
        </div>

        <div class="control-group">
            <label for="select" class="control-label">Keterangan <span class="required">*</span></label>
            <div class="controls">
                <?php echo form_textarea('keterangan', !empty($default->keterangan) ? $default->keterangan : ' ', 'class="span9" rows="4"'); ?>
            </div>
        </div>     

    <div class="control-group">
        <label for="select" class="control-label">Tanggal Backup <span class="required">*</span></label>
        <div class="controls">
            <?php echo anchor(null, '<i class="icon-plus"></i> Tambah Tanggal Backup', array('class' => 'btn blue', 'onclick' => 'add_biaya_form()')); ?>
            <table class="table table-striped table-bordered table-hover datatable dataTable" style="margin-top: 10px;">
                <thead>
                    <tr>
                        <th class="span1">No</th>
                        <th class="span1">Jenis Service</th>
                        <th class="span1">Nominal</th>
                        <th class="span1">Aksi</th>
                    </tr>
                </thead>
                <tbody id="lk_temp" style="display: none;">
                    <tr class="lk_tr">
                        <td class="text-center no_lk">1</td>
                        <td class="text-left">
                            <div class="controls">
                            <?php echo form_dropdown('jenis_service', $service_option, !empty($default->id_service) ? $default->id_service : '', 'id="jenis_service" class="chosen "') ?>
                            </div>
                        </td>
                        <td class="text-left">
                            <div class="input-prepend">
                                <span class="add-on">Rp.</span>
                                <?php echo form_input('nominal', !empty($default->nominal) ? $default->nominal : '', 'class="span12 text-right" id="nominal" data-a-dec="," data-a-sep="."'); ?>
                            </div>
                        </td>


                        <td>
                            <?php echo anchor(null, '<i class="icon-minus"></i>', array('class' => 'btn transparant btn_lk')); ?>
                        </td>
                    </tr>
                </tbody>
                <tbody id="lk_list">
                        <?php
                        if (count($detail) > 0) :
                            $idx = 0;
                            foreach ($detail as $value) :
                                $idx++;
                                ?>
                                <tr id="tr_lk_<?php echo $idx; ?>">
                                    <td class="text-center no_lk"><?php echo $idx; ?></td>
                                    <td class="text-left">
                                        <div class="controls">
                                        <?php echo form_dropdown('jenis_service', $service_option, !empty($default->id_service) ? $default->id_service : '', 'id="jenis_service" class="chosen"') ?>
                                        </div>
                                    </td>
                                    <td class="text-left">
                                        <div class="input-prepend">
                                            <span class="add-on">Rp.</span>
                                            <?php echo form_input('nominal', !empty($default->nominal) ? $default->nominal : '', 'class="span12 text-right" id="nominal" data-a-dec="," data-a-sep="."'); ?>
                                        </div>
                                    </td>
       
            

                                    <td class="text-center">
                                        <?php
                                        echo anchor(null, '<i class="icon-minus"></i>', array('class' => 'btn transparant button_temp', 'onclick' => 'remove_biaya_form(' . $idx . ')'));
                                        ?>
                                    </td>
                                </tr>
                                <?php
                            endforeach;
                        else :
                            ?>

                    <tr id="tr_lk_1" class="lk_tr">
                        <td class="text-center no_lk">1</td>
                        <td class="text-left">
                        <div class="controls">
                        <?php echo form_dropdown('jenis_service', $service_option, !empty($default->id_service) ? $default->id_service : '', 'id="jenis_service" class="chosen"') ?>
                        </div>
                        </td>

                        <td class="text-left">
                            <div class="input-prepend">
                                <span class="add-on">Rp.</span>
                                <?php echo form_input('nominal', !empty($default->nominal) ? $default->nominal : '', 'class="span12 text-right" id="nominal" data-a-dec="," data-a-sep="."'); ?>
                            </div>
                        </td>
                        <td>
                            <?php echo anchor(null, '<i class="icon-minus"></i>', array('class' => 'btn transparant btn_lk', 'onclick' => 'remove_biaya_form(1)')); ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
 <?php echo anchor(null, '<i class="icon-plus"></i> Tambah Tanggal Backup', array('class' => 'btn blue', 'onclick' => 'add_biaya_form()')); ?>
        </div>
    </div>




    <span class="required">* harus diisi</span>
    <div class="form-actions">
        <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
        <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form(this.id)')); ?>
    </div>
    <?php echo form_close(); ?>
</div>


<script type="text/javascript">



    function informasi_kendaraan(itemx) {
        $('#kd_pengguna').val(itemx.kd_pengguna);
        $('#kd_merk').val(itemx.type);
        $('#kd_type').val(itemx.merk);
        $('#thn_buat').val(itemx.thn_buat);

        $('#info_pengguna').html(': ' + itemx.nama_pengguna);
        $('#nfo_merk').html(': ' + itemx.nama_merk);
        $('#info_type').html(': ' + itemx.nama_type);
        $('#info_tahun').html(': ' + itemx.thn_buat);
        


    }

    function render_biaya_form() {
        $.each($('#lk_list tr.lk_tr'), function(idx) {
            $(this).attr('id', 'tr_lk_' + idx);
            $('.no_lk', this).html(parseInt(idx) + 1);
            $('.jenis_service', this).attr('name', 'jenis_service[]');
            $('.biaya', this).attr('name', 'biaya[]');
            $('.btn_lk', this).attr('onclick', 'remove_biaya_form(' + idx + ')');
        });

        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });


         
        $('.chosen').chosen();
        $('#nilai').autoNumeric('init');
        $('#nominal').autoNumeric('init');

        $('.timepicker').timepicker({
            minuteStep: 1,
            showSeconds: true,
            showMeridian: false,
            defaultTime: false
        });


    }


 
    function add_biaya_form() {
        var temp_biaya_form = $('#lk_temp').html();
        $('#lk_list').append(temp_biaya_form);
        render_biaya_form();
    }

    function remove_biaya_form(id) {
        bootbox.setBtnClasses({
            CANCEL: '',
            CONFIRM: 'blue'
        });

        bootbox.confirm("Anda yakin akan menghapus lembar kerja?", "Tidak", "Ya", function (e) {
            if (e) {
               // alert(id)
                $('#tr_lk_' + id).remove();
                if ($('#lk_list tr').length === 0) {
                    add_biaya_form();
                }
            }
        });
    }

</script>

<script type="text/javascript">
    $(function () {
        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });

        $('.timepicker').timepicker({
            minuteStep: 1,
            showSeconds: true,
            showMeridian: false,
            defaultTime: false
        });


        $('.format_duit').autoNumeric('init');
        $('.autoNumeric').autoNumeric({aSep: '.', dGroup: '2', aDec: ','});
        $('.numeric').numeric();

         
        $('.chosen').chosen();
        $('#nilai').autoNumeric('init');
        $('#nominal').autoNumeric('init');
//        



       window.cache = {};
        window.cache_map = {};
        $("#nama_kendaraan").typeahead({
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
            matcher: function(itemx) {
                if (itemx.toLowerCase().indexOf(this.query.trim().toLowerCase()) !== -1) {
                    return true;
                }
            },
            updater: function(itemx) {
                selectedState = map[itemx];

                $('#nopol').val(selectedState.nopol);
                $('#temp_nopol').val(itemx);
                informasi_kendaraan(selectedState);
                return itemx;
            }
        });

        
        $("#nama_kendaraan").change(function() {
            var nama_kendaraan = $(this).val();
            var temp_nopol = $('#temp_nopol').val();
            if (nama_kendaraan === '' || nama_kendaraan !== temp_nopol) {
                var datareset2 = {
                    nama_cabang: '-',
                    nama_unit_kerja: '-',
                    nama_jabatan: '-',
                    keterangan_level: '-'
                };
                informasi_kendaraan(datareset2);
            }
        });












    });
</script>