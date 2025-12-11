<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
    </head>
    <body>
        <table class="table_class_master_show table" id="table_grid" style="border-radius:5px">
            <tr class="table-header" >
                <th>No.</th>
                <th>Jenis Kompetensi </th>
                <th>Nama Kompetensi </th>
            </tr>
                <?php 
                if (empty($kompetensi_p)) {
                    ?>                    
            <tr style="border-bottom: 1px solid #BEBEBE;"><td colspan="3" style="text-align:center">Tidak Ada Data</td></tr>
                    <?php 
                } else {

                    $d = base_url();
                    $no = 1;
                    foreach ($kompetensi_p as $data):
                        ?>
                    <tr style="border-bottom: 1px solid #BEBEBE;">
                        <td style="text-align:center"><?php  echo $no."." ?></td>
                        <td style="text-align:center"><?php  echo "Pelatihan"; ?></td>
                        <td align="center"><?php  echo $data->nama_kompetensi ?></td>
                    </tr>
                    <?php 
                    $no++;
                endforeach;
            }
            ?>
    </table>
</body>
</html>