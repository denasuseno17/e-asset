<?php 
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=KonsolidasiPegawai.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
    </head>
    <body>
    <p/>
<center><strong> LAPORAN REKAP PEGAWAI </strong></center>
<center><strong> PT BANK KALTIM </strong></center>
<center><strong></strong></center>
<table border="1" cellspacing="0" cellpadding="0" id="table_grid">    
    <tr>
        <th>No</th>
        <th>Nama Cabang</th>
        <th>Laki-laki</th>
        <th>Perempuan</th>
        <th>SMA</th>
        <th>D-3</th>
        <th>S-1</th>
        <th>S-2</th>
        <th>S-3</th>
    </tr>
    <?php 
    $nama = '';
    $smu = 0;
    $d3 = 0;
    $s1 = 0;
    $s2 = 0;
    $s3 = 0;
    $cowo = 0;
    $cewe = 0;
    $no = 1;
    foreach($query as $data):
        if($data->nama_cabang != $nama){
            if($nama != ''){
                ?>
                <tr>
                    <td><?php  echo $no; ?></td>
                    <td><?php  echo $nama; ?></td>
                    <td><?php  echo $cowo; ?></td>
                    <td><?php  echo $cewe; ?></td>
                    <td><?php  echo $smu; ?></td>
                    <td><?php  echo $d3; ?></td>
                    <td><?php  echo $s1; ?></td>
                    <td><?php  echo $s2; ?></td>
                    <td><?php  echo $s3; ?></td>
                </tr>
                 <?php 
                 $no += 1;
            }
            $nama = $data->nama_cabang;
            $smu = 0;
            $d3 = 0;
            $s1 = 0;
            $s2 = 0;
            $s3 = 0;
            $cowo = 0;
            $cewe = 0;
            if($data->sekolah == 10){
                $s3 += 1;
            }
            else if($data->sekolah == 9){
                $s2 += 1;
            }
            else if($data->sekolah == 8){
                $s1 += 1;
            }
            else $smu += 1;
            if($data->gender == 'Perempuan'){
                $cewe += 1;
            }
            else $cowo += 1;
        }
        else{
            if($data->sekolah == 10){
                $s3 += 1;
            }
            else if($data->sekolah == 9){
                $s2 += 1;
            }
            else if($data->sekolah == 8){
                $s1 += 1;
            }
            else $smu += 1;
            if($data->gender == 'Perempuan'){
                $cewe += 1;
            }
            else $cowo += 1;
        }
    endforeach;
    ?>
                <tr>
                    <td><?php  echo $no; ?></td>
                    <td><?php  echo $nama; ?></td>
                    <td><?php  echo $cowo; ?></td>
                    <td><?php  echo $cewe; ?></td>
                    <td><?php  echo $smu; ?></td>
                    <td><?php  echo $d3; ?></td>
                    <td><?php  echo $s1; ?></td>
                    <td><?php  echo $s2; ?></td>
                    <td><?php  echo $s3; ?></td>
                </tr>
</table>
</body>
</html>