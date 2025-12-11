<!--
  	author : Dena Agus Suseno 
	last edited : 03.04.14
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
                            <?php if ($this->access_right->otoritas('add')) echo hgenerator::render_button_group($button_group); ?>
                        </div>
                    </div>

                    <div class="row-fluid">
                        <div class="span12">
                            <div class="well">
                                <div class="well-content clearfix">
                                 	<?php echo form_open_multipart('', array('id' => 'ffilter')); ?>
                                    <div class="form_row">
                                        <div class="pull-left span5">
                                            <div>
                                                <label>Menu</label>
                                            </div>
                                            <div>
												<?php echo form_dropdown('kd_menu', $menu_options, '', 'id="kd_menu" class="span12 chosen onchange"') ?>
                                            </div>
                                        </div>
                                        <div class="pull-left span2">
                                            <div>
                                                <label>Level</label>
                                            </div>
                                            <div>
												<?php echo form_input('level', '', 'id="step" class="span6 onchange	"') ?>
                                            </div>
                                        </div>
                                        <div class="pull-left span4">
                                            <div>
                                                <label>Jenis</label>
                                            </div>
                                            <div>
												<?php echo form_dropdown('jenis', $jenis_options, '', 'id="jenis" class="chosen onchange"') ?>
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
</script>
