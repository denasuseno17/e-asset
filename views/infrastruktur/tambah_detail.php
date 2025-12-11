<!--
        author : Dena Agus Suseno 
        last edited : 23.12.03 - 12.51
-->

<div class="row-fluid">
    <div class="span6">

        <div class="well-content no_padding">
            <div class="navbar-inner">
                <ul class="nav nav-tabs">
                    <li class="active"><a href="#drildowntab1<?php echo $kode; ?>" data-toggle="tab">Data Detail infrastruktur</a></li>
                   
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
                                                        $gambar = "images/land.png";
                                                } else
                                                    $gambar = "images/land.png";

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
                                                    <label class="field_name" style="width:120px;">Kode Barang   </label>
                                                    <div class="field">
                                                        <span class="field_value"><b> : <?php echo!empty($default->kd_barang) ? $default->kd_barang : '-'; ?></b></span>
                                                    </div>
                                                </div>
                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Uraian Barang  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->uraian_barang) ? $default->uraian_barang : '-'; ?></span>
                                                    </div>
                                                </div>

                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">luas  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->luas) ? $default->luas : '-'; ?></span>
                                                    </div>
                                                </div>

                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">No Sertifikat  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->no_sertifikat) ? $default->no_sertifikat : '-'; ?></span>
                                                    </div>
                                                </div>

                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Lampiran  </label>
                                                    <div class="field">
                                                       
                                                        <div style="float:right; margin:0 -70px 0 0;">
        
        
                                                       <?php echo '<font color="#FFA500">' . (!empty($default->file_sertifikat) ? anchor('file/dokumen/' . $default->file_sertifikat, $default->file_sertifikat, array('target' => '_blank')) : '-') . '</font>'; ?>
        
                                                        </div>
                                                    
                                                    </div>
                                                </div>


                                                                                           
                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Tanggal Perolehan  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo ($default->tgl_perolehan <> '1000-01-01') ? hgenerator::switch_tanggal($default->tgl_perolehan, 1) : '-'; ?></span>
                                                    </div>
                                                </div>
       

                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Keterangan  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->keterangan) ? $default->keterangan : '-'; ?></span>
                                                    </div>
                                                </div>                     

                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Lokasi  </label>
                                                    <div class="field">
                                                        <span class="field_value"> : <?php echo!empty($default->lokasi) ? $default->lokasi : '-'; ?></span>
                                                    </div>
                                                </div>   


                                                <div class="form_row">
                                                    <label class="field_name" style="width:120px;">Harga Perolehan  </label>
                                                    <div class="field">
                                                    <?php echo $default->harga_perolehan != '' ? 'Rp. ' . number_format($default->harga_perolehan, 2) : '0'; ?>
                                                    </div>
                                                </div>   
            
                                            </div>

                                            <!-- frame pop-up untuk file foto, ktp, npwp dan jamsostek -->
                                            <div id="form-content-preview-file" class="modal fade modal-xlarge"></div>
                                            <div id="tempbutton"></div>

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
        var url     = '<?php echo base_url(); ?>infrastruktur/foto/'+nik+'/'+status;
        var button  = '<input type="hidden" id="btn_jamsostek" data-source="'+url+'">';

        $('#tempbutton').html(button);
        load_form_modal('btn_jamsostek', '#form-content-preview-file');
    }
</script>

