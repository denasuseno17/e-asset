<div class="alert alert-info" id="box-berlaku-sim" style="padding-right: 10px !important;">
    <div id="box-title-berlaku-sim" style="cursor: pointer;" status="close">
        <span id="keterangan-icon-sim"><i class="icon-plus"></i></span>
        <?php
        echo '<span class="icon info"> Terdapat ' . $total_sim . ' Pengemudi yang akan habis masa berlaku SIM-nya , klik untuk melihat. <br/>';
        ?>
    </div>
    <div id="box-list-berlaku-sim" style="display: none;padding-top: 5px;margin-top: 5px; border-top: 1px dashed #3a87ad;overflow-y: scroll;max-height: 300px;">

        <?php       
        foreach ($data_sim->result() as $sim) {
            
            ?>
            <div style="border-bottom: 1px dashed #3a87ad;padding:  4px 0;">
                <?php

                echo ' <b>' . $sim->nik . ' - ' . $sim->nama . '</b><br>';

                echo 'Masa berlaku SIM : ' . hgenerator::switch_tanggal($sim->berlaku_sim, 1) . '<br />';
                echo 'Pengguna : ' . $sim->nama_pengguna . '<br>';
                echo 'Cabang : ' . $sim->nama_cabang . '<br>';               
                echo 'Penempatan : ' . $sim->nama_cabang_penempatan . '<br>';
                echo 'Jabatan : ' . $sim->nama_jabatan . '<br>';
                
                ?>
            </div> 
        <?php }
        ?>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        $('#box-title-berlaku-sim').click(function () {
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
            $('#keterangan-icon-sim').html(icon);
            $(this).attr('status', new_status);
            $('#box-list-berlaku-sim').slideToggle();
        });     
    });
</script>