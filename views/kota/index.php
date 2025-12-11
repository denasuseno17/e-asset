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
            <div class="span12">
                <div id="index-content" class="well-content">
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
                                                <label>Kode / Nama :</label>
                                            </div>
                                            <div>
                                                <?php echo form_input('nama_kota', '', 'class="span11 onchange"') ?>
                                                <?php //echo form_dropdown('kode_lokasi', $kode_options, '', 'data-source="' . $load_option . '" id="nama_lokasi" class="chosen span11 onchange"') ?>
                                            </div>
                                        </div>

                                        <div class="pull-left span4">
                                            <div>
                                                <label>Nama Provinsi :</label>
                                            </div>
                                            <div>
                                                <?php echo form_dropdown('nama_provinsi', $namaprovinsi_options, '', 'id="nama_provinsi" class="chosen span11 onchange"') ?>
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

                <div id="form-content" class="well-content"></div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function() {
        load_table('#content_table', 1);

        $('.onchange').change(function() {
            load_table('#content_table', 1);
        });
    });

    $('.date').datepicker({
        format: 'dd-mm-yyyy'
    });

</script>
