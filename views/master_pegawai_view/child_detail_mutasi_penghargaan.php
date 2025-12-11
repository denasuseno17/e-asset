<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
    </head>
    <body>
        <table class="table_class_master_show table" id="table_grid" style="border-radius:5px">
            <tr class="table-header">
                <th>No.</th>
                <th>Nama Penghargaan</th>
                <th>Nomor SK</th>
                <th>Tanggal SK</th>
            </tr>
            <tr style="border-bottom: 1px solid #BEBEBE;">
                <?php 
                if (empty($data_penghargaan)) {
                    ?>
                    <td colspan="10" align="center"  style="text-align:center">Tidak Ada Data</td>
                    <?php 
                } else {
                    $no = 1;
                    foreach ($data_penghargaan as $data):
                        ?>
                    <tr style="border-bottom: 1px solid #BEBEBE;"> 		
                        <td align="center"><?php  echo $no."." ?></td>
                        <td align="center"><?php  echo $data->nama_penghargaan ?></td> 
                        <td align="center"><?php  echo $data->no_sk ?></td>
                        <td align="center"><?php  echo $data->tanggal_sk ?></td>
                    </tr> 		
                    <?php 
                    $no++;
                endforeach;
            }
            ?>
        </tr>
    </table>
</body>
</html>