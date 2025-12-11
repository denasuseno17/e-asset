<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<table class="table_class_master_show table" id="table_grid">

			 		<tr>
						 
						<th> Nama Lengkap </th>
						<th> Tempat Lahir </th>
						<th> Gender </th>
						<th > Tgl Lahir </th>
						<th> Akte Lahir </th>
						<th> Status Nikah</th>
						<th> Pendidikan </th>
						<th> Keterangan </th>
					 
					 
						
					<tr>
						<?php 
 									 	 
									if (empty ($data_anak)) 
									{
										?>
										<td colspan="8" align="center" style="text-align:center"> Tidak Ada Data </td>
										
										<?php 	 
										 
									}
									else 
									{
									 
									$d=base_url(); 
									$no = 1;
									foreach($data_anak as $data):  
 									?>
			 	<tr style="border-bottom: 1px solid #BEBEBE;">		
									 
									<td><?php  echo $data->nama ?></td>
									<td><?php  echo $data->tmp_lahir ?></td>
									<td><?php 
									 $g=$data->gender; 
									 	
									 if($g=='PR  ')
									 {
									 	echo "Perempuan";
									 }
									  if($g=='P  ')
									 {
									 	echo "Perempuan";
									 }
									 else if($g=='LK  ')
									 {
									 	echo "Laki Laki";
									 }
									  else if($g=='L  ')
									 {
									 	echo "Laki Laki";
									 }
									 
								 
									 
									 ?></td>
									<td align="center"><?php  echo $data->tgl_lahir ?></td>
									<td><?php  echo $data->no_akte_lahir ?></td>
									<td><?php  $s=$data->status_nikah;
								 	if ($s=='K') 
									echo 'Kawin';
									if ($s=='BK') 
									echo 'Belum Kawin';	
									if ($s=='B') 
									echo 'Belum Kawin';	
									 ?></td>
									<td><?php  echo $data->pendidikan ?></td>
									<td><?php  echo $data->keterangan ?></td>
				</tr>						
									<?php 
									endforeach; 
									}
							
						?>
					<tr>
			</table>
</body>
</html>
