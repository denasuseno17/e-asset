<div class="row-fluid">
    <div class="box-content">

        <?php
        $hidden_form = array('id' => !empty($id) ? $id : '');
        echo form_open_multipart($form_action, array('id' => 'finput' . $id, 'class' => 'form-horizontal detail', 'tools-filter' => false), $hidden_form);
        ?>

        <div class="box-title">
            <i class="icon-book"></i> Lembar Kerja Lembur
        </div>

        <div style="margin: 5px;">
            <div pagination="false" id="content_table_lembur_<?php echo $default->permohonan_lembur_id; ?>" data-source="<?php echo $lembar_kerja_source; ?>" data-filter="#<?php echo 'finput' . $id; ?>"></div>
        </div>


    </div>
</div>

<script type="text/javascript">
    $(function () {
        load_table('#content_table_lembur_<?php echo $default->permohonan_lembur_id; ?>', 1);
    });
    

 
     function refresh_filter() {
        $('#form-content-lkl').modal('hide');
        load_table('#content_table_lembur_<?php echo $default->permohonan_lembur_id; ?>', 1, function() {

        });
    }   
    
</script>