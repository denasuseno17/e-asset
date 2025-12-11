<!--
        author : Dena Agus Suseno 
        last edited : 20.12.03 - 10.55
-->
<div class="row-fluid">
    <div class="box-content">
        <div class="well">
            <div class="pull-left">
                <?php echo hgenerator::render_button_group($button_group); ?>
            </div>
        </div>

        <div class="row-fluid ">
            <div class="span12">
                <div class="well">

                </div> 
            </div>
        </div>

        <div id="content_table_2" data-source="<?php echo $data_source; ?>" data-filter="#ffilter" pagination="false"></div>
        <div>&nbsp;</div>
    </div>

    <div id="form-content-prediksi" class="modal fade modal-xlarge"></div>
</div>


<script type="text/javascript">
    $(function() {
        load_table('#content_table_2', 1);

        $('.onchange').change(function() {
            load_table('#content_table_2', 1);
        });
    });
</script>
