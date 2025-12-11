<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
    </head>
    <body>
        <table class="table_class_master_show table" id="table_grid" style="border-radius:5px">
            <tr class="table-header">
                <th>No.</th>
                <th>Jenis Peringatan dan Kasusnya</th>
                <th>No. SK</th>
                <th>Tanggal SK</th>
                <th>Tanggal Mulai Berlaku</th>
                <th>Tanggal Akhir Berlaku</th>
            </tr>
            <?php 
            if (empty($data_hukuman)) {
                ?>                    
                <tr style="border-bottom: 1px solid #BEBEBE;">
                    <td colspan="6" align="center"  style="text-align:center">Tidak Ada Data</td>
                </tr>
                <?php 
            } else {
                $no = 1;
                foreach ($data_hukuman as $data):
                    ?>	
                    <tr style="border-bottom: 1px solid #BEBEBE;">
                        <td align="center"><?php  echo $no."." ?></td>	
                        <td><?php  echo $data->nama_hukuman ?></td> 								
                        <td><?php  echo $data->no_sk ?></td>
                        <td align="center"><?php  echo $data->tanggal_sk ?></td>
                        <td align="center"><?php  echo $data->tgl_awal_perhitungan ?></td>
                        <td align="center"><?php  echo $data->tgl_akhir_perhitungan ?></td>
                    </tr>									
                    <?php 
                    $no++;
                endforeach;
            }
            ?>
        </table>
    </body>
</html>