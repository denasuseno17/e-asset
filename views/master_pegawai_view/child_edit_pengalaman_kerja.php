<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	  <script type="text/javascript">
            $(document).ready(function(){
				$("#table_anak td:nth-child(1)").hide();
                $("#table_anak td:nth-child(1),#table_anak th:nth-child(1)").hide();
	
 
	
                $("#table_pendidikan td:nth-child(1)").hide();
                $("#table_pendidikan td:nth-child(1),#table_pendidikan th:nth-child(1)").hide();

 

                $("#table_kompetensi td:nth-child(1)").hide();
                $("#table_kompetensi td:nth-child(1),#table_kompetensi th:nth-child(1)").hide();


                $("#table_kursus td:nth-child(1)").hide();
                $("#table_kursus td:nth-child(1),#table_kursus th:nth-child(1)").hide();

 


                $("#table_sebelum_menjadi_pegawai td:nth-child(1)").hide();
                $("#table_sebelum_menjadi_pegawai td:nth-child(1),#table_sebelum_menjadi_pegawai th:nth-child(1)").hide();

 
			});
			
	 
		</script>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<table class="unv_tab" id="table_sebelum_menjadi_pegawai" style="border-radius:5px" >
                                    <tr class="table-header" >
                                        <th>No Id</th>
                                        <th style='width:300px'>Nama Perusahaan</th>
                                        <th style='width:160px'>Nama Pekerjaan</th>
                                        <th style='width:160px'>Jabatan Terakhir</th>
                                        <th style='width:160px'>Masuk</th>
                                        <th style='width:160px'>Keluar</th>
                                        <th style='width:100px'>Gaji Terakhir</th>
                                        <th style='width:260px'>Alasan Keluar</th>
                                        <th style='width:60px'>Edit</th>
                                    </tr>
                                    <tr>
                                        <?php 
                                        if (empty($data_karir)) {
                                            ?>
                                  <tr>
                                            <td colspan="4" align="center">Tidak Ada Data</td>
                                  </tr>
                                        <?php 
                                    } else {

                                        $d = base_url();
                                        $no = 1;
                                        foreach ($data_karir as $data):
                                            ?>
                                            </tr>
                                            <tr>

                                                <td><?php  echo $data->mpeg_karir_id ?></td>
                                                <td ><?php  echo $data->nama_perusahaan ?></td>
                                                <td align="center"><?php  echo $data->nama_pekerjaan ?></td>
                                                <td align="center"><?php  echo $data->jabatan_terakhir ?></td>

                                                <td align="center"><?php  echo $data->tanggal_masuk ?></td>
                                                <td align="center"><?php  echo $data->tanggal_keluar ?></td>
                                                <td align="center"><?php  echo $data->gaji ?></td>
                                                <td align="center"><?php  echo $data->alasan_keluar ?></td>
                                                <td align="center"> <a href="#" onClick="return editKarir('<?php  echo $data->mpeg_karir_id; ?>');" id=edit_peg <?php  $data->mpeg_karir_id ?>>Edit</a> </td>
                                            </tr>
                                            <?php 
                                        endforeach;
                                    }
                                    ?>
                                    <tr>
                                        <td></tr></td>
                                    </tr>
                                </table>
								 <table class="table_class_master_show" id="table_sebelum_menjadi_pegawai_nw">
								<!-- <tr class="table-header" >
                                        <th>No Id</th>
                                        <th>Nama Perusahaan</th>
                                        <th>Nama Pekerjaan</th>
                                        <th>Jabatan Terakhir</th>
                                        <th>Masuk</th>
                                        <th>Keluar</th>
                                        <th>Gaji Terakhir</th>
                                        <th>Alasan Keluar</th>
                                        <th>Edit</th>
                                    </tr> -->
                                </table>
</body>
</html>
