		
<table id="table_grid" class="table table-striped table-bordered table-hover datatable dataTable">
    <tr>
        <td colspan="2"><strong>Rincian Pengguna</strong></td>
    </tr>
    <tr>        
        <td width="150px">Pengguna</td>
        <td><?php echo($default->nama_pengguna == NULL ? '-' : $default->nama_pengguna); ?></td>
    </tr>

    <tr>
        <td>Nomor Dokumen</td>
        <td>
            <?php
            if (!empty($default->no_dokumen))
                echo $default->no_dokumen; else
                echo"-";
            ?>
        </td>
    </tr>

    <tr>
        <td>Tanggal Kontrak</td>
        <td>
            <?php
            if (!empty($default->tanggal_kontrak))
                echo hgenerator::switch_tanggal($default->tanggal_kontrak, 1); else
                echo"-";
            ?>
        </td>
    </tr>
    <tr >
        <td>Tanggal Akhir</td>
        <td>
            <?php
            if (!empty($default->tanggal_akhir))
                echo hgenerator::switch_tanggal($default->tanggal_akhir, 1); else
                echo"-";
            ?>
        </td>
    </tr>

    <tr >
        <td>Jenis Dokumen</td>	
        <td>
            <?php
            $jenis_dokumen = $default->jenis_dokumen;
            if ($jenis_dokumen <> null)
                echo hgenerator::opsi_dokumen_pengguna($jenis_dokumen);
            ?>
        </td>
    </tr>

    <tr>        
        <td width="150px">Nama Dokumen</td>
        <td><?php echo($default->nama_dokumen == NULL ? '-' : $default->nama_dokumen); ?></td>
    </tr>

    <tr>
        <td>Lampiran</td>
        <td>
            <?php echo '<font color="#FFA500">' . (!empty($default->dokumen_pendukung) ? anchor('file/mutasi/' . $default->dokumen_pendukung, $default->dokumen_pendukung, array('target' => '_blank')) : '-') . '</font>'; ?>
        </td>
    </tr>

    <tr>        
        <td width="150px">Keterangan</td>
        <td><?php echo($default->keterangan == NULL ? '-' : $default->keterangan); ?></td>
    </tr>

</table>