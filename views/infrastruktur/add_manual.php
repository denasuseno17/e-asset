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
                                                <li class="active"><a href="#profile-tab1" data-toggle="tab">Data Pokok</a></li>
                                                <li><a href="#profile-tab2" data-toggle="tab">Foto</a></li>
                                                <li><a href="#profile-tab3" data-toggle="tab">Penempatan</a></li>

                                            </ul>

                                            <div class="tab-content">
                                                <div class="tab-pane active" id="profile-tab1">
                                                    <br/>

                                                    <div class="form_row">
                                                        <label class="field_name align_right">Kode Barang <span class="required">*</span></label>
                                                        <div class="field">
                                                        <input   name="txtkd_barang" type="text" id="txtkd_barang" data-source="<?php echo base_url() . 'infrastruktur/get_npp' ?>"  />
                                                        </div>
                                                    </div>
                                                    <div class="form_row">
                                                        <label class="field_name align_right">Uraian Barang</label>
                                                        <div class="field">
                                                            <?php echo form_input('uraian_barang', !empty($default->uraian_barang) ? $default->uraian_barang : '', 'class="span3"') ?>
                                                        </div>
                                                    </div>

                                                    <div class="form_row">
                                                        <label class="field_name align_right">Luas <span class="required">*</span></label>
                                                        <div class="field">
                                                            <?php echo form_input('luas', !empty($default->luas) ? $default->luas : '', 'class="span3"') ?>
                                                        </div>
                                                    </div>


                                                    <div class="form_row">
                                                        <label class="field_name align_right">No Sertifikat</label>
                                                        <div class="field">
                                                            <?php echo form_input('no_sertifikat', !empty($default->no_sertifikat) ? $default->no_sertifikat : '', 'class="span3"') ?>
                                                        </div>
                                                    </div>

                                                    <div class="form_row">
                                                    <label class="field_name align_right">lampiran <span class="required">*</span></label>
                                                        <div class="field">
                                                            <input type="file" name="file_sertifikat" class="span4">  
                                                             <?php echo '<font color="#FFA500">' . (!empty($default->file_sertifikat) ? anchor('file/dokumen/' . $default->file_sertifikat, $default->file_sertifikat, array('target' => '_blank')) : '-') . '</font>'; ?>    
                                                        </div>
                                                     </div>


                                                    <div class="form_row">
                                                        <label class="field_name align_right">Tanggal Perolehan </label>
                                                        <div class="field">
                                                            <div class="input-append date" id="dp" data-date="<?php echo!empty($default->tgl_perolehan) ? hgenerator::switch_tanggal($default->tgl_perolehan) : ''; ?>" data-date-format="dd-mm-yyyy">
                                                                <?php echo form_input('tgl_perolehan', !empty($default->tgl_perolehan) ? hgenerator::switch_tanggal($default->tgl_perolehan) : '', 'class="span9 onchange date" readonly=""'); ?>
                                                                <span class="add-on"><i class="icon-calendar"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>      
                                                                                         
                                                    <div class="control-group">
                                                        <label for="password" class="control-label">Keterangan</label>
                                                        <div class="controls">
                                                            <?php echo form_textarea('keterangan', !empty($default->keterangan) ? $default->keterangan : '', 'class="span8" rows="4"'); ?>
                                                        </div>
                                                    </div>

                                                    <!-- frame pop-up untuk file foto, ktp, npwp dan jamsostek -->
                                                    <div id="form-content-preview-file" class="modal fade modal-xlarge"></div>
                                                    <div id="tempbutton"></div>

                                       

                                                </div>
                                                <div class="tab-pane" id="profile-tab2">
                                                    <br/><br/>
                                                    <div class="form_row">
                                                        <label for="select" class="field_name align_right">Foto infrastruktur</label>
                                                        <div class="field">
                                                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                                                <?php
                                                                if (!empty($default->foto)) {
                                                                    $gambar = "file/foto/" . $default->foto;
                                                                    if (file_exists($gambar))
                                                                        $gambar = "file/foto/" . $default->foto;
                                                                    else
                                                                        $gambar = "images/land.png";
                                                                } else
                                                                    $gambar = "images/land.png";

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
 <div class="tab-pane" id="profile-tab3">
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
                                                    


   
                                                    <div class="form_row">
                                                        <label class="field_name align_right">Lokasi</label>
                                                        <div class="field">
                                                            <?php echo form_input('lokasi', !empty($default->lokasi) ? $default->lokasi : '', 'class="span2"') ?>
                                                        </div>
                                                    </div>




                                      

                                                    <div class="control-group ">
                                                        <label for="select" class="control-label">Harga Perolehan  <span class="required">*</span></label>
                                                        <div class="controls">
                                                            <div class="input-prepend">
                                                                <span class="add-on">Rp.</span>
                                                                <?php echo form_input('harga_perolehan', !empty($default->harga_perolehan) ? $default->harga_perolehan : '', 'class="span12 text-right" id="harga_perolehan" data-a-dec="," data-a-sep="."'); ?>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    </div>

                                                   												
                                                </div>
                        
                                            </div>
                                            <span class="required">* harus diisi</span>	
                                            <div class="form-actions">
                                                <?php
                                            
                                                    echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput-manual', '#button-back');"));
                                                
                                                ?>
                                                <a href="<?php echo base_url('infrastruktur'); ?>" id="button-back" class="btn"><i class="icon-circle-arrow-left"></i> Batal</a>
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
         //$('#harga_perolehan').autoNumeric('init');


    $(document).ready(function () {
        

        var CI_ROOT = "<?php echo base_url() ?>";



        $.ajax({
            type: "PUT",
            url: CI_ROOT + "infrastruktur/get_npp/",
            success: function (hasil) {
                $('#txtkd_barang').val(hasil);
                
            }

        });
    });

                  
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
 


        get_options('#type_kendaraan', {kode: '<?php echo!empty($default->kd_merk) ? $default->kd_merk : ''; ?>', selected: '<?php echo!empty($default->kd_type) ? $default->kd_type : ''; ?>'}, true);
        $('#merk_kendaraan').change(function() {
            var id = $(this).val();
            //alert(id)
            var selected = '';
            get_options('#type_kendaraan', {kode: id, selected: selected}, true);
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
        var url = '<?php echo base_url(); ?>infrastruktur/foto/' + nik + '/' + status;
        var button = '<input type="hidden" id="btn_jamsostek" data-source="' + url + '">';

        $('#tempbutton').html(button);
        load_form_modal('btn_jamsostek', '#form-content-preview-file');
    }
</script>
