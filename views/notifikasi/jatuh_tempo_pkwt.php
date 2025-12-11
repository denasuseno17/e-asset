<div class="alert alert-info" id="box-berita-pkwt" style="padding-right: 10px !important;">
    <div id="box-title-berita-pkwt" style="cursor: pointer;" status="close">
        <span id="keterangan-icon-pkwt"><i class="icon-plus"></i></span>
        <?php
        echo '<span class="icon info"> Terdapat ' . $total_jatuh_tempo . ' Pkwt  Pegawai Yang Jatuh Tempo , klik untuk melihat. <br/>';
        ?>
    </div>
    <div id="box-list-berita-pkwt" style="display: none;padding-top: 5px;margin-top: 5px; border-top: 1px dashed #3a87ad;overflow-y: scroll;max-height: 300px;">

        <?php       
        foreach ($data_jatuh_tempo->result() as $jatuh_tempo) {
            
            ?>
            <div style="border-bottom: 1px dashed #3a87ad;padding:  4px 0;">
                <?php

                echo ' <b>' . $jatuh_tempo->nik . ' - ' . $jatuh_tempo->nama . '</b><br>';

                echo 'Jatuh Tempo : ' . hgenerator::switch_tanggal($jatuh_tempo->tanggal_jth_tempo_pkwt, 1) . '<br />';
                echo 'Pengguna : ' . $jatuh_tempo->nama_pengguna . '<br>';
                echo 'Cabang : ' . $jatuh_tempo->nama_cabang . '<br>';               
                echo 'Penempatan : ' . $jatuh_tempo->nama_cabang_penempatan . '<br>';
                echo 'Jabatan : ' . $jatuh_tempo->nama_jabatan . '<br>';
                
                ?>
            </div> 
        <?php }
        ?>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        $('#box-title-berita-pkwt').click(function () {
            var status = $(this).attr('status');
            var new_status = '';
            var icon = '';
            if (status === 'open') {
                icon = '<i class="icon-plus"></i>';
                new_status = 'close';
            } else {
                icon = '<i class="icon-minus"></i>';
                new_status = 'open';
            }
            $('#keterangan-icon-pkwt').html(icon);
            $(this).attr('status', new_status);
            $('#box-list-berita-pkwt').slideToggle();
        });     
    });
</script>