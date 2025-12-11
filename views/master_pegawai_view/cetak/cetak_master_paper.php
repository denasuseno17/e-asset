<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
        <title>Untitled Document</title>
        <link rel="stylesheet" href="<?php  echo base_url(); ?>css/tabel_style.css">
    </head>
    <body>
        <img src="<?php  $d = base_url();
echo $d . "images/Logo_Bank_ Maluku.jpg"; ?>" width="200" height="75">
    <body onload="window.print()"> 

        <div class="container">
            <div class="logo"></div>
            <table id="table_grid">
                <tr> 
                    <th>No</th>
                    <th>Nip</th>
                    <th>Nama</th>
                    <th>Level</th>
                    <th>Unit Kerja</th>
                    <th>Area</th>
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
                        <td align="left"><?php  if ($getdata['kd_level'] == '0')
                                                echo 'Pegawai Kontrak'; 
                                            else echo $getdata['kd_level'] ?> </td>
                        <td align="left"><?php  echo $getdata['nama_cabang'] ?> </td>
                        <td align="left"><?php  echo $getdata['nama_unit_kerja'] ?> </td>
                        <td align="left"><?php  echo $getdata['nama_jabatan'] ?> </td>
                        <td align="left"><?php  if ($getdata['kd_level'] == '0')
                                                echo 'Pegawai Kontrak'; 
                                            else
                                                echo 'Pegawai Tetap'; ?>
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