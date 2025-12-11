<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
    </head>
    <body>
        <table class="table_class_master_show table" id="table_grid" style="border-radius:5px">				 
            <tr>				 		 
                <th>No.</th>
                <th>Nama Pelatihan</th>
                <th>Lembaga</th>
                <th>Alamat</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>No. Sertifikat</th>				 
            </tr>

            <?php 
            if (empty($data_kursus)) {
                ?>
                <tr>
                    <td colspan="10" align="center"  style="text-align:center">Tidak Ada Data</td>
                </tr>
                <?php 
            } else {
                $no = 1;
                foreach ($data_kursus as $data):
                    ?>
                    <tr style="border-bottom: 1px solid #BEBEBE;">
                        <td align="center"><?php  echo $no."." ?></td>
                        <td>
                            <?php 
                    if (!empty($data->nama_kursus))
                        echo $data->nama_kursus; 
                    else
                        echo "-";
                    ?>
                        </td>
                        <td>
                            <?php 
                    if (!empty($data->lembaga))
                        echo $data->lembaga; 
                    else
                        echo "-";
                    ?>
                        </td>
                        <td>
                            <?php 
                    if (!empty($data->alamat))
                        echo $data->alamat; 
                    else
                        echo "-";
                    ?>
                        </td>
                        <td style="text-align:center">
                            <?php 
                    if (!empty($data->tanggal_masuk))
                        echo $data->tanggal_masuk; 
                    else
                        echo "-";
                    ?>
                        </td>
                        <td style="text-align:center">
                            <?php 
                    if (!empty($data->tanggal_keluar))
                        echo $data->tanggal_keluar; 
                    else
                        echo "-";
                    ?>
                        </td>
                        <td style="text-align:center">
                            <?php 
                    if (!empty($data->no_sertifikat))
                        echo $data->no_sertifikat; 
                    else
                        echo "-";
                    ?>
                        </td>
                    </tr>		
                    <?php 
                    $no++;
                endforeach;
            }
            ?>        
        </table>
    </body>
</html>