<!--
        author : Dena Agus Suseno 
        last edited : 23.12.03 - 12.51
-->

<div class="row-fluid">
    <div class="span6">

        <div class="well-content no_padding">
            <div class="navbar-inner">
                <ul class="nav nav-tabs">
                    <li class="active"><a href="#drildowntab1<?php echo $kode; ?>" data-toggle="tab">Data Detail Kendaraan</a></li>
                   
                </ul>
            </div>
            <div class="tab-content">
                <div class="tab-pane active" id="drildowntab1<?php echo $kode; ?>">
                    <div class="inner_content">
                        <div class="widgets_area">
                            <div class="row-fluid">
                                <div class="box-title">
                                    <?php echo (isset($title)) ? $title : 'Untitle'; ?>
                                </div>
                                <div class="box-content">
                           

                                    <ul class="nav nav-pills">
                                        <li class="active"><a href="#profile-tab1<?php echo $kode; ?>" data-toggle="tab">Data Detail</a></li>
                                        <li><a href="#profile-tab2<?php echo $kode; ?>" data-toggle="tab">Data Kendaraan</a></li>
       
                                         
                                    </ul>

                                    <div class="tab-content">
                                        <div class="tab-pane active" id="profile-tab1<?php echo $kode; ?>">
                                            <div class="pull-left">		
                                                <?php
                                                if (!empty($default->foto)) {
                                                    $gambar = "file/foto/" . $default->foto;
                                                    if (file_exists($gambar))
                                                        $gambar = "file/foto/" . $default->foto;
                                                    else
                                                        $gambar = "images/car.png";
                                                } else
                                                    $gambar = "images/car.png";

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
                                            </div>
                                            <div class="span5">
                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Nopol  </label>
                                                    <div class="field">
                                                        <span class="field_value"><b> : <?php echo!empty($default->nopol) ? $default->nopol : '-'; ?></b></span>
                                                    </div>
                                                </div>
                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Nopol Ompang  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->nopol_ompang) ? $default->nopol_ompang : '-'; ?></span>
                                                    </div>
                                                </div>

                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Jenis  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->nama_jenis) ? $default->nama_jenis : '-'; ?></span>
                                                    </div>
                                                </div>

                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Merk  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->nama_merk) ? $default->nama_merk : '-'; ?></span>
                                                    </div>
                                                </div>
                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Type Kendaraan  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->nama_type) ? $default->nama_type : '-'; ?></span>
                                                    </div>
                                                </div>

                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Warna  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->warna) ? $default->warna : '-'; ?></span>
                                                    </div>
                                                </div>

                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Silinder  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->silinder) ? $default->silinder : '-'; ?></span>
                                                    </div>
                                                </div>                                              
                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Tanggal Beli  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo ($default->tgl_beli <> '1000-01-01') ? hgenerator::switch_tanggal($default->tgl_beli, 1) : '-'; ?></span>
                                                    </div>
                                                </div>
       
                     
            
                                            </div>
                                            <div class="span4">


                                            <div class="form_row">
                                                    <label class="field_name" style="width:120px;">No Rangka  </label>
                                                    <div class="field">  
                                                        <span class="field_value"> : <?php echo!empty($default->norangka) ? ($default->norangka) : '-'; ?></span>
                                                    </div>
                                                </div>

                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">No Mesin  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->nomesin) ? $default->nomesin : '-'; ?></span>
                                                    </div>
                                                </div>
                                                
                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">No BPKB  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->nobpkb) ? $default->nobpkb : '-'; ?></span>
                                                        <div style="float:right; margin:0 -70px 0 0;">
                                                            <?php 
                                                            if($default->file_bpkb != ""){
                                                            ?>
                                                                
                                                                <a href="javascript:void(0);" id="button-bpkb" onclick="tampilkan_file('<?php echo $default->id_kendaraan; ?>', 'bpkb')">
                                                                    <i class="icon-zoom-in"></i> Tampilkan file BPKB
                                                                </a>

                                                            <?php    
                                                            }
                                                            ?>
                                                        </div>
                                                    
                                                    </div>
                                                </div>


                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">STNK  </label>
                                                    <div class="field">
                                                    <span class="field_value"> : <?php echo!empty($default->datestnk) ? hgenerator::switch_tanggal($default->datestnk, 1) : '-'; ?></span>
                                                        <div style="float:right; margin:0 -70px 0 0;">
                                                            <?php 
                                                            if($default->file_stnk != ""){
                                                            ?>
                                                                
                                                                <a href="javascript:void(0);" id="button-stnk" onclick="tampilkan_file('<?php echo $default->id_kendaraan; ?>', 'stnk')">
                                                                    <i class="icon-zoom-in"></i> Tampilkan file STNK
                                                                </a>

                                                            <?php    
                                                            }
                                                            ?>
                                                        </div>
                                                    
                                                    </div>
                                                </div>        

                     




                                            </div>
                                            <!-- frame pop-up untuk file foto, ktp, npwp dan jamsostek -->
                                            <div id="form-content-preview-file" class="modal fade modal-xlarge"></div>
                                            <div id="tempbutton"></div>

                                        </div>

                                        <div class="tab-pane" id="profile-tab2<?php echo $kode; ?>">
                                            <!--ul class="breadcrumb">
                                                <li class="active"><a href="#"><h4><span><i class="icon-briefcase"></i> Data Kepegawaian</span></h4></a></li>
                                            </ul-->

                                            <div class="form_row">
                                                <label class="field_name" style="width:150px;">Milik</label>
                                                <div class="field">

                                                    <span class="field_value"> : <?php echo!empty($default->milik) ? hgenerator::opsi_milik($default->milik) : '-'; ?>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="form_row">
                                                <label class="field_name" style="width:150px;">Harga Sewa</label>
                                                <div class="field">

                                                    <span class="field_value"> :
                                                    <?php echo $default->sewa != '' ? 'Rp. ' . number_format($default->sewa, 2) : '0'; ?>
                                                    </span>
                                                </div>
                                            </div>


                                            <div class="form_row">
                                                <label class="field_name" style="width:150px;">Harga Perolehan</label>
                                                <div class="field">

                                                    <span class="field_value"> : 
                                                    <?php echo $default->harga_perolehan != '' ? 'Rp. ' . number_format($default->harga_perolehan, 2) : '0'; ?></span>
                                                </div>
                                            </div>

                                            <div class="form_row">
                                                <label class="field_name" style="width:150px;">Tanggal Berlaku Pajak</label>
                                                <div class="field">
                                                    <span class="field_value"> : <?php echo!empty($default->datepajak) ? hgenerator::switch_tanggal($default->datepajak, 1) : '-'; ?></span>
                                                </div>
                                            </div>
                    
                    

                                            <div class="form_row">
                                                <label class="field_name" style="width:80px;">Tanggal Berlaku STNK</label>
                                                <div class="field">
                                                    <span class="field_value"> : <?php echo!empty($default->datestnk) ? hgenerator::switch_tanggal($default->datestnk, 1) : '-'; ?></span>
                                                </div>
                                            </div>

                                            <div class="form_row">
                                                <label class="field_name" style="width:80px;">Pengguna</label>
                                                <div class="field">
                                                    <?php //echo form_dropdown('lokasi_penempatan2', $lokasipenempatan_options, '', 'id="select_lokasi_penempatan2" class="chosen span5"')   ?>
                                                    <span class="field_value"> : <?php echo!empty($default->nama_pengguna) ? $default->nama_pengguna : '-'; ?></span>
                                                </div>
                                            </div >
                            

          

               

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

        <!--</div>-->


    </div>
</div>
<!--    </div>-->
<!--</div>-->

<script type="text/javascript">
    $(function() {
        $('.date').datepicker({
            format: 'dd-mm-yyyy',
        });
        $('.format_duit').autoNumeric('init');
        $('.numeric').numeric();
    });
    $('.chosen').chosen();






    


    function tampilkan_file(nik, status)
    {       
        var url     = '<?php echo base_url(); ?>kendaraan/foto/'+nik+'/'+status;
        var button  = '<input type="hidden" id="btn_jamsostek" data-source="'+url+'">';

        $('#tempbutton').html(button);
        load_form_modal('btn_jamsostek', '#form-content-preview-file');
    }
</script>

