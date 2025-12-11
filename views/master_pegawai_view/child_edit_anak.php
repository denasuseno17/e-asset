 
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
 
<table  class="table  filter_table"  id="table_anak" style="border-radius:5px">
                                    <tr>
                                        <th> Noid </th>
                                        <th style="width:300px"> Nama Lengkap </th>
                                        <th style="width:300px"> Tempat Lahir </th>
                                        <th style="width:120px"> Gender </th>
                                        <th style="width:200px"> Tanggal Lahir </th>
                                        <th style="width:300px"> Akte Lahir </th>
                                        <th style="width:300px"> Status </th>
                                        <th style="width:100px"> Pendidikan </th>
                                        <th style="width:300px"> Keterangan </th>
                                        <th> Edit </th>
                                    </tr>
                                    <?php 
                                    if (empty($data_anak)) {
                                        ?>
                                        <tr>
                                            <td colspan="8" align="center">Tidak Ada Data</td>
                                        </tr>
                                        <?php 
                                    } else {

                                        $d = base_url();
                                        $no = 1;
                                        foreach ($data_anak as $data):
                                            ?>
                                            <tr>		
                                                <td><?php  echo $data->mpeg_anak_id ?></td>
                                                <td align="left"><?php  echo $data->nama ?></td>
                                                <td style="text-align:center"><?php  echo $data->tmp_lahir ?></td>
                                                <td align="center"><?php 
                            $status = $data->gender;
                            if ($status == 'L')
                                echo 'LAKI-lAKI';
                            if ($status == 'P')
                                echo 'PEREMPUAN';
								if ($status == 'P         ')
                                echo 'PEREMPUAN';
								if ($status == 'L         ')
                                echo 'LAKI-lAKI';
                                            ?></td>
                                                <td style="text-align:center"><?php  echo $data->tgl_lahir ?></td>
                                                <td align="center"><?php  echo $data->no_akte_lahir ?></td>
                                                <td align="center"><?php 
                                    $status = $data->status_nikah;
                                    if ($status == 'K')
                                        echo 'KAWIN';
                                    if ($status == 'BK')
                                        echo 'BELUM KAWIN';
                                    if ($status == 'B')
                                        echo 'BELUM KAWIN';
                                            ?></td>
                                                <td style="text-align:center"><?php  echo $data->pendidikan ?></td>
                                                <td align="left"><?php  echo $data->keterangan ?></td>
                                                <td><a href="#" onClick="return editSaja('<?php  echo $data->mpeg_anak_id; ?>');">Edit</a></td>

                                            </tr>						
                                            <?php 
                                        endforeach;
                                    }
                                    ?>
                                </table>
								
</body>
</html>
