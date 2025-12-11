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
                            <?php
                            if ($this->access_right->otoritas('add'))
                                echo hgenerator::render_button_group($button_group);
                            ?>
                        </div>
                    </div>

                    <div class="row-fluid">
                        <div class="span12">
                            <div class="well">
                                <div class="well-content clearfix">
                                    <?php echo form_open_multipart('', array('id' => 'ffilter')); ?>
                                    <div class="form_row">
                                        <div class="pull-left span3">
                                            <div>
                                                <label>Kode / Nama :</label>
                                            </div>
                                            <div>
                                                <?php echo form_input('kode_lokasi', '', 'class="span11 onchange"') ?>
                                                <?php //echo form_dropdown('kode_lokasi', $kode_options, '', 'data-source="' . $load_option . '" id="nama_lokasi" class="chosen span11 onchange"') ?>
                                            </div>
                                        </div>
                                        <div class="pull-left span4">
                                            <div>
                                                <label>Pengguna :</label>
                                            </div>
                                                <?php echo form_dropdown('pengguna', $jenis_options, '', 'class="chosen span11 onchange"') ?>
                                            </div>
                                        <div class="pull-left span3">
                                            <div>
                                                <label>Cabang :</label>
                                            </div>
                                            <div>
                                                <?php echo form_dropdown('cabang', $kode_options, '', 'class="chosen span11 onchange"') ?>
                                            </div>
                                        </div>

                                    <div class="pull-left span2">
                                                <div>
                                                    <label>Beban Biaya :</label>
                                                </div>
                                                <div>
                                                <?php echo form_dropdown('beban_biaya', hgenerator::beban_biaya(), !empty($default->beban_biaya) ? $default->beban_biaya : '', 'id="beban_biaya" class="chosen span12 onchange"') ?> 
                                                </div>
                                    </div> 
                                            <div>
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

        $('.onchange').change(function() {
            load_table('#content_table', 1);
        });
    });

    function refresh_filter() {
        load_table('#content_table', 1, function() {
            get_options('#nama_lokasi', {}, true);
        });
    }

</script>
