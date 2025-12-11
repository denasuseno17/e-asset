<?php $kd_roles = $this->session->userdata('kd_roles'); ?>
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
                <div class="well">
                    <div class="pull-left">
                        <?php echo hgenerator::render_button_group($button_group); ?>
                    </div>
                </div>

                <div class="well-content no_padding">
                    <div class="navbar-inner">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#example-tab1" data-toggle="tab">Data Detail</a></li>
                            <li><a href="#example-tab2" data-toggle="tab">Data Riwayat Service</a></li>
                        </ul>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane active" id="example-tab1">
                            <div class="inner_content">
                                <div class="widgets_area">
                                    <div class="row-fluid">
                                        <div class="box-title">
                                            <?php echo (isset($title)) ? $title : 'Untitle'; ?>
                                        </div>
                                        <div class="box-content">
                                            <?php
                                            $hidden_form = array('id' => !empty($id) ? $id : '');
                                            echo form_open_multipart($form_action, array('id' => 'finput-manual', 'class' => 'form-horizontal'), $hidden_form);
                                            ?>

                                            <ul class="nav nav-pills">
                                                <li class="active"><a href="#profile-tab1<?php echo $kode; ?>" data-toggle="tab">Data Pokok</a></li>
                                                <li><a href="#profile-tab2<?php echo $kode; ?>" data-toggle="tab">Foto</a></li>
                                                <li><a href="#profile-tab3<?php echo $kode; ?>" data-toggle="tab">Penempatan</a></li>

                                            </ul>

                                            <div class="tab-content">
                                                <div class="tab-pane active" id="profile-tab1<?php echo $kode; ?>">
                                                    <br/>

                                                    <div class="form_row">
                                                        <label class="field_name align_right">Nopol <span class="required">*</span></label>
                                                        <div class="field">
                                                            <?php
                                                            if ($this->is_sdm == '') {
                                                                echo form_input('txtnopol_hide', !empty($default->nopol) ? $default->nopol : '', 'class="span3" readonly');
                                                            } else {
                                                                echo form_input('txtnopol_hide', !empty($default->nopol) ? $default->nopol : '', 'class="span3"  readonly');
                                                            }
                                                            ?>
                                                            <div id="stts" class="help-block" style="text-align:left"></div>
                                                            <input readonly="readonly" name="nopol_before_edit" type="hidden" value="<?php echo!empty($default->nopol) ? $default->nopol : ''; ?>"> 
                                                            <input readonly="readonly" style="border:none;color:#FF2323230" name="ceknik" type="hidden" id="ceknik" />    
                                                            <input readonly="readonly" style="border:none;color:#FF2323230" name="ceknik2" type="hidden" id="ceknik2" />
                                                        </div>
                                                    </div>
                                                    <div class="form_row">
                                                        <label class="field_name align_right">Nopol (Ompang)<span class="required">*</span></label>
                                                        <div class="field">
                                                            <?php echo form_input('nopol_ompang', !empty($default->nopol_ompang) ? $default->nopol_ompang : '', 'class="span3"') ?>
                                                        </div>
                                                    </div>

                                                    <div class="form_row">
                                                        <label class="field_name align_right">Jenis<span class="required">*</span></label>
                                                        <div class="field">
                                                            <?php echo form_dropdown('jenis', $jenis, !empty($default->jenis) ? $default->jenis : '', 'class="chosen" id="jenis"') ?>
                                                        </div>
                                                    </div>

                                                    <div class="form_row">
                                                        <label class="field_name align_right">Merk</label>
                                                        <div class="field">
                                                         <?php echo form_dropdown('merk', $merk, !empty($default->merk) ? $default->merk : '', 'class="chosen" id="jenis"') ?>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="form_row">
                                                        <label class="field_name align_right">Type</label>
                                                        <div class="field">
                                                         <?php echo form_dropdown('type', $type, !empty($default->type) ? $default->type : '', 'class="chosen" id="jenis"') ?>
                                                        </div>
                                                    </div>
                                                    <div class="form_row">
                                                        <label class="field_name align_right">Warna</label>
                                                        <div class="field">
                                                            <?php echo form_input('warna', !empty($default->warna) ? $default->warna : '', 'class="span2"') ?>
                                                        </div>
                                                    </div>
                                                    <div class="form_row">
                                                        <label class="field_name align_right">Silinder</label>
                                                        <div class="field">
                                                            <div class="span6">
                                                            <?php echo form_input('silinder', !empty($default->silinder) ? $default->silinder : '', 'class="span2"') ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                   <div class="form_row">
                                                        <label class="field_name align_right">Tahun Buat</label>
                                                        <div class="field">
                                                            <div class="span6">
                                                            <?php echo form_input('thnbuat', !empty($default->thnbuat) ? $default->thnbuat : '', 'class="span2"') ?>
                                                            </div>
                                                        </div>
                                                    </div>
 
                                                    <div class="form_row">
                                                        <label class="field_name align_right">Tanggal Beli </label>
                                                        <div class="field">
                                                            <div class="input-append date" id="dp" data-date="<?php echo ($default->tgl_beli <> '1000-01-01') ? hgenerator::switch_tanggal($default->tgl_beli) : ''; ?>" data-date-format="dd-mm-yyyy">
                                                                <?php echo form_input('tgl_beli', ($default->tgl_beli <> '1000-01-01') ? hgenerator::switch_tanggal($default->tgl_beli) : '', 'class="span12 onchange date" readonly=""'); ?>
                                                                <span class="add-on"><i class="icon-calendar"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>

  
                                                    <div class="form_row">
                                                        <label class="field_name align_right">No Rangka</label>
                                                        <div class="field">
                                                            <?php echo form_input('norangka', !empty($default->norangka) ? $default->norangka : '', 'class="span5"') ?>
                                                        </div>
                                                    </div>
                                                    <div class="form_row">
                                                        <label class="field_name align_right">No Mesin<span class="required">*</span></label>
                                                        <div class="field">
                                                            <?php echo form_input('nomesin', !empty($default->nomesin) ? $default->nomesin : '', 'class="span5"') ?>
                                                        </div>
                                                    </div>

                                                    <div class="form_row">
                                                        <label class="field_name align_right">No BPKB<span class="required">*</span></label>
                                                        <div class="field">
                                                            <?php echo form_input('nobpkb', !empty($default->nobpkb) ? $default->nobpkb : '', 'class="span3"') ?>
                                                            <input type="file" name="file_bpkb" class="span4">

                                                            <?php
                                                            if ($default->file_bpkb != "") {
                                                                ?>

                                                                <a href="javascript:void(0);" id="button-stnk" onclick="tampilkan_file('<?php echo $default->id_kendaraan; ?>', 'bpkb')">
                                                                    <i class="icon-zoom-in"></i> Tampilkan eksisting file BPKB
                                                                </a>

                                                                <?php
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>


                                                    <div class="form_row">
                                                        <label class="field_name align_right">Tanggal STNK </label>
                                                        <div class="field">
                                                            <div class="input-append date" id="dp" data-date="<?php echo ($default->datestnk <> '1000-01-01') ? hgenerator::switch_tanggal($default->datestnk) : ''; ?>" data-date-format="dd-mm-yyyy">
                                                                <?php echo form_input('datestnk', ($default->datestnk <> '1000-01-01') ? hgenerator::switch_tanggal($default->datestnk) : '', 'class="span9 onchange date" readonly=""'); ?>
                                                                <span class="add-on"><i class="icon-calendar"></i></span>
                                                            </div>
                                                            <input type="file" name="file_stnk" class="span6">
                                                            <?php
                                                            if ($default->file_stnk != "") {
                                                                ?>

                                                                <a href="javascript:void(0);" id="button-stnk" onclick="tampilkan_file('<?php echo $default->id_kendaraan; ?>', 'stnk')">
                                                                    <i class="icon-zoom-in"></i> Tampilkan eksisting file STNK
                                                                </a>

                                                                <?php
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>                                                 


                                                    <!-- frame pop-up untuk file foto, ktp, npwp dan jamsostek -->
                                                    <div id="form-content-preview-file" class="modal fade modal-xlarge"></div>
                                                    <div id="tempbutton"></div>

                                       

                                                </div>
                                                <div class="tab-pane" id="profile-tab2<?php echo $kode; ?>">
                                                    <br/><br/>
                                                    <div class="form_row">
                                                        <label for="select" class="field_name align_right">Foto Kendaraan</label>
                                                        <div class="field">
                                                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                                                <?php
                                                                if (!empty($default->foto)) {
                                                                    $gambar = "file/foto/" . $default->foto;
                                                                    if (file_exists($gambar))
                                                                        $gambar = "file/foto/" . $default->foto;
                                                                    else
                                                                        $gambar = "images/car.png";
                                                                } else
                                                                    $gambar = "images/car.png";

                                                                echo '';
                                                                ?>
                                                                <div class="fileupload-new thumbnail" style="width: 200px; height: 150px;"> <img src="<?php echo base_url() ?><?php echo $gambar ?>"></div>
                                                                <div class="fileupload-preview fileupload-exists thumbnail" style="max-width: 200px; max-height: 150px; line-height: 20px;"></div>
                                                                <div class="text-info" >Max. Ukuran file diupload 200 Kb</div>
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
                                                </div>
 <div class="tab-pane" id="profile-tab3<?php echo $kode; ?>">
                                                    <br/>
                                                    <!--ul class="breadcrumb">
                                                            <li class="active"><a href="#"><h4><span><i class="icon-home"></i> Data Alamat KTP</span></h4></a></li>
                                                    </ul-->
                                                    <!--div class="form_row">
                                                        <label class="field_name align_right">Menempati Rumah Dinas <span class="required">*</span></label>
                                                        <div class="field">
                                                            <?php
                                                            echo form_radio('st_rumah_dinas', 't', !empty($default->st_rumah_dinas) ? ($default->st_rumah_dinas == 't' ? true : false) : '' ) . ' Ya ';
                                                            echo form_radio('st_rumah_dinas', 'f', !empty($default->st_rumah_dinas) ? ($default->st_rumah_dinas == 'f' ? true : false) : '' ) . ' Tidak ';
                                                            ?>
                                                        </div>
                                                    </div-->
                                                    
                                                     <div class="form_row" id="milik">
                                                        <label class="field_name align_right">Milik </label>
                                                        <div class="field">
                                                        <?php echo form_dropdown('milik', hgenerator::opsi_milik(), !empty($default->milik) ? trim($default->milik) : '', 'class="chosen span5" id="milik"'); ?>


                                                        </div>
                                                    </div>


                                                     <div class="form_row" id="investor">
                                                        <label class="field_name align_right">Investor </label>
                                                        <div class="field">
                                                        <?php echo form_dropdown('id_investor', $investor, !empty($default->id_investor) ? $default->id_investor : '', 'class="chosen span6" id="id_investor"') ?>
                                                       

                                                        </div>
                                                    </div>

                                                    <div class="form_row">
                                                        <label class="field_name align_right">Mitra </label>
                                                        <div class="field">
                                                         <?php echo form_dropdown('kd_pengguna', $pengguna, !empty($default->kd_pengguna) ? $default->kd_pengguna : '', 'class="chosen span6" id="kd_pengguna"') ?>
                        

                                                        </div>
                                                    </div>


                                                    <div class="form_row">
                                                        <label class="field_name align_right">Harga Sewa </label>
                                                        <div class="field">
                                                        <span class="add-on">Rp.</span>
                                                           <?php echo form_input('sewa', !empty($default->sewa) ? $default->sewa : '', 'class="span2 text-right" id="sewa" data-a-dec="," data-a-sep="."'); ?>

                                                        </div>
                                                    </div>


                                                    <div class="form_row ">
                                                        <label class="field_name align_right">Harga Perolehan </label>
                                                        <div class="field">
                                                            <span class="add-on">Rp.</span>
                                                           <?php echo form_input('harga_perolehan', !empty($default->harga_perolehan) ? $default->harga_perolehan : '', 'class="span2 text-right" id="harga_perolehan" data-a-dec="," data-a-sep="."'); ?>                                                        
                                                           
                                                        </div>
                                                    </div>

                                                   												
                                                </div>
                        
                                            </div>
                                            <span class="required">* harus diisi</span>	
                                            <div class="form-actions">
                                                <?php
                                            
                                                    echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput-manual', '#button-back');"));
                                                
                                                ?>
                                                <a href="<?php echo base_url('kendaraan'); ?>" id="button-back" class="btn"><i class="icon-circle-arrow-left"></i> Batal</a>
                                            </div>
                                            <div id="dokumen-pendukung-perbuhanan-data" class="modal fade modal-large">
                                                <div class="row-fluid">
                                                    <div class="box-title">Dokumen Pendukung</div>
                                                    <div class="box-content">
                                                        <div class="control-group" style="padding: 0 10px;">
                                                            <label for="password" class="control-label">Silahkan lampirkan dokumen pendukung untuk perubahan data anda!</label>
                                                            <div class="controls">
                                                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                                                    <div class="input-append">
                                                                        <div class="uneditable-input span3">
                                                                            <i class="icon-file fileupload-exists"></i> <span class="fileupload-name fileupload-preview"></span>
                                                                        </div>
                                                                        <span class="btn btn-file">
                                                                            <span class="fileupload-new">Select file</span>
                                                                            <span class="fileupload-exists">Change</span>
                                                                            <?php echo form_upload('dokumen_pendukung'); ?>
                                                                        </span>
                                                                        <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-actions">
                                                            <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput-manual', '#button-back');close_lapirkan_data();")); ?>
                                                            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Tutup', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_lapirkan_data()')); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php echo form_close(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="example-tab2">
                            <div class="inner_content">
                                <div class="widgets_area">
                                    <div class="row-fluid">
                                        <div class="box-title">
                                            <?php echo (isset($title_service)) ? $title_service : 'Untitle'; ?>
                                            <div style="font-size: 12px;"><b>Berisi data seluruh riwayat service </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="widgets_area">
                                    <div style="padding:4px;">
                                        <div class="pull-left">
                                            <?php echo hgenerator::render_button_group($button_group_service); ?>
                                        </div>
                                        <div class="clearfix">&nbsp;</div>
                                    </div>

                                    <?php echo form_open_multipart('', array('id' => 'ffilter_service', 'tools-filter' => false)); ?>
                                    <?php echo form_hidden('nopol', $id) ?>
                                    <?php echo form_close(); ?>
                                    <!--  Data Pendidikan-->
                                    <div id="content_table_service" style="padding:4px;" data-source="<?php echo $data_source_service; ?>" data-filter="#ffilter_service" pagination="false"></div>
                                    <div>&nbsp;</div>
                                </div>
                            </div>
                        </div>
                    

                    </div>
                </div>

                <div id="form-content-keluarga" class="modal fade modal-xlarge"></div>


                
            </div>
        </div>
    </div>
</div>



<script type="text/javascript">
    $(function () {
        $('.date').datepicker({
            format: 'dd-mm-yyyy',
        });
        $('.format_duit').autoNumeric('init');
        $('.autoNumeric').autoNumeric({aSep: '.', dGroup: '2', aDec: ','});
        $('.numeric').numeric();
        $('.chosen').chosen();
         $('#sewa').autoNumeric('init');
         $('#harga_perolehan').autoNumeric('init');
                  
  $('div#investor').hide();
    $('select#milik').change(function () {
        $val = $(this).val();
      
     
        //alert($val)
        


        if ($val == '1') {
            $('div#investor').hide();
        }else{
            $('div#investor').show();
 
        }
    });
 








        
    });
    $(function () {
        load_table('#content_table_keluarga', 1);

        $('.onchange').change(function () {
            load_table('#content_table_keluarga', 1);
        });
    });







    function lampiran_data() {
        $('#dokumen-pendukung-perbuhanan-data').modal({
            "backdrop": "static",
            "keyboard": true,
            "show": true
        });
    }

    function close_lapirkan_data() {
        $('#dokumen-pendukung-perbuhanan-data').modal('hide');
    }

    function tampilkan_file(nik, status)
    {
        var url = '<?php echo base_url(); ?>kendaraan/foto/' + nik + '/' + status;
        var button = '<input type="hidden" id="btn_jamsostek" data-source="' + url + '">';

        $('#tempbutton').html(button);
        load_form_modal('btn_jamsostek', '#form-content-preview-file');
    }
</script>
