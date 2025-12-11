<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
    </head>
    <body>
        <table class="table_class_master_show table" id="table_grid" style="border-radius:5px">
            <tr> 
                <th>No.</th>
                <th>Jabatan</th>
                <th>Unit Kerja</th>
                <th>Area</th>					 
                <th>No. SK</th>
                <th>Tanggal SK</th>				 
            </tr>
            <?php 
            if (empty($data_jabatan)) {
                ?>
                <td colspan="10" align="center">Tidak Ada Data</td>
                <?php 
            } else {
                $no = 1;
                foreach ($data_jabatan as $data):
                    ?>	
                    <tr style="border-bottom: 1px solid #BEBEBE;">
                        <td align="center"><?php  echo $no."." ?></td>
                        <td><?php  echo $data->nama_jabatan ?></td>
                        <td><?php  echo $data->nama_unit_kerja ?></td>
                        <td><?php  echo $data->nama_cabang ?></td>
                        <td><?php  if(!empty($data->no_sk))echo $data->no_sk; else echo "-"; ?></td>
                        <td style="text-align: center"><?php  echo $data->tanggal_sk ?></td>
                    </tr> 
                    <?php 
                    $no++;
                endforeach;
            }
            ?>
        </table>
    </body>
</html>
