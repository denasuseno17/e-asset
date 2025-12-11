   <script>	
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
    
        <table  class="table  filter_table"  id="table_pendidikan" style="border-radius:5px">
		 <tr>
                <th>No id</th>
                <th style='width:300px'>Nama Sekolah</th>
                <th style='width:100px'>Jenjang</th>
                <th style='width:300px'>Jurusan</th>
                <th style='width:100px'>Masuk</th>
                <th style='width:100px'>Keluar</th>
                <th style='width:300px'>No. Ijazah</th>
                <th style='width:100px'>Tanggal. Ijazah</th>
                <th style='width:50px'>Gelar</th>
                <th style='width:50px'>Nilai Akhir</th>
                <th style='width:60px'>Edit</th>
            </tr>
            <tr>
                <?php 
                if (empty($data_sekolah)) {
                    ?>
                <tr>
                    <td colspan="13" align="center">Tidak Ada Data</td>
                </tr>
                <?php 
            } else {

                $d = base_url();
                $no = 1;
                foreach ($data_sekolah as $data):
                    ?>							 
                    <tr>		
                        <td><?php  echo $data->mpeg_sekolah_id ?></td>
                        <td align="left"><?php  echo $data->nama_sekolah ?></td>
                        <td  style="text-align:center"><?php  echo $data->jenjang ?></td>
                        <td ><?php  echo $data->jurusan ?></td>
                        <td  style="text-align:center"><?php  echo $data->tahun_masuk ?></td>
                        <td  style="text-align:center"><?php  echo $data->tahun_keluar ?></td>
                        <td  style="text-align:center"><?php  echo $data->no_ijazah ?></td>
                        <td  style="text-align:center"><?php 
            if ($data->tanggal_ijazah != '01-01-1970')
                echo $data->tanggal_ijazah;
            ?></td>									
                        <td align="center"><?php  echo $data->gelar ?></td>
                        <td  style="text-align:center"><?php  echo $data->nilai ?></td>
                        <td> <a href="#" onClick=" return editPendidikan('<?php  echo $data->mpeg_sekolah_id; ?>');">Edit</a>  </td>
                    </tr>
                    <?php 
                endforeach;
            }
            ?>
        </tr>
    </table>
 