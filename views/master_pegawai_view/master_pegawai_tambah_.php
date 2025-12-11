<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>

<script type="text/javascript" src="<?php  echo base_url()?>js/masked.js"></script>
<script type="text/javascript" src="<?php  echo base_url()?>js/autocomplete_simple.js"></script> 
<link rel="stylesheet" href="<?php  echo base_url(); ?>css/ui-lightness/base/jquery.ui.all.css">  
<!-- <link rel="stylesheet" href="<?php  echo base_url(); ?>css/jquery.ui.all.css"> -->
<script>
	$(function() {
		$( "#tabs" ).tabs();
	});
	$(function() {
		$( "#tabs_2" ).tabs();
	});
	</script>
<script type="text/javascript">
$(document).ready(function(){
		$("#txtnik_hide").mask("99 99 999");
}); 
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
	
	</script>
 
 <script src="<?php  echo base_url(); ?>js/jq_validate.js"></script>

 
 

 	

<script type="text/javascript">
	
	$(function() {
		$("#txt_tgl_lahir").datepicker({
			changeMonth: true,
			changeYear: true
		});
		
		
		 
		$("#txt_tgl_lahir_istri").datepicker({
			changeMonth: true,
			changeYear: true
		});
		
		
		$("#select_tgl_pernikahan_istri").datepicker({
			changeMonth: true,
			changeYear: true
		});
		
		$("#ayah_tgllahir").datepicker({
			changeMonth: true,
			changeYear: true
		});
		
		$("#ibu_tgllahir").datepicker({
			changeMonth: true,
			changeYear: true
		});
		
		$("#mertua_laki_tgl_lahir").datepicker({
			changeMonth: true,
			changeYear: true
		});
		
		
		
		$("#mertua_perempuan_tgl_lahir").datepicker({
			changeMonth: true,
			changeYear: true
		});
			
			$("#tgl_lahir_anak").datepicker({
			changeMonth: true,
			changeYear: true
		});	
		 
					
	 		
		$("#txt_masuk_kursus").datepicker({
			changeMonth: true,
			changeYear: true
		});					
		$("#txt_keluar_kursus").datepicker({
			changeMonth: true,
			changeYear: true
		});								
		$("#txt_masuk_jabatan").datepicker({
			changeMonth: true,
			changeYear: true
		});	
		$("#txt_keluar_jabatan").datepicker({
			changeMonth: true,
			changeYear: true
		});	
		$("#sk_tanggal_perkembangan_jabatan").datepicker({
			changeMonth: true,
			changeYear: true
		});	
		$("#tgl_sk_kepangkatan").datepicker({
			changeMonth: true,
			changeYear: true
		});	
		$("#tgl_sk_penghargaan").datepicker({
			changeMonth: true,
			changeYear: true
		});	
		$("#tgl_sk_sanksi_administratif").datepicker({
			changeMonth: true,
			changeYear: true
		});	
		$("#tgl_sk_hukuman_jabatan").datepicker({	
		
			changeMonth: true,
			changeYear: true
		});	
		$("#tgl_sk_keterangan").datepicker({
			changeMonth: true,
			changeYear: true
		});	
			
					
		$("#tgl_sk_penghargaan").datepicker({
			changeMonth: true,
			changeYear: true
		});		
					
		$("#txt_tgl_ijasah").datepicker({
			changeMonth: true,
			changeYear: true
		});				
					
			
		$("#tgl_sertifikat_kursus").datepicker({
			changeMonth: true,
			changeYear: true
		});
		
		
		
		
		$("#tgl_sertifikat_kursus" ).change(function() {
             $( "#tgl_sertifikat_kursus" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });
		
			
		$("#txt_tgl_ijasah" ).change(function() {
             $( "#txt_tgl_ijasah" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });
	 
		$("#txt_keluar_kursus" ).change(function() {
             $( "#txt_keluar_kursus" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });		
		$("#tgl_sk_penghargaan" ).change(function() {
             $( "#tgl_sk_penghargaan" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });	
			
			
		$("#tgl_lahir_anak" ).change(function() {
             $( "#tgl_lahir_anak" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });	
			
			
		$("#txt_tgl_lahir" ).change(function() {
             $( "#txt_tgl_lahir" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });	
		 
		$("#txt_untuk_ms_kerja_per" ).change(function() {
             $( "#txt_untuk_ms_kerja_per" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });
	 
		 
		 $("#txt_tgl_lahir_istri" ).change(function() {
             $( "#txt_tgl_lahir_istri" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });
		 
		 $("#select_tgl_pernikahan_istri" ).change(function() {
             $( "#select_tgl_pernikahan_istri" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });
		 
		 $("#ayah_tgllahir" ).change(function() {
             $( "#ayah_tgllahir" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });
		 
		 $("#ibu_tgllahir" ).change(function() {
             $( "#ibu_tgllahir" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });
		 
		 $("#mertua_laki_tgl_lahir" ).change(function() {
             $( "#mertua_laki_tgl_lahir" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });
		 
		 $("#mertua_perempuan_tgl_lahir" ).change(function() {
             $( "#mertua_perempuan_tgl_lahir" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         }); 
		 
		  
		 
		 
		 
		 
		 
		  $("#txt_masuk_kursus" ).change(function() {
             $( "#txt_masuk_kursus" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });  
		 
		  $("#txt_masuk_jabatan" ).change(function() {
             $( "#txt_masuk_jabatan" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });  
		 
		  $("#txt_keluar_jabatan" ).change(function() {
             $( "#txt_keluar_jabatan" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });  
		 
		  $("#sk_tanggal_perkembangan_jabatan" ).change(function() {
             $( "#sk_tanggal_perkembangan_jabatan" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });  
		 
		  $("#tgl_sk_kepangkatan" ).change(function() {
             $( "#tgl_sk_kepangkatan" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });  
		 
		  $("#tgl_sk_penghargaan" ).change(function() {
             $( "#txt_keluar_pendidikan" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });  
		 
		  $("#tgl_sk_sanksi_administratif" ).change(function() {
             $( "#tgl_sk_sanksi_administratif" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });  
		 
		  $("#txt_keluar_pendidikan" ).change(function() {
             $( "#txt_keluar_pendidikan" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });  
		 
		  $("#tgl_sk_hukuman_jabatan" ).change(function() {
             $( "#tgl_sk_hukuman_jabatan" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });  
		 
		  $("#tgl_sk_keterangan" ).change(function() {
             $( "#tgl_sk_keterangan" ).datepicker( "option", "dateFormat","dd-mm-yy" );
         });  
		 
		 
		 $( "#select_noid_seleksi" ).combobox();
		 $( "#toggle" ).click(function() {
			$( "#select_noid_seleksi" ).toggle();
		});
		 $( "#txt_prov_pegawai" ).combobox();
		 $( "#toggle" ).click(function() {
			$( "#txt_prov_pegawai" ).toggle();
		});

 		$( "#txt_kab_or_kota_pegawai" ).combobox();
		 $( "#toggle" ).click(function() {
			$( "#txt_kab_or_kota_pegawai" ).toggle();
		});

		 
		 
		 
		  $("#select_nik_perm" ).combobox();
		 $("#toggle" ).click(function() {
		 $("#select_nik_perm" ).toggle();
		}); 
		 
	 });
</script>

 
<script type="text/javascript">
$(document).ready(function() {
 CI_ROOT = "<?php  echo base_url()  ?>";
  $("#txtnik_hide").change(function() 
	{
		var nik = $("#txtnik_hide").val();
		$("#stts").html('Sedang mengecek Nik...');
		$.ajax({
			type: "POST",  
			url:  CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/cek_av_nik/",
			data: "nik="+ nik,
			success: function(hasil){  
			$("#stts").ajaxComplete(function(event, request){ 
			 if(nik == '')
				{ 
					$("#stts").html('<img src="'+CI_ROOT+'/images/del_small.png" align="absmiddle"> <font color="red"><b>Nik Harus Diisi</b></font>');
					$("#ceknik2").val("");
				}
				if(hasil == 'yes' && nik != '')
				{ 
					$("#stts").html('<img src="'+CI_ROOT+'/images/1.png" align="absmiddle"> <font color="blue"><b></b></font>');
					$("#ceknik2").val("yes");
                    
				}  
				else  if(hasil == 'no')
				{  
					$("#stts").html('<img src="'+CI_ROOT+'/images/del_small.png" align="absmiddle"> <font color="red"><b>Nik Sudah Ada</b></font>');
					$("#ceknik2").val("no");
				}  
		   });
		   } 
		   
		  }); 
	return false;
	});
	 
});
</script> 
<script type="text/javascript">
$(document).ready(function(){
 CI_ROOT = "<?php  echo base_url()  ?>";
 var p_session = $("input#txtsession_id").val(); 
 <!---------------------------------------------- Anak   --------------------------------------!> 
	$('.reset_btn').click(function(){
			
    $.ajax({
   type: "POST",
   url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/delete_presession/",
   data: "p_session="+p_session, 
   cache: false,
   success: function()
   { 
		 alert('Sukses Hapus Data');
   }
 	});
 });


$('.save_all').click(function(){

var $nik = $("input#txtnik_hide").val(); 
var $tgl_capeg = $("input#txt_tgl_capeg").val(); 
var $tgl_masuk_x = $("input#txt_tgl_masuk_pegawai").val();
var $tgl_sk = $("input#txt_tgl_sk").val();
var $no_sk = $("input#txt_nomor_sk").val();
 
var $stat_kerja = $("#status_kerja_pegawai").val(); 	 
var $stat_aktif = $("#status_aktif_pegawai").val(); 	 
var $ceknik2 = $("#ceknik2").val()

if ($nik=='' )
{$('#ceknik').val("Required");}
if ($tgl_capeg=='' )
{$('#cek_tgl_capeg').val("Required");}
if ($tgl_masuk_x=='' )
{$('#cek_tgl_masuk').val("Required");}
if ($stat_kerja=='' )
{$('#cek_stat_kerja').val("Required");}
if ($stat_aktif=='' )
{$('#cek_stat_aktif').val("Required");}
if ($tgl_sk=='' )
{$('#cek_tgl_sk').val("Required");}
if ($no_sk=='' )
{$('#cek_no_sk').val("Required");}



if ($nik!='' )
{$('#ceknik').val("");}
if ($tgl_capeg!='' )
{$('#cek_tgl_capeg').val("");}
if ($tgl_masuk_x!='' )
{$('#cek_tgl_masuk').val("");}
if ($stat_kerja!='' )
{$('#cek_stat_kerja').val("");}
if ($stat_aktif!='' )
{$('#cek_stat_aktif').val("");}
if ($ceknik2=='no' )
{alert('Nik sudah digunakan ,Harap diganti....');}
if ($nik=='' )
{alert('Nik Tidak Boleh Kosong....');}
 
if($nik != '' &&  $tgl_capeg!='' && $tgl_masuk_x!='' && $tgl_sk!='' && $no_sk!=''  ) 
{
 
    $('#table_anak tr').each(function() {
		var 
		$tds = $(this).find('td');
		if($tds.length != 1) {
		var 
		$nm_anak = $tds.eq(0).text(); 
		$tmplahir = $tds.eq(1).text(); 
		$tanggallahir = $tds.eq(2).text(); 
		$gender = $tds.eq(3).text(); 
		$aktelahir = $tds.eq(4).text(); 
		$status = $tds.eq(5).text(); 
		$pendidikan = $tds.eq(6).text(); 
		$keterangan = $tds.eq(7).text(); 
		

 		
		$.ajax({
   		type: "POST",
   		url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_anak/",
   		data: "nik="+$nik+"&nama_anak="+$nm_anak+"&akte_lahir="+$aktelahir+"&status_anak="+$status+"&pendidikan_anak="+$pendidikan+"&tgl_lahir="+$tanggallahir+"&tmp_lahir="+$tmplahir,
   		cache: false,
   		success: function()
		{ 
		
		}
		});
	 
			  <!-- alert("nik="+$nik+"<br>&nama_anak="+$nm_anak+"&tmp_lahir="+$tmplahir+"&tgl_lahir="+$tanggallahir+"&gender="+$gender+"&akte_lahir="+$aktelahir+"&status_anak="+$status+"&pendidikan_anak="+$pendidikan+"&keterangan_anak="+$keterangan);  --> 
		
		}
	 });	
	  
 
 <!-- Insert Into Mpep Sekolah -->
 $('#table_pendidikan tr').each(function() {
		var 
		$tds = $(this).find('td');
		if($tds.length != 1) {
		var 
		$nm_sekolah = $tds.eq(0).text(); 
		$jenjang = $tds.eq(1).text(); 
		$tahun_masuk = $tds.eq(2).text(); 
		$tahun_keluar = $tds.eq(3).text(); 
		$no_ijasah = $tds.eq(4).text(); 
		$tgl_ijasah = $tds.eq(5).text(); 
		$gelar = $tds.eq(6).text(); 
		$nilai_akhir = $tds.eq(7).text(); 
 		

 		 $.ajax({
		   type: "POST",
		   url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_pendidikan/",
		   data: "nik="+$nik+"&nama_sekolah="+$nm_sekolah+"&masuk_sekolah="+$tahun_masuk+"&keluar_sekolah="+$tahun_keluar+"&nilai="+$nilai_akhir+"&no_ijasah="+$no_ijasah+"&gelar="+$gelar+"&tgl_ijasah="+$tgl_ijasah+"&jenjang="+$jenjang,
   cache: false,
   success: function()
   { 
   }
 });
		<!-- alert('Curr Source Language: ' + $nm_sekolah +' '+ $tahun_masuk + ''+ $tahun_keluar +' '+ $no_ijasah + $tgl_ijasah +' '+ $gelar +' '+ $nilai_akhir); --> 
		}
	 });	 
 
  $('#table_kursus tr').each(function() {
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
 
		
		 
		$.ajax({
	   type: "POST",
	   url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_kursus/",
	   data: "nik="+$nik+"&nama_kursus="+$nm_kursus+"&alamat_kursus="+$alamat+"&masuk_kursus="+$tahun_masuk+"&keluar_kursus="+$tahun_keluar+"&lembaga="+$lembaga+"&no_ijasah_kursus="+$no_sertifikat+"&tgl_sertifikat="+$tanggal_sertifikat,
	   cache: false,
	   success: function()
	   { 
	   }
	 });
 		
		<!--  alert('Curr Source Language: ' + $nm_kursus +' '+ $lembaga + ''+ $alamat +' '+ $tahun_masuk + $tahun_keluar +' '+ $no_sertifikat +' '+ $tanggal_sertifikat); -->
		
		}
	 });	 
	 
	 
	 
  $('#table_sebelum_menjadi_pegawai tr').each(function() {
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
 
	
		$.ajax({
   			type: "POST",
   			url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_karir/",
		    data: "nik="+$nik+"&nama_perusahaan_jabatan="+$nm_perusahaan_sb+"&nama_pekerjaan="+$nm_pekerjaan_sb+"&jabatan_terakhir_jabatan="+						$jab_akhir+"&masuk_jabatan="+$tahun_masuk_sb+"&keluar_jabatan="+$tahun_keluar_sb+"&gaji_terakhir_jabatan="+$gj_akhir_sb+"&alasan_keluar_jabatan="+$alasan_kluar_sb,
			cache: false,
		    success: function()
		   {
		   }
		 });
			 <!-- alert('Curr Source Language: ' + $nm_perusahaan_sb +' '+ $nm_pekerjaan_sb + ''+ $jab_akhir +' '+ $tahun_masuk_sb + $tahun_keluar_sb +' '+ $gj_akhir_sb +' '+ $alasan_kluar_sb); -->
		
		
		
 			}
		 });	 
 
 
 	var $nik = $("input#txtnik_hide").val(); 
 	var nama_pegawai_1 = $("input#txtnama_pegawai").val(); 
 	var gelar_depan_1 = $("input#txt_gelar_depan").val(); 
 	var gelar_belakang_1 = $("input#txt_gelar_belakang_pegawai").val(); 
 	var tempat_lahir_1 = $("input#txt_tmp_lahir").val(); 
 	var tanggal_lahir_1 = $("input#txt_tgl_lahir").val(); 
	 
   	var jenis_kelamin_1 = $("#select_jenis_kelamin_pegawai").val(); 
 	var status_kawin_1 = $("#select_status_kawin_pegawai").val(); 




 	var agama_1 = $("#agama_pagawai").val(); 
 
	var marga_1 = $("input#txt_suku_marga_pegawai").val(); 
 	var alamat_1 = $("select").val(); 
 
    var email_1 = $("input#txtemail").val(); 
 	var golongan_darah_1 = $("#select_gol_darah").val(); 
 	var kebangsaan_1 = $("#txt_kebangsaan").val(); 
   
    
    var alamat_1 = $("input#txt_alamat_pegawai").val(); 
 	var rt_rw_1 = $("input#txt_rtrw_pegawai").val(); 
 	var desa_kelurahan_1 = $("input#txt_desa_kelurahan_pegawai").val(); 
    var kecamatan_1 = $("input#txt_kecamatan").val();    
    var kab_kota_1 = $("#txt_kab_or_kota_pegawai").val(); 
    var kode_pos_1 = $("input#txt_kode_pos").val();    
    var provinsi_1 = $("#txt_prov_pegawai").val(); 
    var telpon_1 = $("input#txt_telf_pegawai").val(); 
    var hp_1 = $("input#txt_hp_pegawai").val();     
    
    var tgl_masuk = $("input#txt_tgl_masuk_pegawai").val(); 
    var tgl_capeg = $("input#txt_tgl_capeg").val(); 
    var jenis_pegawai = $("#status_kerja_pegawai").val(); 
    var status_pegawai = $("#status_aktif_pegawai").val(); 
    
    var jabatan_1 = $("input#select_jabatan").val(); 
    var lokasi_1 = $("input#select_lokasi_kerja").val(); 
    var unit_kerja_1 = $("input#select_unit_kerja").val();     
    
    var nama_istri_1 = $("input#txtnama_istri").val(); 
    var tmp_lahir_istri_1 = $("input#txt_tmpt_lahir_istri").val(); 
    var tgl_lahir_istri_1 = $("input#txt_tgl_lahir_istri").val(); 
    var tgl_nikah_istri_1 = $("input#select_tgl_pernikahan_istri").val(); 
    var status_istri_1 = $("#select_status_pekerjaan_istri").val(); 
    var pekerjaan_istri_1 = $("#select_pekerjaan_istri").val(); 
    var agama_istri_1 = $("#txt_agama_istri").val(); 
    var pendidikan_istri_1 = $("#select_pendidikan_istri").val(); 
     
    var nama_ayah_1 = $("input#ayah_nama").val(); 
    var tmp_lahir_ayah_1 = $("input#ayah_tmplahir").val(); 
    var tgl_lahir_ayah_1 = $("input#ayah_tgllahir").val();  
    var status_ayah_1 = $("#ayah_status").val(); 
    var pekerjaan_ayah_1 = $("#ayah_pekerjaan").val(); 
    var agama_ayah_1 = $("#ayah_agama").val(); 
    var pendidikan_ayah_1 = $("#ayah_pendidikan").val();  
    var alamat_ayah_1 = $("input#ayah_alamat").val();  
     
    var nama_ibu_1 = $("input#ibu_nama").val(); 
    var tmp_lahir_ibu_1 = $("input#ibu_tmplahir").val(); 
    var tgl_lahir_ibu_1 = $("input#ibu_tgllahir").val();   
    var status_ibu_1 = $("#ibu_status").val(); 
    var pekerjaan_ibu_1 = $("#ibu_pekerjaan").val(); 
    var agama_ibu_1 = $("#ibu_agama").val(); 
    var pendidikan_ibu_1 = $("#ibu_pendidikan").val();  
    var alamat_ibu_1 = $("input#ibu_alamat").val();  
    
    var nama_mertua_laki_1 = $("input#mertua_laki_nama").val(); 
    var tmp_lahir_mertua_laki_1 = $("input#mertua_laki_tmp_lahir").val(); 
    var tgl_lahir_mertua_laki_1 = $("input#mertua_laki_tgl_lahir").val();  
    var status_mertua_laki_1 = $("#mertua_laki_status").val(); 
    var pekerjaan_mertua_laki_1 = $("#mertua_laki_pekerjaan").val(); 
    var agama_mertua_laki_1 = $("#select_agama_mertua_laki").val(); 
    var pendidikan_mertua_laki_1 = $("#mertua_laki_pendidikan").val();  
    var alamat_mertua_laki_1 = $("input#mertua_laki_alamat").val();  
    
    var nama_mertua_pr_1 = $("input#mertua_perempuan_nama").val(); 
    var tmp_lahir_mertua_pr_1 = $("input#mertua_perempuan_tmp_lahir").val(); 
    var tgl_lahir_mertua_pr_1 = $("input#mertua_perempuan_tgl_lahir").val();  
    var status_mertua_pr_1 = $("#mertua_perempuan_status").val(); 
    var pekerjaan_mertua_pr_1 = $("#mertua_perempuan_pekerjaan").val(); 
    var agama_mertua_pr_1 = $("#mertua_perempuan_agama").val(); 
    var pendidikan_mertua_pr_1 = $("#mertua_perempuan_pendidikan").val();  
    var alamat_mertua_pr_1 = $("input#ibu_mertua_alamat").val(); 
 	var alamat_mertua_pr_1 = $("input#ibu_mertua_alamat").val(); 
	var no_seleksi_1 = $("input#no_seleksi").val();
	var peminta_1 = $("input#txtid_peminta").val();
	var grup_roles_1 = $("#grup_roles").val();
	var select_pangkat_1 = $("#select_pangkat").val();
	
	var tgl_sk_1 = $("input#txt_tgl_sk").val(); 
	var no_sk_1 = $("#txt_nomor_sk").val();
	
 	$.ajax({
   			type: "POST",
   			url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/add_new_employee/",
		    data: "nik="+$nik+"&txtnama_pegawai="+nama_pegawai_1+"&txt_gelar_depan="+gelar_depan_1+"&txt_gelar_belakang_pegawai="+gelar_belakang_1+"&txt_tmp_lahir="+tempat_lahir_1+"&select_gol_darah="+select_gol_darah+"&txt_tgl_lahir="+tanggal_lahir_1+"&select_jenis_kelamin_pegawai="+jenis_kelamin_1+"&select_status_kawin_pegawai="+status_kawin_1+"&agama_pagawai="+agama_1+"&txt_suku_marga_pegawai="+marga_1+"&txt_alamat_pegawai="+alamat_1+"&txt_rtrw_pegawai="+rt_rw_1+"&txt_desa_kelurahan_pegawai="+desa_kelurahan_1+"&txt_kecamatan="+kecamatan_1+"&txt_kab_or_kota_pegawai="+kab_kota_1+"&txt_kode_pos="+kode_pos_1+"&txt_prov_pegawai="+provinsi_1+"&txt_telf_pegawai="+telpon_1+"&txt_hp_pegawai="+hp_1+"&txtemail="+email_1+"&status_kerja_pegawai="+jenis_pegawai+"&status_aktif_pegawai="+status_pegawai+"&txt_kebangsaan="+kebangsaan_1+"&txt_tgl_capeg="+tgl_capeg+"&txt_tgl_masuk_pegawai="+tgl_masuk+"&select_jabatan="+jabatan_1+"&select_unit_kerja="+unit_kerja_1+"&select_lokasi_kerja="+lokasi_1+"&txtnama_istri="+nama_istri_1+"&txt_tmpt_lahir_istri="+tmp_lahir_istri_1+"&txt_tgl_lahir_istri="+tgl_lahir_istri_1+"&txt_agama_istri="+agama_istri_1+"&select_pendidikan_istri="+pendidikan_istri_1+"&select_pekerjaan_istri="+pekerjaan_istri_1+"&select_tgl_pernikahan_istri="+tgl_nikah_istri_1+"&select_status_pekerjaan_istri="+status_istri_1+"&ayah_nama="+nama_ayah_1+"&ayah_tmplahir="+tmp_lahir_ayah_1+"&ayah_tgllahir="+tgl_lahir_ayah_1+"&ayah_agama="+agama_ayah_1+"&ayah_pendidikan="+pendidikan_ayah_1+"&ayah_pekerjaan="+pekerjaan_ayah_1+"&ayah_status="+status_ayah_1+"&ayah_alamat="+alamat_ayah_1+"&ibu_nama="+nama_ibu_1+"&ibu_tmplahir="+tmp_lahir_ibu_1+"&ibu_tgllahir="+tgl_lahir_ibu_1+"&ibu_agama="+agama_ibu_1+"&ibu_pendidikan="+pendidikan_ibu_1+"&ibu_pekerjaan="+pekerjaan_ibu_1+"&ibu_status="+status_ibu_1+"&ibu_alamat="+alamat_ibu_1+"&mertua_laki_nama="+nama_mertua_laki_1+"&mertua_laki_tmp_lahir="+tmp_lahir_mertua_laki_1+"&mertua_laki_tgl_lahir="+tgl_lahir_mertua_laki_1+"&select_agama_mertua_laki="+agama_mertua_laki_1+"&mertua_laki_pendidikan="+pendidikan_mertua_laki_1+"&mertua_laki_pekerjaan="+pekerjaan_mertua_laki_1+ "&mertua_laki_status="+status_mertua_laki_1+"&mertua_laki_alamat="+alamat_mertua_laki_1+"&mertua_perempuan_nama="+nama_mertua_pr_1+"&mertua_perempuan_tmp_lahir="+tmp_lahir_mertua_pr_1+"&mertua_perempuan_tgl_lahir="+tgl_lahir_mertua_pr_1+"&mertua_perempuan_agama="+agama_mertua_pr_1+"&mertua_perempuan_pendidikan="+pendidikan_mertua_pr_1+"&mertua_perempuan_pekerjaan="+pekerjaan_mertua_pr_1+"&mertua_perempuan_status="+status_mertua_pr_1+"&ibu_mertua_alamat="+alamat_mertua_pr_1+"&peminta="+peminta_1+"&no_seleksi="+no_seleksi_1+"&grup_roles="+grup_roles_1+"&select_pangkat="+select_pangkat_1+"&tgl_sk="+tgl_sk_1+"&no_sk="+no_sk_1,
			cache: false,
		    success: function()
		   {
		   }
		 });
		 
		 
 
 alert('Sukses Tambah Data Pegawai');
//window.location.href = "<?php  echo base_url()."master_pegawai_controller/master_pegawai_controller/index" ?>";
 	
 
 
 
 	}
 }); <!-- End Of Class Save All -->
 



	$('#tambah_anak_btn').click(function(){
		var nik = $("input#txtnik_hide").val(); 
		var nama_anak = $("input#txtnama_anak").val(); 
		var temp_lahir_anak = $("input#txttempat_lahir_anak").val(); 
		var tgl_lahir_anak = $("input#tgl_lahir_anak").val(); 
		var gender_anak = $("#gender").val(); 
		var akte_kelahiran_anak = $("input#txt_akte_kelahiran_anak").val(); 
	    var status_anak = $("#txtstatus_anak").val(); 
		var pendidikan_anak = $("#pendidikan_anak").val(); 
		var keterangan_anak = $("input#txtketerangan_anak").val(); 
	
	
	 
		$("#table_anak").append("<tr> <td  bgcolor='#ffffff'>"+ nama_anak +"</td> <td  bgcolor='#ffffff'>" + temp_lahir_anak  + "</td> <td  bgcolor='#ffffff'> " + tgl_lahir_anak  + "</td>  <td  bgcolor='#ffffff'> " + gender_anak  + " </td> <td  bgcolor='#ffffff'> " + akte_kelahiran_anak  + "</td> <td  bgcolor='#ffffff'> " + status_anak  + " </td> <td  bgcolor='#ffffff'> " + pendidikan_anak  + " </td> <td  bgcolor='#ffffff'> "+ keterangan_anak +" </td> <td bgcolor='#ffffff'></td> </tr>");
			 
	 
});	

	
<!---------------------------------------------- Pendidikan   --------------------------------------!> 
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
	 	var jenjang = $("#jenjang").val(); 

 
 
 		$("#table_pendidikan").append("<tr> <td  bgcolor='#ffffff'>"+ nama_sekolah +"</td>  <td  bgcolor='#ffffff' style='text-align:center'>"+ jenjang +"</td>  <td   bgcolor='#ffffff'  style='text-align:center'>"+ masuk_sekolah +"</td> <td  bgcolor='#ffffff'  style='text-align:center'>" + keluar_sekolah  + "</td> <td  bgcolor='#ffffff'> " + ijasah  + "</td>  <td  bgcolor='#ffffff'  style='text-align:center'>"+tglijasah+"</td> <td  bgcolor='#ffffff'  style='text-align:center'> " + gelar  + "</td> <td  bgcolor='#ffffff'  style='text-align:center'> " + nilai  + " </td>  </tr>");
	
	
	    $("input#txt_nama_pendidikan").val(''); 
		$("input#txt_no_ijasah").val(''); 
		$("input#txt_tgl_ijasah").val(''); 
		$("input#txtgelar").val(''); 
		$("input#txt_masuk_pendidikan").val(''); 
		$("input#txt_keluar_pendidikan").val('');
		$("input#txt_nilai_akhir").val('');
		$("input#jenjang").val('');
		
		
		});	 
<!---------------------------------------------- Kursus   --------------------------------------!> 

$('#btn_simpan_kursus').click(function(){
		var nik = $("input#txtnik_hide").val();
		var nama_kursus = $("input#txt_nama_kursus").val(); 
	 	var alamat_kursus = $("input#txt_kursus_alamat").val(); 
	 	var masuk_kursus = $("input#txt_masuk_kursus").val(); 
 		var lembaga = $("input#txt_kursus_lembaga").val(); 
	 	var keluar_kursus = $("input#txt_keluar_kursus").val(); 
	 	var no_ijasah_kursus = $("input#txt_no_ijasah_kursus").val(); 
	 	var tgl_sertifikat_kursus = $("input#tgl_sertifikat_kursus").val(); 
	 
 	 

 $("#table_kursus").append("<tr> <td  bgcolor='#ffffff'>"+ nama_kursus +"</td> <td  bgcolor='#ffffff' style='text-align:center'>" + lembaga  + "</td> <td  bgcolor='#ffffff' style='text-align:center'> " + alamat_kursus  + "</td>  <td  bgcolor='#ffffff' style='text-align:center'> " + masuk_kursus  + " </td> <td  bgcolor='#ffffff' style='text-align:center'> " + keluar_kursus  + "</td> <td  bgcolor='#ffffff' style='text-align:center'> " + no_ijasah_kursus + " </td>  <td  bgcolor='#ffffff' style='text-align:center'> " + tgl_sertifikat_kursus + " </td> </tr>");
		
	  $("input#txt_nama_kursus").val(''); 
	  $("input#txt_kursus_alamat").val(''); 
	  $("input#txt_masuk_kursus").val(''); 
 	  $("input#txt_kursus_lembaga").val(''); 
	  $("input#txt_keluar_kursus").val(''); 
	  $("input#txt_no_ijasah_kursus").val(''); 
	  $("input#tgl_sertifikat_kursus").val(''); 
 
	});	
	<!---------------------------------------------- Sebelum Menjadi Pegawai    --------------------------------------!> 

	$('#btn_simpan_sebelum_jadi_pegawai').click(function(){
		var nik = $("input#txtnik_hide").val(); 
	 	var nama_perusahaan_jabatan = $("input#txt_nama_perusahaan_jabatan").val(); 
	 	var nama_pekerjaan = $("input#txt_nama_pekerjaan").val(); 
	 	var jabatan_terakhir_jabatan = $("input#txt_jabatan_terakhir_jabatan").val(); 
	 	var masuk_jabatan = $("input#txt_masuk_jabatan").val(); 
	 	var keluar_jabatan = $("input#txt_keluar_jabatan").val(); 
	 	var gaji_terakhir_jabatan = $("input#txt_gaji_terakhir").val(); 
	 	var alasan_keluar_jabatan = $("input#txt_alasan_keluar_jabatan").val(); 
  
  		 

 $("#table_sebelum_menjadi_pegawai").append("<tr> <td  bgcolor='#ffffff'>"+ nama_perusahaan_jabatan +"</td> <td  bgcolor='#ffffff' style='text-align:center'>" + nama_pekerjaan  + "</td> <td  bgcolor='#ffffff' style='text-align:center'> " + jabatan_terakhir_jabatan  + "</td>  <td  bgcolor='#ffffff' style='text-align:center'> " + masuk_jabatan  + " </td> <td  bgcolor='#ffffff' style='text-align:center'> " + keluar_jabatan  + "</td> <td  bgcolor='#ffffff' style='text-align:center'> " + gaji_terakhir_jabatan  + " </td> <td  bgcolor='#ffffff' style='text-align:center'> " + alasan_keluar_jabatan  + " </td>  </tr>");
	
	  $("#txt_nama_perusahaan_jabatan").val(''); 
	  $("#txt_nama_perusahaan_jabatan").val(''); 
	  $("#txt_nama_pekerjaan").val(''); 
 	  $("#txt_jabatan_terakhir_jabatan").val(''); 
	  $("#txt_masuk_jabatan").val(''); 
	  $("#txt_keluar_jabatan").val(''); 
	  $("#txt_gaji_terakhir").val(''); 
	  $("#txt_alasan_keluar_jabatan").val(''); 
	});	

	
 
	<!---------------------------------------------- Perkembangan Jabatan    --------------------------------------!> 

	 
	
	
<!---------------------------------------------- Kepangkatan    --------------------------------------!> 
 
		
	
<!---------------------------------------------- Penghargaan    --------------------------------------!> 
 

	
<!---------------------------------------------- Sanksi Administratif     --------------------------------------!> 
 
	

<!---------------------------------------------- Hukuman Jabatan     --------------------------------------!> 

	 
	
<!----------------------------------------------Keterangan Lain Lain   --------------------------------------!> 
 


	
<!----------------------------------------------Keahlian Khusus --------------------------------------!> 

	 
			
			
	<!----------------------------------------------Penilaian  --------------------------------------!> 		
	 
	});
</script>

	
	
<script type="text/javascript">
 
$(document).ready(function(){
$('.overlay_my').hide();
 	$('#test').click(function(){ 
		$('.overlay_my').fadeIn("fast");
		});
		
 	$('#tombol').click(function(){ 
		$('.overlay_my').fadeOut("fast");
		 window.location.reload(true);

	});
});

 
</script>


<style type="text/css">
<!--
.style2 {color: #FF2323230}
-->
</style>
</head>
<body>
<div id="page_information" style="margin-top:10px">
 Profil Pegawai  &raquo;  Penempatan Kerja Pegawai &raquo; Tambah Profil Pegawai  
 </div> 
 <script type="text/javascript">
        CI_ROOT = "<?php  base_url() ?>";
    </script>
 
 
  <?php 
 /* 	$d=base_url();
  	$q=mysql_query("select nik   from sp2_pegawai where nik='$nik'");
	$qresult=mysql_num_rows($q);
	if($qresult!='0')				
  	{
		echo "Data Sudah Tersedia<br>";
		//redirect("$d/master_pegawai_controller/master_pegawai_controller/tambah_nik");
	  
	}
	else
	{
*/	
	
  ?>
  
 


 
<input name="txtsession_id" type="hidden" id="txtsession_id" value="" /> 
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
    <?php 
if (empty ($data_pegawai)) {
	//echo "Tidak ada data";
	 
}
else 
{
?>
    <?php  
$d=base_url(); 
$no = 1;
foreach($data_pegawai as $data): 
?>
    <!-- <form id="form_master_utama" name="formformform_master_utama" method="post" action="<?php  $d=base_url(); echo "$d/master_pegawai_controller/master_pegawai_controller/add_new_employee" ?>"> -->
<div id="table_grid_tampung">
  <table id="table_daftar" border="0">
    <tr>
      <th colspan="10">Data Pokok Pegawai</th>
    </tr>
    <tr>
      <td width="221"><p>Nama Lengkap </p></td>
      <td width="3">:</td>
      <td width="144"><input name="txtnama_pegawai" type="text" id="txtnama_pegawai" value="<?php  echo $data->nama  ?>" />      </td>
      <td width="97">&nbsp;</td>
      <td width="189">Nik</td>
      <td>:</td>
      <td>
        <input  name="txtnik_hide" type="text" id="txtnik_hide" />
        <input name="no_seleksi" type="hidden" id="no_seleksi" value="<?php  echo $data->no_seleksi  ?>" />    
	  </td>
	  <td style="text-align:left"> <div id="stts" style="text-align:left"></div>
	  <input readonly="readonly" style="border:none;color:#FF2323230" name="ceknik" type="hidden" id="ceknik" /> 	  
      <input readonly="readonly" style="border:none;color:#FF2323230" name="ceknik2" type="hidden" id="ceknik2" /></td>		  
      </tr>
    <tr>
      <td>Gelar Depan </td>
      <td>:</td>
      <td><input name="txt_gelar_depan" type="text" id="txt_gelar_depan" /></td>
      <td>&nbsp;</td>
      <td>Gelar Belakang </td>
      <td width="3">:</td>
      <td width="226"><input name="txt_gelar_belakang_pegawai" type="text" id="txt_gelar_belakang_pegawai" /></td>
      <td width="244">&nbsp;</td>
    </tr>
    <tr>
      <td>Tempat  Lahir </td>
      <td>:</td>
      <td><input name="txt_tmp_lahir" type="text" id="txt_tmp_lahir" value="<?php  echo $data->tmp_lahir ?>" /></td>
      <td>&nbsp;</td>
      <td>Tanggal Lahir </td>
      <td>:</td>
      <td>
	  <input name="txt_tgl_lahir" type="text" id="txt_tgl_lahir" value="<?php  echo $data->tgl_lahir ?>" />	  </td>
      <td>mm-dd-yy</td>
    </tr>
    <tr>
      <td>Jenis Kelamin </td>
      <td>:</td>
      <td><select name="select_jenis_kelamin_pegawai" id="select_jenis_kelamin_pegawai">
	  	  <option><?php  $gender=$data->gender;
		  				if($gender=='P')
						{
						echo "Perempuan";
						}
						else
						{
						echo"Laki-laki";	
						}  ?></option>
          <option>Perempuan</option>
          <option>Laki-laki</option>
        </select>      </td>
      <td>&nbsp;</td>
      <td>Status Kawin </td>
      <td>:</td>
      <td><select name="select_status_kawin_pegawai" id="select_status_kawin_pegawai">
	   <option><?php  $st=$data->status_kawin ;
	   					 switch ($st) 
							{
								case 'K':
									echo'Kawin';
								break;
								case 'BK':
									 echo'Belum Kawin';
								break;
								case 'D':
								   echo'Duda';
								break;
								case 'J':
								   echo'Janda';
								break;
							}    
						
						?></option>
          <option value="Kawin">Kawin</option>
          <option value="Tidak Kawin">Belum Kawin</option>
          <option value="Janda">Janda</option>
          <option value="Duda">Duda</option>
        </select>      </td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Agama</td>
      <td>:</td>
      <td><select name="agama_pagawai" id="agama_pagawai">
	      <option value=""><?php  echo  $data->agama ?></option>
          <option value="Islam">Islam</option>
          <option value="Kristen Katolik">Kristen Katolik</option>
          <option value="Kristen Protestan">Kristen Protestan</option>
          <option value="Hindu">Hindu</option>
          <option value="Budha">Budha</option>
          <option value="Konghuchu">Konghuchu</option>
      </select></td>
      <td>&nbsp;</td>
      <td>Suku Marga </td>
      <td>:</td>
      <td><input name="txt_suku_marga_pegawai" type="text" id="txt_suku_marga_pegawai" value="" /></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Email</td>
      <td>:</td>
      <td><input name="txtemail" type="text" id="txtemail" /></td>
      <td>&nbsp;</td>
      <td>Golongan Darah </td>
      <td>:</td>
      <td><select name="select_gol_darah" id="select_gol_darah">
	  	   <option value=" "><?php  echo $data->gol_darah ?></option>
           <option value="A">A</option>
           <option value="B">B</option>
           <option value="AB">AB</option>
           <option value="O">O</option>
      </select></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>Kebangsaan</td>
      <td>:</td>
      <td><select name="txt_kebangsaan" id="txt_kebangsaan">
          <option value=" "> </option>
          <option value="WNI">WNI</option>
          <option value="WNA">WNA</option>
 
              </select></td>
      <td>&nbsp;</td>
    </tr>
  </table>	
</div>
 <div id="table_grid_tampung">
 <table id="table_daftar">
      <th colspan="6">Alamat Tinggal </th>
    </tr>
    <tr>
      <td>Nama Jalan </td>
      <td>:</td>
      <td><input name="txt_alamat_pegawai" type="text" id="txt_alamat_pegawai" value="<?php  echo $data->alamat ?>" /></td>
      <td>Rt/Rw</td>
      <td>:</td>
      <td><input name="txt_rtrw_pegawai" type="text" id="txt_rtrw_pegawai" /></td>
 
    </tr>
    <tr>
      <td>Desa/Kelurahan</td>
      <td>:</td>
      <td><input name="txt_desa_kelurahan_pegawai" type="text" id="txt_desa_kelurahan_pegawai" /></td>
      <td>Kecamatan</td>
      <td>:</td>
      <td><input name="txt_kecamatan" type="text" id="txt_kecamatan" /></td>
 
    </tr>
    <tr>
      <td>Kab/Kota</td>
      <td>:</td>
      <td><!-- <input name="txt_kab_or_kota_pegawai" type="text" id="txt_kab_or_kota_pegawai" value="<?php  echo $data->kota ?>"/> -->
	   <select id="txt_kab_or_kota_pegawai" name="txt_kab_or_kota_pegawai">
              <option></option>
              <?php 
		  if (empty ($kota)) {
			}
				else 
			{
			foreach ($kota as $datap): 
		  	?>
              <option> <?php  echo $datap->nama_kota ?> </option>
              <?php 
			endforeach; 
			}
			 
		  ?>
            </select>	  </td>
      <td>Kode Pos </td>
      <td>:</td>
      <td><input name="txt_kode_pos" type="text" id="txt_kode_pos" value="<?php  echo $data->kd_pos ?>" /></td>
  
    </tr>
    <tr>
      <td>Provinsi</td>
      <td>:</td>
      <td><!-- <input name="txt_prov_pegawai" type="text" id="txt_prov_pegawai"  /> -->
	   <select id="txt_prov_pegawai" name="txt_prov_pegawai">
              <option></option>
              <?php 
		  if (empty ($propinsi)) {
			}
				else 
			{
			foreach ($propinsi as $datax): 
		  	?>
              <option> <?php  echo $datax->nama_propinsi ?> </option>
              <?php 
			endforeach; 
			}
			 
		  ?>
            </select>	  </td>
      <td>&nbsp;</td>
      <td>:</td>
      <td>&nbsp;</td>
 
    </tr>
    <tr>
      <td>Telepon</td>
      <td>:</td>
      <td><input name="txt_telf_pegawai" type="text" id="txt_telf_pegawai" value="<?php  echo $data->telpon ?>" /></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
 
    </tr>
    <tr>
      <td>Hp</td>
      <td>:</td>
      <td><input name="txt_hp_pegawai" type="text" id="txt_hp_pegawai" value="<?php  echo $data->mobile ?>"  /></td>
      <td>&nbsp;</td>
      <td>:</td>
      <td>&nbsp;</td>
 
    </tr>
  </table>
</div>
 
 
 <div id="table_grid_tampung">
  <table id="table_daftar">
     <tr>
       <th colspan="4">Data Kepegawaian </th>
     </tr>
     <tr>
       <td width="112">Tanggal  Masuk </td>
       <td width="5">:</td>
       <td width="360"><input name="txt_tgl_masuk_pegawai" readonly="readonly" type="text" id="txt_tgl_masuk_pegawai2" value="<?php  echo $tgl_sk;?>" />
         <span class="style2">*</span>
         <input readonly="readonly" style="border:none;color:#FF2323230" name="cek_tgl_masuk" type="text" id="cek_tgl_masuk" /> </td>
       <td width="132">&nbsp;</td>
     </tr>
     <tr>
       <td>Tanggal Capeg </td>
       <td>:</td>
       <td><input name="txt_tgl_capeg" readonly="readonly" type="text" id="txt_tgl_capeg2" value="<?php  echo $tgl_sk;?>" />
         <span class="style2">*</span>
         <input readonly="readonly" style="border:none;color:#FF2323230" name="cek_tgl_capeg" type="text"  id="cek_tgl_capeg" /></td>
       <td>&nbsp;</td>
     </tr>
     <tr>
       <td>Jenis Pegawai </td>
       <td>:</td>
       <td><select name="status_kerja_pegawai" id="status_kerja_pegawai">
         <option> </option>
         <option>Pegawai Tetap</option>
         <option>Calon Pegawai</option>
         <option>Pegawai Kontrak</option>
       </select>
         <span class="style2">*</span>
         <input readonly style="border:none;color:#FF2323230" name="cek_stat_kerja" type="text" id="cek_stat_kerja" /></td>
       <td>&nbsp;</td>
     </tr>
     <tr>
       <td>Tanggal SK </td>
       <td>:</td>
       <td><input name="txt_tgl_sk" readonly="readonly" type="text" id="txt_tgl_sks"  value="<?php  echo $tgl_sk;?>" /> <span class="style2">*
         <input readonly style="border:none;color:#FF2323230"  name="cek_tgl_sk" type="text" id="cek_tgl_sk" />
       </span></td>
       <td>&nbsp;</td>
     </tr>
     <tr>
       <td>Nomor SK </td>
       <td>:</td>
       <td><input readonly="readonly" name="txt_nomor_sk" type="text" id="txt_nomor_sk" value="<?php  echo $no_sk;?>" />
         <span class="style2">*
         <input  readonly style="border:none;color:#FF2323230"  name="cek_no_sk"    type="text" id="cek_no_sk" />
         </span></td>
       <td>&nbsp;</td>
     </tr>
    <!--  <tr>
       <td> Status Pegawai </td>
       <td>:</td>
       <td><select name="status_aktif_pegawai" id="status_aktif_pegawai">
 
         <option>Aktif</option>
         <option>Pensiun</option>
         <option>Mengundurkan Diri</option>
       </select>
         <span class="style2">*</span>
         <input readonly style="border:none;color:#FF2323230" name="cek_stat_aktif" type="text" id="cek_stat_aktif" /></td>
       <td>&nbsp;</td>
     </tr> -->
   </table>
 </div>
     <?php 
 

$no++;
endforeach; 
?>
  <?php 
}
?> 

<?php 
if (empty ($data_permintaan)) {
	echo "Tidak ada data";
	 
}
else 
{
?>
<?php  
$d=base_url(); 
$no = 1;
foreach($data_permintaan as $data): 
?>
<div id="table_grid_tampung">
  <table id="table_daftar">
     <tr>
       <th colspan="6">Kepegawaian</th>
     </tr>
     <tr>
       <td width="88">Jabatan</td>
       <td width="6">&nbsp;</td>
       <td width="236">
	   
	   <input readonly name="txtnama_jabatan" type="text" id="txtnama_jabatan" value="<?php  echo $data->nama_jabatan ?>" size="30" width="100"  style="border:none"/>
	   <input type="hidden" name="txtid_peminta" id="txtid_peminta"  value="<?php  echo $data->permintaan_pegawai_id ?>"  />	 	   </td>
       <td width="63">&nbsp;</td>
       <td width="144">
	   <input name="select_jabatan" type="hidden" id="select_jabatan" value="<?php  echo $data->kd_jabatan ?>" size="30" width="100"   />	   </td>
       <td width="132">&nbsp;</td>
     </tr>
     <tr>
       <td>Area </td>
       <td>&nbsp;</td>
       <td><input  readonly name="txt_lokasi_kerja" type="text" id="txt_lokasi_kerja" value="<?php  echo $data->nama_cabang ?>" size="40" style="border:none"  /></td>
       <td>&nbsp;</td>
       <td><input name="select_lokasi_kerja" type="hidden" id="select_lokasi_kerja" value="<?php  echo $data->kd_cabang ?>"></td>
       <td>&nbsp;</td>
     </tr>
     <tr>
       <td>Unit Kerja </td>
       <td>&nbsp;</td>
       <td><input readonly name="txtunit_kerja" type="text" id="txtunit_kerja" value="<?php  echo $data->nama_unit_kerja ?>" size="40" style="border:none"/></td>
       <td>&nbsp;</td>
       <td><input name="select_unit_kerja" type="hidden" id="select_unit_kerja" value="<?php  echo $data->kd_unit_kerja ?>" /></td>
       <td>&nbsp;</td>
     </tr>
     <tr>
       <td>Pangkat Pegawai </td>
       <td>&nbsp;</td>
       <td><select name="select_pangkat" id="select_pangkat" style="width:40px">
         <option value="0">0</option>
         <option value="1">1</option>
         <option value="2">2</option>
         <option value="3">3</option>
         <option value="4">4</option>
         <option value="5">5</option>
         <option value="6">6</option>
         <option value="7">7</option>
         <option value="8">8</option>
         <option value="9">9</option>
         <option value="10">10</option>
         <option value="11">11</option>
         <option value="12">12</option>
         <option value="13">13</option>
         <option value="14">14</option>
         <option value="15">15</option>
         <option value="16">16</option>
       </select></td>
       <td>&nbsp;</td>
       <td>&nbsp;</td>
       <td>&nbsp;</td>
     </tr>
     <tr>
       <td>Login Roles </td>
       <td>&nbsp;</td>
       <td> 
	   <select name="grup_roles" id="grup_roles">
	   <option></option> 
	<?php 
	if (empty ($data_grup)) {
	 
		}
			else 
		{
		$no = 1;
		$d=base_url(); 
		foreach ($data_grup as $data): 
	?>
	<option value="<?php  echo $data->grup_id  ?>"> <?php  echo $data->grup_nama  ?> </option> 
	<?php 
			$no++;
		endforeach; 
		}
	?>
	</select>
	   </td>
       <td>&nbsp;</td>
       <td>&nbsp;</td>
       <td>&nbsp;</td>
     </tr>
   </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
</div>

     <?php 
$no++;
endforeach; 
?>
  <?php 
}
?> 

 
<div id="table_grid_tampung" style="background-color:#0075E9">
<table id="table_daftar" style="width:200px" >
		<tr>
			<th width="63">
			<p align="left">
			<button id="save_btn" class='save_all'  type="button">Simpan</button>
			<!-- <button id="save_btn" class='reset_btn' type="Reset">Reset</button> -->
			
			
			
			</p>
			</th>
			 <th width="166" style="padding-left:1px;">
			<div id="back_button" style="margin-left:0px;margin-top:4px;font-weight:bold"> 
				<a href="<?php  $d=base_url(); echo $d."master_pegawai_controller/master_pegawai_controller/index";  ?>"> 
			  Kembali </a>
			</div>
		    </th>
		</tr>
 
</table>
</div>
 </div>
	<div id="tabs-2">
		<div id="page_information2" >
		<a href="#" id="div_istri" onclick="return showInfo('info_istri','info_ortu','info_mertua','info_anak','istri_link');"><span class="" id="istri_link">Istri</span></a>
		<a href="#" id="div_ortu" onclick="return showInfo('info_ortu','info_istri','info_mertua','info_anak','ortu_link');"><span class=""  id="ortu_link">Orang Tua</span></a>
		<a href="#" id="div_mertua" onclick="return showInfo('info_mertua','info_ortu','info_istri','info_anak','mertua_link');"><span class=""  id="mertua_link">Mertua</span></a>
		<a href="#" id="div_anak" onclick="return showInfo('info_anak','info_ortu','info_mertua','info_istri','anak_link');"><span class=""  id="anak_link">Anak</span></a>
		</div>
	</div>
	<div id="tabs-3">
		<p>	<p> <div id="table_grid_tampung">
		  <table class="table_class_master_show" id="table_pendidikan">
            <tr>
              <th>Nama Sekolah</th>
              <th>Jenjang</th>
              <th>Masuk</th>
              <th>Keluar</th>
              <th>No. Ijazah</th>
              <th>Tanggal. Ijazah</th>
              <th>Gelar</th>
              <th>Nilai Akhir</th>
            </tr>
          </table>
		</div>
			<p align="left">	
			<div id="table_grid_tampung">	
		            <table  class="table_master_pegawai" id="table_daftar" style="text-align:left">
                      <tr>
                        <th colspan="4">Tambah Pendidikan </th>
                      </tr>
                      <tr>
                        <td width="100">Nama Sekolah </td>
                        <td width="10">:</td>
                        <td><input name="txt_nama_pendidikan" type="text" id="txt_nama_pendidikan" />                        </td>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td>Jenjang</td>
                        <td>:</td>
                        <td>  
                          <select name="jenjang" id="jenjang">
						  <option></option>
						  <option>SD</option>
						  <option>SMP</option>
						  <option>SMA</option>
						  <option>D1</option>
						  <option>D2</option>
						  <option>D3</option>
						  <option>D4</option>
						  <option>S1</option>
						  <option>S2</option>
						  <option>S3</option>

                          </select>
                                    </td>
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
                        <td><input name="txt_keluar_pendidikan" type="text" id="txt_keluar_pendidikan" /></td>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td>No Ijasah </td>
                        <td>:</td>
                        <td><input name="txt_no_ijasah" type="text" id="txt_no_ijasah" /></td>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td>Tanggal Ijasah </td>

                        <td>:</td>
                        <td><input name="txt_tgl_ijasah" type="text" id="txt_tgl_ijasah" /></td>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td>Gelar</td>
                        <td>:</td>
                        <td><input name="txtgelar" type="text" id="txtgelar" /></td>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td>Nilai Akhir </td>
                        <td>:</td>
                        <td><input name="txt_nilai_akhir" type="text" id="txt_nilai_akhir" /></td>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td><div class="buttons"> <a  id="btn_simpan_pendidikan" class="regular"> <img src="<?php  echo base_url() ?>/images/edit.png" alt=""/> Save </a></div></td>
                        <td>&nbsp;</td>
                      </tr>
                    </table>
				    <br/>
              </p>
		</div>
		
		<div id="table_grid_tampung">
 						 <table class="table_class_master_show" id="table_kursus">
				 
						<tr>
				 		<th>Nama Kursus</th>
						<th>Lembaga</th>
						<th>Alamat</th>
						<th>Masuk</th>
						<th>Keluar</th>
						<th>No. Sertifikat</th>
						<th>Tanggal Sertifikat</th>
						</tr>	 
				</table>
		</div>
				
			<div id="table_grid_tampung">	
				         <table class="table_master_pegawai" id="table_daftar" >
                           <tr>
                             <th colspan="4">Tambah Kursus </th>
                           </tr>
                           <tr>
                             <td width="100">Nama Kursus </td>
                             <td width="10">:</td>
                             <td ><input name="txt_nama_kursus" type="text" id="txt_nama_kursus" />                             </td>
                             <td >&nbsp;</td>
                           </tr>
                           <tr>
                             <td>Lembaga</td>
                             <td>:</td>
                             <td><input name="txt_kursus_lembaga" type="text" id="txt_kursus_lembaga" /></td>
                             <td>&nbsp;</td>
                           </tr>
                           <tr>
                             <td>Alamat</td>
                             <td>:</td>
                             <td><input name="txt_kursus_alamat" type="text" id="txt_kursus_alamat" /></td>
                             <td>&nbsp;</td>
                           </tr>
                           <tr>
                             <td>Masuk</td>
                             <td>:</td>
                             <td><input name="txt_masuk_kursus" type="text" id="txt_masuk_kursus" /></td>
                             <td>&nbsp;</td>
                           </tr>
                           <tr>
                             <td>Keluar</td>
                             <td>:</td>
                             <td><input name="txt_keluar_kursus" type="text" id="txt_keluar_kursus" /></td>
                             <td>&nbsp;</td>
                           </tr>
                           <tr>
                             <td>No Sertifikat </td>
                             <td>:</td>
                             <td><input name="txt_no_ijasah_kursus" type="text" id="txt_no_ijasah_kursus" /></td>
                             <td>&nbsp;</td>
                           </tr>
                           <tr>
                             <td>Tanggal Sertifikat </td>
                             <td>:</td>
                             <td><input name="tgl_sertifikat_kursus" type="text" id="tgl_sertifikat_kursus" /></td>
                             <td>&nbsp;</td>
                           </tr>
                           <tr>
                             <td>&nbsp;</td>
                             <td>&nbsp;</td>
                             <td><div class="buttons"> <a  id="btn_simpan_kursus" class="regular"> <img src="<?php  echo base_url()?>images/edit_pegawai.png" alt=""/> Save </a></div></td>
                             <td>&nbsp;</td>
                           </tr>
              </table>
	            <p>&nbsp;</p>
		</div>
	</div>	

<div id="tabs-4">
	<p> <div id="table_grid_tampung">
  <table class="table_class_master_show" id="table_sebelum_menjadi_pegawai" >
 
 
					<tr class="table-header" >

				 		<th>Nama Perusahaan</th>
						<th>Nama Pekerjaan</th>
						<th>Jabatan Terakhir</th>
						<th>Masuk</th>
						<th>Keluar</th>
						<th>Gaji Terakhir</th>
						<th>Alasan Keluar</th>
					</tr> 
								 
								 
	  </table>
			</div>
				
			<div id="table_grid_tampung">	
  <table class="table_master_pegawai" id="table_daftar"  >
    <tr>
      <th colspan="4">Sebelum Menjadi Pegawai </th>
    </tr>
    <tr>
      <td width="100">Nama Perusahaan </td>
      <td width="10">:</td>
      <td ><input name="txt_nama_perusahaan_jabatan" type="text" id="txt_nama_perusahaan_jabatan" />      </td>
      <td width="15">&nbsp;</td>
    </tr>
    <tr>
      <td>Nama Pekerjaan </td>
      <td>:</td>
      <td><input name="txt_nama_pekerjaan" type="text" id="txt_nama_pekerjaan" /></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Jabatan Terakhir </td>
      <td>:</td>
      <td><input name="txt_jabatan_terakhir_jabatan" type="text" id="txt_jabatan_terakhir_jabatan" /></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Masuk</td>
      <td>:</td>
      <td><input name="txt_masuk_jabatan" type="text" id="txt_masuk_jabatan" /></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Keluar</td>
      <td>:</td>
      <td><input name="txt_keluar_jabatan" type="text" id="txt_keluar_jabatan" /></td>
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
      <td><input name="txt_alasan_keluar_jabatan" type="text" id="txt_alasan_keluar_jabatan" /></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td><div class="buttons"> <a  id="btn_simpan_sebelum_jadi_pegawai" class="regular"> <img src="<?php  echo base_url()?>images/edit_pegawai.png" alt=""/> Save </a></div></td>
      <td>&nbsp;</td>
    </tr>
  </table>
  <p><br/>
    </p>
	</div>
				

<p> 
</div>

</div><!-- End Tampung -->




</div><!-- End demo -->

 

 <p>&nbsp;</p>
 <p>&nbsp;</p>
 <p>&nbsp;</p>
 <p>&nbsp;</p>


<!------ Tambah Pendidikan ----------> 
<p>&nbsp;</p>
</body>
</html>