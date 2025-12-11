<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
    </head>
    <body>
        <table class="table_class_master_show table" id="table_grid" style="border-radius:5px">
            <tr>      
                <th>No.</th>
                <th>Nama Sekolah</th>
                <th>Jenjang</th>
                <th>Jurusan</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>No. Ijazah</th>
                <th>Tanggal. Ijazah</th>
                <th>Gelar</th>
                <th>Nilai Akhir</th>
            </tr>
            <?php 
            if (empty($data_sekolah)) {
                ?>
                <tr>
                    <td colspan="12" align="center"  style="text-align:center">Tidak Ada Data</td>
                </tr>
                <?php 
            } else {
                $no = 1;
                foreach ($data_sekolah as $data):
                    ?>
                    <tr style="border-bottom: 1px solid #BEBEBE;">
                        <td align="center"><?php  echo $no . "." ?></td>
                        <td><?php  echo $data->nama_sekolah ?></td>
                        <td  style="text-align:center"><?php 
            if (!empty($data->jenjang))
                echo $data->jenjang; else
                echo "-";
                    ?>
                        </td>
                        <td style="text-align:center"><?php 
                    if (!empty($data->jurusan))
                        echo $data->jurusan; 
                    else
                        echo "-";
                    ?>
                        </td>
                        <td style="text-align:center"><?php 
                    if (!empty($data->tahun_masuk))
                        echo $data->tahun_masuk; 
                    else
                        echo "-";
                    ?>
                        </td>
                        <td style="text-align:center"><?php 
                    if (!empty($data->tahun_keluar))
                        echo $data->tahun_keluar; 
                    else
                        echo "-";
                    ?>
                        </td>
                        <td style="text-align:center">
                    <?php 
                    if (!empty($data->no_ijazah))
                        echo $data->no_ijazah; 
                    else
                        echo "-";
                    ?>
                        </td>
                        <td style="text-align:center">
                    <?php 
                    if (!empty($data->tanggal_ijazah))
                        echo $data->tanggal_ijazah; 
                    else
                        echo "-";
                    ?>
                        </td>
                        <td style="text-align:center">
                    <?php 
                    if (!empty($data->gelar))
                        echo $data->gelar; 
                    else
                        echo "-";
                    ?>
                        </td>
                        <td style="text-align:center">
                    <?php 
                    if (!empty($data->nilai))
                        echo $data->nilai; 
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