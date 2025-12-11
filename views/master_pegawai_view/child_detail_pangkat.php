<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
    </head>
    <body>
        <table class="table_class_master_show table" id="table_grid" style="border-radius:5px">
            <tr class="table-header">
                <th>No. </th>
                <th>Nomor SK </th>
                <th>Tanggal SK </th>
                <th>Level Lama</th>
                <th>Level Baru</th>
                <th>Keterangan</th>
            </tr>            
            <?php 
            if (empty($data_pangkat)) {
                ?>
                <tr style="border-bottom: 1px solid #BEBEBE;"><td colspan="10" align="center"  style="text-align:center">Tidak Ada Data</td></tr>
                <?php 
            } else {
                $no = 1;
                foreach ($data_pangkat as $data):
                    ?>	
                    <tr style="border-bottom: 1px solid #BEBEBE;">
                        <td style="text-align:center"><?php  echo $no."." ?></td>
                        <td style="text-align:center"><?php 
            if ($data->no_sk == '')
                echo "-";
            else
                echo $data->no_sk
                        ?>
                        </td>
                        <td style="text-align:center"><?php 
                if ($data->tanggal_sk == '')
                    echo "-";
                else
                    echo $data->tanggal_sk
                        ?></td>
                        <td style="text-align:center"><?php  echo $data->level_lama ?></td>								 
                        <td style="text-align:center"><?php  echo $data->kd_level ?></td>								 
                        <td><?php  echo $data->keterangan ?></td>
                    </tr> 		
                    <?php 
                    $no++;
                endforeach;
            }
            ?>
        </table>
    </body>
</html>