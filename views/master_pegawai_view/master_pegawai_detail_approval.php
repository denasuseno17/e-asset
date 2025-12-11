     <link rel="stylesheet" href="<?php echo base_url()?>js/ui/themes/base/jquery.ui.all.css">
     <script src="<?php echo base_url()?>js/ui/jquery-1.9.1.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.core.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.widget.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.datepicker.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.position.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.menu.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.autocomplete.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.draggable.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.position.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.resizable.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.button.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.dialog.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.tabs.js"></script>
     
     <link rel="stylesheet" href="<?php echo base_url()?>js/ui/demos/demos.css">
     <script type="text/javascript">
   		$(function() {
   	    	 $( "#tabs" ).tabs();
    	});
   		$(function() {
        	$( "#tabs_2" ).tabs();
    	});
    </script>
 
				<center><strong> DATA DETAIL PERUBAHAN DATA PEGAWAI </strong></center>
				<center><strong> PT BANK KALTIM </strong></center>
<?php 
	$nik_1="";
	$nama_1="";
	$g_depan_1="";
 	$g_belakang_1="";
	$tmp_lahir_1="";
	$tgl_lahir_1="";
	$gender_1="";
	$gol_darah_1="";			
	$suku_1="";
	$agama_1="";
	$status_kawin_1="";
	$kebangsaan_1="";			
	$tgl_masuk_1="";
	$alamat_1="";
	$rtrw_1="";
	$kelurahan_1="";
	$kecamatan_1="";
	$kota_1="";	
	$propinsi_1="";		
	$kd_pos_1="";		
	$telpon_1="";		
	$email_1="";		
	$mobile_1="";
 	$ayah_nama_1="";
	$ayah_alamat_1="";
	$ayah_pekerjaan_1="";
	$ayah_tgl_lahir_1="";
	$ayah_tmp_lahir_1="";
	$ayah_agama_1="";
	$ayah_pendidikan_1="";
	$ayah_status_1="";
	$ibu_nama_1="";
	$ibu_alamat_1="";
	$ibu_pekerjaan_1="";
	$ibu_tmp_lahir_1="";
	$ibu_tgl_lahir_1="";
	$ibu_agama_1="";
	$ibu_pendidikan_1="";
	$ibu_status_1="";
	$pasangan_nama_1="";
	$pasangan_tgl_lahir_1="";
	$pasangan_tmp_lahir_1="";
	$pasangan_pekerjaan_1="";
 
	$pasangan_tgl_nikah_1="";
	$pasangan_pendidikan_1="";
	$pasangan_agama_1="";
	$pasangan_status_1="";
	$mertua_laki_nama_1	="";
	$mertua_laki_pendidikan_1="";
	$mertua_laki_tgl_lahir_1="";
	$mertua_laki_pekerjaan_1="";
	$mertua_laki_tmp_lahir_1="";
	$mertua_laki_alamat_1="";
	$mertua_laki_agama_1="";		
	$mertua_laki_status_1="";
	$mertua_perempuan_pendidikan_1="";
	$mertua_perempuan_nama_1="";
	$mertua_perempuan_tgl_lahir_1="";
	$mertua_perempuan_pekerjaan_1="";
	$mertua_perempuan_tmp_lahir_1="";
	$mertua_perempuan_alamat_1="";
	$mertua_perempuan_agama_1="";
	$mertua_perempuan_pendidikan_1="";
	$mertua_perempuan_status_1="";
	$pasangan_alamat_1="";


	$nik_2="";
	$nama_2="";
	$g_depan_2="";
 	$g_belakang_2="";
	$tmp_lahir_2="";
	$tgl_lahir_2="";
	$gender_2="";
	$gol_darah_2="";			
	$suku_2="";
	$agama_2="";
	$status_kawin_2="";
	$kebangsaan_2="";			
	$tgl_masuk_2="";
	$alamat_2="";
	$rtrw_2="";
	$kelurahan_2="";
	$kecamatan_2="";
	$kota_2="";	
	$propinsi_2="";		
	$kd_pos_2="";		
	$telpon_2="";		
	$email_2="";		
	$mobile_2="";
 	$ayah_nama_2="";
	$ayah_alamat_2="";
	$ayah_pekerjaan_2="";
	$ayah_tgl_lahir_2="";
	$ayah_tmp_lahir_2="";
	$ayah_agama_2="";
	$ayah_pendidikan_2="";
	$ayah_status_2="";
	$ibu_nama_2="";
	$ibu_alamat_2="";
	$ibu_pekerjaan_2="";
	$ibu_tmp_lahir_2="";
	$ibu_tgl_lahir_2="";
	$ibu_agama_2="";
	$ibu_pendidikan_2="";
	$ibu_status_2="";
	$pasangan_nama_2="";
	$pasangan_tgl_lahir_2="";
	$pasangan_tmp_lahir_2="";
	$pasangan_pekerjaan_2="";
 
	$pasangan_tgl_nikah_2="";
	$pasangan_pendidikan_2="";
	$pasangan_agama_2="";
	$pasangan_status_2="";
	$mertua_laki_nama_2	="";
	$mertua_laki_pendidikan_2="";
	$mertua_laki_tgl_lahir_2="";
	$mertua_laki_pekerjaan_2="";
	$mertua_laki_tmp_lahir_2="";
	$mertua_laki_alamat_2="";
	$mertua_laki_agama_2="";		
	$mertua_laki_status_2="";
	$mertua_perempuan_pendidikan_2="";
	$mertua_perempuan_nama_2="";
	$mertua_perempuan_tgl_lahir_2="";
	$mertua_perempuan_pekerjaan_2="";
	$mertua_perempuan_tmp_lahir_2="";
	$mertua_perempuan_alamat_2="";
	$mertua_perempuan_agama_2="";
	$mertua_perempuan_pendidikan_2="";
	$mertua_perempuan_status_2="";
	$pasangan_alamat_1="";
 if (empty ($data_pegawai_1)) {
	 
	 
}
else 
{
	foreach($data_pegawai_1 as $data):
	$nik_1=$data->nik; 
	$nama_1=$data->nama;
	$g_depan_1=$data->g_depan;
 
 	$g_belakang_1=$data->g_belakang;
	$tmp_lahir_1=$data->tmp_lahir;
	$tgl_lahir_1=$data->tgl_lahir;
	$gender_1=$data->gender;
	$gol_darah_1=$data->gol_darah;			
	$suku_1=$data->suku;
	$agama_1=$data->agama;
	$status_kawin_1=$data->status_kawin;
	$kebangsaan_1=$data->kebangsaan;			
	$tgl_masuk_1=$data->kebangsaan;
	$alamat_1=$data->alamat;
	$rtrw_1=$data->rtrw;
	$kelurahan_1=$data->kelurahan;
	$kecamatan_1=$data->kecamatan;
	$kota_1=$data->kota;	
	$propinsi_1=$data->propinsi;		
	$kd_pos_1=$data->kd_pos;		
	$telpon_1=$data->telpon;		
	$email_1=$data->email;		
	$mobile_1=$data->mobile;
 	$ayah_nama_1=$data->ayah_nama;
	$ayah_alamat_1=$data->ayah_alamat;
	$ayah_pekerjaan_1=$data->ayah_pekerjaan;
	$ayah_tgl_lahir_1=$data->ayah_tgl_lahir;
	$ayah_tmp_lahir_1=$data->ayah_tmp_lahir;
	$ayah_agama_1=$data->ayah_agama;
	$ayah_pendidikan_1=$data->ayah_pendidikan;
	$ayah_status_1=$data->ayah_status;
	$ibu_nama_1=$data->ibu_nama;
	$ibu_alamat_1=$data->ibu_alamat;
	$ibu_pekerjaan_1=$data->ibu_pekerjaan;
	$ibu_tmp_lahir_1=$data->ibu_tmp_lahir;
	$ibu_tgl_lahir_1=$data->ibu_tgl_lahir;
	$ibu_agama_1=$data->ibu_agama;
	$ibu_pendidikan_1=$data->ibu_pendidikan;
	$ibu_status_1=$data->ibu_status;
	$pasangan_nama_1=$data->pasangan_nama;
	$pasangan_tgl_lahir_1=$data->pasangan_tgl_lahir;
	$pasangan_tmp_lahir_1=$data->pasangan_tmp_lahir;
	$pasangan_pekerjaan_1=$data->pasangan_pekerjaan;
 
	$pasangan_tgl_nikah_1=$data->pasangan_tgl_nikah;
	$pasangan_pendidikan_1=$data->pasangan_pendidikan;
	$pasangan_agama_1=$data->pasangan_agama;
	$pasangan_status_1=$data->pasangan_status;
	$mertua_laki_nama_1	=$data->mertua_laki_nama;
	$mertua_laki_tgl_lahir_1=$data->mertua_laki_tgl_lahir;
	$mertua_laki_pendidikan_1=$data->mertua_laki_pendidikan;
	$mertua_laki_pekerjaan_1=$data->mertua_laki_pekerjaan;
	$mertua_laki_tmp_lahir_1=$data->mertua_laki_tmp_lahir;
	$mertua_laki_alamat_1=$data->mertua_laki_alamat;
	$mertua_laki_agama_1=$data->mertua_laki_agama;		
	$mertua_laki_status_1=$data->mertua_laki_status;
	$mertua_perempuan_nama_1=$data->mertua_perempuan_nama;
	$mertua_perempuan_tgl_lahir_1=$data->mertua_perempuan_tgl_lahir;
	$mertua_perempuan_pendidikan_1=$data->mertua_perempuan_pendidikan;
	$mertua_perempuan_pekerjaan_1=$data->mertua_perempuan_pekerjaan;
	$mertua_perempuan_tmp_lahir_1=$data->mertua_perempuan_tmp_lahir;
	$mertua_perempuan_alamat_1=$data->mertua_perempuan_alamat;
	$mertua_perempuan_agama_1=$data->mertua_perempuan_agama;
	$mertua_perempuan_pendidikan_1=$data->mertua_perempuan_pendidikan;
	$mertua_perempuan_status_1=$data->mertua_perempuan_status;
	$pasangan_alamat_1=$data->pasangan_alamat;
	endforeach; 
}
?>
<?php 
 if (empty ($data_pegawai_2)) {
	 
}
else 
{
	foreach($data_pegawai_2 as $data): 
	$nik_2=$data->nik;
	$nama_2=$data->nama;
	$g_depan_2=$data->g_depan;
 	$g_belakang_2=$data->g_belakang;
	$tmp_lahir_2=$data->tmp_lahir;
	$tgl_lahir_2=$data->tgl_lahir;
	$gender_2=$data->gender;
	$gol_darah_2=$data->gol_darah;			
	$suku_2=$data->suku;
	$agama_2=$data->agama;
	$status_kawin_2=$data->status_kawin;
	$kebangsaan_2=$data->kebangsaan;			
	$tgl_masuk_2=$data->kebangsaan;
	$alamat_2=$data->alamat;
	$rtrw_2=$data->rtrw;
	$kelurahan_2=$data->kelurahan;
	$kecamatan_2=$data->kecamatan;
	$kota_2=$data->kota;	
	$propinsi_2=$data->propinsi;		
	$kd_pos_2=$data->kd_pos;		
	$telpon_2=$data->telpon;		
	$email_2=$data->email;		
	$mobile_2=$data->mobile;
 	$ayah_nama_2=$data->ayah_nama;
	$ayah_alamat_2=$data->ayah_alamat;
	$ayah_pekerjaan_2=$data->ayah_pekerjaan;
	$ayah_tgl_lahir_2=$data->ayah_tgl_lahir;
	$ayah_tmp_lahir_2=$data->ayah_tmp_lahir;
	$ayah_agama_2=$data->ayah_agama;
	$ayah_pendidikan_2=$data->ayah_pendidikan;
	$ayah_status_2=$data->ayah_status;
	$ibu_nama_2=$data->ibu_nama;
	$ibu_alamat_2=$data->ibu_alamat;
	$ibu_pekerjaan_2=$data->ibu_pekerjaan;
	$ibu_tmp_lahir_2=$data->ibu_tmp_lahir;
	$ibu_tgl_lahir_2=$data->ibu_tgl_lahir;
	$ibu_agama_2=$data->ibu_agama;
	$ibu_pendidikan_2=$data->ibu_pendidikan;
	$ibu_status_2=$data->ibu_status;
	$pasangan_nama_2=$data->pasangan_nama;
	$pasangan_tgl_lahir_2=$data->pasangan_tgl_lahir;
	$pasangan_tmp_lahir_2=$data->pasangan_tmp_lahir;
	$pasangan_pekerjaan_2=$data->pasangan_pekerjaan;
 
	$pasangan_tgl_nikah_2=$data->pasangan_tgl_nikah;
	$pasangan_pendidikan_2=$data->pasangan_pendidikan;
	$pasangan_agama_2=$data->pasangan_agama;
	$pasangan_status_2=$data->pasangan_status;
	$mertua_laki_nama_2	=$data->mertua_laki_nama;
	$mertua_laki_pendidikan_2=$data->mertua_laki_pendidikan;
	$mertua_laki_tgl_lahir_2=$data->mertua_laki_tgl_lahir;
	$mertua_laki_pekerjaan_2=$data->mertua_laki_pekerjaan;
	$mertua_laki_tmp_lahir_2=$data->mertua_laki_tmp_lahir;
	$mertua_laki_alamat_2=$data->mertua_laki_alamat;
	$mertua_laki_agama_2=$data->mertua_laki_agama;		
	$mertua_laki_status_2=$data->mertua_laki_status;
	$mertua_perempuan_pendidikan_2=$data->mertua_perempuan_pendidikan;
	$mertua_perempuan_nama_2=$data->mertua_perempuan_nama;
	$mertua_perempuan_tgl_lahir_2=$data->mertua_perempuan_tgl_lahir;
	$mertua_perempuan_pekerjaan_2=$data->mertua_perempuan_pekerjaan;
	$mertua_perempuan_tmp_lahir_2=$data->mertua_perempuan_tmp_lahir;
	$mertua_perempuan_alamat_2=$data->mertua_perempuan_alamat;
	$mertua_perempuan_agama_2=$data->mertua_perempuan_agama;
	$mertua_perempuan_pendidikan_2=$data->mertua_perempuan_pendidikan;
	$mertua_perempuan_status_2=$data->mertua_perempuan_status;
	$pasangan_alamat_1=$data->pasangan_alamat;
	endforeach; 
}
?>
 
<form id="form_master_utama" name="form_master_utama" method="post" action="<?php  $d=base_url(); echo "$d/master_pegawai_controller/master_pegawai_controller/edit_employee" ?>"> 

<p> 
<div class="demo">
<div id="tabs">
	<ul>
		<li><a href="#tabs-1">Data Pokok Pegawai</a></li>
		<li><a href="#tabs-2">Keluarga</a></li>
		<li><a href="#tabs-3">Pendidikan</a></li>
 		<li><a href="#tabs-4">Karir</a></li>
 
 
 

	</ul>
	<div id="tabs-1">
		<p> <div id="table_grid_tampung">
		    <table data-filter="#filter" class="table  filter_table">
		  <tr></tr>
          <tr>
            <th colspan="9">Data Pokok Pegawai</th>
          </tr>
          <tr>
            <td width="200" ><p>Nama Lengkap </p>
              <p>Tanpa Gelar </p></td>
            <td >:</td>
            <td><input name="txtnama_pegawai" type="text" id="txtnama_pegawai" value="<?php  echo $nama_1  ?>" /></td>
            <td width="170">Nip</td>
            <td >:</td>
            <td ><input name="txtnik" type="text" id="txtnik" disabled="disabled" value="<?php  echo $nik_1  ?>" />
              <input readonly name="txtnik_hide" type="hidden" id="txtnik_hide"  value="<?php  echo $nik_1  ?>" /></td>
            <td width="114"><label>
              <input readonly type="hidden" name="txtnoid" value="<?php    ?>"/>
            </label></td>
          </tr>
          <tr>
            <td>Gelar Depan </td>
            <td>:</td>
            <td><?php 
		/*-Compare-*/
 	 	if($g_depan_1 != $g_depan_2)
		{
		?>
              <input name="txt_gelar_depan4" style="color:#FF2323230" type="text" id="txt_gelar_depan4" value="<?php  echo $g_depan_2  ?>" />
              <?php 
		}
		else
		{
		?>
              <input name="txt_gelar_depan4" type="text"   id="txt_gelar_depan4" value="<?php  echo $g_depan_1  ?>" />
              <?php 
		}
		/*---------*/
		?></td>
            <td>Gelar Belakang </td>
            <td>:      
            <td><?php 
		/*-Compare-*/
 	 	if($g_belakang_1 != $g_belakang_2)
		{
		?>
              <input name="txt_gelar_depan4" style="color:#FF2323230" type="text" id="txt_gelar_depan4" value="<?php  echo $g_belakang_2  ?>" />
              <?php 
		}
		else
		{
		?>
              <input name="txt_gelar_depan4" type="text"   id="txt_gelar_depan4" value="<?php  echo $g_belakang_1  ?>" />
              <?php 
		}
		/*---------*/
		?>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>Tempat Lahir </td>
            <td>:</td>
            <td><?php 
		/*-Compare-*/
 	 	if($tmp_lahir_1 != $tmp_lahir_2)
		{
		?>
              <input name="txt_gelar_depan4" style="color:#FF2323230" type="text" id="txt_gelar_depan4" value="<?php  echo $tmp_lahir_2  ?>" />
              <?php 
		}
		else
		{
		?>
              <input name="txt_gelar_depan4" type="text"   id="txt_gelar_depan4" value="<?php  echo $tmp_lahir_1  ?>" />
              <?php 
		}
		/*---------*/
		?></td>
            <td>Tanggal Lahir </td>
            <td>:</td>
            <td><?php 
		/*-Compare-*/
 	 	if($tgl_lahir_1 != $tgl_lahir_2)
		{
		?>
              <input name="txt_gelar_depan4" style="color:#FF2323230" type="text" id="txt_gelar_depan4" value="<?php  echo $tgl_lahir_2  ?>" />
              <?php 
		}
		else
		{
		?>
              <input name="txt_gelar_depan4" type="text"   id="txt_gelar_depan4" value="<?php  echo $tgl_lahir_1  ?>" />
              <?php 
		}
		/*---------*/
		?></td>
            <td> mm-dd-yy</td>
          </tr>
          <tr>
            <td>Jenis Kelamin </td>
            <td>:</td>
            <td><?php 
		/*-Compare-*/
 	 	if($gender_1 != $gender_2)
		{
		?>
              <input name="txt_gelar_depan4" style="color:#FF2323230" type="text" id="txt_gelar_depan4" value="<?php  if($gender_1=='P')
			{
			echo 'Perempuan';
			}
			if($gender_1=='L')
			{
			echo 'Laki-laki';
			} ?>" />
              <?php 
		}
		else
		{
		?>
              <input name="txt_gelar_depan4" type="text"   id="txt_gelar_depan4" value="<?php  if($gender_2=='P')
			{
			echo 'Perempuan';
			}
			if($gender_2=='L')
			{
			echo 'Laki-laki';
			} ?>" />
              <?php 
		}
		/*---------*/
		?></td>
            <td>Status Kawin </td>
            <td>:      
            <td><?php 
		/*-Compare-*/
 	 	if($status_kawin_1 != $status_kawin_2)
		{
		?>
              <input name="txt_gelar_depan4" style="color:#FF2323230" type="text" id="txt_gelar_depan4" value="<?php   
		    switch ($status_kawin_1) 
            {
                case 'K':
                echo 'KAWIN';
                break;
                case 'BK':
                echo 'BELUM KAWIN';
                break;
				case 'J':
                echo 'JANDA';
                break;
				case 'D':
                echo 'DUDA';
                break;
			}        ?>" />
              <?php 
		}
		else
		{
		?>
              <input name="txt_gelar_depan4" type="text"   id="txt_gelar_depan4" value="<?php     switch ($status_kawin_2) 
            {
                case 'K':
                echo 'KAWIN';
                break;
                case 'BK':
                echo 'BELUM KAWIN';
                break;
				case 'J':
                echo 'JANDA';
                break;
				case 'D':
                echo 'DUDA';
                break;
			}        ?>" ?>
              <?php 
		}
		/*---------*/
		?>
            <td>&nbsp;</td>
            <td width="315">&nbsp;</td>
          </tr>
          <tr>
            <td>Agama</td>
            <td>:</td>
            <td><?php 
		/*-Compare-*/
 	 	if($agama_1 != $agama_2)
		{
		 
		?>
              <input name="txt_gelar_depan4" type="text"  style="color:#FF2323230" id="txt_gelar_depan4" value="<?php  echo $agama_2  ?>" />
              <?php 
		}
		else
		{
		?>
              <input name="txt_gelar_depan4"  type="text" id="txt_gelar_depan4" value="<?php  echo $agama_1  ?>" />
              <?php 
		}
		/*---------*/
		?></td>
            <td>Suku Marga </td>
            <td>:</td>
            <td><?php 
		/*-Compare-*/
 
 	 	if($suku_1 != $suku_2)
		{
	
		?>
              <input name="txt_gelar_depan4" style="color:#FF2323230" type="text" id="txt_gelar_depan4" value="<?php  echo $suku_2  ?>" />
              <?php 
		}
		else
		{
		?>
              <input name="txt_gelar_depan4" type="text"   id="txt_gelar_depan4" value="<?php  echo $suku_1  ?>" />
              <?php 
		}
		/*---------*/
		?></td>
            <td>&nbsp;</td>
          </tr>
          <tr>          
		  </table>
		</div>
 
 <div id="table_grid_tampung">
   <table data-filter="#filter" class="table  filter_table">
      <th colspan="8">Alamat Tinggal </th>
    </tr>
    <tr>
      <td width="140">Nama Jalan </td>
      <td>:</td>
      <td width="10">
	  <?php 
		/*-Compare-*/
 	 	if($alamat_1 != $alamat_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $alamat_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $alamat_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>	  </td>
      <td>Rt/Rw</td>
      <td>:</td>
      <td>
	  <?php 
		/*-Compare-*/
 	 	if($rtrw_1 != $rtrw_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $rtrw_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $rtrw_1  ?>" />	
		<?php 
		}
		/*---------*/
		?></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Desa/Kelurahan</td>
      <td>:</td>
      <td>
	  
	   <?php 
		/*-Compare-*/
 	 	if($kelurahan_1 != $kelurahan_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $kelurahan_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $kelurahan_1 ?>" />	
		<?php 
		}
		/*---------*/
		?>	 </td>
      <td>Kecamatan</td>
      <td>:</td>
      <td>
	   <?php 
		/*-Compare-*/
 	 	if($kecamatan_1 != $kecamatan_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $kecamatan_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $kecamatan_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>	   </td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Kab/Kota</td>
      <td>:</td>
      <td>
	    <?php 
		/*-Compare-*/
 	 	if($kota_1 != $kota_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $kota_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $kota_1  ?>" />	
		<?php 
		}
		/*---------*/
		?> </td>
      <td>Kode Pos </td>
      <td>:</td>
      <td>
	   <?php 
		/*-Compare-*/
 	 	if($kd_pos_1 != $kd_pos_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $kd_pos_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $kd_pos_1  ?>" />	
		<?php 
		}
		/*---------*/
		?> </td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Provinsi</td>
      <td>:</td>
      <td>
	  	   <?php 
		/*-Compare-*/
	 
 	 	if($propinsi_1 != $propinsi_2)
		{
	 
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $propinsi_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $propinsi_1  ?>" />	
		<?php 
		}
		/*---------*/
		?> </td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Telepon</td>
      <td>:</td>
      <td>
	    <?php 
		/*-Compare-*/
 	 	if($telpon_1 != $telpon_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $telpon_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $telpon_1  ?>" />	
		<?php 
		}
		/*---------*/
		?> 	</td>
      <td>&nbsp;</td>
      <td></td>
      <td>	     </td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Hp</td>
      <td>:</td>
      <td>
	  <?php 
		/*-Compare-*/
 	 	if($mobile_1 != $mobile_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mobile_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mobile_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>	
	  &nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>
</div>
 	
 
 </p>
    </div>
	<div id="tabs-2">
		<p><div id="tabs_2">
	<ul>
		<li><a href="#tabs-9">Istri</a></li>
		<li><a href="#tabs-10">Orang tua</a></li>
		<li><a href="#tabs-11">Mertua</a></li>
		<li><a href="#tabs-12">Anak</a></li>
	 
 

	</ul>
	<div id="tabs-9">
	 <div id="table_grid_tampung">
 
  <table data-filter="#filter" class="table  filter_table">
 <tr>
 <th colspan=10> Biodata Istri</th>
 </tr>
  <tr>
    <td>Nama Istri </td>
    <td>:</td>
    <td>
	<?php 
		/*-Compare-*/
 	 	if($pasangan_nama_1 != $pasangan_nama_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $pasangan_nama_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $pasangan_nama_1  ?>" />	
		<?php 
		}
		/*---------*/
		?> </td>
    <td>Tgl Pernikahan </td>
    <td>:</td>
    <td>
	<?php 
		/*-Compare-*/
 	 	if($pasangan_tgl_nikah_1 != $pasangan_tgl_nikah_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="
		  <?php  
		  $t1=$pasangan_tgl_nikah_1;
		  if($t1=='01-01-1900')
		  {
		 
		  }
		  else
		  {
		  echo $t1;
		  }
		  ?>
		  
		  " />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  
		  $t2=$pasangan_tgl_nikah_2;
		  if($t2=='1900-01-01')
		  {
		 
		  }
		  else
		  {
		  echo $t2;
		  }
		  ?>" />	
		<?php 
		}
		/*---------*/
		?>	 </td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Tmp Lahir </td>
    <td>:</td>
    <td>
	<?php 
		/*-Compare-*/
 	 	if($pasangan_tmp_lahir_1 != $pasangan_tmp_lahir_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $pasangan_tmp_lahir_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $pasangan_tmp_lahir_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>	</td>
    <td>Status</td>
    <td>:</td>
    <td>
		<?php 
		/*-Compare-*/
 	 	if($pasangan_status_1 != $pasangan_status_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $pasangan_status_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $pasangan_status_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>       </td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Tgl Lahir </td>
    <td>:</td>
    <td>
	<?php 
		/*-Compare-*/
 	 	if($pasangan_tgl_lahir_1 != $pasangan_tgl_lahir_2)
		{
		?>
		  <input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="
		  <?php  
		  $t1=$pasangan_tgl_lahir_1;
		  if($t1=='01-01-1900')
		  {
		 
		  }
		  else
		  {
		  echo $t1;
		  }
		  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="
		<?php  
		  $t1=$pasangan_tgl_lahir_1;
		  if($t1=='01-01-1900')
		  {
		 
		  }
		  else
		  {
		  echo $t1;
		  }
		  ?>"/>
		 
		<?php 
		}
		/*---------*/
		?> </td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Agama </td>
    <td>:</td>
    <td>	  
	<?php 
		/*-Compare-*/
 	 	if($pasangan_agama_1 != $pasangan_agama_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $pasangan_agama_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $pasangan_agama_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>	</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Pendidikan</td>
    <td>:</td>
    <td>
	<?php 
		/*-Compare-*/
 	 	if($pasangan_pendidikan_1 != $pasangan_pendidikan_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $pasangan_pendidikan_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $pasangan_pendidikan_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>	</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Pekerjaan</td>
    <td>:</td>
    <td>
	<?php 
		/*-Compare-*/
 	 	if($pasangan_pekerjaan_1 != $pasangan_pekerjaan_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $pasangan_pendidikan_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $pasangan_pendidikan_1  ?>" />	
		<?php 
		}
		/*---------*/
		?> </td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
   <tr>
    <td></td>
    <td></td>
    <td></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
</div>
 
	</div>
	<div id="tabs-10">
	 <div id="table_grid_tampung">
 
   <table data-filter="#filter" class="table  filter_table">
 <tr>
 <th colspan=8> Biodata Orang Tua</th>
 </tr>
							<tr>
								<td><strong>Ayah Kandung</strong></td>
								<td><label>:</label></td>
								<td>
								
		<?php 
		/*-Compare-*/
 	 	if($ayah_nama_1 != $ayah_nama_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $ayah_nama_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $ayah_nama_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>								 </td>
								<td>Pendidikan</td>
								<td><label>:</label></td>
							    <td>
	  <?php 
		/*-Compare-*/
 	 	if($ayah_pendidikan_1 != $ayah_pendidikan_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $ayah_pendidikan_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $ayah_pendidikan_1  ?>" />	
		<?php 
		}
		/*---------*/
		?> </td>														
							</tr>

							<tr>
								<td>Tempat Lahir</td>
								<td><label>:</label></td>
								<td><input type="text" size="30" name="ayah_tmplahir" value="<?php  echo $data->ayah_tmp_lahir  ?>"></td>
								<td>Pekerjaan</td>
								<td><label>:</label></td>
							  <td>
		 <?php 
		/*-Compare-*/
 	 	if($ayah_pekerjaan_1 != $ayah_pekerjaan_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $ayah_pekerjaan_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $ayah_pekerjaan_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>					   </td>
							</tr>

							<tr>
								<td>Tanggal Lahir<br>
									<font size="1">(yyyy-mm-dd)</font>								</td>

								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($ayah_tgl_lahir_1 != $ayah_tgl_lahir_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value=" <?php  
		  $t1=$ayah_tgl_lahir_1;
		  if($t1=='01-01-1900')
		  {
		 
		  }
		  else
		  {
		  echo $t1;
		  }
		  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  
		  $t1=$ayah_tgl_lahir_2;
		  if($t1=='01-01-1900')
		  {
		 
		  }
		  else
		  {
		  echo $t1;
		  }
		  ?>" />	
		<?php 
		}
		/*---------*/
		?>								 </td>
								<td>Keterangan</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($ayah_status_1 != $ayah_status_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $ayah_status_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $ayah_status_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>								 								</td>
							</tr>
							<tr>

								<td>Agama</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($ayah_agama_1 != $ayah_agama_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $ayah_agama_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $ayah_agama_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>								 							</td>
								<td>Alamat</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($ayah_alamat_1 != $ayah_alamat_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $ayah_alamat_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $ayah_alamat_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>							 </td>
							</tr>

							<tr>
								<td colspan="6">&nbsp;</td>
							</tr>
					

							<tr>
								<td><strong>Ibu Kandung</strong></td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($ibu_nama_1 != $ibu_nama_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $ibu_nama_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $ibu_nama_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>							 </td>
								<td>Pendidikan</td>
								<td><label>:</label></td>
							  <td>
		<?php 
		/*-Compare-*/
 	 	if($ibu_pendidikan_1 != $ibu_pendidikan_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $ibu_pendidikan_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $ibu_pendidikan_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>						</td>
							</tr>
							<tr>

								<td>Tempat Lahir</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($ibu_tmp_lahir_1 != $ibu_tmp_lahir_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $ibu_tmp_lahir_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $ibu_tmp_lahir_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>								</td>
								<td>Pekerjaan</td>
								<td><label>:</label></td>
							  <td>
		<?php 
		/*-Compare-*/
 	 	if($ibu_pekerjaan_1 != $ibu_pekerjaan_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $ibu_pekerjaan_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $ibu_pekerjaan_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>							   </td>
							</tr>

							<tr>
								<td>Tanggal Lahir<br>
									<font size="1">(yyyy-mm-dd)</font>								</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($ibu_tgl_lahir_1 != $ibu_tgl_lahir_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  
		  $t1=$ibu_tgl_lahir_1;
		  if($t1=='01-01-1900')
		  {
		 
		  }
		  else
		  {
		  echo $t1;
		  }
		  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php   
		  $t1=$ibu_tgl_lahir_2;
		  if($t1=='01-01-1900')
		  {
		 
		  }
		  else
		  {
		  echo $t1;
		  }
		  ?>  " />	
		<?php 
		}
		/*---------*/
		?>		</td>
								<td>Keterangan</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($ibu_status_1 != $ibu_status_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $ibu_status_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $ibu_status_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>				 		  </td>
							</tr>
							<tr>

								<td>Agama</td>
								<td><label>:</label></td>
								<td><?php 
		/*-Compare-*/
 	 	if($ibu_agama_1 != $ibu_agama_2)
		{
		?>
                                  <input name="txt_gelar_depan2" style="color:#FF2323230" type="text" id="txt_gelar_depan2" value="<?php  echo $ibu_agama_2  ?>" />
                                  <?php 
		}
		else
		{
		?>
                                  <input name="txt_gelar_depan2" type="text"   id="txt_gelar_depan2" value="<?php  echo $ibu_agama_1  ?>" />
                                  <?php 
		}
		/*---------*/
		?>
							<td>Alamat</td>

								<td>:</td>
								<td><label><?php 
		/*-Compare-*/
 	 	if($ibu_alamat_1 != $ibu_alamat_2)
		{
		?>
                                    <input name="txt_gelar_depan3" style="color:#FF2323230" type="text" id="txt_gelar_depan3" value="<?php  echo $ibu_alamat_2 ?>" />
                                    <?php 
		}
		else
		{
		?>
                                    <input name="txt_gelar_depan3" type="text"   id="txt_gelar_depan3" value="<?php  echo $ibu_alamat_1  ?>" />
                                    <?php 
		}
		/*---------*/
		?>
</label></td>
							  <td>&nbsp;</td>
							</tr>
			</table>
		 
	</div>
 
 </div>
	<div id="tabs-11">
	 <div id="table_grid_tampung">
 
  <table data-filter="#filter" class="table  filter_table">
 <tr>
 <th colspan=8> Biodata Mertua</th>
 </tr>
							<tr>
								<td><strong>Ayah Mertua </strong></td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($mertua_laki_nama_1 != $mertua_laki_nama_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_laki_nama_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_laki_nama_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>		
								
							 </td>
								<td>Pendidikan</td>
								<td><label>:</label></td>
							  <td>
		<?php 
		/*-Compare-*/
 	 	if($mertua_laki_pendidikan_1 != $mertua_laki_pendidikan_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_laki_pendidikan_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_laki_pendidikan_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>							  
							  
							 </td>														
							</tr>

							<tr>

								<td>Tempat Lahir</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($mertua_laki_tmp_lahir_1 != $mertua_laki_tmp_lahir_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_laki_tmp_lahir_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_laki_tmp_lahir_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>		
		</td>
								<td>Pekerjaan</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($mertua_laki_pekerjaan_1 != $mertua_laki_pekerjaan_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_laki_pekerjaan_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_laki_pekerjaan_1 ?>" />	
		<?php 
		}
		/*---------*/
		?>	
	 	</td>
							</tr>

							<tr>

								<td>Tanggal Lahir<br>
									<font size="1">(yyyy-mm-dd)</font>								</td>

								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($mertua_laki_tgl_lahir_1 != $mertua_laki_tgl_lahir_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php   
		  $t1=$mertua_laki_tgl_lahir_1;
		  if($t1=='01-01-1900')
		  {
		 
		  }
		  else
		  {
		  echo $t1;
		  }
		  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php   
		  $t1=$mertua_laki_tgl_lahir_2;
		  if($t1=='01-01-1900')
		  {
		 
		  }
		  else
		  {
		  echo $t1;
		  }
		  ?>" />	
		<?php 
		}
		/*---------*/
		?>	
 		</td>
								<td>Keterangan</td>
								<td><label>:</label></td>
								<td>
	<?php 
		/*-Compare-*/
 	 	if($mertua_laki_status_1 != $mertua_laki_status_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_laki_status_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_laki_status_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>								
	 						</td>
							</tr>
							<tr>
								<td>Agama</td>
								<td>&nbsp;</td>
							  <td>
		<?php 
		/*-Compare-*/
 	 	if($mertua_laki_agama_1 != $mertua_laki_agama_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_laki_agama_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_laki_agama_1 ?>" />	
		<?php 
		}
		/*---------*/
		?>
	 </td>

								<td>Alamat</td>
								<td><label>:</label></td>
								<td>
			<?php 
		/*-Compare-*/
 	 	if($mertua_laki_alamat_1 != $mertua_laki_alamat_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_laki_alamat_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_laki_alamat_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>
						 </tr>

							<tr>
								<td colspan="6">&nbsp;</td>
							</tr>

							

							<tr>

								<td><strong>Ibu Mertua</strong></td>
								<td><label>:</label></td>
								<td>
					<?php 
		/*-Compare-*/
 	 	if($mertua_perempuan_nama_1 != $mertua_perempuan_nama_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_nama_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_nama_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>						
							  </td>
								<td>Pendidikan</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($mertua_perempuan_pendidikan_1 != $mertua_perempuan_pendidikan_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_pendidikan_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_pendidikan_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>							
								
 </td>
							</tr>

							<tr>

								<td>Tempat Lahir</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($mertua_perempuan_tmp_lahir_1 != $mertua_perempuan_tmp_lahir_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_tmp_lahir_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_tmp_lahir_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>								
		 </td>
								<td>Pekerjaan</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($mertua_perempuan_pekerjaan_1 != $mertua_perempuan_pekerjaan_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_tmp_lahir_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_tmp_lahir_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>
	 	</td>
							</tr>

							<tr>

								<td>Tanggal Lahir<br>
									<font size="1">(yyyy-mm-dd)</font>								</td>
								<td><label>:</label></td>
								<td>
				<?php 
		/*-Compare-*/
 	 	if($mertua_perempuan_tgl_lahir_1 != $mertua_perempuan_tgl_lahir_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_tgl_lahir_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_tgl_lahir_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>
	  </td>
								<td>Keterangan</td>
								<td><label>:</label></td>
								<td>
		<?php 
		/*-Compare-*/
 	 	if($mertua_perempuan_status_1 != $mertua_perempuan_status_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_status_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_status_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>							
	   </td>
							</tr>

							<tr>

								<td>Agama</td>

								<td><label>:</label></td>

								<td>
				<?php 
		/*-Compare-*/
 	 	if($mertua_perempuan_agama_1 != $mertua_perempuan_agama_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_agama_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_agama_1 ?>" />	
		<?php 
		}
		/*---------*/
		?>
							  </td>

								<td>Alamat</td>
								<td><label>:</label></td>
								<td>
	<?php 
		/*-Compare-*/
 	 	if($mertua_perempuan_alamat_1 != $mertua_perempuan_alamat_2)
		{
		?>
		<input name="txt_gelar_depan" style="color:#FF2323230" type="text" id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_agama_2  ?>" />
		<?php 
		}
		else
		{
		?>
		<input name="txt_gelar_depan" type="text"   id="txt_gelar_depan" value="<?php  echo $mertua_perempuan_agama_1  ?>" />	
		<?php 
		}
		/*---------*/
		?>
	</td>
							</tr>
		    </table>
 			 <br/>
		</div>
		<div id="d_nav" >
   <table   border="0" id="t_nav" width="100%">
     <tr>
	 <td width="400" >    </td>
	 </tr>	 
	</table>
</div>	
	</div>
   
	<div id="tabs-12">
 	 
			<table  class="table  filter_table" id="table_anak">

			 		<tr>
					 
						<th> Nama Lengkap </th>
						<th> Tmp Lahir </th>
						<th> Gender </th>
						<th> Tgl Lahir </th>
						<th> Akte Lahir </th>
						<th> Status </th>
						<th> Pendidikan </th>
						<th> Keterangan </th>
			 
					 
						
					<tr>
						<?php 
 									 	 
									if (empty ($data_anak)) 
									{
										 ?>
										<td colspan="8" align="center"><strong>Tidak Ada Data</strong></td>
										
										<?php 
									}
									else 
									{
									 
									$d=base_url(); 
									$no = 1;
									foreach($data_anak as $data):  
 									?>
			  <tr>		
								 
									<td align="left"><?php  echo $data->nama ?></td>
									<td><?php  echo $data->tmp_lahir ?></td>
									<td align="center"><?php  $status= $data->gender;
									if ($status=='L') 
									echo 'LAKI-LAKI';
									if ($status=='P') 
									echo 'PEREMPUAN';								
									?></td>
									<td align="center"><?php  echo $data->tgl_lahir ?></td>
									<td align="center"><?php  echo $data->no_akte_lahir ?></td>
									<td align="center"><?php  $status=$data->status_nikah;
									if ($status=='K') 
									echo 'KAWIN';
									if ($status=='BK') 
									echo 'BELUM KAWIN';	
									
									 ?></td>
									<td align="center"><?php  echo $data->pendidikan ?></td>
									<td align="center"><?php  echo $data->keterangan ?></td>
								 
									
								</tr>						
									<?php 
									endforeach; 
									}
							
						?>
					<tr>
					
					<tr>
						<?php 
 									 	 
									if (empty ($data_anak_update)) 
									{
										 ?>
										<td colspan="8" align="center"><strong>Tidak Ada Data</strong></td>
										
										<?php 
									}
									else 
									{
									 ?>
									   <td colspan="8" align="left"><strong>Ada perubahan maupun penambahan data</strong> </td>
									 <?php 
									$d=base_url(); 
									$no = 1;
									foreach($data_anak_update as $data_au):  
 									?>
			  <tr  style="background-color:#FF9FA2" >		
								 
									<td align="left" ><?php  echo $data_au->nama ?></td>
									<td><?php  echo $data_au->tmp_lahir ?></td>
									<td align="center"><?php  $status= $data_au->gender;
									if ($status=='L') 
									echo 'LAKI-LAKI';
									if ($status=='P') 
									echo 'PEREMPUAN';								
									?></td>
									<td align="center"><?php  echo $data_au->tgl_lahir ?></td>
									<td align="center"><?php  echo $data_au->no_akte_lahir ?></td>
									<td align="center"><?php  $status=$data_au->status_nikah;
									if ($status=='K') 
									echo 'KAWIN';
									if ($status=='BK') 
									echo 'BELUM KAWIN';	
									
									 ?></td>
									<td align="center"><?php  echo $data_au->pendidikan ?></td>
									<td align="center"><?php  echo $data_au->keterangan ?></td>
								 
									
				</tr>						
									<?php 
									endforeach; 
									}
							
						?>
					<tr>
					
			</table>
			
			 
	 

</div>

 
	</div>
	</div>
	<div id="tabs-3"> 
		<p>	<p> 
	 		<span style="padding-left:10px;font-family:Tahoma;font-size:15px;font-style:italic;color:#000000">Pendidikan Pegawai</span>
 					<table   class="table  filter_table"  id="table_pendidikan">
				 
					<tr>
					  
						<th>Nama Sekolah</th>
						<th>Masuk</th>
						<th>Keluar</th>
						<th>No. Ijazah</th>
						<th>Tanggal. Ijazah</th>
						<th>Gelar</th>
						<th>Nilai Akhir</th>
			 
						 
						
					</tr>
					<tr>
						<?php 
 									 	 
									if (empty ($data_sekolah)) 
									{
										  ?>
										<td colspan="8" align="center" style="text-align:center"><strong>Tidak Ada Data Pendidikan</strong></td>
										
										<?php 
									}
									else 
									{
									 
									$d=base_url(); 
									$no = 1;
									foreach($data_sekolah as $data):  
 									?>							 
				 	  <tr>		
								 
									<td align="left"><?php  echo $data->nama_sekolah ?></td>
									<td  style="text-align:center"><?php  echo $data->tahun_masuk ?></td>
									<td  style="text-align:center"><?php  echo $data->tahun_keluar ?></td>
									<td  style="text-align:center"><?php  echo $data->no_ijazah ?></td>
									<td  style="text-align:center"><?php  echo $data->tanggal_ijazah ?></td>									
									<td align="center"><?php  echo $data->gelar ?></td>
									<td  style="text-align:center"><?php  echo $data->nilai ?></td>
							 
				 	  </tr>					
									 
							
						<?php 
									endforeach; 
									}
							
						?>
					</tr>
					<tr>
						<?php 
 									 	 
									if (empty ($data_sekolah_update)) 
									{
										  ?>
										<td colspan="8" align="center"><strong>Tidak Ada Data Pendidikan Tambahan Maupun Perubahan</strong></td>
										
										<?php 
									}
									else 
									{
									 ?>
									   <td colspan="8" align="left"><strong>Ada perubahan maupun penambahan data</strong> </td>
									 <?php 
									$d=base_url(); 
									$no = 1;
									foreach($data_sekolah_update as $data_f):  
 									?>							 
			 	  	  <tr  style="background-color:#FF9FA2" >				
								 
									<td align="left"><?php  echo $data_f->nama_sekolah ?></td>
									<td  style="text-align:center"><?php  echo $data_f->tahun_masuk ?></td>
									<td  style="text-align:center"><?php  echo $data_f->tahun_keluar ?></td>
									<td  style="text-align:center"><?php  echo $data_f->no_ijazah ?></td>
									<td  style="text-align:center"><?php  echo $data_f->tanggal_ijazah ?></td>									
									<td align="center"><?php  echo $data_f->gelar ?></td>
									<td  style="text-align:center"><?php  echo $data_f->nilai ?></td>
							 
				 	  </tr>					
									 
							
						<?php 
									endforeach; 
									}
							
						?>
					</tr>
				</table>
			 
	 
	 <br><br>
			<p align="left">	
 		<span style="padding-left:10px;font-family:Tahoma;font-size:15px;font-style:italic;color:#000000">Pelatihan Pegawai</span>
	    <table   class="table  filter_table"  id="table_kursus">
          <tr>
            <th>Nama Kursus</th>
            <th>Lembaga</th>
            <th>Alamat</th>
            <th>Masuk</th>
            <th>Keluar</th>
            <th>No. Sertifikat</th>
            <th>Tanggal Sertifikat</th>
          </tr>
          <tr>
            <?php 
 									 	 
									if (empty ($data_kursus)) 
									{
										  ?>
            <td colspan="8" align="center" style="text-align:center">Tidak Ada Data Pelatihan Yang Tersedia</td>
            <?php 
									}
									else 
									{
									 
									$d=base_url(); 
									$no = 1;
									foreach($data_kursus as $data):  
 									?>
          </tr>
          <tr>
            <td  align="center"><?php  echo $data->nama_kursus  ?></td>
            <td  align="center"><?php  echo $data->lembaga ?></td>
            <td  align="center"><?php  echo $data->alamat ?></td>
            <td  align="center"><?php  echo $data->tanggal_masuk ?></td>
            <td  align="center"><?php  echo $data->tanggal_keluar ?></td>
            <td  align="center"><?php  echo $data->no_sertifikat ?></td>
            <td  align="center"><?php  echo $data->tanggal_sertifikat ?></td>
          </tr>
          <?php 
									endforeach; 
									}
							
						?>
          <tr>
            <?php 
 									 	 
									if (empty ($data_kursus_update)) 
									{
										  ?>
            <td colspan="8" align="center">Tidak Ada Penambahan Data Karir Maupun Perubahan</td>
            <?php 
									}
									else 
									{
									 ?>
            <td colspan="8" align="left"><strong>Ada perubahan maupun penambahan data</strong> </td>
            <?php 
									$d=base_url(); 
									$no = 1;
									foreach($data_kursus_update as $data_ku):  
 									?>
          </tr>
          <tr  style="background-color:#FF9FA2" >
            <td  align="center"><?php  echo $data_ku->nama_kursus  ?></td>
            <td  align="center"><?php  echo $data_ku->lembaga ?></td>
            <td  align="center"><?php  echo $data_ku->alamat ?></td>
            <td  align="center"><?php  echo $data_ku->tanggal_masuk ?></td>
            <td  align="center"><?php  echo $data_ku->tanggal_keluar ?></td>
            <td  align="center"><?php  echo $data_ku->no_sertifikat ?></td>
            <td  align="center"><?php  echo $data_ku->tanggal_sertifikat ?></td>
          </tr>
          <?php 
									endforeach; 
									}
							
						?>
        </table>
	 
	 
    </div>
	<div id="tabs-4">
     
   
        <table  class="table  filter_table"  id="table_sebelum_menjadi_pegawai" >
          <tr class="table-header" >
      
            <th>Nama Perusahaan</th>
            <th>Nama Pekerjaan</th>
            <th>Jabatan Terakhir</th>
            <th>Masuk</th>
            <th>Keluar</th>
            <th>Gaji Terakhir</th>
            <th>Alasan Keluar</th>
       
          </tr>
          <tr>
            <?php 
 									 	 
									if (empty ($data_karir)) 
									{
										  ?>
										<td colspan="8" align="center" style="text-align:center"><strong>Tidak Ada Data Karir Yang Tersedia </strong></td>
										
										<?php 
									}
									else 
									{
									 
									$d=base_url(); 
									$no = 1;
									foreach($data_karir as $data):  
 									?>
          </tr>
          <tr>
		  
 
            <td><?php  echo $data->nama_perusahaan ?></td>
            <td align="center"><?php  echo $data->nama_pekerjaan ?></td>
            <td align="center"><?php  echo $data->jabatan_terakhir ?></td>
		
            <td align="center"><?php  echo $data->tanggal_masuk ?></td>
            <td align="center"><?php  echo $data->tanggal_keluar ?></td>
            <td align="center"><?php  echo $data->gaji ?></td>
            <td align="center"><?php  echo $data->alasan_keluar ?></td>
   
          </tr>
          <?php 
									endforeach; 
									}
							
						?>
         
		 
		  <tr>
            <?php 
 									 	 
									if (empty ($data_karir_update)) 
									{
										  ?>
										<td colspan="8" align="center" style="text-align:center"><strong>Tidak Ada Penambahan Maupun Perubahan Data</strong> </td>
										
										<?php 
									}
									else 
									{
									 
									$d=base_url(); 
									$no = 1;
									 ?>
										<td colspan="8" align="left"><strong>Ada perubahan maupun penambahan data</strong> </td>
										
									<?php 
									foreach($data_karir_update as $data_ku):  
 									?>
          </tr>
         	<tr  style="background-color:#FF9FA2" >		
		  
 
            <td><?php  echo $data_ku->nama_perusahaan ?></td>
            <td align="center"><?php  echo $data_ku->nama_pekerjaan ?></td>
            <td align="center"><?php  echo $data_ku->jabatan_terakhir ?></td>
		
            <td align="center"><?php  echo $data_ku->tanggal_masuk ?></td>
            <td align="center"><?php  echo $data_ku->tanggal_keluar ?></td>
            <td align="center"><?php  echo $data_ku->gaji ?></td>
            <td align="center"><?php  echo $data_ku->alasan_keluar ?></td>
   
          </tr>
          <?php 
									endforeach; 
									}
							
						?>
         
		 
        </table>
		 
   
 
 
 
</div><!-- End Tampung -->
  <a  style="margin-left:15px" href="<?php echo base_url() ?>pegawai/load_approval" class="dark_blue    btn btn-large"><i class="icon-home"></i>Kembali</a>  
</div><!-- End demo -->
<!--  -->
 
 

</div><!-- End Of Overlay-->
</body>
</html>