		
<table id="table_grid" class="table table-striped table-bordered table-hover datatable dataTable">
    <tr>
        <td colspan="2"><strong>Rincian Arsip</strong></td>
    </tr>
    <tr>        
        <td width="150px">Kode Arsip</td>
        <td><?php echo($default->kd_arsip); ?></td>
    </tr>

    <tr>
        <td>Nama Arsip</td>
        <td>
            <?php
            if (!empty($default->nama_arsip))
                echo $default->nama_arsip; else
                echo"-";
            ?>
        </td>
    </tr>

    <tr>
        <td>Tanggal</td>
        <td>
            <?php
            if (!empty($default->tanggal))
                echo hgenerator::switch_tanggal($default->tanggal, 1); else
                echo"-";
            ?>
        </td>
    </tr>

    <tr >
        <td>Jenis Dokumen</td>	
        <td>
            <?php
            if (!empty($default->jenis_dokumen))
                echo $default->jenis_dokumen; else
                echo"-";
            ?>
        </td>
    </tr>



    <tr>
        <td>Lampiran</td>
        <td>
            <?php echo '<font color="#FFA500">' . (!empty($default->dokumen) ? anchor('file/dokumen/' . $default->dokumen, $default->dokumen, array('target' => '_blank')) : '-') . '</font>'; ?>
        </td>
    </tr>

    <tr>        

            <td>
      
            <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form_modal(this.id)')); ?>
            </td>
        <?php echo form_close(); ?>
        </tr>
</table>