<br>
<table id="table_grid" class="table">
    <strong>&nbsp;&nbsp;&nbsp;History Pangkat Pegawai</strong>            
    <tr style="border: 1px solid #BEBEBE;">
        <th>No</th>
        <th>Level Lama</th>
        <th>Level Baru</th>
        <th>Nomor Surat</th>
        <th>Tanggal Surat</th>
        <th>Mulai Berlaku</th>
        <th>Status Dokumen</th>						
    </tr>				 
    <?php
    $no = 1;
    if (empty($data_pangkat)) {
        ?>
        <tr style="border: 1px solid #BEBEBE;">
            <td colspan="8" align="center">
                Tidak ada history untuk pegawai ini
            </td>
        </tr>
        <?php
    } else {
        foreach ($data_pangkat as $data):
            ?>
            <tr style="border: 1px solid #BEBEBE;">				 
                    <td align="center"><?php  echo"$no" ?></td>
                    <td align="center"><?php  echo"$data->level_lama"; ?></td>
                    <td align="center"><?php  echo"$data->kd_level"; ?></td>
                    <td><?php  if (!empty($data->no_sk))
                    echo"$data->no_sk"; else
                    echo"-"; ?></td>
                    <td align="center"><?php  if (!empty($data->tanggal_sk))
                    echo"$data->tanggal_sk"; else
                    echo"-"; ?></td>
                    <td align="center"><?php  if (!empty($data->tanggal_mulai_berlaku))
                        echo"$data->tanggal_mulai_berlaku"; else
                        echo"ga tau"; ?></td>
                    <td align="center">
                        <?php 
                    if ($data->status == "T")
                        echo "Telah Disetujui";
                    else if ($data->status == "F")
                        echo "Ditolak";
                    else
                        echo "Dalam Proses"
                        ?>
                    </td>
                </tr>
            <?php
            $no++;
        endforeach;
    }
    ?>
</table>
<br>