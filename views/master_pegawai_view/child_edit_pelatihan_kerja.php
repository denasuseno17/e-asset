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
 
<table class="table  filter_table"  id="table_kursus" style="border-radius:5px">
                                    <tr>
                                        <th>Noid</th>
                                        <th style="width:300">Nama Kursus</th>
                                        <th style="width:200">Lembaga</th>
                                        <th style="width:300">Alamat</th>
                                        <th style="width:100">Masuk</th>
                                        <th style="width:100">Keluar</th>
                                        <th style="width:300">No. Sertifikat</th>
                                        <th style="width:100">Tanggal Sertifikat</th>
                                        <th>Edit</th>
                                    </tr>
                                    <tr>
                                        <?php 
                                        if (empty($data_kursus)) {
                                            ?>
                                  <tr>
                                            <td colspan="12" align="center">Tidak Ada Data</td>
                                  </tr>

                                        <?php 
                                    } else {

                                        $d = base_url();
                                        $no = 1;
                                        foreach ($data_kursus as $data):
                                            ?>
                                            </tr>
                                            <tr>
                                                <td><?php  echo $data->mpeg_khusus_id ?></td>
                                                <td  align="center"><?php  echo $data->nama_kursus ?></td>
                                                <td  align="center"><?php  echo $data->lembaga ?></td>
                                                <td  align="center"><?php  echo $data->alamat ?></td>
                                                <td  align="center"><?php  if($data->tanggal_masuk !='01-01-1970'){ echo $data->tanggal_masuk ;}  ?></td>
                                                <td  align="center"><?php  if($data->tanggal_keluar !='01-01-1970'){ echo $data->tanggal_keluar ;}  ?></td>
                                                <td  align="center"><?php  echo $data->no_sertifikat ?></td>
                                                <td  align="center"><?php  if($data->tanggal_sertifikat !='01-01-1970'){ echo $data->tanggal_sertifikat ;}  ?></td>
												<td> <a href="#" onClick="return editKursus('<?php  echo $data->mpeg_khusus_id; ?>');" id=edit_peg <?php  echo $data->mpeg_khusus_id ?>>Edit</a>  </td>
                                            </tr>
                                            <?php 
                                        endforeach;
                                    }
                                    ?>
                                    <tr>
                                        <td></tr></td>
                                    </tr>
                                </table>
								  
</body>
</html>
