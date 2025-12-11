<!--
	author : Dena Agus Suseno 
	last edited : 12.12.03 - 13.38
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
                            <?php if ($this->access_right->otoritas('add')) 
								echo hgenerator::render_button_group($button_group); ?>
                        </div>
                    </div>

                    <div class="row-fluid">
                        <div class="span12">
                            <div class="well">
                                <div class="well-content clearfix">
                                 	<?php echo form_open_multipart('', array('id' => 'ffilter')); ?>
                                    <div class="form_row">
                                        <div class="pull-left span4">
                                            <div>
                                                <label>Nama Jabatan :</label>
                                            </div>
                                            <div>
                                                <?php echo form_dropdown('nama_jabatan', $namajab_options, '', 'data-source="'.$load_option_nama.'" class="chosen span11 onchange" id="nama_jabatan"') ?>
                                            </div>
                                        </div>
                                        <div class="pull-left span4">
                                            <div>
                                                <label>Kelompok Jabatan :</label>
                                            </div>
                                            <div>
                                                <?php echo form_dropdown('kelompok_jabatan', $kelompokjab_options, '', 'class="chosen span11 onchange" id="kelompok_jabatan"') ?>
                                            </div>
                                        </div>
                                        <div class="pull-left span4 no-search">
                                            <div>
                                                <label>Status :</label>
                                            </div>
                                            <div>
                                                <?php echo form_dropdown('status', hgenerator::st_active(), '', 'class="chosen span11 onchange"') ?>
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
    $(function() {
        load_table('#content_table', 1);
        
        $('.onchange').change(function(){
            load_table('#content_table', 1);
        });
    });
	function refresh_filter(){ 
        load_table('#content_table', 1,function(){
		get_options('#nama_jabatan', {}, true);
		});
	}

</script>
