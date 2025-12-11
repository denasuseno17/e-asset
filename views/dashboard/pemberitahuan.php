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

                    <div class="row-fluid">
                        <div class="span12">
                            <div class="well">
                                <div class="well-content clearfix">
                                    <?php echo form_open_multipart('', array('id' => 'ffilter')); ?>
                                    <div class="form_row">
                                        <div class="pull-left span3">
                                            <label class="control-label">Tanggal Mulai Pemberitahuan:</label>
                                            <div class="controls">
                                                <div class="pull-left span12" style="margin-right: 15px;">
                                                    <div class="input-append date dp" data-date="<?php echo $range1; ?>" data-date-format="dd-mm-yyyy">
                                                        <?php echo form_input('range1', $range1, 'class="span12 onchange" readonly=""'); ?>
                                                        <span class="add-on"><i class="icon-calendar"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pull-left span3">
                                            <label class="control-label">Sampai dengan Tanggal :</label>
                                            <div class="controls">
                                                <div class="pull-left span12">
                                                    <div class="input-append date dp" data-date="<?php echo $range2; ?>" data-date-format="dd-mm-yyyy">
                                                        <?php echo form_input('range2', $range2, 'class="span12 onchange" readonly=""'); ?>
                                                        <span class="add-on"><i class="icon-calendar"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pull-left span6">
                                            <label class="control-label">Keterangan :</label>
                                            <div>
                                                <?php echo form_input('keterangan', '', 'class="span11 onchange"') ?>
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
    $(function () {
        load_table('#content_table', 1);

        $('.onchange').change(function () {
            load_table('#content_table', 1);
        });
    });


    function refresh_filter() {
        load_table('#content_table', 1, function () {
            get_options('#nama_kota', {}, true);
        });
    }

</script>
