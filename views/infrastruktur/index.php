<!--
        author : Dena Agus Suseno
        
-->

<?php
$adding_data = $this->session->userdata('adding_data');
$approval_data = $this->session->userdata('approval_data');
$grup_id = $this->session->userdata('kd_roles');
?>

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

                    <?php if ($this->access_right->otoritas('add') || $this->access_right->otoritas('delete')|| $this->access_right->otoritas('delete')) : ?>
                        <div class="well">

                            <div class="pull-left">
                                <?php echo hgenerator::render_button_group($button_group); ?>
                            </div>


                            <div class="pull-right"> 
                               <?php echo hgenerator::render_button_group($export_group); ?>
                               <?php echo hgenerator::render_button_group($import_group); ?>
                                
                            </div>

                        </div>
                    <?php endif; ?>

                    <?php if ($this->access_right->otoritas('import')) : ?>
                        <div class="well">



                            <div class="pull-right"> 
                                <?php echo hgenerator::render_button_group($print_group); ?>
                            </div>

                        </div>
                    <?php endif; ?>
                    <div class="row-fluid">
                        <div class="span12">
                            <div class="well">
                                <div class="well-content clearfix">
                                    <?php echo form_open_multipart('', array('id' => 'ffilter')); ?>
                                
                                        <div class="form_row">
                                            <div class="pull-left span3">
                                                <div>
                                                    <label>Pencarian</label>
                                                </div>
                                                <div>	
                                                    <?php echo form_input('txtcari', '', 'id="txtcari" class="span12 onchange" '); ?>
                                                    <div class="text-info" >Ketikan Uraian/Lokasi kemudian pilih list Auto Complete</div>                                            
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
            </div>
            <div id="form-content" class="well-content" style="width: 98.5%;"></div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function () {

        var tooltips = function () {
            $('a.btn-tooltip').mouseenter(function () {
                $(this).tooltip('show');
            }).mouseleave(function () {
                $(this).tooltip('hide');
            });
        };

    

        load_table('#content_table', 1, tooltips);

        $('.onchange').change(function () {
            load_table('#content_table', 1, tooltips);
        });

        $('.chosen').chosen();


        get_options('#select_type', {kode: '<?php echo!empty($default->kd_merk) ? $default->kd_merk : ''; ?>', selected: '<?php echo!empty($default->kd_type) ? $default->kd_type : ''; ?>'}, true);
        $('#select_merk').change(function() {
            var id = $(this).val();
            //alert(id)
            var selected = '';
            get_options('#select_type', {kode: id, selected: selected}, true);
        });




        window.cache = {};
        window.cache_map = {};




    });
</script>
