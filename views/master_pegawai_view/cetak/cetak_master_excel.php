<?php 
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=exceldata.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>  
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
        <title>Untitled Document</title>
        <!--<link rel="stylesheet" href="<?php //echo base_url(); ?>css/tabel_style.css"> -->
        <style>
            td{
                border: 1px solid #BEBEBE;
            }
            th{
                background-color: #004080;
                color: #000;
            }
        </style>
    <head/>
    <body>
    <img src="<?php  $d = base_url(); echo $d . "images/logo.png"; ?>" width="250" height="75">    
    <body onload="window.print()">
 
        <br>
        <br>
        <div class="container">
            <div class="logo"></div>
            <table id="table_grid">
				<tr><th colspan="8">Laporan Pegawai</th></tr>
                <tr> 
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Level</th>
                    <th>Area</th>
                    <th>Unit Kerja</th>
                    <th>Jabatan</th>
                    <th>Status Pegawai</th>
                </tr>
                <?php 
                $no = 1;
                $q = $this->db->query($query);
                foreach ($q->result_array() as $getdata) {
                    ?>
                    <tr>						
                        <td align="center"><?php  echo $no ?> </td>
                        <td align="center"><?php  echo $getdata['nik'] ?> </td>
                        <td align="left"><?php  echo $getdata['nama'] ?> </td>
                        <td align="left"><?php 
                if ($getdata['kd_level'] != '0')
                    echo $getdata['kd_level'];
                else
                    echo 'Kontrak';
                    ?>
                        </td>
                        <td align="left"><?php  echo $getdata['nama_cabang'] ?> </td>
                        <td align="left"><?php  echo $getdata['nama_unit_kerja'] ?> </td>
                        <td align="left"><?php  echo $getdata['nama_jabatan'] ?> </td>
                        <td align="center"><?php 
                        if ($getdata['kd_level'] != '0')
                            echo "Pegawai Tetap";
                        else
                            echo 'Pegawai Kontrak';
                        ?>
                        </td>
                    </tr>	
                    <?php 
                    $no++;
                }
                ?>
            </table>
        </div>
    </body>
</html>