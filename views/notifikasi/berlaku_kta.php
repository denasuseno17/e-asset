<div class="alert alert-info" id="box-berlaku-kta" style="padding-right: 10px !important;">
    <div id="box-title-berlaku-kta" style="cursor: pointer;" status="close">
        <span id="keterangan-icon-kta"><i class="icon-plus"></i></span>
        <?php
        echo '<span class="icon info"> Terdapat ' . $total_kta . ' Pengemudi yang akan habis masa berlaku KTA-nya , klik untuk melihat. <br/>';
        ?>
    </div>
    <div id="box-list-berlaku-kta" style="display: none;padding-top: 5px;margin-top: 5px; border-top: 1px dashed #3a87ad;overflow-y: scroll;max-height: 300px;">

        <?php       
        foreach ($data_kta->result() as $kta) {
            
            ?>
            <div style="border-bottom: 1px dashed #3a87ad;padding:  4px 0;">
                <?php

                echo ' <b>' . $kta->nik . ' - ' . $kta->nama . '</b><br>';

                echo 'Masa berlaku KTA : ' . hgenerator::switch_tanggal($kta->berlaku_kta, 1) . '<br />';
                echo 'Pengguna : ' . $kta->nama_pengguna . '<br>';
                echo 'Cabang : ' . $kta->nama_cabang . '<br>';               
                echo 'Penempatan : ' . $kta->nama_cabang_penempatan . '<br>';
                echo 'Jabatan : ' . $kta->nama_jabatan . '<br>';
                
                ?>
            </div> 
        <?php }
        ?>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        $('#box-title-berlaku-kta').click(function () {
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
            $('#keterangan-icon-kta').html(icon);
            $(this).attr('status', new_status);
            $('#box-list-berlaku-kta').slideToggle();
        });     
    });
</script>