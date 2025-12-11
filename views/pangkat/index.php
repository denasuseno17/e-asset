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
                <div class="well-content">

                    <?php if ($this->access_right->otoritas('add')) : ?>
                        <div class="well">
                            <div class="pull-left">
                                <?php echo hgenerator::render_button_group($button_group); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row-fluid">
                        <div class="span12">
                            <div class="well">
                                <div class="well-content clearfix">

                                    <?php echo form_open_multipart('', array('id' => 'ffilter')); ?>
                                    <div class="form_row">
                                        <div class="pull-left span4">
                                            <div>
                                                <label>Kode Pangkat :</label>
                                            </div>
                                            <div>
                                                <?php echo form_dropdown('kode_pangkat', $kodepang_options, '', 'class="chosen span11 onchange"
															id ="kode_pangkat" data-source="'.$load_option_kode_pangkat.'"													
													') ?>
                                            </div>
                                        </div>
                                        <div class="pull-left span4">
                                            <div>
                                                <label>Nama Pangkat :</label>
                                            </div>
                                            <div>
                                                <?php echo form_dropdown('nama_pangkat', $namapang_options, '', 'class="chosen span11 onchange"
															id ="nama_pangkat" data-source="'.$load_option_nama_pangkat.'"																										
													') ?>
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

        load_table('#content_table', 1, '#ffilter');

        $('.onchange').change(function() {
            load_table('#content_table', 1, '#ffilter');
        });		

    });
	
	
	function refresh_filter(){ 
        load_table('#content_table', 1,function(){
			get_options('#kode_pangkat', {}, true);
			get_options('#nama_pangkat', {}, true);	
 		});
 	}
	
</script>