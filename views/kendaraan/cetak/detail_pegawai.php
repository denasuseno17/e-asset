<?php
/* header("Content-type: application/octet-stream");
  header("Content-Disposition: attachment; filename=detail_pegawai_" . $nik_q . ".xls");
  header("Pragma: no-cache");
  header("Expires: 0"); */
?>

<?php
if (empty($data_pegawai)) {
    echo "Tidak ada data";
} else {
    $no = 1;
    $data = $data_pegawai->row();
    $nik_q = $data->nik;
    ?>
    <style type="text/css">
        <!--
        .style1 {font-weight: bold}
        -->
    </style>


    <table border="0" cellspacing="0" cellpadding="0" width="100%">
        <tr>
            <td colspan="8" align="left" width="40%" ><font color="#000" size="5" face="Arial, Helvetica, sans-serif"><b>BIODATA PEGAWAI</b></font></td>
                
        </tr>

        <tr>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
        </tr>
         <tr>
           <td width="5%" rowspan="5" valign="top">
                <?php
                if (!empty($data->foto)) {
                    $gambar = "file/foto/" . $data->foto;
                } else {
                    $gambar = "images/frame3x4.jpg";
                }
                ?>
                <img src="<?php echo base_url() . $gambar ?>" id="picture" alt="Frame" style="max-width:100px; max-height:120px;" >
            </td>
            <td width="3%"  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">NPP</font></td>
            <td width="5%" valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td width="15%" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo $data->nik; ?></font></td>
            <td width="5%" valign="top"><b></b> </td>
            <td width="15%" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Golongan Darah</font> </td>
            <td width="5%" valign="top"><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font></td>
            <td width="15%" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->gol_darah) ? $data->gol_darah : '-'; ?></font></td>
        </tr>
        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Status Pegawai</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</b></font> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->status_kepegawaian) ? $data->status_kepegawaian : '-'; ?></font></td>
            <td  valign="top"><b></b> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Agama</font> </td>
            <td  valign="top"><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo!empty($data->agama) ? hgenerator::opsi_agama($data->agama) : '-'; ?></font></td>
        </tr>

        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Nama Lengkap(Tanpa Gelar)</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->nama) ? $data->nama : '-'; ?></font></td>
            <td  valign="top"><b></b> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Suku Marga</font> </td>
            <td  valign="top"><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</b></font></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->suku) ? $data->suku : '-';  ?></font></td>
        </tr> 

        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Nama Panggilan</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif"></font>:</font> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->nick_name) ? $data->nick_name : '-'; ?></font></td>
            <td  valign="top"><b></b> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">No. Rekening</font> </td>
            <td  valign="top"><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->rekening) ? $data->rekening : '-'; ?></font></td>
        </tr>

        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Gelar Depan</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->g_depan) ? $data->g_depan : '-'; ?></font></td>
            <td  valign="top"><b></b> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">No KK</font> </td>
            <td  valign="top"><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->no_kk) ? $data->no_kk : '-'; ?></font></td>
        </tr> 
        <tr>
            <td></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Gelar Belakang</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->g_belakang) ? $data->g_belakang : '-'; ?></font></td>
            <td  valign="top"><b></b> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">No KTP</font> </td>
            <td  valign="top"><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->no_ktp) ? $data->no_ktp : '-'; ?></font></td>
        </tr> 
        <tr>
            <td></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Tempat Lahir</b></font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</b></font> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->tmp_lahir) ? $data->tmp_lahir : '-'; ?></b></font></td>
            <td  valign="top"><b></b> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">No SIM</font> </td>
            <td  valign="top"><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->no_sim) ? $data->no_sim : '-'; ?></font></td>
        </tr> 

        <tr>
            <td></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Tanggal Lahir</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo ($data->tgl_lahir <> '1000-01-01') ? hgenerator::switch_tanggal($data->tgl_lahir, 1) : '-'; ?></font></td>
            <td  valign="top"><b></b> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">NPWP</font> </td>
            <td  valign="top"><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->npwp) ? $data->npwp : '-'; ?></font></td>
        </tr> 

        <tr>
            <td></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Jenis Kelamin</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->gender) ? hgenerator::opsi_gender($data->gender) : '-'; ?></font></td>
            <td  valign="top"><b></b> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">No BPJS Tenaga Kerja</font> </td>
            <td  valign="top"><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->no_jamsostek) ? $data->no_jamsostek : '-'; ?></font></td>
        </tr>        
        <tr>
            <td></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Status Pernikahan</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->status_kawin) ? $data->status_kawin : '-'; ?></font></td>
            <td  valign="top"><b></b> </td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">No BPJS Kesehatan</font> </td>
            <td  valign="top"><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font></td>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->no_bpjsk) ? $data->no_bpjsk : '-'; ?></font></td>
        </tr> 

    </table>


    <table border="0" cellspacing="0" cellpadding="0" width="100%">
        <tr>
            <td colspan="8" align="left" width="40%" ><font color="#000" size="5" face="Arial, Helvetica, sans-serif"><b>ALAMAT</b></font></td>
                
        </tr>

        <tr>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
        </tr>
 
        <tr>
            <td width="15%" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Alamat di KTP</font></td>
            <td width="5%" valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td colspan="6" align="justify" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->alamat_ktp) ? $data->alamat_ktp : '-'; ?> RT <?php echo !empty($data->rtrw_ktp) ? $data->rtrw_ktp : '-'; ?>  Kel. <?php echo !empty($data->kelurahan_ktp) ? $data->kelurahan_ktp : '-'; ?>
            Kec. <?php echo !empty($data->kecamatan_ktp) ? $data->kecamatan_ktp : '-'; ?> Kab/Kota. <?php echo !empty($data->nama_kota_ktp) ? $data->nama_kota_ktp : '-'; ?> Prov. <?php echo !empty($data->nama_propinsi_ktp) ? $data->nama_propinsi_ktp : '-'; ?>-<?php echo !empty($data->kd_pos_ktp) ? $data->kd_pos_ktp : '-'; ?>
            </font></td>

        </tr>

        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Alamat Sekarang</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td colspan="6" align="justify" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->alamat) ? $data->alamat : '-'; ?> RT <?php echo !empty($data->rtrw) ? $data->rtrw : '-'; ?>  Kel. <?php echo !empty($data->kelurahan) ? $data->kelurahan : '-'; ?>
            Kec. <?php echo !empty($data->kecamatan) ? $data->kecamatan : '-'; ?> Kab/Kota. <?php echo !empty($data->nama_kota) ? $data->nama_kota : '-'; ?> Prov. <?php echo !empty($data->nama_propinsi) ? $data->nama_propinsi : '-'; ?>-<?php echo !empty($data->kd_pos) ? $data->kd_pos : '-'; ?>
            </font></td>

        </tr>

        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Telp</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td colspan="6" align="justify" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->mobile) ? $data->mobile : '-'; ?> </font></td>

        </tr>

        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Email</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td colspan="6" align="justify" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->email) ? $data->email : '-'; ?> </font></td>

        </tr>

    </table>


    <table border="0" cellspacing="0" cellpadding="0" width="100%">
        <tr>
            <td colspan="8" align="left" width="40%" ><font color="#000" size="5" face="Arial, Helvetica, sans-serif"><b>DATA KEPEGAWAIAN</b></font></td>
                
        </tr>

        <tr>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
            <td>&nbsp; </td>
        </tr>
 
        <tr>
            <td width="15%" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Pengguna</font></td>
            <td width="5%" valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td colspan="6" align="justify" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->nama_cluster) ? $data->nama_cluster : '-'; ?></font></td>

        </tr>

        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Kantor Cabang</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td colspan="6" align="justify" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->nama_cabang) ? $data->nama_cabang : '-'; ?> </font></td>

        </tr>

        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Penempatan</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td colspan="6" align="justify" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->nama_cabang_penempatan) ? $data->nama_cabang_penempatan : '-'; ?> </font></td>

        </tr>

        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Jabatan</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td colspan="6" align="justify" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->nama_jabatan) ? $data->nama_jabatan : '-'; ?> </font></td>

        </tr>

        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Tanggal Masuk</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td colspan="6" align="justify" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo!empty($data->tgl_masuk) ? hgenerator::switch_tanggal($data->tgl_masuk, 1) : '-'; ?></font></td>

        </tr>

        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Jenis Pegawai</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td colspan="6" align="justify" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->jenis_kepegawaian) ? $data->jenis_kepegawaian : '-'; ?> </font></td>

        </tr>


        <tr>
            <td  valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif">Status Pegawai</font></td>
            <td  valign="top" ><font color="#CCCCCC" size="4" face="Arial, Helvetica, sans-serif">:</font> </td>
            <td colspan="6" align="justify" valign="top"><font color="#000000" size="4" face="Arial, Helvetica, sans-serif"><?php echo !empty($data->status_kepegawaian) ? $data->status_kepegawaian : '-'; ?> </font></td>

        </tr>

    </table>

    <?php
}
?>

<div class="style1" id="div2" style="margin-left:0px;font-family:Arial"> <font color="#CCCCCC" size="4"><strong>Biodata Keluarga Pegawai</strong></font></div>
<table border="0" cellspacing="0" cellpadding="0" class="table">
    <tr>
        <th class='cell-first'> <i>Nama Lengkap</i> </th>
        <th> <i>Hubungan Keluarga</i> </th>
        <th> <i>Akte Lahir</i> </th>
        <th> <i>Pendidikan</i> </th>
        <th> <i>Status Kawin</i> </th>
        <th> <i>Tempat, Tanggal Lahir</i> </th>
        <th> <i>Alamat</i> </th>
        <th> <i>Agama</i> </th>
        <th> <i>Jenis Kelamin</i> </th>
        <th> <i>Kewarganegaraan</i> </th>
    </tr>
    <?php
    if ($data_keluarga->num_rows() == 0) {
        ?>
        <tr> <td class='cell-first' colspan="10" align="center">Tidak Ada Data</td></tr>
        <?php
    } else {

        $d = base_url();
        $no = 1;
        foreach ($data_keluarga->result() as $data):
            ?>
            <tr>
                <td class='cell-first' align="left"><?php echo $data->keluarga_nama ?></td>
                <td align="left"><?php echo $data->keluarga_status ?> <?php echo $data->keluarga_jenis ?></td>
                <td align="center"><?php echo $data->keluarga_akte ?></td>
                <td align="center"><?php echo $data->jenjang ?></td>
                <td align="center"><?php echo !empty($data->status_nikah) ? hgenerator::opsi_kawin(trim($data->status_nikah)) : '-'; ?></td>
                <td align="left"><?php echo $data->nama_kota ?>, <?php echo hgenerator::switch_tanggal($data->keluarga_tanggal_lahir, 1) ?></td>
                <td align="left"><?php echo $data->keluarga_alamat ?></td>
                <td align="left"><?php echo !empty($data->keluarga_agama) ? hgenerator::opsi_agama(trim($data->keluarga_agama)) : '-'; ?></td>
                <td align="left"><?php echo !empty($data->keluarga_gender) ? hgenerator::opsi_gender2(trim($data->keluarga_gender)) : '-';  ?></td>
                <td align="center"><?php echo $data->keluarga_kewarganegaraan ?></td>
            </tr>
           
            <?php
        endforeach;
    }
    ?>
</table>
<br>
<div class="style1" id="div2" style="margin-left:0px;font-family:Arial"> <font color="#CCCCCC" size="4"><strong>Biodata Orang Terdekat Pegawai</strong></font></div>
<table border="0" cellspacing="0" cellpadding="0" class="table">
    <tr>
        <th class='cell-first'> <i>Nama Orang Terdekat</i> </th>
        <th> <i>Alamat Orang Terdekat</i> </th>
        <th> <i>Nomer Hp Orang Terdekat</i> </th>
        <th> <i>Email Orang Terdekat</i> </th>
        <th> <i>Status Keluarga/Hubungan</i> </th>
     
    </tr>
    <?php
    if ($data_pegawai->num_rows() == 0) {
        ?>
        <tr> <td class='cell-first' colspan="5" align="center">Tidak Ada Data</td></tr>
        <?php
    } else {

        $d = base_url();
        $no = 1;
        foreach ($data_pegawai->result() as $data):
            ?>
            <tr>
                <td class='cell-first' align="left"><?php echo !empty($data->tmn_nama) ? ($data->tmn_nama) : '-'; ?></td>
                <td align="center"><?php echo !empty($data->tmn_alamat) ? ($data->tmn_alamat) : '-'; ?></td>
                <td align="center"><?php echo !empty($data->tmn_mobile) ? ($data->tmn_mobile) : '-'; ?></td>
                <td align="center"><?php echo !empty($data->tmn_email) ? ($data->tmn_email) : '-'; ?></td>
                <td align="center"><?php echo !empty($data->tmn_status) ? ($data->tmn_status) : '-'; ?></td>
     
            </tr>
           
            <?php
        endforeach;
    }
    ?>
</table>
<br>

<div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri"> <font color="#CCCCCC" size="4"><strong>Data Riwayat Pendidikan Pegawai</strong></font>        </div>
<table border="0" cellspacing="0" cellpadding="0" class="table">
    <tr>
        <th class='cell-first'><i>Nama Pendidikan</i></th>
        <th><i>Jenjang</i></th>
        <th><i>Jurusan</i></th>
        <th><i>Masuk</i></th>
        <th><i>Keluar</i></th>
        <th><i>No.Ijazah</i></th>
        <th><i>Tanggal Ijazah</i></th>
        <th><i>Gelar</i></th>
        <th><i>Nilai Akhir</i></th>
    </tr>
    <?php
    if ($data_pendidikan->num_rows() == 0) {
        ?>
        <tr> <td class='cell-first' colspan="9" align="center">Tidak Ada Data</td></tr>
        <?php
    } else {
        $d = base_url();
        $no = 1;
        foreach ($data_pendidikan->result() as $data):
            ?>
            <tr>
                <td class='cell-first' align="left"><?php echo $data->nama_sekolah ?></td>
                <td style="text-align:center"><?php echo $data->jenjang ?></td>
                <td style="text-align:center"><?php echo $data->jurusan ?></td>
                <td style="text-align:center"><?php echo $data->tahun_masuk ?></td>
                <td style="text-align:center"><?php echo $data->tahun_keluar ?></td>
                <td style="text-align:center"><?php echo $data->no_ijazah ?></td>
                <td style="text-align:center"><font class="font6"></font><?php echo hgenerator::switch_tanggal($data->tanggal_ijazah, 1) ?></td>
                <td style="text-align:center"><?php echo $data->gelar ?></td>
                <td style="text-align:center"><?php echo $data->nilai ?></td>
            </tr>
            <?php
        endforeach;
    }
    ?>
</table>
<br>
<div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri">  <font color="#CCCCCC" size="4"><strong>Data Riwayat Pengalaman Kerja Pegawai</strong></font>        </div>
<table border="0" cellspacing="0" cellpadding="0" class="table">
    <tr class="table-header" >
        <th class='cell-first'><i>Nama Perusahaan</i></th>
        <th><i>Nama Pekerjaan</i></th>
        <th><i>Jabatan Terakhir</i></th>
        <th><i>Masuk</i></th>
        <th><i>Keluar</i></th>
        <th><i>Gaji Terakhir</i></th>
        <th><i>Alasan Keluar</i></th>
    </tr>
    <?php
    if ($data_karir->num_rows() == 0) {
        ?>
        <tr>  <td class='cell-first' colspan="7" align="center">Tidak Ada Data</td> </tr>
        <?php
    } else {
        $d = base_url();
        $no = 1;
        foreach ($data_karir->result() as $data):
            ?>
            <tr>
                <td class='cell-first' align="center"><?php echo $data->nama_perusahaan ?></td>
                <td align="center"><?php echo $data->nama_pekerjaan ?></td>
                <td align="center"><?php echo $data->jabatan_terakhir ?></td>
                <td align="center"><?php echo hgenerator::switch_tanggal($data->tahun_masuk, 1) ?></td>
                <td align="center"><?php echo hgenerator::switch_tanggal($data->tahun_keluar, 1) ?></td>
                <td align="center">Rp. <?php echo hgenerator::rupiah($data->gaji) ?></td>
                <td align="center"><?php echo $data->alasan_keluar ?></td>
            </tr>
            <?php
        endforeach;
    }
    ?>
</table>
<br>
<div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri">
    <font color="#CCCCCC" size="4"><strong>Data Riwayat Jabatan Pegawai</strong></font>        </div>
<table border="0" cellspacing="0" cellpadding="0" class="table">
    <tr>
        <th class='cell-first'><i>Jabatan</i></th>
        <th><i>Pengguna</i></th>
        <th><i>Cabang</i></th>
        <th><i>Penempatan</i></th>
        <th><i>Nomor SK</i></th>
        <th><i>Tanggal SK</i></th>
        <th><i>Tanggal Mulai Berlaku</i></th>
    </tr>
    <?php
    if (empty($data_jabatan)) {
        ?>
        <tr><td class='cell-first' colspan="7" align="center">Tidak Ada Data</td></tr>
        <?php
    } else {
        $d = base_url();
        $no = 1;
        foreach ($data_jabatan as $data):
            ?>
            <tr>
                <td class='cell-first' align="left"><?php echo $data->nama_jabatan ?></td>
                <td align="left"><?php echo $data->nama_pengguna ?></td>
                <td align="left"><?php echo $data->nama_cabang ?></td>
                <td align="center"><?php echo $data->nama_cabang_penempatan ?></td>
                <td align="center"><?php echo $data->no_sk ?></td>
                <td align="center"><font class="font6"></font><?php echo $data->tanggal_sk ?></td>
                <td align="center"><font class="font6"></font><?php echo $data->tanggal_mulai_berlaku ?></td>
            </tr>
            <?php
        endforeach;
    }
    ?>
</table>
<br>
<div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri"><font color="#CCCCCC" size="4"><strong>Data Riwayat Pelatihan Pegawai</strong></font>        </div>
<table border="0" cellspacing="0" cellpadding="0" class="table">
    <tr>
        <th class='cell-first'><i>Nama Pelatihan</i></th>
        <th><i>Penyelenggara</i></th>
        <th><i>Tempat Pelaksanaan</i></th>
        <th><i>Tanggal Mulai</i></th>
        <th><i>Tanggal Akhir</i></th>
        <th><i>No.Sertifikat</i></th>
        <th><i>Tanggal Sertifikat</i></th>
        <th><i>Predikat</i></th>
    </tr>
    <?php
    if (($data_pelatihan->num_rows() == 0) ) {
        ?>
        <tr> <td class='cell-first' colspan="8" align="center">Tidak Ada Data</td></tr>
        <?php
    } else {
        $d = base_url();
        $no = 1;
        foreach ($data_pelatihan->result() as $data):
            ?>
            <tr>
                <td class='cell-first' align="left"><?php echo $data->nama_kursus ?></td>
                <td style="text-align:left"><?php echo $data->lembaga ?></td>
                <td style="text-align:center"><?php echo $data->alamat ?></td>
                <td style="text-align:center"><?php echo hgenerator::switch_tanggal($data->tanggal_masuk, 1) ?></td>
                <td style="text-align:center"><?php echo hgenerator::switch_tanggal($data->tanggal_keluar, 1) ?></td>
                <td style="text-align:center"><?php echo $data->no_sertifikat ?></td>
                <td style="text-align:center"><font class="font6"></font><?php echo hgenerator::switch_tanggal($data->tanggal_sertifikat, 1) ?></td>
                <td align="center"><?php echo !empty($data->lulus) ? hgenerator::opsi_lulus(trim($data->lulus)) : '-'; ?></td>

            </tr>

            <?php
        endforeach;


    }
    ?>
</table>
<br>
<div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri"><font color="#CCCCCC" size="4"><strong>Data Riwayat Kursus Pegawai</strong></font>        </div>
<table border="0" cellspacing="0" cellpadding="0" class="table">
    <tr>
        <th class='cell-first'><i>Nama Kursus</i></th>
        <th><i>Penyelenggara</i></th>
        <th><i>Tanggal Mulai</i></th>
        <th><i>Tanggal Akhir</i></th>
    </tr>
    <?php
    if (($data_kursus->num_rows() == 0) ) {
        ?>
        <tr> <td class='cell-first' colspan="4" align="center">Tidak Ada Data</td></tr>
        <?php
    } else {
        $d = base_url();
        $no = 1;
        foreach ($data_kursus->result() as $data):
            ?>
            <tr>
                <td class='cell-first' align="left"><?php echo $data->nama_kursus ?></td>
                <td style="text-align:left"><?php echo $data->lembaga ?></td>
                <td style="text-align:center"><?php echo hgenerator::switch_tanggal($data->tanggal_masuk, 1) ?></td>
                <td style="text-align:center"><?php echo hgenerator::switch_tanggal($data->tanggal_keluar, 1) ?></td>

            </tr>

            <?php
        endforeach;


    }
    ?>
</table>
<br>
<div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri"><font color="#CCCCCC" size="4"><strong>Data Riwayat Status Kepegawaian</strong></font>        </div>
<table border="0" cellspacing="0" cellpadding="0" class="table">
    <tr>
        <th class='cell-first'><i>No SK</i></th>
        <th><i>Tanggal SK</i></th>
        <th><i>Pengguna</i></th>
        <th><i>Cabang</i></th>
        <th><i>Penempatan</i></th>
        <th><i>Jabatan</i></th>
         <th><i>Status Kepegawaian</i></th>
         <th><i>Keterangan</i></th>
         <th><i>Tanggal Mulai</i></th>
         <th><i>Tanggal Akhir</i></th>
    </tr>
    <?php
    if (($data_status_pegawai->num_rows() == 0) ) {
        ?>
        <tr> <td class='cell-first' colspan="10" align="center">Tidak Ada Data</td></tr>
        <?php
    } else {
        $d = base_url();
        $no = 1;
        foreach ($data_status_pegawai->result() as $data):
        $non = $data->non_artdeco;

            if($non=='1'){
                $nama_pengguna='BJB';
                $nama_cabang=$data->unit;
                $nama_cabang_penempatan=$data->unit;
                $nama_jabatan=$data->jabat;
            }else{
                $nama_pengguna=$data->nama_pengguna;
                $nama_cabang=$data->nama_cabang;
                $nama_cabang_penempatan=$data->nama_cabang_penempatan;
                $nama_jabatan=$data->nama_jabatan;
            }
        
       // print_debug($nama_jabatan);
            ?>
            <tr>
                <td class='cell-first' align="left"><?php echo $data->nomor_sk ?></td>
                <td style="text-align:center"><?php echo hgenerator::switch_tanggal($data->tgl_sk, 1) ?></td>
                <td style="text-align:left"><?php echo $nama_pengguna ?></td>
                <td style="text-align:left"><?php echo $nama_cabang ?></td>
                <td style="text-align:left"><?php echo $nama_cabang_penempatan ?></td>
                <td style="text-align:left"><?php echo $nama_jabatan ?></td>
                <td style="text-align:left"><?php echo $data->status_kepegawaian ?></td>
                <td style="text-align:left"><?php echo $data->keterangan ?></td>
                <td style="text-align:center"><?php echo hgenerator::switch_tanggal($data->tgl_berlaku, 1) ?></td>
                <td style="text-align:center"><?php echo $data->sk_aktif<>'1' ? hgenerator::switch_tanggal($value->tgl_selesai, 1) : 'aktif saat ini' ?></td>

            </tr>

            <?php
        endforeach;


    }
    ?>
</table>
<!--div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri">
    <font color="#CCCCCC" size="4"><strong>Data Riwayat Kenaikan/Penurunan Pangkat Pegawai</strong></font>        </div>
<table border="0" cellspacing="0" cellpadding="0" class="table">
    <tr class="table-header">
        <th class='cell-first'><i>Pangkat Lama</i></th>
        <th><i>Pangkat Baru</i></th>
        <th><i>Jabatan</i></th>
        <th><i>Unit Kerja</i></th>
        <th><i>Area</i></th>
        <th><i>Nomor SK </i></th>
        <th><i>Tanggal SK</i> </th>
    </tr>
    <?php
    if (empty($data_pangkat)) {
        ?>
        <tr><td class='cell-first' colspan="7" align="center"  style="text-align:center">Tidak Ada Data</td> </tr>
        <?php
    } else {
        $d = base_url();
        $no = 1;
        foreach ($data_pangkat as $data):
            ?>
            <tr>
                <td class='cell-first' style="text-align:center"><?php
                    if ($data->level_lama == '')
                        echo "-";
                    else
                        echo $data->level_lama
                        ?></td>
                <td style="text-align:center"><?php
                    if ($data->kd_level == '')
                        echo "-";
                    else
                        echo $data->kd_level
                        ?></td>
                <td style="text-align:left"><?php
                    if ($data->nama_jabatan == '')
                        echo "-";
                    else
                        echo $data->nama_jabatan
                        ?></td>
                <td style="text-align:left"><?php
                    if ($data->nama_unit_kerja == '')
                        echo "-";
                    else
                        echo $data->nama_unit_kerja
                        ?></td>
                <td style="text-align:left"><?php
                    if ($data->nama_cabang == '')
                        echo "-";
                    else
                        echo $data->nama_cabang
                        ?></td>
                <td style="text-align:left"><?php
                    if ($data->no_sk == '')
                        echo "-";
                    else
                        echo $data->no_sk
                        ?></td>
                <td style="text-align:center"><font class="font6"></font><?php
                    if ($data->tanggal_sk == '')
                        echo "-";
                    else
                        echo $data->tanggal_sk
                        ?></td>
            </tr>
            <?php
        endforeach;
    }
    ?>
</table-->

<br>
<div class="style1" id="page_information" style="margin-left:0px;font-family:Calibri">
    <font color="#CCCCCC" size="4"><strong>Data Sanksi Pegawai</strong></font>        </div>
<table border="0" cellspacing="0" cellpadding="0" class="table">
    <tr class="table-header">
        <th class='cell-first'><i>Jenis Sanksi</i></th>
        <th><i>Nomor SK</i></th>
        <th><i>Tanggal SK</i></th>
        <th><i>Pengguna</i></th>
        <th><i>Cabang</i></th>
        <th><i>Penempatan</i></th>
        <th><i>Jabatan</i></th>

    </tr>
    <?php
    if ($data_hukuman->num_rows() == 0) {
        ?>
        <tr> <td class='cell-first' colspan="7" align="center">Tidak Ada Data</td> </tr>
        <?php
    } else {
        $d = base_url();
        $no = 1;
        foreach ($data_hukuman->result() as $data):
            ?>
            <tr>
                <td class='cell-first' align="left"><?php echo $data->nama_hukuman ?></td>
                <td align="center"><?php echo $data->no_sk ?></td>
                <td align="center"><font class="font6"></font><?php echo hgenerator::switch_tanggal($data->tanggal_sk) ?></td>
                <td align="left"><?php echo $data->nama_pengguna ?></td>
                <td align="left"><?php echo $data->nama_cabang ?></td>
                <td align="left"><?php echo $data->nama_cabang_penempatan ?></td>
                <td align="left"><?php echo $data->nama_jabatan ?></td>
            </tr>
            <?php
        endforeach;
    }
    ?>
</table>
