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
	<script type="text/javascript">
		function edit_anak()
			   {
                    var nik = $("input#txtnik_hide").val(); 
                    var nama_anak = $("input#txtnama_anak2").val(); 
                    var temp_lahir_anak = $("input#txttempat_lahir_anak2").val(); 
                    var tgl_lahir_anak = $("input#tgl_lahir_anak2").val(); 
                    var gender_anak = $("#select_gender_anak2").val(); 
                    var gender_anak_2 ;
                    var status_anak_2 ;
					if(nama_anak=='')
					{
					$('#dialog-alert').dialog('open');
					$('#message-alert').html("Nama Anak Tidak Boleh Kosong");
					return false
					}
					if(temp_lahir_anak=='')
					{
					$('#dialog-alert').dialog('open');
					$('#message-alert').html("Tempat Lahir Anak Tidak Boleh Kosong");
					return false
					}
					if(tgl_lahir_anak=='')
					{
					$('#dialog-alert').dialog('open');
					$('#message-alert').html("Tanggal Lahir Anak Tidak Boleh Kosong");
					return false
					}
					if(gender_anak=='')
					{
					$('#dialog-alert').dialog('open');
					$('#message-alert').html("Jenis Kelamin Anak Tidak Boleh Kosong");
					return false
					}
					
                    if(gender_anak=='P')
                    {
                        gender_anak_2="Perempuan";
                    }
                    else if(gender_anak=='L')
                    {
                        gender_anak_2="Laki-laki";
                    }
	
                    var akte_kelahiran_anak = $("input#txt_akte_kelahiran_anak2").val(); 
                    var status_anak = $("#select_status_anak2").val(); 
                    if(status_anak=='K')
                    {
                        status_anak_2="Kawin";
                    }
                    else if(status_anak=='BK')
                    {
                        status_anak_2="Belum Kawin";
                    }
                    var pendidikan_anak = $("#select_pendidikan_anak2").val(); 
                    var keterangan_anak = $("#txtketerangan_anak2").val(); 	
                    var noid_anak = $("input#noid_anak").val();	
                    //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/update_anak/",
                        //data: "txtnik_hide="+nik+"&txtnama_anak2="+nama_anak+"&txt_akte_kelahiran_anak2="+akte_kelahiran_anak+"&select_status_anak_2="+status_anak+"&select_pendidikan_anak2="+pendidikan_anak+"&tgl_lahir_anak2="+tgl_lahir_anak+"&txttempat_lahir_anak2="+temp_lahir_anak+"&select_gender_anak_2="+gender_anak+"&txtketerangan_anak2="+keterangan_anak+"&noid_anak="+noid_anak,
                        //cache: false,
                        //success: function()
                        //{
			
                        //}
                    //});	 
		 
					$("#table_anak_nw").append("<tr style='font-size:11px'>   <td bgcolor='#FDB9BB' align='left' style='width:300px'>"+ nama_anak +"</td> <td bgcolor='#FDB9BB' align='center'  style='width:300px'>"+temp_lahir_anak+"</td> <td bgcolor='#FDB9BB' align='center' style='width:120px'>"+gender_anak_2+"</td>  <td bgcolor='#FDB9BB' align='center'  style='width:200px'>"+tgl_lahir_anak+"</td> <td bgcolor='#FDB9BB' align='center'  style='width:300px'>"+akte_kelahiran_anak+"</td> <td bgcolor='#FDB9BB' align='center'  style='width:300px'>"+ status_anak_2+"</td> <td bgcolor='#FDB9BB' align='center' style='width:100px'>"+pendidikan_anak+" </td> <td style='width:300px' bgcolor='#FDB9BB' align='left'>"+ keterangan_anak+"</td> <td bgcolor='#FDB9BB' style='color:FDB9BB;font-size:10px' align='center'>"+'E,'+noid_anak+"</td> </tr>");	
               }
			   
			   function edit_pendidikan()
			   {
			   
                    var nik = $("input#txtnik_hide").val(); 
                    var nama_sekolah = $("input#txt_nama_pendidikan2").val(); 
                    var alamat_sekolah = $("input#txt_alamat_sekolah2").val(); 
                    var jenjang_sekolah = $("#jenjang2").val(); 
                    var jurusan_sekolah = $("input#txt_jurusan_pendidikan2").val(); 
                    var masuk_sekolah = $("input#txt_masuk_pendidikan2").val(); 
                    var keluar_sekolah = $("input#txt_keluar_pendidikan2").val(); 
                    var nilai = $("input#txt_nilai_akhir2").val(); 
                    var ijasah = $("input#txt_no_ijasah2").val(); 
                    var noid_pendidikan = $("input#noid_pendidikan").val(); 
                    var tgl_ijasah= $("input#txt_tgl_ijasah2").val(); 
                    var gelar = $("input#txtgelar2").val();
		
                    //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/update_pendidikan/",
                        //data: "nik="+nik+"&nama_sekolah="+nama_sekolah+"&masuk_sekolah="+masuk_sekolah+"&keluar_sekolah="+keluar_sekolah+"&nilai="+nilai+"&no_ijasah="+ijasah+		"&gelar="+gelar+"&noid_pendidikan="+noid_pendidikan+"&tgl_ijasah="+tgl_ijasah+"&jenjang="+jenjang_sekolah+"&jurusan_sekolah="+jurusan_sekolah,
                        //cache: false,
                        //success: function()
                        //{ 
                        //}
                    //}); 

		
                    $("#table_pendidikan_nw").append("<tr> <td  bgcolor='#FDB9BB' style='width:220px' >"+ nama_sekolah +"</td> <td bgcolor='#FDB9BB' style='text-align:center;width:100px'>"+jenjang_sekolah+"</td>  <td  bgcolor='#FDB9BB' style='width:300px'>"+ jurusan_sekolah +"</td><td bgcolor='#FDB9BB' style='text-align:center' style='width:100px'>"+masuk_sekolah+"</td> <td bgcolor='#FDB9BB' align='center' style='text-align:center;width:100px'>"+keluar_sekolah+" </td> <td bgcolor='#FDB9BB' align='center' style='text-align:center;width:300px'>"+ijasah+"</td> <td bgcolor='#FDB9BB' style='text-align:center;width:100px' align='center'>"+tgl_ijasah+"</td> <td bgcolor='#FDB9BB' style='text-align:center;width:50px'>"+gelar+"</td> <td bgcolor='#FDB9BB' align='center' style='text-align:center;width:50px'>"+nilai+"</td> <td bgcolor='#FDB9BB' align='center'  style='color:FDB9BB'>"+'E,'+noid_pendidikan+"</td>  </tr>");   
			   }
			   
			function edit_pelatihan()
			   {
			 
			    	var nik = $("input#txtnik_hide").val(); 
                    var nama_kursus = $("input#txt_nama_kursus2").val(); 
                    var alamat_kursus = $("input#txt_kursus_alamat2").val(); 
                    var masuk_kursus = $("input#txt_masuk_kursus2").val(); 
                    var lembaga = $("input#txt_kursus_lembaga2").val(); 
                    var keluar_kursus = $("input#txt_keluar_kursus2").val(); 
                    var no_ijasah_kursus = $("input#txt_no_ijasah_kursus2").val(); 
                    var na_kursus = $("input#txt_nilai_akhir_kursus").val(); 
                    var noid_kursus = $("input#noid_kursus").val(); 
                    var tanggal_sertifikat_kursus = $("input#txt_nilai_akhir_kursus2").val();		 	 
                    //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/update_kursus/",
	   				    //data: "nik="+nik+"&nama_kursus="+nama_kursus+"&alamat_kursus="+alamat_kursus+"&masuk_kursus="+masuk_kursus+"&keluar_kursus="+keluar_kursus+"&lembaga="+lembaga+"&no_ijasah_kursus="+no_ijasah_kursus+"&tgl_sertifikat="+tanggal_sertifikat_kursus+"&noid_kursus="+noid_kursus,
                        //cache: false,
                        //success: function()
                        //{ 
                        //}
                    //});
				 
                    $("#table_kursus_nw").append("<tr> <td bgcolor='#FDB9BB' align='center' style='width:200px'>"+ nama_kursus +"</td> <td bgcolor='#FDB9BB' align='center' style='width:150px'>"+ lembaga +"</td> <td bgcolor='#FDB9BB' align='center' style='width:200px'>" + alamat_kursus  + "</td> <td bgcolor='#FDB9BB'  style='text-align:center;width:100px'>"+masuk_kursus+"</td>  <td bgcolor='#FDB9BB'  style='text-align:center;width:100px'>"+keluar_kursus+"</td> <td bgcolor='#FDB9BB' align='center' style='width:300px'>"+no_ijasah_kursus+"</td> <td  bgcolor='#FDB9BB'  style='text-align:center' style='width:100px'>"+ tanggal_sertifikat_kursus+"</td>  <td bgcolor='#FDB9BB' align='center'  style='color:FDB9BB' >"+'E,'+noid_kursus+"</td> </tr>"); 
			   }
			   
			   function editKarirPegawai()
			   {
			   
			     	var nik = $("input#txtnik_hide").val(); 
                    var nama_perusahaan_jabatan = $("input#txt_nama_perusahaan_jabatan2").val(); 
                    var nama_pekerjaan = $("input#txt_nama_pekerjaan2").val(); 
                    var jabatan_terakhir_jabatan = $("input#txt_jabatan_terakhir_jabatan2").val(); 
                    var masuk_jabatan = $("input#txt_masuk_jabatan2").val(); 
                    var keluar_jabatan = $("input#txt_keluar_jabatan2").val(); 
                    var gaji_terakhir_jabatan = $("input#txt_gaji_terakhir2").val(); 
                    var alasan_keluar_jabatan = $("input#txt_alasan_keluar_jabatan2").val(); 
                    var noid_sebelum_menjadi_pegawai = $("input#noid_sebelum_menjadi_pegawai").val(); 
                    //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/update_karir/",
                        //data: "nik="+nik+"&nama_perusahaan_jabatan="+nama_perusahaan_jabatan+"&nama_pekerjaan="+nama_pekerjaan+"&jabatan_terakhir_jabatan="+jabatan_terakhir_jabatan+"&masuk_jabatan="+masuk_jabatan+"&keluar_jabatan="+keluar_jabatan+"&gaji_terakhir_jabatan="+gaji_terakhir_jabatan+"&alasan_keluar_jabatan="+alasan_keluar_jabatan+"&noid="+noid_sebelum_menjadi_pegawai,
                        //data:$('#form_master_utama').serialize(),
                        //cache: false,
                        //success: function()
                        //{
		                //}
		            //});
	
                    $("#table_sebelum_menjadi_pegawai_nw").append("<tr> <td  bgcolor='#FDB9BB' align='left' style='width:300px'>"+nama_perusahaan_jabatan+"</td> <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+nama_pekerjaan+"</td> <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+jabatan_terakhir_jabatan+"</td>  <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+masuk_jabatan+" </td> <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+keluar_jabatan+"</td> <td  bgcolor='#FDB9BB' style='width:100px' >"+gaji_terakhir_jabatan+"</td> <td  bgcolor='#FDB9BB' align='center' style='width:260px'>"+alasan_keluar_jabatan+"</td>   <td bgcolor='#FDB9BB' align='center'  style='color:FDB9BB' style='width:160px'>"+'E,'+noid_sebelum_menjadi_pegawai+"</td></tr>");
					
					
					
			   }
			   
			   
			   
			   function hapus_karir()
			   {
			   
			    	var nik = $("input#txtnik_hide").val(); 
                    var nama_perusahaan_jabatan = $("input#txt_nama_perusahaan_jabatan2").val(); 
                    var nama_pekerjaan = $("input#txt_nama_pekerjaan2").val(); 
                    var jabatan_terakhir_jabatan = $("input#txt_jabatan_terakhir_jabatan2").val(); 
                    var masuk_jabatan = $("input#txt_masuk_jabatan2").val(); 
                    var keluar_jabatan = $("input#txt_keluar_jabatan2").val(); 
                    var gaji_terakhir_jabatan = $("input#txt_gaji_terakhir2").val(); 
                    var alasan_keluar_jabatan = $("input#txt_alasan_keluar_jabatan2").val(); 
                    var noid_sebelum_menjadi_pegawai = $("input#noid_sebelum_menjadi_pegawai").val(); 
                   //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/delete_karir/",
                        //data: "nik="+nik+"&no_id="+noid_sebelum_menjadi_pegawai,
                        //cache: false,
                        //success: function()
                        //{
                        //}
                    //});	
 
					
					   $("#table_sebelum_menjadi_pegawai_nw").append("<tr> <td  bgcolor='#FDB9BB' align='left' style='width:300px'>"+nama_perusahaan_jabatan+"</td> <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+nama_pekerjaan+"</td> <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+jabatan_terakhir_jabatan+"</td>  <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+masuk_jabatan+" </td> <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+keluar_jabatan+"</td> <td  bgcolor='#FDB9BB' style='width:100px' >"+gaji_terakhir_jabatan+"</td> <td  bgcolor='#FDB9BB' align='center' style='width:260px'>"+alasan_keluar_jabatan+"</td>   <td bgcolor='#FDB9BB' align='center'  style='color:FDB9BB' style='width:160px'>"+'D,'+noid_sebelum_menjadi_pegawai+"</td></tr>");
					
               }
			   
			   function hapus_pendidikan()
			   {
			   
				    var nik = $("input#txtnik_hide").val(); 
                    var nama_sekolah = $("input#txt_nama_pendidikan2").val(); 
                    var alamat_sekolah = $("input#txt_alamat_sekolah2").val(); 
                     var jenjang_sekolah = $("#jenjang2").val(); 
                    var jurusan_sekolah = $("input#txt_jurusan_pendidikan2").val(); 
                    var masuk_sekolah = $("input#txt_masuk_pendidikan2").val(); 
                    var keluar_sekolah = $("input#txt_keluar_pendidikan2").val(); 
                    var nilai = $("input#txt_nilai_akhir2").val(); 
                    var ijasah = $("input#txt_no_ijasah2").val(); 
                    var noid_pendidikan = $("input#noid_pendidikan").val(); 
                    var tgl_ijasah= $("input#txt_tgl_ijasah2").val(); 
                    var noid_pendidikan = $("input#noid_pendidikan").val(); 
					var gelar = $("input#txtgelar2").val();
				
		
                    //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/delete_pendidikan/",
                        //data: "nik="+nik+"&no_id="+noid_pendidikan,
                        //cache: false,
                        //success: function()
                        //{ 
                        //}
                    //});
                     
                    $("#table_pendidikan_nw").append("<tr> <td  bgcolor='#FDB9BB' style='width:220px' >"+ nama_sekolah +"</td> <td bgcolor='#FDB9BB' style='text-align:center;width:100px'>"+jenjang_sekolah+"</td>  <td  bgcolor='#FDB9BB' style='width:300px'>"+ jurusan_sekolah +"</td><td bgcolor='#FDB9BB' style='text-align:center' style='width:100px'>"+masuk_sekolah+"</td> <td bgcolor='#FDB9BB' align='center' style='text-align:center;width:100px'>"+keluar_sekolah+" </td> <td bgcolor='#FDB9BB' align='center' style='text-align:center;width:300px'>"+ijasah+"</td> <td bgcolor='#FDB9BB' style='text-align:center;width:100px' align='center'>"+tgl_ijasah+"</td> <td bgcolor='#FDB9BB' style='text-align:center;width:50px'>"+gelar+"</td> <td bgcolor='#FDB9BB' align='center' style='text-align:center;width:50px'>"+nilai+"</td> <td bgcolor='#FDB9BB' align='center'  style='color:FDB9BB'>"+'D,'+noid_pendidikan+"</td>  </tr>");   
							
 
	
			   }
			   function hapus_pelatihan()
			   {
			   
			    var nik = $("input#txtnik_hide").val(); 
                    var nama_kursus = $("input#txt_nama_kursus2").val(); 
                    var alamat_kursus = $("input#txt_kursus_alamat2").val(); 
                    var masuk_kursus = $("input#txt_masuk_kursus2").val(); 
                    var lembaga = $("input#txt_kursus_lembaga2").val(); 
                    var keluar_kursus = $("input#txt_keluar_kursus2").val(); 
                    var no_ijasah_kursus = $("input#txt_no_ijasah_kursus2").val(); 
                    var na_kursus = $("input#txt_nilai_akhir_kursus").val(); 
                    var noid_kursus = $("input#noid_kursus").val(); 
                    var tanggal_sertifikat_kursus = $("input#txt_nilai_akhir_kursus2").val(); 
		 	 
                    //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/delete_kursus/",
                        //data: "nik="+nik+"&no_id="+noid_kursus,
                        //cache: false,
                        //success: function()
                        //{ 
                        //}
                    //});	 	
  
					
                    $("#table_kursus_nw").append("<tr> <td bgcolor='#FDB9BB' align='center' style='width:220px'>"+ nama_kursus +"</td> <td bgcolor='#FDB9BB' align='center' style='width:150px'>"+ lembaga +"</td> <td bgcolor='#FDB9BB' align='center' style='width:200px'>" + alamat_kursus  + "</td> <td bgcolor='#FDB9BB'  style='text-align:center;width:100px'>"+masuk_kursus+"</td>  <td bgcolor='#FDB9BB'  style='text-align:center;width:100px'>"+keluar_kursus+"</td> <td bgcolor='#FDB9BB' align='center' style='width:300px'>"+no_ijasah_kursus+"</td> <td  bgcolor='#FDB9BB'  style='text-align:center;width:100px'>"+ tanggal_sertifikat_kursus+"</td>  <td bgcolor='#FDB9BB' align='center'  style='color:FDB9BB' >"+'D,'+noid_kursus+"</td> </tr>"); 					
					
			   }
			   
			   function hapus_anak()
			   {
			     var nik = $("input#txtnik_hide").val(); 
                    var nama_anak = $("input#txtnama_anak2").val(); 
                    var temp_lahir_anak = $("input#txttempat_lahir_anak2").val(); 
                    var tgl_lahir_anak = $("input#tgl_lahir_anak2").val(); 
                    var gender_anak = $("#select_gender_anak2").val(); 
                    var akte_kelahiran_anak = $("input#txt_akte_kelahiran_anak2").val(); 
                    var status_anak = $("#select_status_anak2").val(); 
                    var pendidikan_anak = $("#select_pendidikan_anak2").val(); 
                    var keterangan_anak = $("#txtketerangan_anak2").val(); 	
                    var noid_anak = $("input#noid_anak").val(); 
				    if(gender_anak=='P')
                    {
                        gender_anak_2="Perempuan";
                    }
                    else if(gender_anak=='L')
                    {
                        gender_anak_2="Laki-laki";
                    }
	
                    var akte_kelahiran_anak = $("input#txt_akte_kelahiran_anak2").val(); 
                    var status_anak = $("#select_status_anak2").val(); 
                    if(status_anak=='K')
                    {
                        status_anak_2="Kawin";
                    }
                    else if(status_anak=='BK')
                    {
                        status_anak_2="Belum Kawin";
                    }
                    //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/delete_anak/",
                        //data: "txtnik_hide="+nik+"&noid_anak="+noid_anak,
                        //cache: false,
                        //success: function()
                        //{ 
                        //}
                    //});	
 
					
					$("#table_anak_nw").append("<tr style='font-size:10px'>   <td bgcolor='#FDB9BB' align='left' style='width:300px'>"+ nama_anak +"</td> <td bgcolor='#FDB9BB' align='center'  style='width:300px'>"+temp_lahir_anak+"</td> <td bgcolor='#FDB9BB' align='center' style='width:120px'>"+gender_anak_2+"</td>  <td bgcolor='#FDB9BB' align='center'  style='width:200px'>"+tgl_lahir_anak+"</td> <td bgcolor='#FDB9BB' align='center'  style='width:300px'>"+akte_kelahiran_anak+"</td> <td bgcolor='#FDB9BB' align='center'  style='width:300px'>"+ status_anak_2+"</td> <td bgcolor='#FDB9BB' align='center' style='width:100px'>"+pendidikan_anak+" </td> <td bgcolor='#FDB9BB' align='center' style='width:300px'>"+ keterangan_anak+"</td> <td bgcolor='#FDB9BB' style='color:FDB9BB' align='center'>"+'D,'+noid_anak+"</td> </tr>");						
					
			   }
			   
			   function simpan_perubahan_anak()
			   {
			   	var nik = $("input#txtnik_hide").val();
			    $('#table_anak_nw tr').each(function() {
				var 
				$tds = $(this).find('td');
				if($tds.length != 1) {
                var 
				$nm_anak = $tds.eq(0).text(); 
                $tmplahir = $tds.eq(1).text(); 
                $gender = $tds.eq(2).text(); 
                $tanggallahir = $tds.eq(3).text(); 
                $aktelahir = $tds.eq(4).text(); 
                $status = $tds.eq(5).text(); 
                $pendidikan = $tds.eq(6).text(); 
                $keterangan = $tds.eq(7).text(); 
				$status_e = $tds.eq(8).text(); 
				var msg = $status_e.split(",");
                $act=(msg[0]);
				$noid_anak=(msg[1]);
				$.ajax({
                        type: "POST",
                        url: CI_ROOT+ "pegawai/pegawai/update_anak/",
                        data: "txtnik_hide="+nik+"&txtnama_anak2="+$nm_anak+"&txt_akte_kelahiran_anak2="+$aktelahir+"&select_status_anak_2="+ $status+"&select_pendidikan_anak2="+$pendidikan+"&tgl_lahir_anak2="+$tanggallahir+"&txttempat_lahir_anak2="+$tmplahir+"&select_gender_anak_2="+$gender+"&txtketerangan_anak2="+$keterangan+"&noid_anak="+$noid_anak+"&aksi="+$act,
								cache: false,
								success: function()
								{
					
								}
							});	 
						 }
     			   });	
			   }
			   function simpan_perubahan_pendidikan()
			   {
			   
			   	var nik = $("input#txtnik_hide").val();
			   $('#table_pendidikan_nw tr').each(function() {
				var 
				$tds = $(this).find('td');
				if($tds.length != 1) {
                var 
				$nm_sekolah = $tds.eq(0).text(); 
                $jenjang = $tds.eq(1).text(); 
                $jurusan = $tds.eq(2).text(); 		
                $tahun_masuk = $tds.eq(3).text(); 
                $tahun_keluar = $tds.eq(4).text(); 
                $no_ijasah = $tds.eq(5).text(); 
                $tgl_ijasah = $tds.eq(6).text(); 
                $gelar = $tds.eq(7).text(); 
                $nilai_akhir = $tds.eq(8).text(); 
				$status = $tds.eq(9).text(); 
				var msg = $status.split(",");
                $act=(msg[0]);
				$noid_pendidikan=(msg[1]);
			 
				
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "master_pegawai_controller/master_pegawai_controller/update_pendidikan/",
                        data: "nik="+nik+"&nama_sekolah="+$nm_sekolah+"&masuk_sekolah="+$tahun_masuk+"&keluar_sekolah="+$tahun_keluar+"&nilai="+$nilai_akhir+"&no_ijasah="+$no_ijasah+"&gelar="+$gelar+"&noid_pendidikan="+$noid_pendidikan+"&tgl_ijasah="+$tgl_ijasah+"&jenjang="+$jenjang+"&jurusan_sekolah="+$jurusan+"&aksi="+$act,
                        cache: false,
                        success: function()
                        { 
                        }
                    });
					 
						 }
     			   });			   	
			   }
			   function simpan_perubahan_pelatihan()
			   {
			   	var nik = $("input#txtnik_hide").val();
			   $('#table_kursus_nw tr').each(function() {
				var 
				$tds = $(this).find('td');
				if($tds.length != 1) {
                var 
				$nm_kursus = $tds.eq(0).text(); 
                $lembaga = $tds.eq(1).text(); 
                $alamat = $tds.eq(2).text(); 
                $tahun_masuk = $tds.eq(3).text(); 
                $tahun_keluar = $tds.eq(4).text(); 
                $no_sertifikat = $tds.eq(5).text(); 
                $tanggal_sertifikat = $tds.eq(6).text(); 
				$status = $tds.eq(7).text();
				var msg = $status.split(",");
                $act=(msg[0]);
				$noid_kursus=(msg[1]);
				//alert('Nama='+$nm_kursus+'Id='+$status);		
				
				$.ajax({
                        type: "POST",
                        url: CI_ROOT+ "master_pegawai_controller/master_pegawai_controller/update_kursus/",
	   				    data: "nik="+nik+"&nama_kursus="+$nm_kursus+"&alamat_kursus="+$alamat+"&masuk_kursus="+$tahun_masuk+"&keluar_kursus="+$tahun_keluar+"&lembaga="+$lembaga+"&no_ijasah_kursus="+$no_sertifikat+"&tgl_sertifikat="+$tanggal_sertifikat+"&noid_kursus="+$noid_kursus+"&aksi="+$act,
                        cache: false,
                        success: function()
                        { 
                        }
                    });
				 
						 }
     			   });			   	
			   }
			   function simpan_perubahan_karir()
			   {
			   var nik = $("input#txtnik_hide").val();
			   $('#table_sebelum_menjadi_pegawai_nw tr').each(function() {
				var 
				$tds = $(this).find('td');
				if($tds.length != 1) {
                var 
				$nm_perusahaan_sb = $tds.eq(0).text(); 
                $nm_pekerjaan_sb = $tds.eq(1).text(); 
                $jab_akhir = $tds.eq(2).text(); 
                $tahun_masuk_sb = $tds.eq(3).text(); 
                $tahun_keluar_sb = $tds.eq(4).text(); 
                $gj_akhir_sb = $tds.eq(5).text(); 
                $alasan_kluar_sb = $tds.eq(6).text();
				$status = $tds.eq(7).text();
				var msg = $status.split(",");
                $act=(msg[0]);
				$noid_karir=(msg[1]);
				$.ajax({
                        type: "POST",
                        url: CI_ROOT+ "master_pegawai_controller/master_pegawai_controller/update_karir/",
                        data: "nik="+nik+"&nama_perusahaan_jabatan="+$nm_perusahaan_sb+"&nama_pekerjaan="+$nm_pekerjaan_sb+"&jabatan_terakhir_jabatan="+$jab_akhir+"&masuk_jabatan="+$tahun_masuk_sb+"&keluar_jabatan="+$tahun_keluar_sb+"&gaji_terakhir_jabatan="+$gj_akhir_sb+"&alasan_keluar_jabatan="+$alasan_kluar_sb+"&noid="+$noid_karir+"&aksi="+$act,
                        cache: false,
                        success: function()
                        {
		                }
		            }); 
				 
				  
						 }
     			   });			   	
			   }
			   
			   function simpan_data_pegawai()
			   {
			   $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "master_pegawai_controller/master_pegawai_controller/edit_employee/",
                        data:$('#form_master_utama').serialize(),
                        cache: false,
                        success: function()
                        {
				
                        }
		
                    });
			   
			   }
			   
		</script>
        <script type="text/javascript">
            $(function() { 
                //$("#dialog").css({'display': 'none'});
                $("#Approve").click( function (){
                    $('#dialog-edit-anak').dialog('open');
                });
		 
                $("#dialog-edit-anak").dialog({
                    bgiframe: true,
                    autoOpen: false,
                    height:400,
                    width :620,
                    modal: true,
                    buttons: [{
                            id:"delete_anak",
                            text: "Delete",
                            click: function() {
							hapus_anak();
                                $(this).dialog("close");
                            }
                        }, 
                        {
                            id:"tambah_anak_btn_2",
                            text: "Ok",
                            click: function() {
							edit_anak();
                                $(this).dialog("close");
                            }
                        }]
                });
            });
        </script>
        <script type="text/javascript">
            $(function() { 
                //$("#dialog").css({'display': 'none'});
                $("#Approve").click( function (){
                    $('#dialog-edit-anak').dialog('open');
                });
		 
                $("#dialog-edit-pendidikan").dialog({
                    bgiframe: true,
                    autoOpen: false,
                    height:420,
                    width :620,
                    modal: true,
                    buttons: [{
                            id:"delete_pendidikan",
                            text: "Delete",
                            click: function() {
							hapus_pendidikan();
                                $(this).dialog("close");
                            }
                        }, 
                        {
                            id:"btn_simpan_pendidikan_2",
                            text: "Ok",
                            click: function() {
                                edit_pendidikan();
								$(this).dialog("close");
                            }
                        }]
                });
            });
        </script>
        <script type="text/javascript">
            $(function() { 
                //$("#dialog").css({'display': 'none'});
                $("#Approve").click( function (){
                    $('#dialog-edit-pelatihan').dialog('open');
                });
		 
                $("#dialog-edit-pelatihan").dialog({
                    bgiframe: true,
                    autoOpen: false,
                    height:400,
                    width :620,
                    modal: true,
                    buttons: [{
                            id:"delete_kursus",
                            text: "Delete",
                            click: function() {
							hapus_pelatihan();
                                $(this).dialog("close");
                            }
                        }, 
                        {
                            id:"btn_simpan_kursus_2",
                            text: "Ok",
                            click: function() {
							edit_pelatihan();
                                $(this).dialog("close");
                            }
                        }]
                });
            });
        </script>
		        <script type="text/javascript">
            $(function() { 
                //$("#dialog").css({'display': 'none'});
                $("#Approve").click( function (){
                    $('#dialog-edit-karir').dialog('open');
                });
		 
                $("#dialog-edit-karir").dialog({
                    bgiframe: true,
                    autoOpen: false,
                    height:350,
                    width :620,
                    modal: true,
                    buttons: [{
                            id:"delete_karir",
                            text: "Delete",
                            click: function() {
							hapus_karir();
                                $(this).dialog("close");
                            }
                        }, 
                        {
                            id:"btn_simpan_sebelum_jadi_pegawai_2",
                            text: "Ok",
                            click: function() {
							editKarirPegawai();
                                $(this).dialog("close");
                            }
                        }]
                });
            });
        </script>
			<script type="text/javascript">
	$(function() { 
		//$("#dialog").css({'display': 'none'});
		$("#Approve").click( function (){
			$('#dialog-simpan').dialog('open');
		});
		 	 var base_path='<?php  echo base_url();?>';
		$("#dialog-simpan").dialog({
			bgiframe: true,
			autoOpen: false,
			height:190,
			width :420,
			modal: true,
			buttons: {
				
				Cancel: function() {
					$( this ).dialog( "close" );
				},
				"Ok": function() {	
				 
					simpan_perubahan_anak();
					simpan_perubahan_pendidikan();
					simpan_perubahan_pelatihan();
					simpan_perubahan_karir();
					simpan_data_pegawai();
					disabled_user();
					$('#dialog-sukses').dialog('open');
				 	$( this ).dialog( "close" );
				}
			 
			}
		});
	});
	</script>
        <script type="text/javascript">
            $(document).ready(function(){
                CI_ROOT = "<?php  echo base_url() ?>";
                $('#full_edit_anak').hide();
	
				$('#btn_simpan_pendidikan').click(function(){
	                var nik = $("input#txtnik_hide").val(); 
                    var nama_sekolah = $("input#txt_nama_pendidikan").val(); 
                    var alamat_sekolah = $("input#txt_alamat_sekolah").val(); 
                    var jenjang_sekolah = $("#jenjang").val(); 
                    var jurusan_sekolah = $("input#txt_jurusan_pendidikan").val(); 
                    var masuk_sekolah = $("input#txt_masuk_pendidikan").val(); 
                    var keluar_sekolah = $("input#txt_keluar_pendidikan").val(); 
                    var ijasah = $("input#txt_no_ijasah").val(); 
                    var tglijasah = $("input#txt_tgl_ijasah").val(); 
                    var gelar = $("input#txtgelar").val(); 		
                    var nilai = $("input#txt_nilai_akhir").val(); 
					
					if(nama_sekolah=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Nama Sekolah Tidak Boleh Kosong");
						return false
					}
					if(alamat_sekolah=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Alamat Sekolah Tidak Boleh Kosong");
						return false
					}
					if(jenjang_sekolah=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Jenjang Pendidikan Tidak Boleh Kosong");
						return false
					}
					if(masuk_sekolah=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Tahun Masuk Tidak Boleh Kosong");
						return false
					}
					if(keluar_sekolah=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Tahun Keluar Tidak Boleh Kosong");
						return false
					}
                    //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_pendidikan_edit/",
                        //data: "nik="+nik+"&nama_sekolah="+nama_sekolah+"&masuk_sekolah="+masuk_sekolah+"&keluar_sekolah="+keluar_sekolah+"&nilai="+nilai+"&no_ijasah="+ijasah+"&gelar="+gelar+"&tgl_ijasah="+tglijasah+"&jenjang="+jenjang_sekolah+"&tglijasah="+tglijasah+"&jurusan="+jurusan_sekolah,
                        //cache: false,
                        //success: function()
                        //{ 
                        //}
                    //});
  

                    $("#table_pendidikan_nw").append("<tr  style='font-size: 11px; font-family: Calibri;height:30px'> <td  bgcolor='#FDB9BB' style='width:220px' >"+ nama_sekolah +"</td> <td bgcolor='#FDB9BB' style='text-align:center;width:100px'>"+jenjang_sekolah+"</td>  <td  bgcolor='#FDB9BB' style='width:300px'>"+ jurusan_sekolah +"</td><td bgcolor='#FDB9BB' style='text-align:center' style='width:100px'>"+masuk_sekolah+"</td> <td bgcolor='#FDB9BB' align='center' style='text-align:center;width:100px'>"+keluar_sekolah+" </td> <td bgcolor='#FDB9BB' align='center' style='text-align:center;width:300px'>"+ijasah+"</td> <td bgcolor='#FDB9BB' style='text-align:center;width:100px' align='center'>"+tglijasah+"</td> <td bgcolor='#FDB9BB' style='text-align:center;width:50px'>"+gelar+"</td> <td bgcolor='#FDB9BB' align='center' style='text-align:center;width:50px'>"+nilai+"</td> <td bgcolor='#FDB9BB' align='center'  style='color:FDB9BB'>A</td>  </tr>");   


                    $("input#txt_nilai_akhir").val(); 
                    $("input#txt_nama_pendidikan").val(''); 
                    $("input#txt_alamat_sekolah").val(''); 
                    $("#jenjang").val(''); 
                    $("input#txt_jurusan_pendidikan").val(''); 
                    $("input#txt_masuk_pendidikan").val(''); 
                    $("input#txt_keluar_pendidikan").val(''); 
                    $("input#txt_masuk_pendidikan").val(''); 
                    $("input#txt_no_ijasah").val(''); 
                    $("input#txt_tgl_ijasah").val('');
                    $("input#txtgelar").val('');
                    $("input#txt_nilai_akhir").val(''); 
                });	
	
	
                $('#btn_simpan_kursus').click(function(){
                    var nik = $("input#txtnik_hide").val(); 
                    var nama_kursus = $("input#txt_nama_kursus").val(); 
                    var alamat_kursus = $("input#txt_kursus_alamat").val(); 
                    var masuk_kursus = $("input#txt_masuk_kursus").val(); 
                    var keluar_kursus = $("input#txt_keluar_kursus").val(); 
                    var lembaga = $("input#txt_kursus_lembaga").val(); 
                    var txt_masuk_kursus = $("input#txt_keluar_kursus").val(); 
                    var txt_keluar_kursus = $("input#txt_keluar_kursus").val(); 		
                    var no_ijasah_kursus = $("input#txt_no_ijasah_kursus").val(); 
                    var tanggal_sertifikat = $("input#txt_nilai_akhir_kursus").val(); 	 
 					
					if(nama_kursus=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Nama Kursus Tidak Boleh Kosong");
						return false
					}
					if(lembaga=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Lembaga Kursus Tidak Boleh Kosong");
						return false
					}
					if(masuk_kursus=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Tahun Masuk Kursus Tidak Boleh Kosong");
						return false
					}
					if(keluar_kursus=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Tahun Keluar Kursus Tidak Boleh Kosong");
						return false
					}
					
	 
                    //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_kursus_edit/",
                        //data: "nik="+nik+"&nama_kursus="+nama_kursus+"&alamat_kursus="+alamat_kursus+"&masuk_kursus="+masuk_kursus+"&keluar_kursus="+keluar_kursus+"&lembaga="+lembaga+"&no_ijasah_kursus="+no_ijasah_kursus+"&tgl_sertifikat="+tanggal_sertifikat+"&masuk_kursus="+txt_masuk_kursus+"&keluar_kursus="+txt_keluar_kursus,
                        //cache: false,
                        //success: function()
                        //{ 
                        //}
                    //});
 
					
                    $("#table_kursus_nw").append("<tr> <td bgcolor='#FDB9BB' align='center' style='width:220px'>"+ nama_kursus +"</td> <td bgcolor='#FDB9BB' align='center' style='width:150px'>"+ lembaga +"</td> <td bgcolor='#FDB9BB' align='center' style='width:200px'>" + alamat_kursus  + "</td> <td bgcolor='#FDB9BB'  style='text-align:center;width:100px'>"+masuk_kursus+"</td>  <td bgcolor='#FDB9BB'  style='text-align:center;width:100px'>"+keluar_kursus+"</td> <td bgcolor='#FDB9BB' align='center' style='width:300px'>"+no_ijasah_kursus+"</td> <td  bgcolor='#FDB9BB'  style='text-align:center;width:100px'>"+ tanggal_sertifikat+"</td>  <td bgcolor='#FDB9BB' align='center'  style='color:FDB9BB' >A</td> </tr>"); 						
 
                    $("input#txt_nama_kursus").val(''); 
                    $("input#txt_kursus_alamat").val(''); 
                    $("input#txt_masuk_kursus").val(''); 
                    $("input#txt_keluar_kursus").val(''); 
                    $("input#txt_kursus_lembaga").val(''); 
                    $("input#txt_masuk_pendidikan").val(''); 
                    $("input#txt_no_ijasah_kursus").val(''); 
                    $("input#txt_nilai_akhir_kursus").val(''); 
	 
 
                });	
	
                $('#tambah_anak_btn').click(function(){
                    var nik = $("input#txtnik_hide").val(); 
                    var nama_anak = $("input#txtnama_anak").val(); 
                    var gender_anak = $("#gender").val(); 
                    var temp_lahir_anak = $("input#txttempat_lahir_anak").val(); 
                    var tgl_lahir_anak = $("input#tgl_lahir_anak").val(); 
                    var akte_kelahiran_anak = $("input#txt_akte_kelahiran_anak").val(); 
                    var status_anak = $("#txtstatus_anak").val(); 
                    var pendidikan_anak = $("#pendidikan_anak").val(); 
                    var keterangan_anak = $("input#txtketerangan_anak").val(); 
					if(nama_anak=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Nama Anak Tidak Boleh Kosong");
						return false
					}
					if(gender_anak=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Gender Anak Tidak Boleh Kosong");
						return false
					}
					if(temp_lahir_anak=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Tempat Lahir Anak Tidak Boleh Kosong");
						return false
					}
					if(tgl_lahir_anak=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Tanggal Lahir Anak Tidak Boleh Kosong");
						return false
					}
					if(status_anak=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Status Nikah Anak Tidak Boleh Kosong");
						return false
					}
					
                    //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_anak_edit/",
                        //data: "nik="+nik+"&nama_anak="+nama_anak+"&akte_lahir="+akte_kelahiran_anak+"&status_anak="+status_anak+"&pendidikan_anak="+pendidikan_anak+"&tgl_lahir="+tgl_lahir_anak+"&tmp_lahir="+temp_lahir_anak+"&gender_anak="+gender_anak+"&keterangan="+keterangan_anak,
                        //cache: false,
                        //success: function()
                        //{ 
                       //}
                    //});

 
					$("#table_anak_nw").append("<tr>   <td bgcolor='#FDB9BB' align='center' style='width:140px'>"+ nama_anak +"</td> <td bgcolor='#FDB9BB' align='center'  style='width:80px'>"+temp_lahir_anak+"</td> <td bgcolor='#FDB9BB' align='center' style='width:60px'>"+gender_anak+"</td>  <td bgcolor='#FDB9BB' align='center'  style='width:70px'>"+tgl_lahir_anak+"</td> <td bgcolor='#FDB9BB' align='center'  style='width:120px'>"+akte_kelahiran_anak+"</td> <td bgcolor='#FDB9BB' align='center'  style='width:140px'>"+ status_anak+"</td> <td bgcolor='#FDB9BB' align='center'>"+pendidikan_anak+" </td> <td bgcolor='#FDB9BB' align='center'>"+ keterangan_anak+"</td> <td bgcolor='#FDB9BB' style='color:FDB9BB' align='center'>A</td> </tr>");			
	
                    $("input#txtnama_anak").val(''); 
                    $("input#txttempat_lahir_anak").val(''); 
                    $("input#tgl_lahir_anak").val(''); 
                    $("input#txt_akte_kelahiran_anak").val(''); 
                    $("input#txtketerangan_anak").val(''); 
                    $("input#txt_akte_kelahiran_anak").val(''); 
                    $("input#txtketerangan_anak").val(''); 
					$("#pendidikan_anak").val('');
                });	
				
				
				 $('#btn_simpan_sebelum_jadi_pegawai').click(function(){
                     
					var nik = $("input#txtnik_hide").val(); 
                    var nama_perusahaan_jabatan = $("input#txt_nama_perusahaan_jabatan").val(); 
                    var nama_pekerjaan = $("input#txt_nama_pekerjaan").val(); 
                    var jabatan_terakhir_jabatan = $("input#txt_jabatan_terakhir_jabatan").val(); 
                    var masuk_jabatan = $("input#txt_masuk_jabatan").val(); 
                    var keluar_jabatan = $("input#txt_keluar_jabatan").val(); 
                    var gaji_terakhir_jabatan = $("input#txt_gaji_terakhir").val(); 
                    var alasan_keluar_jabatan = $("input#txt_alasan_keluar_jabatan").val(); 
                    var noid_sebelum_menjadi_pegawai = $("input#noid_sebelum_menjadi_pegawai").val(); 
  					if(nama_perusahaan_jabatan=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Nama Perusahaan Tidak Boleh Kosong");
						return false
					}
					if(nama_pekerjaan=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Nama Pekerjaan Tidak Boleh Kosong");
						return false
					}
					if(jabatan_terakhir_jabatan=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Jabatan Terakhir Tidak Boleh Kosong");
						return false
					}
					if(masuk_jabatan=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Tanggal Masuk Tidak Boleh Kosong");
						return false
					}
					if(keluar_jabatan=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Tanggal Keluar Tidak Boleh Kosong");
						return false
					}
                    //$.ajax({
                        //type: "POST",
                        //url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_karir_edit/",
                        //data: "nik="+nik+"&nama_perusahaan_jabatan="+nama_perusahaan_jabatan+"&nama_pekerjaan="+nama_pekerjaan+"&jabatan_terakhir_jabatan="+						jabatan_terakhir_jabatan+"&masuk_jabatan="+masuk_jabatan+"&keluar_jabatan="+keluar_jabatan+"&gaji_terakhir_jabatan="+gaji_terakhir_jabatan+"&alasan_keluar_jabatan="+alasan_keluar_jabatan,
                        //cache: false,
                        //success: function()
                        //{
                        //}
                    //});

   $("#table_sebelum_menjadi_pegawai_nw").append("<tr> <td  bgcolor='#FDB9BB' align='center' style='width:300px'>"+nama_perusahaan_jabatan+"</td> <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+nama_pekerjaan+"</td> <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+jabatan_terakhir_jabatan+"</td>  <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+masuk_jabatan+" </td> <td  bgcolor='#FDB9BB' align='center' style='width:160px'>"+keluar_jabatan+"</td> <td  bgcolor='#FDB9BB' style='width:100px' >"+gaji_terakhir_jabatan+"</td> <td  bgcolor='#FDB9BB' align='center' style='width:260px'>"+alasan_keluar_jabatan+"</td>   <td bgcolor='#FDB9BB' align='center'  style='color:FDB9BB' style='width:160px'>A</td></tr>");
 
					$('#txt_nama_perusahaan_jabatan').val('');
					$('#txt_nama_pekerjaan').val('');
					$('#txt_jabatan_terakhir_jabatan').val('');
					$('#txt_masuk_jabatan').val('');
					$('#txt_keluar_jabatan').val('');
					$('#txt_gaji_terakhir').val('');
					$('#txt_alasan_keluar_jabatan').val('');
				
				});
	
            });
        </script>

        <script type="text/javascript">
            function konfirmasi(){
			
			
				var nama=$("#txtnama_pegawai").val()
				var status_kawin=$("#select_status_kawin_pegawai").val()
				var select_jenis_kelamin_pegawai=$("#select_jenis_kelamin_pegawai").val()
				var nik =$("#txtnik_hide").val();    
				var select_pangkat=$("#select_pangkat").val()
				var select_lev=$("#select_lev").val()
				var grup_roles=$("#grup_roles").val()
				var txt_masa_jabat_1=$("#grup_roles").val()
				var txt_masa_jabat_2=$("#txt_masa_jabat_2").val()
				var txt_tgl_lahir=$("#txt_tgl_lahir").val()
					if(nama=='')
					{
						
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Nama Tidak Boleh Kosong");
						return false
					}
					
					if(status_kawin=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Status Kawin Boleh Kosong");
						return false
					}
					if(select_jenis_kelamin_pegawai=='')
					{
						$('#dialog-alert').dialog('open');
						$('#message-alert').html("Jenis Kelamin Boleh Kosong");
						return false
					}
					 
					 
				 
				 
                $('#dialog-simpan').dialog('open');
                return false;
            }
	
            function simpanKekayaan(){
                $(document).ready(function(){
                    var periode=$('#periode_1').val();
                    var nama=$('#nama_detail').val();
                    var nik=$('#nik').val();
			
                    $.ajax({
                        url:'<?php  echo base_url(); ?>treasury/treasury_controller/saveKekayaanPegawai',
                        type:'POST',
                        data: "periode="+periode+"&nama_treasury="+nama+"&nik="+nik,
                        cache: false,
                        dataType: "json",
                        success:function(data)
                        {
                            if(data.status==1){
                                alert(data.pesan);
                                $("#tblFormKekayaan").append("<tr> <td  bgcolor='#FDB9BB' align='center'>"+ periode +"</td> <td  bgcolor='#FDB9BB' align='center'>" + nama  + "</td></tr>");
	
                            }else{
					
                            }
                        } 
                    });
                });
            }
	
            function editSaja(anak_id){
                //alert('test');
                //return false;
                $('#dialog-edit-anak').dialog('open');
                var st1='';
                var st2='';
                $(document).ready(function(){
                    $.ajax({
                        url:'<?php  echo base_url(); ?>master_pegawai_controller/master_pegawai_controller/load_edit_anak/'+anak_id,
                        type:'GET',
                        dataType: "json",
                        success:function(data)
                        {
                            if(data.status=='BK'){
                                st1='selected="selected"';
                            }
				
                            if(data.status=='K'){
                                st2='selected="selected"';
                            }
				
                            $('#select_status_anak_2').each(function(){
                                $tds = $(this).find('option');
                                alert(tds);
                            });
							var  $data_pend= $.trim(data.pendidikan);
							
                            $("input#noid_anak").val(data.anak_id); 
                            $("input#txtnama_anak2").val(data.nama); 
                            $("input#txttempat_lahir_anak2").val(data.tmpt_lahir); 
                            $("input#tgl_lahir_anak2").val(data.tgl_lahir); 
                            $("#select_gender_anak_2").val(data.gender); 
                            $("input#txt_akte_kelahiran_anak2").val(data.akte);				
                            $("#select_status_anak_2").val('');
							$("#select_pendidikan_anak2").val($data_pend); 
                            $("#txtketerangan_anak2").val(data.keterangan);  
                            //$("#select_status_anak_2").append("<option></option><option value='K' >KAWIN</option> " +
                            //"<option value='BK' selected='selected'>BELUM KAWIN</option>");
				
				
                            
                            //$(this).parent().fadeOut("slow");
				
				
                            var top = ($(window).height() - $($("#table_anak_2")).outerHeight()) / 5;
                            var left = ($(window).width() - $($("#table_anak_2")).outerWidth()) / 3.8;
                            $("#table_anak_2").css({position:'absolute', margin:0, top: (top > 0 ? top : 0)+'px', left: (left > 0 ? left : 0)+'px'});
                            $("#table_anak_2").css({opacity:'100'});
                            <!-- $('.overlay').fadeIn(); -->
                            $("#table_anak_2").css({"width":"600px"});
                            $('#table_anak_2').fadeIn("slow");
		
                        } 
                    });
                });
	
	
            }
	
            function editPendidikan(sekolah_id){
                //alert('test');
                //return false;
                $('#dialog-edit-pendidikan').dialog('open');	
                var st1='';
                var st2='';
                $(document).ready(function(){
                    $.ajax({
                        url:'<?php  echo base_url(); ?>pegawai/load_edit_pendidikan/'+sekolah_id,
                        type:'GET',
                        dataType: "json",
                        success:function(data)
                        {
				
                            $("input#noid_pendidikan").val(data.sekolah_id); 
                            $("input#txt_nama_pendidikan2").val(data.nama_sekolah); 
                            $("#jenjang2").val(data.jenjang); 
                            $("input#txt_masuk_pendidikan2").val(data.tahun_masuk);
                            $("input#txt_keluar_pendidikan2").val(data.tahun_keluar);
                            $("input#txt_no_ijasah2").val(data.no_ijazah); 
                            $("input#txt_tgl_ijasah2").val(data.tanggal_ijazah); 
                            $("input#txtgelar2").val(data.gelar); 
                            $("input#txt_nilai_akhir2").val(data.nilai);  
                            $("input#txt_jurusan_pendidikan2").val(data.jurusan);  
				 
				 
                            var top = ($(window).height() - $($("#table_pendidikan_2")).height()) / 5;
                            var left = ($(window).width() - $($("#table_pendidikan_2")).height()) / 3.8;
                            $("#table_pendidikan_2").css({position:'absolute', margin:0, top: (top > 0 ? top : 0)+'px', left: (left > 0 ? left : 0)+'px'});
                            $("#table_pendidikan_2").css({opacity:'100'});
                            <!-- $('.overlay').fadeIn(); -->
                            $("#table_pendidikan_2").css({"width":"600px"});
                            $('#table_pendidikan_2').fadeIn("slow");
	
		
                        } 
                    });
                });
	
	
            }
	
            function editKursus(kursus_id){
                //alert('test');
                //return false;
                $('#dialog-edit-pelatihan').dialog('open');
                var st1='';
                var st2='';
                $(document).ready(function(){
                    $.ajax({
                        url:'<?php  echo base_url(); ?>pegawai/load_edit_kursus/'+kursus_id,
                        type:'GET',
                        dataType: "json",
                        success:function(data)
                        {
				
                            $("input#noid_kursus").val(data.kursus_id); 
                            $("input#txt_nama_kursus2").val(data.nama_kursus); 
                            $("input#txt_kursus_lembaga2").val(data.lembaga); 
                            $("input#txt_kursus_alamat2").val(data.alamat); 
                            $("input#txt_masuk_kursus2").val(data.tanggal_masuk); 
                            $("input#txt_keluar_kursus2").val(data.tanggal_keluar);
                            $("input#txt_no_ijasah_kursus2").val(data.no_sertifikat);  
                            $("input#txt_nilai_akhir_kursus2").val(data.tanggal_sertifikat);
				
                            var top = ($(window).height() - $($("#table_kursus_2")).outerHeight()) / 5;
                            var left = ($(window).width() - $($("#table_kursus_2")).outerWidth()) / 3.8;
                            $("#table_kursus_2").css({position:'absolute', margin:0, top: (top > 0 ? top : 0)+'px', left: (left > 0 ? left : 0)+'px'});
                            $("#table_kursus_2").css({opacity:'100'});
                            <!-- $('.overlay').fadeIn(); -->
                            $("#table_kursus_2").css({"width":"600px"});
                            $('#table_kursus_2').fadeIn("slow");
	
		
                        } 
                    });
                });
	
	
            }
	
            function editKarir(karir_id){
                //alert('test');
                //return false;
				$('#dialog-edit-karir').dialog('open');
                var st1='';
                var st2='';
                $(document).ready(function(){
                    $.ajax({
                        url:'<?php  echo base_url(); ?>pegawai/load_edit_karir/'+karir_id,
                        type:'GET',
                        dataType: "json",
                        success:function(data) {
				
                            $("input#noid_sebelum_menjadi_pegawai").val(data.karir_id); 
                            $("input#txt_nama_perusahaan_jabatan2").val(data.nama_perusahaan); 
                            $("input#txt_nama_pekerjaan2").val(data.nama_pekerjaan); 
                            $("input#txt_jabatan_terakhir_jabatan2").val(data.jabatan_terakhir); 
                            $("input#txt_masuk_jabatan2").val(data.tanggal_masuk); 
                            $("input#txt_keluar_jabatan2").val(data.tanggal_keluar);
                            $("input#txt_gaji_terakhir2").val(data.gaji);  
                            $("input#txt_alasan_keluar_jabatan2").val(data.alasan_keluar); 
				
                            var top = ($(window).height() - $($("#table_sebelum_jadi_pegawai_2")).outerHeight()) / 5;
                            var left = ($(window).width() - $($("#table_sebelum_jadi_pegawai_2")).outerWidth()) / 3.8;
                            $("#table_sebelum_jadi_pegawai_2").css({position:'absolute', margin:0, top: (top > 0 ? top : 0)+'px', left: (left > 0 ? left : 0)+'px'});
                            $("#table_sebelum_jadi_pegawai_2").css({opacity:'100'});
                            <!-- $('.overlay').fadeIn(); -->
                            $("#table_sebelum_jadi_pegawai_2").css({"width":"600px"});
                            $('#table_sebelum_jadi_pegawai_2').fadeIn("slow");
	
		
                        } 
                    });
                });
            }
		
            function editKompetensi(id_kompetensi)
            {
  
                $(document).ready(function(){
				 
				
				
                    $.ajax({
                        url:'<?php  echo base_url(); ?>pegawai/load_edit_kompetensi/'+id_kompetensi,
                        type:'GET',
                        dataType: "json",
                        success:function(data)
                        {
				
                            $("#kompetensi_lama").val(data.nama_kompetensi); 
                            $("input#nama_kompetensi_2").val(data.nama_kompetensi); 
                            $("input#id_kompetensi_2").val(data.id); 
				 
					 
				
                            $('.overlay').fadeIn();
                            var top = ($(window).height() - $($("#table_kompetensi2")).outerHeight()) / 5;
                            var left = ($(window).width() - $($("#table_kompetensi2")).outerWidth()) / 1.8;
                            $("#table_kompetensi2").css({position:'absolute', margin:0, top: (top > 0 ? top : 0)+'px', left: (left > 0 ? left : 0)+'px'});
                            $("#table_kompetensi2").css({opacity:'100'});
                            <!-- $('.overlay').fadeIn(); -->
                            $("#table_kompetensi2").css({"width":"600px"});
                            $('#table_kompetensi2').fadeIn("slow");	
			
		
                        } 
                    });
                });
 
 
            }
			
			function disabled_user()
			{
						
			 var $nik = $("input#txtnik_hide").val();
	 
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/pegawai/disabled_user/",
                        data: "nik="+$nik,
                        cache: false,
                        success: function()
                        {
                        }
                    });	
			}
        </script> 

        <script>
            $(function() {
                $('#info_istri').show();
                $('#istri_link').attr('class','active');
                $('#ortu_link').attr('class','active2');
                $('#mertua_link').attr('class','active2');
                $('#anak_link').attr('class','active2');
		
                $('#info_pendidikan').show();
                $('#info_tambah_pendidikan').show();
                $('#pendidikan_link').attr('class','active');
                $('#pelatihan_link').attr('class','active2');
		
                $('#info_pengalaman').show();
                $('#pengalaman_link').attr('class','active');
                $('#mutasi_link').attr('class','active2');
		
                $('#info_penghargaan').show();
                $('#penghargaan_link').attr('class','active');
                $('#hukuman1_link').attr('class','active2');
                $('#hukuman2_link').attr('class','active2');
		
                $('#info_keterangan').show();
                $('#keterangan_link').attr('class','active');
                $('#keahlian_link').attr('class','active2');
		
                $( "#tabs" ).tabs();
            });
            $(function() {	
                $( "#tabs_2" ).tabs();
            });
	
            function showInfo(id_nya,id2,id3,id4,cur_id){
                $('#istri_link').attr('class','active2');
                $('#ortu_link').attr('class','active2');
                $('#mertua_link').attr('class','active2');
                $('#anak_link').attr('class','active2');
                $('#info_tambah_anak').hide();
		
                $('#'+id_nya).show();
                if(id_nya=='info_anak'){
                    $('#info_tambah_anak').show();
		
                }
                $('#'+id2).hide();
                $('#'+id3).hide();
                $('#'+id4).hide();
				$('#full_edit_anak').hide();
                $('#'+cur_id).attr('class','active');
		
		
            }
	
            function showPendidikan(id_nya,cur_id){
                $('#pendidikan_link').attr('class','active2');
                $('#pelatihan_link').attr('class','active2');
                $('#info_tambah_pendidikan').hide();
                $('#info_tambah_pelatihan').hide();
                $('#info_pendidikan').hide();
                $('#info_pelatihan').hide();		
		
		
                $('#'+id_nya).show();
                if(id_nya=='info_pendidikan'){
                    $('#info_tambah_pendidikan').show();
                }
                else{
                    $('#info_tambah_pelatihan').show();
                }
                $('#'+cur_id).attr('class','active');
		
		
            }
            function showKarir(id_nya,cur_id){
                $('#pengalaman_link').attr('class','active2');
                $('#mutasi_link').attr('class','active2');
                $('#info_pengalaman').hide();
                $('#info_mutasi').hide();
                $('#'+id_nya).show();
                $('#'+cur_id).attr('class','active');
		
		
            }
	
            function showRecording(id_nya,cur_id){
                $('#penghargaan_link').attr('class','active2');
                $('#hukuman1_link').attr('class','active2');
                $('#hukuman2_link').attr('class','active2');
		
                $('#info_penghargaan').hide();
                $('#info_hukuman1').hide();
                $('#info_hukuman2').hide();
		
                $('#'+id_nya).show();
                $('#'+cur_id).attr('class','active');
		
		
            }
            function showKeterangan(id_nya,cur_id){
                $('#keterangan_link').attr('class','active2');
                $('#keahlian_link').attr('class','active2');
                $('#info_keterangan').hide();
                $('#info_keahlian').hide();
                $('#'+id_nya).show();
                $('#'+cur_id).attr('class','active');
		
		
            }
			function showIstri()
			{
			   $("#info_istri").show();
			   $("#info_ortu").hide();
			   $("#info_mertua").hide();
			   $("#info_anak").hide();
		   } 
        </script>

        <script type="text/javascript">
	
            $(function() {
                $(".hashdatepicker").datepicker({
                    changeMonth: true,
                    changeYear: true
                });
		
              		
                $(".hashdatepicker" ).change(function() {
                    $( ".hashdatepicker" ).datepicker( "option", "dateFormat","dd-mm-yy" );
                });
		
		 
            });
		 
            $( "#txt_prov_pegawai" ).combobox();
            $( "#toggle" ).click(function() {
                $( "#txt_prov_pegawai" ).toggle();
            });

            $( "#txt_kab_or_kota_pegawai" ).combobox();
            $( "#toggle" ).click(function() {
                $( "#txt_kab_or_kota_pegawai" ).toggle();
            });
		 
	
        </script>
        <!-- <script>
        var auto_refresh = setInterval(
        function()
        {
        $('#table_grid_tampung').fadeOut('slow').('').fadeIn("slow");
        }, 200);
        </script>-->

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
        <script type="text/javascript">
            $(document).ready(function(){
	 
	
                CI_ROOT = "<?php  echo base_url() ?>";
                $( "#tabs" ).tabs();
                <!--------- HIDE FIRTS ROW ----------> 
                
 
                <!-----------------------------------> 
	
	
               
	
                 
         
                <!---------------------------------------------- KOMPETENSI ADD  --------------------------------------!> 
                $('#btn_kompetensi').click(function(){	
                    var nik = $("input#txtnik_hide").val(); 
                    var j_kompetensi_2 = $("select#j_kompetensi").val(); 
                    var nama_kompetensi_2 = $("#nama_kompetensi").val(); 
                    var x_nama_kompetensi_2 = $("#j_kompetensi option:selected").text();
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/pegawai/insert_kompetensi_pelatihan/",
                        data: "nik="+nik+"&nama_kompetensi="+nama_kompetensi_2+"&j_kompetensi="+j_kompetensi_2+"&id="+id_kompetensi_2,
                        cache: false,
                        success: function()
                        { 
                            alert('Sukses Update Data');
                        }
                    });
 			
                    $("#table_kompetensi").append("<tr> <td bgcolor='#FDB9BB' align='center'>"+ nik +"</td> <td bgcolor='#FDB9BB' align='center'> Pelatihan </td> <td bgcolor='#FDB9BB' align='center'> " + x_nama_kompetensi_2  + "</td>  <td bgcolor='#FDB9BB' align='center'> </td> </tr>");
	
 
                    $("input#j_kompetensi_2").val(''); 
                    $("input#nama_kompetensi").val(''); 
 
                });	
	
                <!---------------------------------------------- KOMPETENSI EDIT  --------------------------------------!> 
                $('#btn_kompetensi_2').click(function(){	
                    var nik = $("input#txtnik_hide").val(); 
                    var j_kompetensi_2 = $("select#j_kompetensi_2").val(); 
                    var nama_kompetensi_2 = $("#nama_kompetensi_2").val(); 
                    var id_kompetensi_2 = $("input#id_kompetensi_2").val(); 
                    var x_nama_kompetensi_2 = $("#j_kompetensi_2 option:selected").text();
	  
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/pegawai/update_kompetensi_pelatihan/",
                        data: "nik="+nik+"&nama_kompetensi="+nama_kompetensi_2+"&j_kompetensi="+j_kompetensi_2+"&id="+id_kompetensi_2,
                        cache: false,
                        success: function()
                        { 
                            alert('Sukses Update Data');
                            close_windows();
                            $('#table_kompetensi2').fadeIn("slow");	
                        }
                    });
 
                    $("#table_kompetensi").append("<tr> <td bgcolor='#FDB9BB' align='center'>"+ nik +"</td> <td bgcolor='#FDB9BB' align='center'> Pelatihan </td> <td bgcolor='#FDB9BB' align='center'> " + x_nama_kompetensi_2  + "</td>  <td bgcolor='#FDB9BB' align='center'> </td> </tr>");

 
                    $("input#j_kompetensi_2").val(''); 
                    $("input#nama_kompetensi").val(''); 
 
                });	
                <!---------------------------------------------- KOMPETENSI HAPUS  --------------------------------------!> 
                $('#btn_kompetensi_3').click(function(){	
                    var nik = $("input#txtnik_hide").val(); 
                    var j_kompetensi_2 = $("select#j_kompetensi_2").val(); 
                    var nama_kompetensi_2 = $("#nama_kompetensi_2").val(); 
                    var id_kompetensi_2 = $("input#id_kompetensi_2").val(); 
                    var x_nama_kompetensi_2 = $("#kompetensi_lama").val();
	  
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/pegawai/delete_kompetensi/",
                        data: "nik="+nik+"&nama_kompetensi="+nama_kompetensi_2+"&j_kompetensi="+j_kompetensi_2+"&id="+id_kompetensi_2,
                        cache: false,
                        success: function()
                        { 
                            alert('Sukses Update Data');
                            close_windows();
                            $('#table_kompetensi2').fadeIn("slow");	
                        }
                    });
                    $("#table_kompetensi").append("<tr> <td bgcolor='#FDB9BB' align='center'>"+ nik +"</td> <td bgcolor='#FDB9BB' align='center'> Pelatihan </td> <td bgcolor='#FDB9BB' align='center'> " + x_nama_kompetensi_2  + "</td>  <td bgcolor='#FDB9BB' align='center'> </td> </tr>");


 
                    $("input#j_kompetensi_2").val(''); 
                    $("#nama_kompetensi").val(''); 
 
                });	
	 	 
            

               
 });	

                
                
        </script>
        
        <script type="text/javascript">
            $('document').ready(function(){
	  
                $("#info_istri").show();
                $("#info_ortu").hide();
                $("#info_mertua").hide();
                $("#info_anak").hide();
		 
                $("#info_pendidikan").show();
                $("#info_pelatihan").hide();
                $("#info_keterangan").hide();
                $("#info_keahlian").hide();
		
		
                $("#info_pengalaman").show();
                $("#info_mutasi").hide();
                $("#inf_pangkat").hide();
                $("#info_penghargaan").hide();
                $("#info_hukuman1").hide();
                $("#info_hukuman2").hide();
	  	
                $("#info_tambah_anak").hide();
                $("#info_tambah_pelatihan").hide();
	   	
	  
            });
        </script>
<script>
	$(function() {
		$("#dialog-alert").dialog({
			bgiframe: true,
			autoOpen: false,
			height:190,
			width :420,
			modal: true,
			buttons: {
				"Ok": function() {
		 		$( this ).dialog( "close" );
				}
			}
		});
});
	</script> 
		<script type="text/javascript">
	$(function() { 
		//$("#dialog").css({'display': 'none'});
		$("#Approve").click( function (){
			$('#dialog-sukses').dialog('open');
		});
		var base_path='<?php  echo base_url();?>';
		$("#dialog-sukses").dialog({
			bgiframe: true,
			autoOpen: false,
			height:190,
			width :420,
			modal: true,
			buttons: {
				"Ok": function() {		
					window.location.href = "<?php  echo base_url()."pegawai/index" ?>";
					$( this ).dialog( "close" );
				}
			 
			}
		});
	});
	</script>
	  <script type="text/javascript">
	  <!-- Validasi Tanggal -->
           function val_tambah_date_kursus()
		   {
		     	    var txt_masuk_kursus = $("#txt_masuk_kursus").val();
                    var txt_keluar_kursus = $("#txt_keluar_kursus").val(); 
                    if(txt_masuk_kursus > txt_keluar_kursus)
                        {
                            $('#dialog-alert').dialog('open');
							$('#message-alert').html("Tanggal Masuk Kursus Tidak Boleh <p> Lebih Kecil Dari Tanggal Keluar Kursus"); 
                        }
                   	if(txt_masuk_kursus=='')
                        {
                            $('#dialog-alert').dialog('open');
							$('#message-alert').html("Tahun Masuk Tidak Boleh Kosong"); 
                        } 		  
		   }
		   
		    function val_tambah_date_pendidikan()
		   {

		     	    var txt_masuk_pendidikan = $("#txt_masuk_pendidikan").val();
                    var txt_keluar_pendidikan = $("#txt_keluar_pendidikan").val(); 
					 
					masuk = parseInt(txt_masuk_pendidikan);
					keluar = parseInt(txt_keluar_pendidikan);
					 
					if(keluar < masuk)
                        {
                            $('#dialog-alert').dialog('open');
							$('#message-alert').html("Tanggal Masuk  Tidak Boleh <p> Lebih Kecil Dari Tanggal Keluar "); 
                        }
                     
		   }
        </script>
		<script type="text/javascript">
		function showPendidikanChild(){		  
		  var hn = '<?php echo base_url() ?>';
		  var nik=$('#txtnik').val();
	   	  $.post(hn+'pegawai/load_child_edit_pendidikan', {nik: nik}, function(data) {
		  $("#info_pendidikan").html(data); 
		  $("#info_pendidikan").show(); 
		  $("#info_tambah_pendidikan").show();
		  $("#info_pelatihan").hide();
		  $("#info_tambah_pelatihan").hide();
		  $("#full_edit_pendidikan").show();
		 
		  });
		  
		}
		function showKarir(){
		  
		  var hn = '<?php echo base_url() ?>';
		  var nik=$('#txtnik').val();
	   	  $.post(hn+'/pegawai/load_child_edit_pengalaman', {nik: nik}, function(data) {
		  $("#info_pengalaman").html(data); 
		  $("#info_pengalaman").show();
     	  });
		    hide_some_td_table();
		}
		function showPelatihan(){
		  
		  var hn = '<?php echo base_url() ?>';
		  var nik=$('#txtnik').val();
	   	  $.post(hn+'pegawai/load_child_edit_pelatihan', {nik: nik}, function(data) {
		  $("#info_pelatihan").html(data); 
		  $("#info_pelatihan").show();
		  $("#full_edit_pendidikan").hide();
		  $("#info_tambah_pelatihan").show();
     	  $("#info_pendidikan").hide();
		  $("#info_tambah_pendidikan").hide();
		  $("#full_edit_pelatihan").show();
		  });
		}
		function showAnak(){
		  
		  var hn = '<?php echo base_url() ?>';
		  var nik=$('#txtnik').val();
	   	  $.post(hn+'/pegawai/load_child_edit_anak', {nik: nik}, function(data) {
		  $("#info_anak").html(data); 
		  $("#info_anak").show();	 
		  $("#info_tambah_anak").show();
		  $("#full_edit_anak").show();		  	 
		  $("#info_istri").hide();	 
	 	  $("#info_ortu").hide();	 
	 	  $("#info_mertua").hide();	 
		});
 		}
		</script>
 
    
<div class="row-fluid">
			<div class="span12">
			    <div class="well green2">
				<div class="well-header">
				    <h5>UBAH DATA PROFIL PEGAWAI</h5>
				</div>
				
    <script type="text/javascript">
        CI_ROOT = "<?php  base_url() ?>";
    </script>
	<div id="dialog-sukses" title="Sukses Menyimpan Data">
		Data Berhasil Disimpan
        <p style="font-size:12px">&nbsp; </p>
	</div>
	<div id="dialog-simpan" title="Konfirmasi Penyimpanan Data">
		Anda ingin  <b>Meyimpan</b> data Pegawai Ini.... 
   		<p style="font-size:12px">&nbsp; </p>
	</div>
	<div id="dialog-alert" title="Pesan Kesalahan">
		<label id="message-alert"></label>
  <p style="font-size:12px">&nbsp; </p>
</div>
  	 <?php 
if (empty ($data_pegawai)) {
	echo "Tidak ada data";
	 
}
else 
{
?>
<?php  
$d=base_url(); 
$no = 1;
foreach($data_pegawai as $data): 
$nik_q=$data->mynik;
?>
            <form id="form_master_utama" name="form_master_utama" method="post" action="<?php  $d = base_url();
        echo base_url()."pegawai/edit_employee" ?>"> 
                <p> 
                <div class="demo">
                    <div id="tabs">
                        <ul>
                            <li><a href="#tabs-1">Data Pokok Pegawai</a></li>
                            <li><a href="#tabs-2" onClick="return showIstri()">Keluarga</a></li>
                            <li><a href="#tabs-3" onClick="return showPendidikanChild()">Pendidikan</a></li>
                            <li><a href="#tabs-4" onClick=" return showKarir()">Karir</a></li>
                           
                        </ul>

                        <div id="tabs-1">
                            <p> <div id="table_grid_tampung">
                                <table data-filter="#filter" class="table  filter_table">
                                    <tr>
                                        <th colspan="9">Data Pokok Pegawai</th>
                                    </tr>
                                    <tr>
                                        <td  width="140"><p>Nama Lengkap </p>
                                            <p>Tanpa Gelar  </p></td>
                                        <td >:</td>
                                      <td > 
                                            <input name="txtnama_pegawai" type="text" id="txtnama_pegawai" value="<?php  echo $data->nama ?>" />
                                            <span class="style7">Harus Diisi</span> </td>
                                        <td >Nip</td>
                                        <td >:</td>
                                        <td >

                                            <input name="txtnik" type="text" id="txtnik" disabled="disabled" value="<?php  echo $data->mynik ?>" />
                                            <input readonly name="txtnik_hide" type="hidden" id="txtnik_hide"  value="<?php  echo $data->mynik ?>" />	  </td>
                                        <td><label>
                                                <input readonly type="hidden" name="txtnoid" value="<?php  ?>"/>
                                            </label></td>
                                    </tr>
                                    <tr>
                                        <td>Gelar Depan </td>
                                        <td>:</td>
                                        <td><input name="txt_gelar_depan" type="text" id="txt_gelar_depan" value="<?php  echo $data->g_depan ?>" /></td>
                                        <td>Gelar Belakang </td>
                                        <td>:</td>
                                        <td><input name="txt_gelar_belakang_pegawai" type="text" id="txt_gelar_belakang_pegawai" value="<?php  echo $data->g_belakang ?>" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tempat Lahir </td>
                                        <td>:</td>
                                        <td><input name="txt_tmp_lahir" type="text" id="txt_tmp_lahir" value="<?php  echo $data->tmp_lahir ?>" /></td>
                                        <td>Tanggal Lahir  </td>
                                        <td>:</td>
                                        <td>
                                            <input class="hashdatepicker" name="txt_tgl_lahir" type="text" id="txt_tgl_lahir" value="<?php  echo $data->tgl_lahir; ?>" /></td>
                                        <td>mm-dd-yy</td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Kelamin </td>
                                        <td>:</td>
                                      <td> 
                                            <select name="select_jenis_kelamin_pegawai" id="select_jenis_kelamin_pegawai">
                                                <option value="">Pilih Jenis Kelamin</option>
                                                <option value="Perempuan" <?php  echo $data->gender == 'Perempuan' ? 'selected="selected"' : ''; ?> >Perempuan</option>
                                                <option value="Laki-laki" <?php  echo $data->gender == 'Laki-laki' ? 'selected="selected"' : ''; ?>>Laki-laki</option>
                                            </select>
                                            <span class="style7">Harus Diisi</span> </td>
                                        <td>Status Kawin </td>
                                        <td>:      
                                      <td><select name="select_status_kawin_pegawai" id="select_status_kawin_pegawai">

                                                <option value="">Pilih Status Pernikahan</option>
                                                <option value="K" <?php  echo $data->status_kawin == 'Kawin' ? 'selected="selected"' : ''; ?>>Kawin</option>
                                                <option value="BK" <?php  echo $data->status_kawin == 'Belum Kawin' ? 'selected="selected"' : ''; ?>>Belum Kawin</option>
                                                <option value="J" <?php  echo $data->status_kawin == 'Janda' ? 'selected="selected"' : ''; ?>>Janda</option>
                                                <option value="D" <?php  echo $data->status_kawin == 'Duda' ? 'selected="selected"' : ''; ?>>Duda</option>

                                            </select> 
                                          <span class="style7">Harus Diisi</span>
                                        <td>&nbsp;</td>
                                        <td width="1">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Agama</td>
                                        <td>:</td>
                                        <td><select name="agama_pagawai" id="agama_pagawai">
                                                <option value="">Pilih Agama</option>
                                                <option value="Islam" <?php  echo $data->agama == 'Islam' ? 'selected="selected"' : ''; ?> >Islam</option>
                                                <option value="Kristen Katolik" <?php  echo $data->agama == 'Kristen Katolik' ? 'selected="selected"' : ''; ?>>Kristen Katolik</option>
                                                <option value="Kristen Protestan" <?php  echo $data->agama == 'Kristen Protestan' ? 'selected="selected"' : ''; ?>>Kristen Protestan</option>
                                                <option value="Hindu" <?php  echo $data->agama == 'Hindu' ? 'selected="selected"' : ''; ?>>Hindu</option>
                                                <option value="Budha" <?php  echo $data->agama == 'Budha' ? 'selected="selected"' : ''; ?>>Budha</option>
                                                <option value="Konghuchu" <?php  echo $data->agama == 'Konghuchu' ? 'selected="selected"' : ''; ?>>Konghuchu</option>
                                            </select></td>
                                        <td>Suku Marga </td>
                                        <td>:</td>
                                        <td><input name="txt_suku_marga_pegawai" type="text" id="txt_suku_marga_pegawai"  value="<?php  echo $data->suku ?>"/></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Nomor Rekening Pegawai </td>
                                        <td>:</td>
                                        <td><input name="no_rek_peg" type="text" id="no_rek_peg" value="<?php  echo $data->rekening ?>" /></td>
                                        <td>Kebangsaan</td>
                                        <td>:</td>
                                        <td><select name="txt_kebangsaan" id="txt_kebangsaan">
                                                <option value=""></option>
                                                <option value="WNI" <?php  echo $data->kebangsaan == 'WNI' ? 'selected="selected"' : ''; ?> >WNI</option>
                                                <option value="WNA" <?php  echo $data->kebangsaan == 'WNA' ? 'selected="selected"' : ''; ?>>WNA</option>
                                            </select></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                </table>	
                            </div>
                            <div id="table_grid_tampung">
                                <table data-filter="#filter" class="table  filter_table">
                                    <th colspan="9">Alamat Tinggal </th>
                                    </tr>
                                    <tr>
                                        <td width="131" >Nama Jalan </td>
                                        <td width="3">:</td>
                                        <td width="144"><input name="txt_alamat_pegawai" type="text" id="txt_alamat_pegawai"  value="<?php  echo $data->alamat ?>"/></td>
                                        <td width="74">&nbsp;</td>
                                        <td width="108">Rt/Rw</td>
                                        <td width="3">:</td>
                                        <td width="316"><input name="txt_rtrw_pegawai" type="text" id="txt_rtrw_pegawai"    value="<?php  echo $data->rtrw ?>"/></td>
                                    </tr>
                                    <tr>
                                        <td>Desa/Kelurahan</td>
                                        <td>:</td>
                                        <td ><input name="txt_desa_kelurahan_pegawai" type="text" id="txt_desa_kelurahan_pegawai"   value="<?php  echo $data->kelurahan ?>" /></td>
                                        <td>&nbsp;</td>
                                        <td>Kecamatan</td>
                                        <td>:</td>
                                        <td><input name="txt_kecamatan" type="text" id="txt_kecamatan"  value="<?php  echo $data->kecamatan ?>" /></td>
                                    </tr>
                                    <tr>
                                        <td>Kab/Kota</td>


                                        <td>:</td>
                                        <td>
                                            <select id="txt_kab_or_kota_pegawai" name="txt_kab_or_kota_pegawai">
                                                <option><?php  echo $data->kota ?></option>
                                                <?php 
                                                if (empty($kota)) {
                                                    
                                                } else {
                                                    foreach ($kota as $datap):
                                                        ?>
                                                        <option> <?php  echo $datap->nama_kota ?> </option>
                                                        <?php 
                                                    endforeach;
                                                }
                                                ?>
                                            </select>	 </td>
                                        <td>&nbsp;</td>
                                        <td>Kode Pos </td>
                                        <td>:</td>
                                        <td><input name="txt_kode_pos" type="text" id="txt_kode_pos" value="<?php  echo $data->kd_pos ?>"/></td>
                                    </tr>
                                    <tr>
                                        <td>Provinsi</td>
                                        <td>:</td>
                                        <td>
                                            <select id="txt_prov_pegawai" name="txt_prov_pegawai">
                                                <option><?php  echo $data->propinsi ?></option>
                                                <?php 
                                                if (empty($propinsi)) {
                                                    
                                                } else {
                                                    foreach ($propinsi as $datax):
                                                        ?>
                                                        <option> <?php  echo $datax->nama_propinsi ?> </option>
                                                        <?php 
                                                    endforeach;
                                                }
                                                ?>
                                            </select>	  </td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Telepon</td>
                                        <td>:</td>
                                        <td><input name="txt_telf_pegawai" type="text" id="txt_telf_pegawai" value="<?php  echo $data->telpon ?>"/></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Hp</td>
                                        <td>:</td>
                                        <td><input name="txt_hp_pegawai" type="text" id="txt_hp_pegawai" value="<?php  echo $data->mobile ?>"/></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Email</td>
                                        <td>:</td>
                                        <td><input name="txtemail" type="text" id="txtemail" value="<?php  echo $data->email ?>" /></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </table>
                            </div>
                            <div id="table_grid_tampung">
								<table data-filter="#filter" class="table  filter_table">
                                    <tr>
                                        <th colspan="6">History Pegawai </th>
                                    </tr>
                                    <tr>
                                        <td width="116">Tanggal Masuk </td>
                                        <td width="3">:</td>
                                        <td width="146">
                                            <input class="hashdatepicker" readonly name="txt_tgl_masuk_pegawai" type="text" id="txt_tgl_masuk_pegawai" value="<?php 
                                        $status = $data->tgl_masuk;
                                        if ($status == '01-01-1900') {
                                            echo'';
                                        } else {

                                            echo $data->tgl_masuk;
                                        }
                                                ?>"/>	   </td>
                                        <td width="132">&nbsp;</td>
                                        <td width="132">&nbsp;</td>
                                        <td width="132">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal  Capeg </td>
                                        <td>:</td>
                                        <td><input class="hashdatepicker" readonly name="txt_tgl_capeg" type="text" id="txt_tgl_capeg" value="<?php 
                                           $status = $data->tgl_capeg;
                                           if ($status == '01-01-1900') {
                                               echo'';
                                           } else {

                                               echo $data->tgl_capeg;
                                           }
                                                ?>" /></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Pegawai </td>
                                        <td>:</td>
                                        <td>
                                            <select name="status_kerja_pegawai" id="status_kerja_pegawai">
                                                <option value="">Pilih Jenis Pegawai</option>
                                                <option <?php  echo $data->status_kerja == 'Pegawai Tetap' ? 'selected="selected"' : ''; ?>>Pegawai Tetap</option>
                                                <option <?php  echo $data->status_kerja == 'Calon Pegawai' ? 'selected="selected"' : ''; ?>>Calon Pegawai</option>
                                                <option <?php  echo $data->status_kerja == 'Pegawai Kontrak' ? 'selected="selected"' : ''; ?>>Pegawai Kontrak</option>
                                            </select></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Status Pegawai </td>
                                        <td>&nbsp;</td>
                                        <td><select name="status_aktif_pegawai" id="status_aktif_pegawai">
                                                <option value="">Pilih Status</option>
                                                <option <?php  echo $data->status_aktif == 'Aktif' ? 'selected="selected"' : ''; ?>>Aktif</option>
                                                <option <?php  echo $data->status_aktif == 'Pensiun' ? 'selected="selected"' : ''; ?>>Pensiun</option>
                                                <option <?php  echo $data->status_aktif == 'Mengundurkan Diri' ? 'selected="selected"' : ''; ?>>Mengundurkan Diri</option>
                                            </select></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal SK </td>
                                        <td>&nbsp;</td>
                                        <td><input class="hashdatepicker" readonly="readonly" name="txt_tgl_capeg2" type="text" id="txt_tgl_capeg2" value="<?php  echo $data->tanggal_sk ?>" /></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Nomor SK </td>
                                        <td>:</td>
                                        <td><input readonly="readonly" name="txt_tgl_capeg2" type="text" id="txt_tgl_capeg2" value="<?php  echo $data->no_sk ?>" /></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </table>
                            </div>  

                            </p>
                        </div>
                        <div id="tabs-2">		
                        
                        <div id="d_nav" style="border-radius:5px;border:#232323066 1px solid">
				            <a class="yellow btn btn-large" style="font-size:11px"  id="div_istri" onClick="return showInfo('info_istri','info_ortu','info_mertua','info_anak','istri_link');"> Pasangan</a>
                            <a class="yellow  btn btn-large" style="font-size:11px"  id="div_ortu" onClick="return showInfo('info_ortu','info_istri','info_mertua','info_anak','ortu_link');">Orang Tua</a>
                            <a class="yellow  btn btn-large" style="font-size:11px"  id="div_mertua" onClick="return showInfo('info_mertua','info_ortu','info_istri','info_anak','mertua_link');">Mertua</a>
                            <a class="yellow  btn btn-large" style="font-size:11px"  id="div_anak" onClick="return showAnak();">Anak</a>
                        </div>

                            <br>
                            <div class="table_grid_tampung2" id="info_istri">

                                <table id="table_daftar" class="table  filter_table">
                                    <tr>
                                        <th colspan=8> Biodata Pasangan </th>
                                    </tr>
                                    <tr>
                                        <td>Nama Suami/Istri </td>
                                        <td><input name="txtnama_istri" type="text" id="txtnama_istri" value="<?php  echo $data->pasangan_nama ?>" size="45" /></td>
                                        <td>Tanggal  Pernikahan </td>
                                        <td><input class="hashdatepicker" name="select_tgl_pernikahan_istri" type="text" id="select_tgl_pernikahan_istri"  value="<?php 
                                           $status = $data->pasangan_tgl_nikah;
                                           if ($status == '01-01-1900') {
                                               echo'';
                                           } else {
                                               echo $status;
                                           }
                                                ?>" /></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tempat Lahir </td>
                                        <td><input name="txt_tmpt_lahir_istri" type="text" id="txt_tmpt_lahir_istri" value="<?php  echo $data->pasangan_tmp_lahir ?>"  /></td>
                                        <td>Status</td>
                                        <td><select name="select_status_istri" id="select_status_istri">
                                                <option></option>
                                                <option <?php  echo $data->pasangan_status == 'Masih Hidup' ? 'selected="selected"' : ''; ?>>Masih Hidup</option>
                                                <option <?php  echo $data->pasangan_status == 'Sudah Meninggal' ? 'selected="selected"' : ''; ?>>Sudah Meninggal</option>
                                            </select>
                                        </td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal  Lahir </td>
                                        <td><input class="hashdatepicker" name="txt_tgl_lahir_istri" type="text" id="txt_tgl_lahir_istri" value="<?php 
                                           $status = $data->pasangan_tgl_lahir;
                                           if ($status == '01-01-1900') {
                                               echo'';
                                           } else {
                                               echo $status;
                                           }
                                                ?>" /></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Agama </td>
                                        <td><select name="txt_agama_istri" id="txt_agama_istri">
                                                <option value="">Pilih Agama</option>
                                                <option <?php  echo $data->pasangan_agama == 'Islam' ? 'selected="selected"' : ''; ?> >Islam</option>
                                                <option <?php  echo $data->pasangan_agama == 'Kristen Katolik' ? 'selected="selected"' : ''; ?>>Kristen Katolik</option>
                                                <option <?php  echo $data->pasangan_agama == 'Kristen Protestan' ? 'selected="selected"' : ''; ?>>Kristen Protestan</option>
                                                <option <?php  echo $data->pasangan_agama == 'Hindu' ? 'selected="selected"' : ''; ?>>Hindu</option>
                                                <option <?php  echo $data->pasangan_agama == 'Budha' ? 'selected="selected"' : ''; ?>>Budha</option>
                                                <option <?php  echo $data->pasangan_agama == 'Konghuchu' ? 'selected="selected"' : ''; ?>>Konghuchu</option>
                                            </select></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Pendidikan</td>
                                        <td><select name="select_pendidikan_istri" id="select_pendidikan_istri">

                                                <option value="">Pilih Pendidikan</option>
                                                <option <?php  echo $data->pasangan_pendidikan == 'SD' ? 'selected="selected"' : ''; ?> >SD</option>
                                                <option <?php  echo $data->pasangan_pendidikan == 'SMP' ? 'selected="selected"' : ''; ?>>SMP</option>
                                                <option <?php  echo $data->pasangan_pendidikan == 'SMA' ? 'selected="selected"' : ''; ?>>SMA</option>
                                                <option <?php  echo $data->pasangan_pendidikan == 'D-I' ? 'selected="selected"' : ''; ?>>D-I</option>
                                                <option <?php  echo $data->pasangan_pendidikan == 'D-II' ? 'selected="selected"' : ''; ?>>D-II</option>
                                                <option <?php  echo $data->pasangan_pendidikan == 'D-III' ? 'selected="selected"' : ''; ?>>D-III</option>
                                                <option <?php  echo $data->pasangan_pendidikan == 'D-IV' ? 'selected="selected"' : ''; ?>>D-IV</option>
                                                <option <?php  echo $data->pasangan_pendidikan == 'S-1' ? 'selected="selected"' : ''; ?>>S-1</option>
                                                <option <?php  echo $data->pasangan_pendidikan == 'S-2' ? 'selected="selected"' : ''; ?>>S-2</option>
                                                <option <?php  echo $data->pasangan_pendidikan == 'S-3' ? 'selected="selected"' : ''; ?>>S-3</option>
                                            </select></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Pekerjaan</td>
                                        <td><select name="select_pekerjaan_istri" id="select_pekerjaan_istri">
                                                <option value="">Pilih Pekerjaan</option>
                                                <option <?php  echo $data->pasangan_pekerjaan == 'PNS' ? 'selected="selected"' : ''; ?>>PNS</option>
                                                <option <?php  echo $data->pasangan_pekerjaan == 'SWASTA' ? 'selected="selected"' : ''; ?>>SWASTA</option>
                                                <option <?php  echo $data->pasangan_pekerjaan == 'TNI' ? 'selected="selected"' : ''; ?>>TNI</option>
                                                <option <?php  echo $data->pasangan_pekerjaan == 'POLRI' ? 'selected="selected"' : ''; ?>>POLRI</option>
                                            </select></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="table_grid_tampung2" id="info_ortu">
                                <table id="table_daftar" class="table  filter_table">
                                    <tr>
                                        <th colspan=8> Biodata Orang Tua</th>
                                    </tr>
                                    <tr>
                                        <td><strong>Ayah Kandung</strong></td>
                                        <td><label>:</label></td>
                                        <td><input type="text" size="40" name="ayah_nama" value="<?php  echo $data->ayah_nama ?>"/></td>
                                        <td>Pendidikan</td>
                                        <td><label>:</label></td>
                                        <td><select name="ayah_pendidikan" id="ayah_pendidikan">
                                                <option value="">Pilih Pendidikan</option>
                                                <option <?php  echo $data->ayah_pendidikan == 'SD' ? 'selected="selected"' : ''; ?> >SD</option>
                                                <option <?php  echo $data->ayah_pendidikan == 'SMP' ? 'selected="selected"' : ''; ?>>SMP</option>
                                                <option <?php  echo $data->ayah_pendidikan == 'SMA' ? 'selected="selected"' : ''; ?>>SMA</option>
                                                <option <?php  echo $data->ayah_pendidikan == 'D-I' ? 'selected="selected"' : ''; ?>>D-I</option>
                                                <option <?php  echo $data->ayah_pendidikan == 'D-II' ? 'selected="selected"' : ''; ?>>D-II</option>
                                                <option <?php  echo $data->ayah_pendidikan == 'D-III' ? 'selected="selected"' : ''; ?>>D-III</option>
                                                <option <?php  echo $data->ayah_pendidikan == 'D-IV' ? 'selected="selected"' : ''; ?>>D-IV</option>
                                                <option <?php  echo $data->ayah_pendidikan == 'S-1' ? 'selected="selected"' : ''; ?>>S-1</option>
                                                <option <?php  echo $data->ayah_pendidikan == 'S-2' ? 'selected="selected"' : ''; ?>>S-2</option>
                                                <option <?php  echo $data->ayah_pendidikan == 'S-3' ? 'selected="selected"' : ''; ?>>S-3</option>
                                            </select></td>														
                                    </tr>

                                    <tr>
                                        <td>Tempat Lahir</td>
                                        <td><label>:</label></td>
                                        <td><input type="text" size="30" name="ayah_tmplahir" value="<?php  echo $data->ayah_tmp_lahir ?>"></td>
                                        <td>Pekerjaan</td>
                                        <td><label>:</label></td>
                                        <td><select name="ayah_pekerjaan" id="ayah_pekerjaan">
                                                <option value="">Pilih Pekerjaan</option>
                                                <option <?php  echo $data->ayah_pekerjaan == 'PNS' ? 'selected="selected"' : ''; ?>>PNS</option>
                                                <option <?php  echo $data->ayah_pekerjaan == 'SWASTA' ? 'selected="selected"' : ''; ?>>SWASTA</option>
                                                <option <?php  echo $data->ayah_pekerjaan == 'TNI' ? 'selected="selected"' : ''; ?>>TNI</option>
                                                <option <?php  echo $data->ayah_pekerjaan == 'POLRI' ? 'selected="selected"' : ''; ?>>POLRI</option>
                                            </select></td>
                                    </tr>

                                    <tr>
                                        <td>Tanggal Lahir<br>
       								  </td>

                                        <td><label>:</label></td>
                                        <td><input  class="hashdatepicker"  id="ayah_tgllahir" type="text" size="20" name="ayah_tgllahir" value="<?php 
                                           $status = $data->ayah_tgl_lahir;
                                           if ($status == '01-01-1900') {
                                               echo'';
                                           } else {
                                               echo $status;
                                           }
                                                ?>" /></td>
                                        <td>Keterangan</td>
                                        <td><label>:</label></td>
                                        <td><select name="ayah_status">
                                                <option value="">Pilih Status<option>
                                                <option <?php  echo $data->ayah_status == 'Masih Hidup' ? 'selected="selected"' : ''; ?>>Masih Hidup</option>
                                                <option <?php  echo $data->ayah_status == 'Sudah Meninggal' ? 'selected="selected"' : ''; ?>>Sudah Meninggal</option>

                                            </select>								</td>
                                    </tr>
                                    <tr>

                                        <td>Agama</td>
                                        <td><label>:</label></td>
                                        <td><select name="ayah_agama">
                                                <option value="">Pilih Agama</option>
                                                <option <?php  echo $data->ayah_agama == 'Islam' ? 'selected="selected"' : ''; ?> >Islam</option>
                                                <option <?php  echo $data->ayah_agama == 'Kristen Katolik' ? 'selected="selected"' : ''; ?>>Kristen Katolik</option>
                                                <option <?php  echo $data->ayah_agama == 'Kristen Protestan' ? 'selected="selected"' : ''; ?>>Kristen Protestan</option>
                                                <option <?php  echo $data->ayah_agama == 'Hindu' ? 'selected="selected"' : ''; ?>>Hindu</option>
                                                <option <?php  echo $data->ayah_agama == 'Budha' ? 'selected="selected"' : ''; ?>>Budha</option>
                                                <option <?php  echo $data->ayah_agama == 'Konghuchu' ? 'selected="selected"' : ''; ?>>Konghuchu</option>

                                            </select>								</td>
                                        <td>Alamat</td>
                                        <td><label>:</label></td>
                                        <td><input type="text" size="40" name="ayah_alamat" value="<?php  echo $data->ayah_alamat ?>"></td>
                                    </tr>

                                    <tr>
                                        <td colspan="6">&nbsp;</td>
                                    </tr>


                                    <tr>
                                        <td><strong>Ibu Kandung</strong></td>
                                        <td><label>:</label></td>
                                        <td><input type="text" size="40" name="ibu_nama" value="<?php  echo $data->ibu_nama ?> "></td>
                                        <td>Pendidikan</td>
                                        <td><label>:</label></td>
                                        <td><select name="ibu_pendidikan" id="ibu_pendidikan">

                                                <option value="">Pilih Pendidikan</option>
                                                <option <?php  echo $data->ibu_pendidikan == 'SD' ? 'selected="selected"' : ''; ?> >SD</option>
                                                <option <?php  echo $data->ibu_pendidikan == 'SMP' ? 'selected="selected"' : ''; ?>>SMP</option>
                                                <option <?php  echo $data->ibu_pendidikan == 'SMA' ? 'selected="selected"' : ''; ?>>SMA</option>
                                                <option <?php  echo $data->ibu_pendidikan == 'D-I' ? 'selected="selected"' : ''; ?>>D-I</option>
                                                <option <?php  echo $data->ibu_pendidikan == 'D-II' ? 'selected="selected"' : ''; ?>>D-II</option>
                                                <option <?php  echo $data->ibu_pendidikan == 'D-III' ? 'selected="selected"' : ''; ?>>D-III</option>
                                                <option <?php  echo $data->ibu_pendidikan == 'D-IV' ? 'selected="selected"' : ''; ?>>D-IV</option>
                                                <option <?php  echo $data->ibu_pendidikan == 'S-1' ? 'selected="selected"' : ''; ?>>S-1</option>
                                                <option <?php  echo $data->ibu_pendidikan == 'S-2' ? 'selected="selected"' : ''; ?>>S-2</option>
                                                <option <?php  echo $data->ibu_pendidikan == 'S-3' ? 'selected="selected"' : ''; ?>>S-3</option>
                                            </select></td>
                                    </tr>
                                    <tr>
                                        <td>Tempat Lahir</td>
                                        <td><label>:</label></td>
                                        <td><input type="text" size="30" name="ibu_tmplahir" value="<?php  echo $data->ibu_tmp_lahir ?> "></td>
                                        <td>Pekerjaan</td>
                                        <td><label>:</label></td>
                                        <td><select name="ibu_pekerjaan" id="ibu_pekerjaan">
                                                <option value="">Pilih Pekerjaan</option>
                                                <option <?php  echo $data->ibu_pekerjaan == 'PNS' ? 'selected="selected"' : ''; ?>>PNS</option>
                                                <option <?php  echo $data->ibu_pekerjaan == 'SWASTA' ? 'selected="selected"' : ''; ?>>SWASTA</option>
                                                <option <?php  echo $data->ibu_pekerjaan == 'TNI' ? 'selected="selected"' : ''; ?>>TNI</option>
                                                <option <?php  echo $data->ibu_pekerjaan == 'POLRI' ? 'selected="selected"' : ''; ?>>POLRI</option>
                                            </select></td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Lahir<br>
       								  </td>
                                        <td><label>:</label></td>
                                        <td><input class="hashdatepicker"  id="ibu_tgllahir" type="text" size="20" name="ibu_tgllahir" value="<?php 
                                             $status = $data->ibu_tgl_lahir;
                                             if ($status == '01-01-1900') {
                                                 echo'';
                                             } else {
                                                 echo $status;
                                             }
                                                ?>" ></td>
                                        <td>Keterangan</td>
                                        <td><label>:</label></td>
                                        <td><select name="ibu_status">
                                                <option value=""> Pilih Status</option>
                                                <option <?php  echo $data->ibu_status == 'Masih Hidup' ? 'selected="selected"' : ''; ?>>Masih Hidup</option>
                                                <option <?php  echo $data->ibu_status == 'Sudah Meninggal' ? 'selected="selected"' : ''; ?>>Sudah Meninggal</option>
                                            </select>								</td>
                                    </tr>
                                    <tr>
                                        <td>Agama</td>
                                        <td><label>:</label></td>
                                        <td><select name="ibu_agama">
                                                <option value="">Jenis Agama</option>
                                                <option <?php  echo $data->ibu_agama == 'Islam' ? 'selected="selected"' : ''; ?> >Islam</option>
                                                <option <?php  echo $data->ibu_agama == 'Kristen Katolik' ? 'selected="selected"' : ''; ?>>Kristen Katolik</option>
                                                <option <?php  echo $data->ibu_agama == 'Kristen Protestan' ? 'selected="selected"' : ''; ?>>Kristen Protestan</option>
                                                <option <?php  echo $data->ibu_agama == 'Hindu' ? 'selected="selected"' : ''; ?>>Hindu</option>
                                                <option <?php  echo $data->ibu_agama == 'Budha' ? 'selected="selected"' : ''; ?>>Budha</option>
                                                <option <?php  echo $data->ibu_agama == 'Konghuchu' ? 'selected="selected"' : ''; ?>>Konghuchu</option>
                                            </select>
                                        </td>
                                        <td>Alamat</td>
                                        <td><label>:</label></td>
                                        <td><input type="text" size="40" name="ibu_alamat" value="<?php  echo $data->ibu_alamat ?> "></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="table_grid_tampung2" id="info_mertua">
                                <table id="table_daftar" class="table  filter_table">
                                    <tr>
                                        <th colspan=8> Biodata Mertua</th>
                                    </tr>
                                    <tr>
                                        <td><strong>Ayah Mertua </strong></td>
                                        <td><label>:</label></td>
                                        <td><input type="text" size="40" name="mertua_laki_nama" value="<?php  echo $data->mertua_laki_nama ?> "></td>
                                        <td>Pendidikan</td>
                                        <td><label>:</label></td>
                                        <td><select name="mertua_laki_pendidikan" id="mertua_laki_pendidikan">
                                                <option value="">Pilih Pendidikan</option>
                                                <option <?php  echo $data->mertua_laki_pendidikan == 'SD' ? 'selected="selected"' : ''; ?> >SD</option>
                                                <option <?php  echo $data->mertua_laki_pendidikan == 'SMP' ? 'selected="selected"' : ''; ?>>SMP</option>
                                                <option <?php  echo $data->mertua_laki_pendidikan == 'SMA' ? 'selected="selected"' : ''; ?>>SMA</option>
                                                <option <?php  echo $data->mertua_laki_pendidikan == 'D-I' ? 'selected="selected"' : ''; ?>>D-I</option>
                                                <option <?php  echo $data->mertua_laki_pendidikan == 'D-II' ? 'selected="selected"' : ''; ?>>D-II</option>
                                                <option <?php  echo $data->mertua_laki_pendidikan == 'D-III' ? 'selected="selected"' : ''; ?>>D-III</option>
                                                <option <?php  echo $data->mertua_laki_pendidikan == 'D-IV' ? 'selected="selected"' : ''; ?>>D-IV</option>
                                                <option <?php  echo $data->mertua_laki_pendidikan == 'S-1' ? 'selected="selected"' : ''; ?>>S-1</option>
                                                <option <?php  echo $data->mertua_laki_pendidikan == 'S-2' ? 'selected="selected"' : ''; ?>>S-2</option>
                                                <option <?php  echo $data->mertua_laki_pendidikan == 'S-3' ? 'selected="selected"' : ''; ?>>S-3</option>
                                            </select></td>														
                                    </tr>
                                    <tr>
                                        <td>Tempat Lahir</td>
                                        <td><label>:</label></td>
                                        <td><input type="text" size="30" name="mertua_laki_tmp_lahir" value="<?php  echo $data->mertua_laki_tmp_lahir ?>"></td>
                                        <td>Pekerjaan</td>
                                        <td><label>:</label></td>
                                        <td><select name="mertua_laki_pekerjaan" id="mertua_laki_pekerjaan">
                                                <option value="">Pilih Pekerjaan</option>
                                                <option <?php  echo $data->mertua_laki_pekerjaan == 'PNS' ? 'selected="selected"' : ''; ?>>PNS</option>
                                                <option <?php  echo $data->mertua_laki_pekerjaan == 'SWASTA' ? 'selected="selected"' : ''; ?>>SWASTA</option>
                                                <option <?php  echo $data->mertua_laki_pekerjaan == 'TNI' ? 'selected="selected"' : ''; ?>>TNI</option>
                                                <option <?php  echo $data->mertua_laki_pekerjaan == 'POLRI' ? 'selected="selected"' : ''; ?>>POLRI</option>
                                            </select></td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Lahir<br>
       								  </td>

                                        <td><label>:</label></td>
                                        <td><input  class="hashdatepicker" id="mertua_laki_tgl_lahir" type="text" size="20" name="mertua_laki_tgl_lahir" value="<?php 
                                             $status = $data->mertua_laki_tgl_lahir;
                                             if ($status == '01-01-1900') {
                                                 echo'';
                                             } else {
                                                 echo $status;
                                             }
                                                ?>" /></td>
                                        <td>Keterangan</td>
                                        <td><label>:</label></td>
                                        <td><select name="mertua_laki_status">
                                                <option value=""> Pilih Status</option>
                                                <option <?php  echo $data->mertua_laki_status == 'Masih Hidup' ? 'selected="selected"' : ''; ?>>Masih Hidup</option>
                                                <option <?php  echo $data->mertua_laki_status == 'Sudah Meninggal' ? 'selected="selected"' : ''; ?>>Sudah Meninggal</option>
                                            </select>								</td>
                                    </tr>
                                    <tr>
                                        <td>Agama</td>
                                        <td>&nbsp;</td>
                                        <td><select name="select_agama_mertua_laki" id="select_agama_mertua_laki">
                                                <option value="">Jenis Agama</option>
                                                <option <?php  echo $data->mertua_laki_agama == 'Islam' ? 'selected="selected"' : ''; ?> >Islam</option>
                                                <option <?php  echo $data->mertua_laki_agama == 'Kristen Katolik' ? 'selected="selected"' : ''; ?>>Kristen Katolik</option>
                                                <option <?php  echo $data->mertua_laki_agama == 'Kristen Protestan' ? 'selected="selected"' : ''; ?>>Kristen Protestan</option>
                                                <option <?php  echo $data->mertua_laki_agama == 'Hindu' ? 'selected="selected"' : ''; ?>>Hindu</option>
                                                <option <?php  echo $data->mertua_laki_agama == 'Budha' ? 'selected="selected"' : ''; ?>>Budha</option>
                                                <option <?php  echo $data->mertua_laki_agama == 'Konghuchu' ? 'selected="selected"' : ''; ?>>Konghuchu</option>
                                            </select></td>

                                        <td>Alamat</td>
                                        <td><label>:</label></td>
                                        <td><input name="mertua_laki_alamat" type="text" id="mertua_laki_alamat" value="<?php  echo $data->mertua_laki_alamat ?> " size="40"></td>
                                    </tr>
                                    <tr>
                                        <td colspan="6">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Ibu Mertua</strong></td>
                                        <td><label>:</label></td>
                                        <td><input type="text" size="40" name="mertua_perempuan_nama" value="<?php  echo $data->mertua_perempuan_nama ?>"></td>
                                        <td>Pendidikan</td>
                                        <td><label>:</label></td>
                                        <td><select name="mertua_perempuan_pendidikan" id="mertua_perempuan_pendidikan">
                                                <option value="">Pilih Pendidikan</option>
                                                <option <?php  echo $data->mertua_perempuan_pendidikan == 'SD' ? 'selected="selected"' : ''; ?> >SD</option>
                                                <option <?php  echo $data->mertua_perempuan_pendidikan == 'SMP' ? 'selected="selected"' : ''; ?>>SMP</option>
                                                <option <?php  echo $data->mertua_perempuan_pendidikan == 'SMA' ? 'selected="selected"' : ''; ?>>SMA</option>
                                                <option <?php  echo $data->mertua_perempuan_pendidikan == 'D-I' ? 'selected="selected"' : ''; ?>>D-I</option>
                                                <option <?php  echo $data->mertua_perempuan_pendidikan == 'D-II' ? 'selected="selected"' : ''; ?>>D-II</option>
                                                <option <?php  echo $data->mertua_perempuan_pendidikan == 'D-III' ? 'selected="selected"' : ''; ?>>D-III</option>
                                                <option <?php  echo $data->mertua_perempuan_pendidikan == 'D-IV' ? 'selected="selected"' : ''; ?>>D-IV</option>
                                                <option <?php  echo $data->mertua_perempuan_pendidikan == 'S-1' ? 'selected="selected"' : ''; ?>>S-1</option>
                                                <option <?php  echo $data->mertua_perempuan_pendidikan == 'S-2' ? 'selected="selected"' : ''; ?>>S-2</option>
                                                <option <?php  echo $data->mertua_perempuan_pendidikan == 'S-3' ? 'selected="selected"' : ''; ?>>S-3</option>
                                            </select></td>
                                    </tr>

                                    <tr>

                                        <td>Tempat Lahir</td>
                                        <td><label>:</label></td>
                                        <td><input type="text" size="30" name="mertua_perempuan_tmp_lahir" value="<?php  echo $data->mertua_perempuan_tmp_lahir ?>"></td>
                                        <td>Pekerjaan</td>
                                        <td><label>:</label></td>
                                        <td><select name="mertua_perempuan_pekerjaan" id="mertua_perempuan_pekerjaan">
                                                <option value="">Pilih Pekerjaan</option>
                                                <option <?php  echo $data->mertua_perempuan_pekerjaan == 'PNS' ? 'selected="selected"' : ''; ?>>PNS</option>
                                                <option <?php  echo $data->mertua_perempuan_pekerjaan == 'SWASTA' ? 'selected="selected"' : ''; ?>>SWASTA</option>
                                                <option <?php  echo $data->mertua_perempuan_pekerjaan == 'TNI' ? 'selected="selected"' : ''; ?>>TNI</option>
                                                <option <?php  echo $data->mertua_perempuan_pekerjaan == 'POLRI' ? 'selected="selected"' : ''; ?>>POLRI</option>
                                            </select></td>
                                    </tr>

                                    <tr>

                                        <td>Tanggal Lahir<br>
       								  </td>
                                        <td><label>:</label></td>
                                        <td><input class="hashdatepicker"  id="mertua_perempuan_tgl_lahir" type="text" size="20" name="mertua_perempuan_tgl_lahir" value="<?php 
                                            $status = $data->mertua_perempuan_tgl_lahir;
                                            if ($status == '01-01-1900') {
                                                echo'';
                                            } else {
                                                echo $status;
                                            }
                                                ?>"></td>
                                        <td>Keterangan</td>
                                        <td><label>:</label></td>
                                        <td><select name="mertua_perempuan_status">
                                                <option value=""> Pilih Status</option>
                                                <option <?php  echo $data->mertua_perempuan_status == 'Masih Hidup' ? 'selected="selected"' : ''; ?>>Masih Hidup</option>
                                                <option <?php  echo $data->mertua_perempuan_status == 'Sudah Meninggal' ? 'selected="selected"' : ''; ?>>Sudah Meninggal</option>
                                            </select>								</td>
                                    </tr>
                                    <tr>
                                        <td>Agama</td>
                                        <td><label>:</label></td>
                                        <td><select name="mertua_perempuan_agama">
                                                <option value="">Jenis Agama</option>
                                                <option <?php  echo $data->mertua_perempuan_agama == 'Islam' ? 'selected="selected"' : ''; ?> >Islam</option>
                                                <option <?php  echo $data->mertua_perempuan_agama == 'Kristen Katolik' ? 'selected="selected"' : ''; ?>>Kristen Katolik</option>
                                                <option <?php  echo $data->mertua_perempuan_agama == 'Kristen Protestan' ? 'selected="selected"' : ''; ?>>Kristen Protestan</option>
                                                <option <?php  echo $data->mertua_perempuan_agama == 'Hindu' ? 'selected="selected"' : ''; ?>>Hindu</option>
                                                <option <?php  echo $data->mertua_perempuan_agama == 'Budha' ? 'selected="selected"' : ''; ?>>Budha</option>
                                                <option <?php  echo $data->mertua_perempuan_agama == 'Konghuchu' ? 'selected="selected"' : ''; ?>>Konghuchu</option>
                                            </select>								</td>

                                        <td>Alamat</td>
                                        <td><label>:</label></td>
                                        <td><input name="ibu_mertua_alamat" type="text" id="ibu_mertua_alamat" value="<?php  echo $data->mertua_perempuan_alamat ?>" size="40"></td>
                                    </tr>
                                </table>
                                <br/>
                            </div>
							
							<div id="full_edit_anak">
                            <div class="table_grid_tampung2" id="info_anak">
                            </div>
						
							<table class="unv_edit" id="table_anak_nw" >
                                 <!-- <tr>
                                        <th> Noid </th>
                                        <th> Nama Lengkap </th>
                                        <th> Tmp Lahir </th>
                                        <th> Gender </th>
                                        <th> Tgl Lahir </th>
                                        <th> Akte Lahir </th>
                                        <th> Status </th>
                                        <th> Pendidikan </th>
                                        <th> Keterangan </th>
                                        <th> Edit </th>
                                    </tr>-->
                                </table>
							</div>
                           
                            <div class="table_grid_tampung2" id="info_tambah_anak">
                                <table id="table_daftar" class="table  filter_table">
                                    <tr>
                                        <th colspan="8" style="color:#FFFFFF"><p align="center" class="style5 style6"> Tambah Data Anak</p></th>
                                    </tr>
                                    <tr> </tr>
                                    <tr>
                                        <td width="100">Nama</td>
                                        <td>:</td>
                                        <td><input name="txtnama_anak" type="text" id="txtnama_anak" size="45" /></td>
                                    </tr>
                                    <tr>
                                        <td>Tempat Lahir</td>
                                        <td>:</td>
                                        <td><input name="txttempat_lahir_anak" type="text" id="txttempat_lahir_anak" size="40" /></td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Lahir</td>
                                        <td>:</td>
                                        <td><input class="hashdatepicker" name="tgl_lahir_anak" type="text" id="tgl_lahir_anak" /></td>
                                    </tr>
                                    <tr>
                                        <td>Gender</td>
                                        <td>:</td>
                                        <td><select name="gender" id="gender">
                                                <option value="">-Pilih-</option>
                                                <option value="Perempuan">Perempuan</option>
                                                <option value="Laki-laki">Laki-laki</option>
                                            </select></td>
                                    </tr>
                                    <tr>
                                        <td>Akte Kelahiran</td>
                                        <td>:</td>
                                        <td><input name="txt_akte_kelahiran_anak" type="text" id="txt_akte_kelahiran_anak" size="30" /></td>
                                    </tr>
                                    <tr>
                                        <td>Status Nikah</td>
                                        <td>:</td>
                                        <td><select name="txtstatus_anak" id="txtstatus_anak">
										  		 <option value="">-Pilih-</option>
                                                <option value="KAWIN">NIKAH</option>
                                                <option value="BELUM KAWIN">BELUM </option>
                                            </select></td>
                                    </tr>
                                    <tr>
                                        <td>Pendidikan</td>
                                        <td>:</td>
                                        <td><select name="pendidikan_anak" id="pendidikan_anak">
                                                <option value="">-Pilih-</option>
                                                <option>SD</option>
                                                <option>SMP</option>
                                                <option>SMA</option>
                                                <option>D-I</option>
                                                <option>D-II</option>
                                                <option>D-III</option>
                                                <option>D-IV</option>
                                                <option>S-1</option>
                                                <option>S-2</option>
                                                <option>S-3</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Keterangan</td>
                                        <td>:</td>
                                        <td><input name="txtketerangan_anak" type="text" id="txtketerangan_anak" size="50" /></td>
                                    </tr>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>
                                            <div class="buttons"> <a  class="yellow    btn btn-large" id="tambah_anak_btn">   Simpan </a></div>
                                        </td>
                                    </tr>
                                </table>
                            </div>


                        </div>
                        <div id="tabs-3">
                            <div id="d_nav" style="border-radius:5px;border:#232323066 1px solid">
                        
                                       
                                        <a  class="yellow btn btn-large"     onClick="return showPendidikanChild()">Pendidikan Pegawai</a>  
                                         <a  class="yellow btn btn-large"   style="font-size:11px;" onClick="return showPelatihan('info_pelatihan','pelatihan_link')">Pelatihan Pegawai</a> 
                            
							 
                            </div>
                            <br>
                            <div id="full_edit_pendidikan">
								<div class="table_grid_tampung2" id="info_pendidikan" >
										
								</div>
								 <table class="unv_edit" id="table_pendidikan_nw">
								   <!-- <tr>
                                        <th>No id</th>
                                        <th>Nama Sekolah</th>
                                        <th>Jenjang</th>
                                        <th>Jurusan</th>
                                        <th>Masuk</th>
                                        <th>Keluar</th>
                                        <th>No. Ijazah</th>
                                        <th>Tanggal. Ijazah</th>
                                        <th>Gelar</th>
                                        <th>Nilai Akhir</th>
                                        <th>Edit</th>
                                    </tr>-->
                                </table>
							</div>
                            <p align="left">	
                            <div class="table_grid_tampung2" id="info_tambah_pendidikan">
                                <table class="table  filter_table" id="table_daftar">
                                    <tr>
                                        <th colspan="4">Tambah Pendidikan </th>
                                    </tr>
                                    <tr>
                                        <td width="100">Nama Sekolah </td>
                                        <td width="10">:</td>
                                        <td><input name="txt_nama_pendidikan" type="text" id="txt_nama_pendidikan" size="50" />                        </td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Jenjang</td>
                                        <td>:</td>
                                        <td>
                                            <select name="jenjang" id="jenjang">
                                                <option value="">-Pilih Jenjang-</option>

                                                <?php 
                                                if (!empty($data_jenjang)) {
                                                    $d = base_url();
                                                    $no = 1;
                                                    foreach ($data_jenjang as $data_j):
                                                        ?>							 
                                                        <option><?php  echo $data_j->jenjang ?></option>
                                                        <?php 
                                                    endforeach;
                                                }
                                                ?>
                                            </select>
                                        </td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Jurusan</td>
                                        <td>:</td>
                                        <td><input name="txt_jurusan_pendidikan" type="text" id="txt_jurusan_pendidikan" size="45" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tahun Masuk</td>
                                        <td>:</td>
                                        <td><input name="txt_masuk_pendidikan" type="text" id="txt_masuk_pendidikan" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tahun Keluar</td>
                                        <td>:</td>
                                        <td><input name="txt_keluar_pendidikan" type="text" id="txt_keluar_pendidikan" onChange="return val_tambah_date_pendidikan()" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>No Ijasah </td>
                                        <td>:</td>
                                        <td><input name="txt_no_ijasah" type="text" id="txt_no_ijasah" size="40" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Ijasah </td>
                                        <td>:</td> 
                                        <td><input class="hashdatepicker" name="txt_tgl_ijasah" type="text" id="txt_tgl_ijasah" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Gelar</td>
                                        <td>:</td>
                                        <td><input name="txtgelar" type="text" id="txtgelar" size="10" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Nilai Akhir </td>
                                        <td>:</td>
                                        <td><input name="txt_nilai_akhir" type="text" id="txt_nilai_akhir" size="20" /></td>
                                        <td>&nbsp;</td>
                                    </tr>


                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>  
                                            <div class="buttons"> <a  class="dark_blue    btn btn-large" id="btn_simpan_pendidikan">  Simpan </a></div>
                                        </td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </table>
                                 
                            </div>
							<div id="full_edit_pelatihan">
                            	<div class="table_grid_tampung2" id="info_pelatihan" >
                                	
                              	</div>
								 <table class="unv_edit" id="table_kursus_nw">
								<!-- <tr>
                                        <th>Noid</th>
                                        <th>Nama Kursus</th>
                                        <th>Lembaga</th>
                                        <th>Alamat</th>
                                        <th>Masuk</th>
                                        <th>Keluar</th>
                                        <th>No. Sertifikat</th>
                                        <th>Tanggal Sertifikat</th>
                                        <th>Edit</th>
                                    </tr>-->
                                </table>
							</div>
                            <br>
							 
                           <!-- <div class="table_grid_tampung2" id="info_tambah_pelatihan" style="border-radius:5px;border:solid 1px #2F97FF">
                                <table id="table_daftar">
                                    <tr>
                                        <th colspan="4">Tambah Kursus </th>
                                    </tr>
                                    <tr>
                                        <td width="100" >Nama Kursus </td>
                                        <td width="10">:</td>
                                        <td ><input name="txt_nama_kursus" type="text" id="txt_nama_kursus" size="40" />                             </td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Lembaga</td>
                                        <td>:</td>
                                        <td><input name="txt_kursus_lembaga" type="text" id="txt_kursus_lembaga" size="50" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Alamat</td>
                                        <td>:</td>
                                        <td><input name="txt_kursus_alamat" type="text" id="txt_kursus_alamat" size="60" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Masuk</td>
                                        <td>:</td>
                                        <td><input class="hashdatepicker" name="txt_masuk_kursus" type="text" id="txt_masuk_kursus" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Keluar</td>
                                        <td>:</td>
                                        <td><input class="hashdatepicker" name="txt_keluar_kursus" type="text" id="txt_keluar_kursus" onChange="return val_tambah_date_kursus()" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>No Sertifikat </td>
                                        <td>:</td>
                                        <td><input name="txt_no_ijasah_kursus" type="text" id="txt_no_ijasah_kursus" size="50" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Sertifikat </td>
                                        <td>:</td>
                                        <td><input class="hashdatepicker" name="txt_nilai_akhir_kursus" type="text" id="txt_nilai_akhir_kursus" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>

                                            <div class="buttons"> <a   class="regular" id="btn_simpan_kursus"> <img src="<?php  echo base_url() ?>images/edit.png" alt=""/> Simpan </a></div>
                                        </td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </table>
                              
                            </div>-->
                        </div>
                        <div id="tabs-4">
						 <div id="full_edit_pengalaman_kerja" >
								<div class="table_grid_tampung" id="info_pengalaman">
								
								</div>
								<table style="width:100%;" class="unv_edit" id="table_sebelum_menjadi_pegawai_nw">
								
								</table>
							</div>
							
                            <div id="table_grid_tampung">
                                <table class="table  filter_table" id="table_daftar">
                                    <tr>
                                        <th colspan="4">Karir Pegawai </th>
                                    </tr>
                                    <tr>
                                        <td width="100">Nama Perusahaan </td>
                                        <td width="10">:</td>
                                        <td ><input name="txt_nama_perusahaan_jabatan" type="text" id="txt_nama_perusahaan_jabatan" size="60" />            </td>
                                        <td width="15">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Nama Pekerjaan </td>
                                        <td>:</td>
                                        <td><input name="txt_nama_pekerjaan" type="text" id="txt_nama_pekerjaan" size="50" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Jabatan Terakhir </td>
                                        <td>:</td>
                                        <td><input name="txt_jabatan_terakhir_jabatan" type="text" id="txt_jabatan_terakhir_jabatan" size="35" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Masuk</td>
                                        <td>:</td>
                                        <td><input class="hashdatepicker" name="txt_masuk_jabatan" type="text" id="txt_masuk_jabatan" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Keluar</td>
                                        <td>:</td>
                                        <td><input class="hashdatepicker" name="txt_keluar_jabatan" type="text" id="txt_keluar_jabatan" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Gaji Terakhir </td>
                                        <td>:</td>
                                        <td><input name="txt_gaji_terakhir" type="text" id="txt_gaji_terakhir" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Alasan Keluar </td>
                                        <td>:</td>
                                        <td><input name="txt_alasan_keluar_jabatan" type="text" id="txt_alasan_keluar_jabatan" size="50" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td> 

                                        <div class="buttons"> 
										<a class="dark_blue    btn btn-large" id="btn_simpan_sebelum_jadi_pegawai">    Simpan </a></div>

                                        </td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </table>
                                
                            </div>
                           
                        </div>
                         <a style="margin-left:17px;" onClick="return konfirmasi();" class="yellow    btn btn-large"><i class="icon-plus"></i> Ubah Data Pegawai</a>
 <a href="<?php echo base_url() ?>pegawai" class="grey btn btn-large"><i class="icon-home"></i>Kembali</a>   
  
                        <br />
    </form>



                    </div>
                </div>
                <!-- End Tampung -->




                <!-- End demo -->
                <!--  -->
                <p>

                </p>
                <p>&nbsp; </p>
                
                    <div id="dialog-edit-anak" title="Rubah Data Anak">
                        <table id='table_daftar' width="575" border="0">

                            <tr>
                                <td width="138"><span class="style3">Nama</span></td>
                                <td width="3"><span class="style2">:</span></td>
                                <td width="420"><span class="style2">
                                        <input name="txtnama_anak2" type="text" id="txtnama_anak2" size="40" />
                                        <input name="noid_anak" type="hidden" id="noid_anak" />
                                    </span></td>
                            </tr>
                            <tr>
                                <td><span class="style3">Tempat Lahir</span></td>
                                <td><span class="style2">:</span></td>
                                <td><input name="txttempat_lahir_anak2" type="text" id="txttempat_lahir_anak2" size="30" /></td>
                            </tr>
                            <tr>
                                <td><span class="style3">Tgl Lahir</span></td>
                                <td><span class="style2">:</span></td>
                                <td><input class="hashdatepicker" name="tgl_lahir_anak2" type="text" id="tgl_lahir_anak2" /></td>
                            </tr>
                            <tr>
                                <td><span class="style3">Gender</span></td>
                                <td><span class="style2">:</span></td>
                                <td><span class="style2">
                                        <select name="select_gender_anak_2" id="select_gender_anak2">
                                            <option value="P">Perempuan</option>
                                            <option value="L">Laki-laki</option>
                                        </select>
                                    </span></td>
                            </tr>
                            <tr>
                                <td><span class="style3">Akte Kelahiran</span></td>
                                <td><span class="style2">:</span></td>
                                <td><input name="txt_akte_kelahiran_anak2" type="text" id="txt_akte_kelahiran_anak2" /></td>
                            </tr>
                            <tr>
                                <td><span class="style3">Status Nikah </span></td>
                                <td><span class="style2">:</span></td>
                                <td><span class="style2">
                                        <select name="select_status_anak_2" id="select_status_anak2">
                                            <option value="K">KAWIN</option>
                                            <option value="BK">BELUM KAWIN</option>
                                        </select>
                                    </span></td>
                            </tr>
                            <tr>
                                <td><span class="style3">Pendidikan</span></td>
                                <td>:</td>
                                <td><span class="style2">
                                        <select name="select_pendidikan_anak2" id="select_pendidikan_anak2">

                                            <option value=""> -Pilih Jenjang-</option>
											
                                            <?php 
                                            if (empty($data_jenjang)) {
                                                ?>
<?php 
                                            } else {

                                                $d = base_url();
                                                $no = 1;
                                                foreach ($data_jenjang as $data_j):
                                                    ?>							 
                                                    <option value="<?php  echo $data_j->jenjang ?>"><?php  echo $data_j->jenjang ?></option>

                                                    <?php 
                                                endforeach;
                                            }
                                            ?>
                                        </select>
                                    </span> </td>
                            </tr>
                            <tr>
                                <td><span class="style3">Keterangan</span></td>
                                <td>:</td>
                                <td> 

                                    <textarea name="txtketerangan_anak2" cols="40" rows="3"  id="txtketerangan_anak2"></textarea>      </td>
                            </tr>
                            <tr>
                                <td><span class="style3"></span></td>
                                <td>&nbsp;</td>
                                <td>
                                    <span class="style2">
                                        <!--<div class="buttons"> 
                                      <a name="tambah_anak_btn_2"   class="regular" id="tambah_anak_btn_2"> <img src="<?php  echo base_url() ?>images/edit.png" alt=""/> Save </a>
                                      <a name="delete_anak"   class="negative" id="delete_anak"> <img src="<?php  echo base_url() ?>images/cross.png" alt=""/> Delete </a>
                                      </div>-->
                                    </span>	 </td>
                            </tr>
                        </table>
                    </div>
                    <p> 
                    <div id="dialog-edit-pendidikan" title="Rubah Data Pendidikan">
                        <table id='table_daftar' width="575" border="0">

                            <tr>
                                <td width="131">Nama Sekolah </td>
                                <td width="52">:</td>
                                <td width="191"><input name="txt_nama_pendidikan2" type="text" id="txt_nama_pendidikan2" size="50" />     </td>
                                <td width="17"><input name="noid_pendidikan" type="hidden" id="noid_pendidikan" /></td>
                            </tr>
                            <tr>
                                <td>Jenjang</td>
                                <td>:</td>
                                <td><select name="jenjang2" id="jenjang2">

                                        <option value="">-Pilih Jenjang-</option>
										

                                        <?php 
                                        if (empty($data_jenjang)) {
                                            ?>


                                            <?php 
                                        } else {

                                            $d = base_url();
                                            $no = 1;
                                            foreach ($data_jenjang as $data_j):
                                                ?>							 
                                                <option><?php  echo $data_j->jenjang ?></option>

                                                <?php 
                                            endforeach;
                                        }
                                        ?>
                                    </select></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>Jurusan</td>
                                <td>:</td>
                                <td><input name="txt_jurusan_pendidikan2" type="text" id="txt_jurusan_pendidikan2" size="45" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>Masuk</td>
                                <td>:</td>
                                <td><input name="txt_masuk_pendidikan2" type="text" id="txt_masuk_pendidikan2" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>Keluar</td>
                                <td>:</td>
                                <td><input name="txt_keluar_pendidikan2" type="text" id="txt_keluar_pendidikan2" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>No Ijasah </td>
                                <td>:</td>
                                <td><input name="txt_no_ijasah2" type="text" id="txt_no_ijasah2" size="30" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>Tanggal Ijasah </td>
                                <td>:</td>
                                <td><input class="hashdatepicker" name="txt_tgl_ijasah2" type="text" id="txt_tgl_ijasah2" size="20" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>Nilai Akhir </td>
                                <td>:</td>
                                <td><input name="txt_nilai_akhir2" type="text" id="txt_nilai_akhir2" size="5" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>Gelar</td>
                                <td>:</td>
                                <td><input name="txtgelar2" type="text" id="txtgelar2" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>
                                    <!--<div class="buttons"> <a  id="btn_simpan_pendidikan_2" class="regular"> <img src="../../../images/edit.png" alt=""/> Save </a>
                                     <a name="delete_pendidikan"   class="negative" id="delete_pendidikan"> <img src="../../../images/cross.png" alt=""/> Delete </a>
                                    </div>--> 
                                </td>
                                <td>&nbsp;</td>
                            </tr>
                        </table>
                    </div>

                    <p>&nbsp;</p>
                    <div id="dialog-edit-pelatihan" title="Rubah Data Pelatihan">
                        <table id='table_daftar' width="575" border="0">

                            <tr>
                                <td width="180"><span class="style4">Nama Kursus </span></td>
                                <td width="3">:</td>
                                <td width="191"><input name="txt_nama_kursus2" type="text" id="txt_nama_kursus2" size="50" />     </td>
                                <td width="17"><input name="noid_kursus" type="hidden" id="noid_kursus" /></td>
                            </tr>
                            <tr>
                                <td><span class="style4">Lembaga</span></td>
                                <td>:</td>
                                <td><input name="txt_kursus_lembaga2" type="text" id="txt_kursus_lembaga2" size="45" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td><span class="style4">Alamat</span></td>
                                <td>:</td>
                                <td><input name="txt_kursus_alamat2" type="text" id="txt_kursus_alamat2" size="60" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td><span class="style4">Masuk</span></td>
                                <td>:</td>
                                <td><input class="hashdatepicker" name="txt_masuk_kursus2" type="text" id="txt_masuk_kursus2" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td><span class="style4">Keluar</span></td>
                                <td>:</td>
                                <td><input class="hashdatepicker" name="txt_keluar_kursus2" type="text" id="txt_keluar_kursus2" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td><span class="style4">No Ijasah </span></td>
                                <td>:</td>
                                <td><input name="txt_no_ijasah_kursus2" type="text" id="txt_no_ijasah_kursus2" size="30" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td><span class="style4">Tanggal Ijasah </span></td>
                                <td>:</td>
                                <td><input class="hashdatepicker"  name="txt_nilai_akhir_kursus2" type="text" id="txt_nilai_akhir_kursus2" /></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td><span class="style4"></span></td>
                                <td>&nbsp;</td>
                                <td>
                                    <!--<div class="buttons"> <a  id="btn_simpan_kursus_2" class="regular"> <img src="../../../images/edit.png" alt=""/> Save </a>
                                      <a name="delete_kursus"   class="negative" id="delete_kursus"> <img src="../../../images/cross.png" alt=""/> Delete </a>
                                    </div>-->	 </td>
                                <td>&nbsp;</td>
                            </tr>
                        </table>
                    </div>
				 <div id="dialog-edit-karir" title="Rubah Data Karir">
                    <table class="table_edit_class_master_show" id="table_sebelum_jadi_pegawai_4">
                        
                        <tr>
                            <td width="195"><span class="style8">Nama Perusahaan </span></td>
                            <td width="3"><span class="style8">:</span></td>
                            <td width="199"><input  style="font-size:12px;margin-bottom:10px" name="txt_nama_perusahaan_jabatan2" type="text" id="txt_nama_perusahaan_jabatan2" size="40" />     </td>
                            <td width="17"><input name="noid_sebelum_menjadi_pegawai" type="hidden" id="noid_sebelum_menjadi_pegawai" /></td>
                        </tr>
                        <tr>
                            <td><span class="style8">Nama Pekerjaan </span></td>
                            <td><span class="style8">:</span></td>
                            <td><input style="font-size:12px;margin-bottom:10px"  name="txt_nama_pekerjaan2" type="text" id="txt_nama_pekerjaan2" size="30" /></td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td><span class="style8">Jabatan Terakhir </span></td>
                            <td><span class="style8">:</span></td>
                            <td><input style="font-size:12px;margin-bottom:10px" name="txt_jabatan_terakhir_jabatan2" type="text" id="txt_jabatan_terakhir_jabatan2" /></td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td><span class="style8">Masuk</span></td>
                            <td><span class="style8">:</span></td>
                            <td><input style="font-size:12px;margin-bottom:10px;font-size:12px"   name="txt_masuk_jabatan2" type="text" class="hashdatepicker " id="txt_masuk_jabatan2" size="15" /></td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td><span class="style8">Keluar</span></td>
                            <td><span class="style8">:</span></td>
                            <td><input style="font-size:12px;margin-bottom:10px" name="txt_keluar_jabatan2" type="text" class="hashdatepicker " id="txt_keluar_jabatan2" size="15" /></td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td><span class="style8">Gaji Terakhir </span></td>
                            <td><span class="style8">:</span></td>
                            <td><span class="style12">Rp.
                              <input style="font-size:12px;margin-bottom:10px" name="txt_gaji_terakhir2" type="text" id="txt_gaji_terakhir2" />
                          </span></td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td><span class="style8">Alasan Keluar </span></td>
                            <td><span class="style8">:</span></td>
                            <td><input style="font-size:12px;margin-bottom:10px" name="txt_alasan_keluar_jabatan2" type="text" id="txt_alasan_keluar_jabatan2" size="30" /></td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td> <span class="style12">
                            <!--<div class="buttons"> <a  id="btn_simpan_sebelum_jadi_pegawai_2" class="regular"> <img src="<?php  echo base_url() ?>/images/edit.png" alt=""/> Save </a>
                                    <a name="delete_karir"   class="negative" id="delete_karir"> <img src="<?php  echo base_url() ?>/images/cross.png" alt=""/> Delete </a>
                                </div>-->
                            </span></td>
                            <td>&nbsp;</td>
                        </tr>
                    </table>
				</div>	
                    <p>&nbsp;</p>
                    <p>&nbsp;</p>
                    <p>&nbsp;</p>
                    <?php 
                    $no++;
                endforeach;
                ?>
                    <?php 
            }
            ?>
                    								 
					     </div>
					 </div>
				     </div

    </body>
</html>