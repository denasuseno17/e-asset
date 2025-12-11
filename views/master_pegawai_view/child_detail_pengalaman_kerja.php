<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
 <table class="table_class_master_show table  filter_table" id="table_grid" style="border-radius:5px">
 
 
					<tr  >

				 	 
						<th>Nama Perusahaan</th>
						<th>Nama Pekerjaan</th>
						<th>Jabatan Terakhir</th>
						<th>Masuk</th>
						<th>Keluar</th>
						<th>Gaji Terakhir</th>
						<th>Alasan Keluar</th>
				 
					 
						
					</tr>

					<tr style="border-bottom: 1px solid #BEBEBE;">		

						<?php 
 									 	 
									if (empty ($data_karir)) 
									{
										  ?>
										<td colspan="10" align="center"  style="text-align:center">Tidak Ada Data</td>
										
										<?php 
									}
									else 
									{
									 
									$d=base_url(); 
									$no = 1;
									foreach($data_karir as $data):  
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
				</tr>

		</table>
</body>
</html>
