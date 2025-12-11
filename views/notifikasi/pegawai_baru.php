<div class="alert alert-info" id="box-pegawai-baru" style="padding-right: 10px !important;">
    <div id="box-title-pegawai-baru" style="cursor: pointer;" status="close">
        <span id="keterangan-icon-pegawai"><i class="icon-plus"></i></span>
        <?php
        echo '<span class="icon info"> Terdapat ' . $total_pegawai_baru . ' Pegawai Baru , klik untuk melihat. <br/>';
        ?>
    </div>
    <div id="box-list-pegawai-baru" style="display: none;padding-top: 5px;margin-top: 5px; border-top: 1px dashed #3a87ad;overflow-y: scroll;max-height: 300px;">

        <?php       
        foreach ($data_pegawai_baru->result() as $pegawai_baru) {
            
            ?>
            <div style="border-bottom: 1px dashed #3a87ad;padding:  4px 0;">
                <?php

                echo ' <b>' . $pegawai_baru->nik . ' - ' . $pegawai_baru->nama . '</b><br>';

                echo 'Efektif Kerja : ' . hgenerator::switch_tanggal($pegawai_baru->tgl_masuk, 1) . '<br />';
                               
                echo 'Pengguna : ' . $pegawai_baru->nama_pengguna . '<br>';
                echo 'Cabang : ' . $pegawai_baru->nama_cabang . '<br>';
                echo 'Penempatan: ' . $pegawai_baru->nama_cabang_penempatan . '<br>';
                echo 'Jabatan : ' . $pegawai_baru->nama_jabatan . '<br>';
                ?>
            </div> 
        <?php }
        ?>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        $('#box-title-pegawai-baru').click(function () {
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
            $('#keterangan-icon-pegawai').html(icon);
            $(this).attr('status', new_status);
            $('#box-list-pegawai-baru').slideToggle();
        });     
    });
</script>