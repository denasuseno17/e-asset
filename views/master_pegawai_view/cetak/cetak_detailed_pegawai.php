<?php 
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=MasterPegawai.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>   
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <style>
            .font0
            {color:#232323;
             font-size:11.0pt;
             font-weight:400;
             font-style:normal;
             text-decoration:none;
             font-family:Calibri, sans-serif;
             mso-font-charset:0;}
            .font6
            {color:white;
             font-size:11.0pt;
             font-weight:400;
             font-style:normal;
             text-decoration:none;
             font-family:Calibri, sans-serif;
             mso-font-charset:0;}
            </style>
    </head>
    <body onload="window.print()">
        <?php 
        if (empty($data_pegawai)) {
            echo "Tidak ada data";
        } else {
            $no = 1;
            foreach ($data_pegawai as $data):
                $nik_q = $data->nik;
                ?>
        <div class="style1" id="div2" style="margin-left:0px;font-family:Tahoma">
            <font size="3">Data Detail Pegawai </font> 
        </div>
                <table border="1" cellspacing="0" cellpadding="0" id="table_grid">
                    <tr>
                        <td>NIP</td>
                        <td colspan="6"><?php  echo $data->nik ?> </td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td colspan="6"><?php  echo $data->nama ?></td>
                    </tr>
                    <tr>
                        <td>Tempat/Tanggal Lahir </td>
                        <td colspan="6"><?php  echo $data->tmp_lahir . "/" . $data->tgl_lahir ?> </td>
                    </tr>
                    <tr>
                        <td>Jenis Kelamin </td>
                        <td colspan="6">
                            <?php 
                            if ($data->gender == "")
                                echo "-";
                            else if ($data->gender != "")
                                echo $data->gender;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Status Kawin </td>
                        <td colspan="6">
                            <?php 
                            $status = $data->status_kawin;
                            echo $status;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Agama</td>
                        <td colspan="6"><?php  echo $data->agama ?> </td>
                    </tr>
                    <tr>
                        <td>Suku</td>
                        <td colspan="6"><?php  echo $data->suku ?></td>
                    </tr>
                    <tr>
                        <td>Nama Jalan </td>
                        <td colspan="6"><?php  echo $data->alamat ?> </td>
                    </tr>
                    <tr>
                        <td>Rt/Rw</td>
                        <td colspan="6"><?php  echo $data->rtrw ?> </td>
                    </tr>
                    <tr>
                        <td>Desa/Kelurahan</td>
                        <td colspan="6"><?php  echo $data->kelurahan ?> </td>
                    </tr>
                    <tr>
                        <td>Kecamatan</td>
                        <td colspan="6"><?php  echo $data->kecamatan ?></td>
                    </tr>
                    <tr>
                        <td>Kab/Kota</td>
                        <td colspan="6"><?php  echo $data->kota ?> </td>
                    </tr>
                    <tr>
                        <td>Kode Pos </td>
                        <td align="left" colspan="6"><?php  echo $data->kd_pos ?></td>
                    </tr>
                    <tr>
                        <td>Provinsi</td>
                        <td colspan="6"><?php  echo $data->propinsi ?> </td>
                    </tr>
                    <tr>
                        <td>Telepon</td>
                        <td align="left" colspan="6"><?php  echo "$data->telpon" ?> </td>
                    </tr>
                    <tr>
                        <td>Hp</td>
                        <td align="left" colspan="6"><font class="font6">'</font><?php  echo $data->mobile; ?></td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td colspan="6"><?php  echo $data->email ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal  Masuk </td>
                        <td align="left" colspan="6"><font class="font6">'</font><?php  echo $data->tgl_masuk ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal Capeg </td>
                        <td align="left" colspan="6"><font class="font6">'</font><?php  echo $data->tgl_capeg ?></td>
                    </tr>
                    <tr>
                        <td>Jenis Pegawai </td>
                        <td colspan="6"><?php  echo $data->status_kerja ?></td>
                    </tr>
                    <tr>
                        <td>Status Pegawai </td>
                        <td colspan="6"><?php  echo $data->status_aktif ?></td>
                    </tr>
                </table>
                <p>
                    <?php 
                endforeach;
            }
            ?>
        </p>
        <div class="style1" id="div2" style="margin-left:0px;font-family:Tahoma">
            <font size="3">Biodata Anak Pegawai </font> 
        </div>
        <table border="1" cellspacing="0" cellpadding="0" id="table_grid">
            <tr>
                <th> Nama Lengkap </th>
                <th> Tempat Lahir </th>
                <th> Gender </th>
                <th> Tgl Lahir </th>
                <th> Akte Lahir </th>
                <th> Pendidikan </th>
                <th> Keterangan </th>
            </tr>
            <?php 
            if (empty($data_anak)) {
                ?>
                <tr> <td colspan="7" align="center">Tidak Ada Data</td></tr>
                <?php 
            } else {

                $d = base_url();
                $no = 1;
                foreach ($data_anak as $data):
                    ?>
                    <tr>
                        <td><?php  echo $data->nama ?></td>
                        <td><?php  echo $data->tmp_lahir ?></td>
                        <td><?php 
            $g = $data->gender;
            if ($g == 'P') {
                echo"Perempuan";
            }
            if ($g == 'L') {
                echo"Laki Laki";
            }
                    ?></td>
                        <td align="center"><font class="font6">'</font><?php  echo $data->tgl_lahir ?></td>
                        <td><?php  echo $data->no_akte_lahir ?></td>
                        <td><?php  echo $data->pendidikan ?></td>
                        <td><?php  echo $data->keterangan ?></td>
                    </tr>
                    <?php 
                endforeach;
            }
            ?>
        </table>
        <p>&nbsp;</p>
        <div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri">
            <font size="3">Data History Pendidikan Pegawai </font> </a> </div>
    <table border="1" cellspacing="0" cellpadding="0" id="table_grid">
        <tr>
            <th>Nama Sekolah</th>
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
            <tr> <td colspan="10" align="center">Tidak Ada Data</td></tr>
            <?php 
        } else {
            $d = base_url();
            $no = 1;
            foreach ($data_sekolah as $data):
                ?>
                <tr>
                    <td align="left"><?php  echo $data->nama_sekolah ?></td>
                    <td style="text-align:center"><?php  echo $data->tahun_masuk ?></td>
                    <td style="text-align:center"><?php  echo $data->tahun_keluar ?></td>
                    <td style="text-align:center"><?php  echo $data->no_ijazah ?></td>
                    <td style="text-align:center"><font class="font6">'</font><?php  echo $data->tanggal_ijazah ?></td>
                    <td style="text-align:center"><?php  echo $data->gelar ?></td>
                    <td style="text-align:center"><?php  echo $data->nilai ?></td>
                </tr>
                <?php 
            endforeach;
        }
        ?>
    </table>
    <p>&nbsp;</p>
    <div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri">
        <font size="3">Data History Pengalaman Kerja Pegawai </font></div>
    <table border="1" cellspacing="0" cellpadding="0" id="table_grid">
        <tr class="table-header" >
            <th>Nama Perusahaan</th>
            <th>Nama Pekerjaan</th>
            <th>Jabatan Terakhir</th>
            <th>Masuk</th>
            <th>Keluar</th>
            <th>Gaji Terakhir</th>
            <th>Alasan Keluar</th>
        </tr>
        <?php 
        if (empty($data_karir)) {
            ?>
            <tr>  <td colspan="7" align="center">Tidak Ada Data</td> </tr>
            <?php 
        } else {
            $d = base_url();
            $no = 1;
            foreach ($data_karir as $data):
                ?>
                <tr>
                    <td><?php  echo $data->nama_perusahaan ?></td>
                    <td><?php  echo $data->nama_pekerjaan ?></td>
                    <td><?php  echo $data->jabatan_terakhir ?></td>
                    <td align="center"><?php  echo $data->tanggal_masuk ?></td>
                    <td align="center"><?php  echo $data->tanggal_keluar ?></td>
                    <td align="center"><?php  echo $data->gaji ?></td>
                    <td><?php  echo $data->alasan_keluar ?></td>
                </tr>
                <?php 
            endforeach;
        }
        ?>
    </table>
    <p>&nbsp;</p>
    <div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri">
        <font size="3"> Data History Jabatan Pegawai  </font>  </a></div>
<table border="1" cellspacing="0" cellpadding="0" id="table_grid">
    <tr>
        <th>Jabatan</th>
        <th>Unit Kerja</th>
        <th>Area</th>
        <th>Level</th>
        <th>Nomor SK</th>
        <th>Tanggal SK</th>
        <th>Tanggal Mulai Berlaku</th>
    </tr>
    <?php 
    if (empty($data_jabatan)) {
        ?>
        <tr><td colspan="10" align="center">Tidak Ada Data</td></tr>
        <?php 
    } else {
        $d = base_url();
        $no = 1;
        foreach ($data_jabatan as $data):
            ?>
            <tr>
                <td align="left"><?php  echo $data->nama_jabatan ?></td>
                <td align="left"><?php  echo $data->nama_unit_kerja ?></td>
                <td align="left"><?php  echo $data->nama_cabang ?></td>
                <td><?php  echo $data->kd_level ?></td>
                <td align="center"><?php  echo $data->no_sk ?></td>
                <td align="center"><font class="font6">'</font><?php  echo $data->tanggal_sk ?></td>
                <td align="center"><font class="font6">'</font><?php  echo $data->tanggal_mulai_berlaku ?></td>
            </tr>
            <?php 
        endforeach;
    }
    ?>
</table>
<p>&nbsp;</p>
<div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri">
    <font size="3">Data History Kenaikan/Penurunan Level Pegawai </font></a></div>
<table border="1" cellspacing="0" cellpadding="0" id="table_grid">
    <tr class="table-header">
        <th>Level Lama</th>
        <th>Level</th>
        <th>Jabatan</th>
        <th>Unit Kerja</th>
        <th>Area</th>
        <th>Nomor SK </th>
        <th>Tanggal SK </th>
    </tr>
    <?php 
    if (empty($data_pangkat)) {
        ?>
        <tr><td colspan="7" align="center"  style="text-align:center">Tidak Ada Data</td> </tr>
        <?php 
    } else {
        $d = base_url();
        $no = 1;
        foreach ($data_pangkat as $data):
            ?>
            <tr>
                <td style="text-align:center"><?php  if ($data->level_lama == '')
            echo "-"; else
            echo $data->level_lama ?></td>
                <td style="text-align:center"><?php  if ($data->kd_level == '')
            echo "-"; else
            echo $data->kd_level ?></td>
                <td style="text-align:left"><?php  if ($data->nama_jabatan == '')
            echo "-"; else
            echo $data->nama_jabatan ?></td>
                <td style="text-align:left"><?php  if ($data->nama_unit_kerja == '')
            echo "-"; else
            echo $data->nama_unit_kerja ?></td>
                <td style="text-align:left"><?php  if ($data->nama_cabang == '')
            echo "-"; else
            echo $data->nama_cabang ?></td>
                <td style="text-align:left"><?php  if ($data->no_sk == '')
            echo "-"; else
            echo $data->no_sk ?></td>
                <td style="text-align:center"><font class="font6">'</font><?php  if ($data->tanggal_sk == '')
            echo "-"; else
            echo $data->tanggal_sk ?></td>
            </tr>
        <?php 
    endforeach;
}
?>
</table>
<p>&nbsp;</p>
<div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri">
    <font size="3"> Data Penghargaan Pegawai  </font>  </a></div>
<table border="1" cellspacing="0" cellpadding="0" id="table_grid">
    <tr class="table-header">
        <th>Nama Penghargaan</th>
        <th>Nomor SK</th>
        <th>Tanggal SK</th>
        <th>Level</th>
        <th>Jabatan</th>
        <th>Unit Kerja</th>
        <th>Area</th>
    </tr>
<?php 
if (empty($data_penghargaan)) {
    ?>
        <tr> <td colspan="7" align="center">Tidak Ada Data</td></tr>
    <?php 
} else {

    $d = base_url();
    $no = 1;
    foreach ($data_penghargaan as $data):
        ?>
            <tr>                
                <td align="left"><?php  echo $data->nama_penghargaan ?></td>
                <td align="center"><?php  echo $data->no_sk ?></td>
                <td align="center"><font class="font6">'</font><?php  echo $data->tanggal_sk ?></td>
                <td align="left"><?php  echo $data->kd_level ?></td>
                <td align="left"><?php  echo $data->nama_jabatan ?></td>
                <td align="left"><?php  echo $data->nama_unit_kerja ?></td>
                <td align="left"><?php  echo $data->nama_cabang ?></td>
            </tr>
        <?php 
    endforeach;
}
?>
</table>
<p>&nbsp;</p>
<div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri">
    <font size="3">Data Hukuman Pegawai </font>   </a></div>
<table border="1" cellspacing="0" cellpadding="0" id="table_grid">
    <tr class="table-header">
        <th>Jenis Hukuman</th>
        <th>Nomor SK</th>
        <th>Tanggal SK</th>
        <th>Level</th>
        <th>Jabatan</th>
        <th>Unit Kerja</th>
        <th>Area</th>
    </tr>
<?php 
if (empty($data_hukuman)) {
    ?>
        <tr> <td colspan="7" align="center">Tidak Ada Data</td> </tr>
    <?php 
} else {
    $d = base_url();
    $no = 1;
    foreach ($data_hukuman as $data):
        ?>
            <tr>
                <td align="left"><?php  echo $data->nama_hukuman ?></td>
                <td align="center"><?php  echo $data->no_sk ?></td>
                <td align="center"><font class="font6">'</font><?php  echo $data->tanggal_sk ?></td>
                <td align="left"><?php  echo $data->kd_level ?></td>
                <td align="left"><?php  echo $data->nama_jabatan ?></td>
                <td align="left"><?php  echo $data->nama_unit_kerja ?></td>
                <td align="left"><?php  echo $data->nama_cabang ?></td>
            </tr>
        <?php 
    endforeach;
}
?>
</table>
</body>
</html>