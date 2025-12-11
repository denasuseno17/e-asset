<?php if (count($ultah_user) > 0) : ?>
    <div class="box-ulangtahun">
        <i class="icon-quote-left"></i> Selamat Ulang Tahun, <b> <?php echo $this->session->userdata('nama_session'); ?></b>
        <br> Semoga panjang umur, sehat dan selalu dilimpahkan rejeki. <i class="icon-quote-right"></i>
        <div class="text-right" style="font-size: 9px;">
            Best Regards,<br><?php echo $parameter->division_name; ?><br><?php echo $parameter->client_name; ?>
        </div>
    </div>
<?php endif; ?>

<div class="alert alert-info" id="box-ultah" style="padding-right: 10px !important;">
    <div id="box-title-ulang-tahun" style="cursor: pointer;" status="close">
        <span id="keterangan-icon-ultah"><i class="icon-plus"></i></span>
        <?php
        echo '<span class="icon info"> Ada ' . $total_ultah . ' pegawai berulang tahun hari ini, klik untuk melihat. <br/>';
        ?>
    </div>
    <div id="box-list-pegawai-yang-ulangtahun" style="display: none;padding-top: 5px;margin-top: 5px; border-top: 1px dashed #3a87ad;overflow-y: scroll;max-height: 300px;">

        <?php
        $i = 1;
        foreach ($data_ultah as $ultah) {
            $umur = date('Y') - $ultah['tahun_lahir'];
            ?>
            <div style="border-bottom: 1px dashed #3a87ad;padding:  4px 0;">    
                <?php
                echo ' <b>' . $ultah['nik'] . ' - ' . $ultah['nama'] . '</b><br>';
                echo ' ' . hgenerator::switch_tanggal($ultah['tgl_lahir'], 1) . ' <b>(' . $umur . ' tahun)</b><br>';
                echo ' ' . $ultah['nama_jabatan'] . '<br>';
                echo ' ' . $ultah['nama_cabang'] . '<br>';
                ?>
            </div> 
        <?php }
        ?>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        $('#box-title-ulang-tahun').click(function () {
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
            $('#keterangan-icon-ultah').html(icon);
            $(this).attr('status', new_status);
            $('#box-list-pegawai-yang-ulangtahun').slideToggle();
        });
        /*
         $('#box-list-pegawai-yang-ulangtahun').mCustomScrollbar({
         advanced: {
         updateOnContentResize: true,
         updateOnBrowserResize: true
         }
         });*/
    });
</script>