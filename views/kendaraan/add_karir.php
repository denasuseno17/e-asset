<!--
        author : Dena Agus Suseno 
        last edited : 20.12.03 - 10.55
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

                <div class="well-content no_padding no-search">
                    <form method="get" action="#">
                        <div id="tabs">

                            <div class="tab-pane no_padding">
                                <div class="well" style="padding:4px;">
                                    <div class="pull-left">
                                        <?php echo hgenerator::render_button_group($button_group); ?>
                                        <?php //if ($pre == 't') { ?>
                                        <?php //} ?>
                                    </div>

                                </div>
                                <!--  Data Pelatihan-->
                                <div id="content_table" style="padding:4px;" data-source="<?php echo $data_source; ?>" data-filter="#ffilter"></div>
                                <div>&nbsp;</div>


                            </div>
                            <div id="form-content" class="modal fade modal-xlarge"></div>

                        </div>
                </div>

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
</script>
