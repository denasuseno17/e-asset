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
     $(document).ready(function() {

            $("#stts").html('Pilih Jenis Pegawai untuk mendapatkan NPP');

     }); 
    
     function generate_npp(){

	var CI_ROOT = "<?php  echo base_url()  ?>";
	var stat;
	var urutan;
	
	if ($('#status_kerja_pegawai').val()=='Pegawai Tetap') { stat ='TP'; }
	else { stat='PK'; }

        $.ajax({
	type: "PUT",  
	url:  CI_ROOT+ "pegawai/get_urutan/",
	//data: "nik=''",
	success: function(hasil){  
	$('#txtnik_hide').val(stat+$.datepicker.formatDate("yym", date)+hasil);
	 $("#stts").html('');
            } 
            
        }); 
 
    }
    </script> 
     
     
     <script type="text/javascript">
   
    $(function() {
        $( "#tabs" ).tabs();
    });
    
    $(function() {
        $( "#tabs_2" ).tabs();
    });
    
    </script>
 <script>
	$(function() {
		$( ".datepicker" ).datepicker();
	});
	</script>
<script type="text/javascript">
function konfirmasi(){
    var pilihan=confirm("Yakin Data ini mau dirubah");
    if(pilihan){
        return true
    }else{
        return false
    }
}
</script> 
<script type="text/javascript">
$(document).ready(function() {
    CI_ROOT = "<?php  echo base_url()  ?>";
    var p_session = $("input#txtsession_id").val(); 
    $("#txtnik_hide").change(function() 
    {
        var nik = $("#txtnik_hide").val();
        $("#stts").html('Sedang mengecek Nik...');
        $.ajax({
	type: "POST",  
	url:  CI_ROOT+ "pegawai/cek_av_nik/",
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
    
    $('.reset_btn').click(function(){
        $.ajax({
type: "POST",
url: CI_ROOT+ "pegawai/delete_presession/",
data: "p_session="+p_session, 
cache: false,
success: function()
            { 
                alert('Sukses Hapus Data');
            }
        });
    });
    
    
    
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

<script type="text/javascript">

$(function() {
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
    CI_ROOT = "<?php  echo base_url()  ?>";
    
    <!--------- HIDE FIRTS ROW ----------> 
    $("#table_anak td:nth-child(1)").hide();
    $("#table_anak td:nth-child(1),#table_anak th:nth-child(1)").hide();
    
    $("#table_anak_nw td:nth-child(1)").hide();
    $("#table_anak_nw td:nth-child(1),#table_anak_nw th:nth-child(1)").hide();
    
    
    

    $("#table_pendidikan td:nth-child(1)").hide();
    $("#table_pendidikan td:nth-child(1),#table_pendidikan th:nth-child(1)").hide();

    $("#table_pendidikan_nw td:nth-child(1)").hide();
    $("#table_pendidikan_nw td:nth-child(1),#table_pendidikan_nw th:nth-child(1)").hide();



    $("#table_kursus td:nth-child(1)").hide();
    $("#table_kursus td:nth-child(1),#table_kursus th:nth-child(1)").hide();

    $("#table_kursus_nw td:nth-child(1)").hide();
    $("#table_kursus_nw td:nth-child(1),#table_kursus_nw th:nth-child(1)").hide();


    $("#table_sebelum_menjadi_pegawai td:nth-child(1)").hide();
    $("#table_sebelum_menjadi_pegawai td:nth-child(1),#table_sebelum_menjadi_pegawai th:nth-child(1)").hide();

    $("#table_sebelum_menjadi_pegawai_nw td:nth-child(1)").hide();
    $("#table_sebelum_menjadi_pegawai_nw td:nth-child(1),#table_sebelum_menjadi_pegawai_nw th:nth-child(1)").hide();

    <!-----------------------------------> 
    
    
    $('#close_overlay').click(function() 
    {
        
        $('#table_anak_2').fadeOut();	
        $('#table_pendidikan_2').fadeOut();	
        $('#table_kursus_2').hide();	
        $('#table_sebelum_jadi_pegawai_2').fadeOut();	
        $('#table_perkembangan_jabatan_2').fadeOut();	
        $('#table_kepangkatan_2').fadeOut();	
        $('#table_penghargaan_2').fadeOut();	
        $('#table_sanksi_administrativ_2').fadeOut();	
        $('#table_hukuman_jabatan_2').fadeOut();	
        $('#table_keterangan_lain_2').fadeOut();	
        $('#table_keahlian_khusus_2').fadeOut();	
        $('#table_penilaian_2').fadeOut();	
        $('.overlay').fadeOut("slow");
    });
    
    $('.overlay').hide();
    $('#table_anak_2').hide();	
    $('#table_pendidikan_2').hide();	
    $('#table_kursus_2').hide();	
    $('#table_sebelum_jadi_pegawai_2').hide();	
    $('#table_perkembangan_jabatan_2').hide();	
    $('#table_kepangkatan_2').hide();	
    $('#table_penghargaan_2').hide();	
    $('#table_sanksi_administrativ_2').hide();	
    $('#table_hukuman_jabatan_2').hide();	
    $('#table_keterangan_lain_2').hide();	
    $('#table_keahlian_khusus_2').hide();	
    $('#table_penilaian_2').hide();	
    
    function close_windows()
    {
        $('.overlay').fadeOut();
        $('#table_anak_2').fadeOut();	
        $('#table_pendidikan_2').fadeOut();	
        $('#table_kursus_2').hide();	
        $('#table_sebelum_jadi_pegawai_2').fadeOut();	
        $('#table_perkembangan_jabatan_2').fadeOut();	
        $('#table_kepangkatan_2').fadeOut();	
        $('#table_penghargaan_2').fadeOut();	
        $('#table_sanksi_administrativ_2').fadeOut();	
        $('#table_hukuman_jabatan_2').fadeOut();	
        $('#table_keterangan_lain_2').fadeOut();	
        $('#table_keahlian_khusus_2').fadeOut();	
        $('#table_penilaian_2').fadeOut();	
        $('.overlay').fadeOut("slow");	
    }

    <!---------------------------------------------- td click function   --------------------------------------!> 
    <!---------------------------------------------- ANAK   ---------------------------------------------------!>  
    $("#table_anak td").click(function(e) {
        var x_anak_id=currentCellText = $(this).prev().prev().prev().prev().prev().prev().prev().prev().prev().text();
        var x1_anak=currentCellText = $(this).prev().prev().prev().prev().prev().prev().prev().prev().text();
        var x2_anak=currentCellText = $(this).prev().prev().prev().prev().prev().prev().prev().text();
        var x3_anak=currentCellText = $(this).prev().prev().prev().prev().prev().prev().text();
        var x4_anak=currentCellText = $(this).prev().prev().prev().prev().prev().text();
        var x5_anak=currentCellText = $(this).prev().prev().prev().prev().text();
        var x6_anak=currentCellText = $(this).prev().prev().prev().text();
        var x7_anak=currentCellText = $(this).prev().prev().text();
        var x8_anak=currentCellText = $(this).prev().text();
        
        $("input#noid_anak").val(x_anak_id); 
        $("input#txtnama_anak2").val(x1_anak); 
        $("input#txttempat_lahir_anak2").val(x2_anak); 
        $("input#tgl_lahir_anak2").val(x4_anak); 
        $("#select_gender_anak_2").val(x3_anak); 
        $("input#txt_akte_kelahiran_anak2").val(x5_anak);
        $("#select_status_anak_2").val(x6_anak);  
        $("#select_pendidikan_anak_2").val(x7_anak); 
        $("input#txtketerangan_anak2").val(x8_anak);  
        //$(this).parent().fadeOut("slow");
        
        

        var top = ($(window).height() - $($("#table_anak_2")).outerHeight()) / 5;
        var left = ($(window).width() - $($("#table_anak_2")).outerWidth()) / 3.8;
        $("#table_anak_2").css({position:'absolute', margin:0, top: (top > 0 ? top : 0)+'px', left: (left > 0 ? left : 0)+'px'});
        $("#table_anak_2").css({opacity:'100'});
        $('.overlay').fadeIn();
        $("#table_anak_2").css({"width":"600px"});
        $('#table_anak_2').fadeIn("slow");


    });
    <!---------------------------------------------- PENDIDIKAN ---------------------------------------------------!> 
    $("#table_pendidikan td").click(function(e) {
        var x_pend_id=currentCellText =     $(this).prev().prev().prev().prev().prev().prev().prev().prev().prev().text();
        var x0_pendidikan=currentCellText =$(this).prev().prev().prev().prev().prev().prev().prev().prev().text();
        var x1_pendidikan=currentCellText = $(this).prev().prev().prev().prev().prev().prev().prev().text();
        var x2_pendidikan=currentCellText = $(this).prev().prev().prev().prev().prev().prev().text();
        var x3_pendidikan=currentCellText = $(this).prev().prev().prev().prev().prev().text();
        var x4_pendidikan=currentCellText = $(this).prev().prev().prev().prev().text();
        var x5_pendidikan=currentCellText = $(this).prev().prev().prev().text();
        var x6_pendidikan=currentCellText = $(this).prev().prev().text();
        var x7_pendidikan=currentCellText = $(this).prev().text();
        var x8_pendidikan=currentCellText = $(this).text();
        //$(this).parent().fadeOut("slow");


        $("input#noid_pendidikan").val(x_pend_id); 
        $("input#txt_nama_pendidikan2").val(x0_pendidikan); 
        $("#jenjang2").val(x1_pendidikan); 
        $("input#txt_masuk_pendidikan2").val(x2_pendidikan);
        $("input#txt_keluar_pendidikan2").val(x3_pendidikan);
        $("input#txt_no_ijasah2").val(x4_pendidikan); 
        $("input#txt_tgl_ijasah2").val(x5_pendidikan); 
        $("input#txtgelar2").val(x6_pendidikan); 
        $("input#txt_nilai_akhir2").val(x7_pendidikan);  
        $("#select_pendidikan_2").val(x3_pendidikan); 
        $("input#txt_jurusan_pendidikan2").val(x4_pendidikan); 
        
        
        var top = ($(window).height() - $($("#table_pendidikan_2")).outerHeight()) / 5;
        var left = ($(window).width() - $($("#table_pendidikan_2")).outerWidth()) / 3.8;
        $("#table_pendidikan_2").css({position:'absolute', margin:0, top: (top > 0 ? top : 0)+'px', left: (left > 0 ? left : 0)+'px'});
        $("#table_pendidikan_2").css({opacity:'100'});
        $('.overlay').fadeIn();
        $("#table_pendidikan_2").css({"width":"600px"});
        $('#table_pendidikan_2').fadeIn("slow");
    });
    <!---------------------------------------------- KURSUS ---------------------------------------------------!> 
    $("#table_kursus td").click(function(e) { 

        var x_kursus_id=currentCellText = $(this).prev().prev().prev().prev().prev().prev().prev().prev().text();
        var x1_kursus=currentCellText =   $(this).prev().prev().prev().prev().prev().prev().prev().text();
        var x2_kursus=currentCellText =   $(this).prev().prev().prev().prev().prev().prev().text();
        var x3_kursus=currentCellText =   $(this).prev().prev().prev().prev().prev().text();
        var x4_kursus=currentCellText =   $(this).prev().prev().prev().prev().text();
        var x5_kursus=currentCellText =   $(this).prev().prev().prev().text();
        var x6_kursus=currentCellText =   $(this).prev().prev().text();
        var x7_kursus=currentCellText =   $(this).prev().text();
        <!-- $(this).parent().fadeOut("slow");	-->

        $("input#noid_kursus").val(x_kursus_id); 
        $("input#txt_nama_kursus2").val(x1_kursus); 
        $("input#txt_kursus_lembaga2").val(x2_kursus); 
        $("input#txt_kursus_alamat2").val(x3_kursus); 
        $("input#txt_masuk_kursus2").val(x4_kursus); 
        $("input#txt_keluar_kursus2").val(x5_kursus);
        $("input#txt_no_ijasah_kursus2").val(x6_kursus);  
        $("input#txt_nilai_akhir_kursus2").val(x7_kursus); 
        
        var top = ($(window).height() - $($("#table_kursus_2")).outerHeight()) / 5;
        var left = ($(window).width() - $($("#table_kursus_2")).outerWidth()) / 3.8;
        $("#table_kursus_2").css({position:'absolute', margin:0, top: (top > 0 ? top : 0)+'px', left: (left > 0 ? left : 0)+'px'});
        $("#table_kursus_2").css({opacity:'100'});
        $('.overlay').fadeIn();
        $("#table_kursus_2").css({"width":"600px"});
        $('#table_kursus_2').fadeIn("slow");
    });	
    <!------------------------------------------ SEBELUM JADI PEGAWAI---------------------------------------------!> 
    $("#table_sebelum_menjadi_pegawai td").click(function(e) {
        var x_sbj_id=currentCellText = $(this).prev().prev().prev().prev().prev().prev().prev().prev().text();  
        var x1_sbj=currentCellText = $(this).prev().prev().prev().prev().prev().prev().prev().text();  
        var x2_sbj=currentCellText = $(this).prev().prev().prev().prev().prev().prev().text();  
        var x3_sbj=currentCellText = $(this).prev().prev().prev().prev().prev().text();  
        var x4_sbj=currentCellText = $(this).prev().prev().prev().prev().text();  
        var x5_sbj=currentCellText = $(this).prev().prev().prev().text();  
        var x6_sbj=currentCellText = $(this).prev().prev().text();  
        var x7_sbj=currentCellText = $(this).prev().text();  					
        <!-- $(this).parent().fadeOut("slow"); -->

        $("input#noid_sebelum_menjadi_pegawai").val(x_sbj_id); 
        $("input#txt_nama_perusahaan_jabatan2").val(x1_sbj); 
        $("input#txt_nama_pekerjaan2").val(x2_sbj); 
        $("input#txt_jabatan_terakhir_jabatan2").val(x3_sbj); 
        $("input#txt_masuk_jabatan2").val(x4_sbj); 
        $("input#txt_keluar_jabatan2").val(x5_sbj);
        $("input#txt_gaji_terakhir2").val(x6_sbj);  
        $("input#txt_alasan_keluar_jabatan2").val(x7_sbj); 
        
        var top = ($(window).height() - $($("#table_sebelum_jadi_pegawai_2")).outerHeight()) / 5;
        var left = ($(window).width() - $($("#table_sebelum_jadi_pegawai_2")).outerWidth()) / 3.8;
        $("#table_sebelum_jadi_pegawai_2").css({position:'absolute', margin:0, top: (top > 0 ? top : 0)+'px', left: (left > 0 ? left : 0)+'px'});
        $("#table_sebelum_jadi_pegawai_2").css({opacity:'100'});
        $('.overlay').fadeIn();
        $("#table_sebelum_jadi_pegawai_2").css({"width":"600px"});
        $('#table_sebelum_jadi_pegawai_2').fadeIn("slow");
        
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
					var  status_anak_2="";
					var  gender_anak_2="";
					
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
					
                    if(gender_anak=='P')
                    {
                        gender_anak_2="Perempuan";
                    }
                    else if(gender_anak=='L')
                    {
                        gender_anak_2="Laki-laki";
                    }
	
                    
                    if(status_anak=='K')
                    {
                        status_anak_2="Kawin";
                    }
                    else if(status_anak=='BK')
                    {
                        status_anak_2="Belum Kawin";
                    }
                    //$("#table_anak").append("<tr> <td bgcolor='#FDB9BB' align='center'>"+nama_anak+"</td> <td bgcolor='#FDB9BB' align='center'>"+temp_lahir_anak+"</td> <td bgcolor='#FDB9BB' align='center'>"+gender_anak_2+"</td>  <td bgcolor='#FDB9BB' align='center'>"+tgl_lahir_anak+"</td> <td bgcolor='#FDB9BB' align='center'>"+akte_kelahiran_anak+"</td> <td bgcolor='#FDB9BB' align='center'>"+status_anak_2+"</td> <td bgcolor='#FDB9BB' align='center'>"+pendidikan_anak+"</td> <td bgcolor='#FDB9BB' align='center'>"+ keterangan_anak+" </td> <td bgcolor='#FDB9BB' style='color:#FDB9BB'  align='center''>A</td> </tr>");
                    $("#table_anak").append("<tr><td bgcolor='#FDB9BB' align='center'><input type='hidden' name='nama_anak[]' value="+nama_anak+">"+nama_anak+
					    "</td> <td bgcolor='#FDB9BB' align='center'><input type='hidden' name='temp_lahir_anak[]' value="+temp_lahir_anak+">"+temp_lahir_anak+
					    "</td> <td bgcolor='#FDB9BB' align='center'><input type='hidden' name='gender_anak_2[]' value="+gender_anak_2+">"+gender_anak_2+
					    "</td>  <td bgcolor='#FDB9BB' align='center'><input type='hidden' name='tgl_lahir_anakk[]' value="+tgl_lahir_anak+">"+tgl_lahir_anak+
					    "</td> <td bgcolor='#FDB9BB' align='center'><input type='hidden' name='akte_kelahiran_anak[]' value="+akte_kelahiran_anak+">"+akte_kelahiran_anak+
					    "</td> <td bgcolor='#FDB9BB' align='center'><input type='hidden' name='status_anak_2[]' value="+status_anak_2+">"+status_anak_2+
					    "</td> <td bgcolor='#FDB9BB' align='center'><input type='hidden' name='pendidikan_anakk[]' value="+pendidikan_anak+">"+pendidikan_anak+
					    "</td> <td bgcolor='#FDB9BB' align='center'><input type='hidden' name='keterangan_anak[]' value="+keterangan_anak+">"+ keterangan_anak+
					    " </td> <td bgcolor='#FDB9BB' style='color:#FDB9BB'  align='center''>A</td> </tr>");
	
                    $("input#txtnama_anak").val(''); 
                    $("input#txttempat_lahir_anak").val(''); 
                    $("input#tgl_lahir_anak").val(''); 
                    $("input#txt_akte_kelahiran_anak").val(''); 
                    $("input#txtketerangan_anak").val(''); 
                    $("input#txt_akte_kelahiran_anak").val(''); 
                    $("input#txtketerangan_anak").val(''); 
					$("#pendidikan_anak").val('');
        
    });	
 
    $('#btn_simpan_pendidikan').click(function(){
        var nik = $("input#txtnik_hide").val(); 
        var nama_sekolah = $("input#txt_nama_pendidikan").val(); 
        var jurusan = $("input#jurusan").val(); 
        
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

        //$("#table_pendidikan").append("<tr> <td  bgcolor='#FDB9BB' align='center'>"+nama_sekolah+"</td> <td  bgcolor='#FDB9BB' align='center'>"+ jenjang_sekolah+"</td> <td bgcolor='#FDB9BB' style='text-align:center'>"+jurusan+"</td> <td   bgcolor='#FDB9BB' style='text-align:center'>"+masuk_sekolah+"</td> <td  bgcolor='#FDB9BB' style='text-align:center'>"+keluar_sekolah+"</td> <td  bgcolor='#FDB9BB' style='text-align:center'>"+ijasah+"</td><td bgcolor='#FDB9BB'style='text-align:center'>"+tglijasah+" </td> <td  bgcolor='#FDB9BB' style='text-align:center'>"+gelar+"</td> <td  bgcolor='#FDB9BB' style='text-align:center'>"+nilai+"</td> <td bgcolor='#FDB9BB' align='center'> </td> </tr>");
        $("#table_pendidikan").append("<tr><td  bgcolor='#FDB9BB' align='center'><input type='hidden' name='sklh_institution[]' value="+nama_sekolah+">"+nama_sekolah+
				      "</td> <td  bgcolor='#FDB9BB' align='center'><input type='hidden' name='sklh_qualification[]' value="+jenjang_sekolah+">"+ jenjang_sekolah+
				      "</td> <td bgcolor='#FDB9BB' style='text-align:center'><input type='hidden' name='sklh_major[]' value="+jurusan+">"+jurusan+
				      "</td> <td   bgcolor='#FDB9BB' style='text-align:center'><input type='hidden' name='sklh_startdate[]' value="+masuk_sekolah+">"+masuk_sekolah+
				      "</td> <td  bgcolor='#FDB9BB' style='text-align:center'><input type='hidden' name='sklh_enddate[]' value="+keluar_sekolah+">"+keluar_sekolah+
				      "</td> <td  bgcolor='#FDB9BB' style='text-align:center'><input type='hidden' name='sklh_noijazah[]' value="+ijasah+">"+ijasah+
				      "</td><td bgcolor='#FDB9BB'style='text-align:center'><input type='hidden' name='sklh_tglijazah[]' value="+tglijasah+">"+tglijasah+
				      " </td> <td  bgcolor='#FDB9BB' style='text-align:center'><input type='hidden' name='sklh_gelar[]' value="+gelar+">"+gelar+
				      "</td> <td  bgcolor='#FDB9BB' style='text-align:center'><input type='hidden' name='sklh_gpa[]' value="+nilai+">"+nilai+
				      "</td> <td bgcolor='#FDB9BB' align='center'> </td> </tr>");
 
	$("input#txt_nilai_akhir").val(); 
        $("input#txt_nama_pendidikan").val(''); 
        $("input#txt_alamat_sekolah").val(''); 
        $("#jenjang").val(''); 
        $("#jurusan").val(''); 
        $("input#txt_jurusan_pendidikan").val(''); 
        $("input#txt_masuk_pendidikan").val(''); 
        $("input#txt_keluar_pendidikan").val(''); 
        $("input#txt_masuk_pendidikan").val(''); 
        $("input#txt_no_ijasah").val(''); 
    });	
    <!---------------------------------------------- PENDIDIKAN EDIT  --------------------------------------!> 
   
    <!---------------------------------------------- Kursus   --------------------------------------!> 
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
				 
 
  
                    //$("#table_kursus").append("<tr> <td bgcolor='#FDB9BB'>"+ nama_kursus +"</td> <td bgcolor='#FDB9BB' align='center'>"+ lembaga +"</td> <td bgcolor='#FDB9BB' align='center'>" + alamat_kursus  + "</td> <td bgcolor='#FDB9BB'  style='text-align:center'> " + masuk_kursus  + "</td>  <td bgcolor='#FDB9BB'  style='text-align:center'> " + keluar_kursus  + " </td> <td bgcolor='#FDB9BB' style='text-align:center'> " + no_ijasah_kursus  + "</td> <td bgcolor='#FDB9BB'  style='text-align:center'> " + tanggal_sertifikat + " </td>  <td  bgcolor='#FDB9BB' align='center' style='color:#FDB9BB'>A</td></tr>"); 
                    $("#table_kursus").append("<tr><td bgcolor='#FDB9BB'><input type='hidden' name='course_name[]' value="+nama_kursus+">"+ nama_kursus +
					      "</td><td bgcolor='#FDB9BB'><input type='hidden' name='course_institution[]' value="+lembaga+">"+ lembaga +
					      "</td><td bgcolor='#FDB9BB'><input type='hidden' name='course_address[]' value="+alamat_kursus+">" + alamat_kursus  +
					      "</td><td bgcolor='#FDB9BB'><input type='hidden' name='course_startdate[]' value="+masuk_kursus+"> " + masuk_kursus  +
					      "</td><td bgcolor='#FDB9BB'><input type='hidden' name='course_enddate[]' value="+keluar_kursus+"> " + keluar_kursus  +
					      "</td><td bgcolor='#FDB9BB'><input type='hidden' name='course_certificate[]' value="+no_ijasah_kursus+"> " + no_ijasah_kursus  +
					      "</td><td bgcolor='#FDB9BB'><input type='hidden' name='course_certificate_date[]' value="+tanggal_sertifikat+"> " + tanggal_sertifikat +
					      "</td><td  bgcolor='#FDB9BB' style='color:#FDB9BB'>A</td></tr>"); 

                    $("input#txt_nama_kursus").val(''); 
                    $("input#txt_kursus_alamat").val(''); 
                    $("input#txt_masuk_kursus").val(''); 
                    $("input#txt_keluar_kursus").val(''); 
                    $("input#txt_kursus_lembaga").val(''); 
                    $("input#txt_masuk_pendidikan").val(''); 
                    $("input#txt_no_ijasah_kursus").val(''); 
                    $("input#txt_nilai_akhir_kursus").val(''); 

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
 

                    //$("#table_sebelum_menjadi_pegawai").append("<tr> <td  bgcolor='#FDB9BB'>"+ nama_perusahaan_jabatan +"</td> <td  bgcolor='#FDB9BB'>" + nama_pekerjaan  + "</td> <td  bgcolor='#FDB9BB'> " + jabatan_terakhir_jabatan  + "</td>  <td  bgcolor='#FDB9BB'> " + masuk_jabatan  + " </td> <td  bgcolor='#FDB9BB'> " + keluar_jabatan  + "</td> <td  bgcolor='#FDB9BB'> " + gaji_terakhir_jabatan  + " </td> <td  bgcolor='#FDB9BB'> " + alasan_keluar_jabatan  + " </td> <td  bgcolor='#FDB9BB' style='color:#FDB9BB'>A</td> </tr>");
                    $("#table_sebelum_menjadi_pegawai").append("<tr> <td  bgcolor='#FDB9BB'><input type='hidden' name='work_company[]' value="+nama_perusahaan_jabatan+">"+ nama_perusahaan_jabatan +
							       "</td> <td  bgcolor='#FDB9BB'><input type='hidden' name='work_position[]' value="+nama_pekerjaan+">" + nama_pekerjaan  +
							       "</td> <td  bgcolor='#FDB9BB'><input type='hidden' name='work_position[]' value="+jabatan_terakhir_jabatan+">" + jabatan_terakhir_jabatan  +
							       "</td>  <td  bgcolor='#FDB9BB'><input type='hidden' name='work_startdate[]' value="+masuk_jabatan+">" + masuk_jabatan  +
							       " </td> <td  bgcolor='#FDB9BB'><input type='hidden' name='work_enddate[]' value="+keluar_jabatan+">" + keluar_jabatan  +
							       "</td> <td  bgcolor='#FDB9BB'><input type='hidden' name='work_salary[]' value="+gaji_terakhir_jabatan+">" + gaji_terakhir_jabatan  +
							       " </td> <td  bgcolor='#FDB9BB'><input type='hidden' name='work_leave[]' value="+alasan_keluar_jabatan+">" + alasan_keluar_jabatan  +
							       " </td> <td  bgcolor='#FDB9BB' style='color:#FDB9BB'>A</td> </tr>");
					
					$('#txt_nama_perusahaan_jabatan').val('');
					$('#txt_nama_pekerjaan').val('');
					$('#txt_jabatan_terakhir_jabatan').val('');
					$('#txt_masuk_jabatan').val('');
					$('#txt_keluar_jabatan').val('');
					$('#txt_gaji_terakhir').val('');
					$('#txt_alasan_keluar_jabatan').val('');
				
				});
    <!---------------------------------------------- SEBELUM JADI PEGAWAI EDIT  --------------------------------------!> 
    
    
    
});

</script>
<script type="text/javascript">
$(document).ready(function(){
    CI_ROOT = "<?php  echo base_url()  ?>";
    var p_session = $("input#txtsession_id").val(); 
    
    
});

function cekTableAnak(){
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
            

            
            
            
            <!-- alert("nik="+$nik+"<br>&nama_anak="+$nm_anak+"&tmp_lahir="+$tmplahir+"&tgl_lahir="+$tanggallahir+"&gender="+$gender+"&akte_lahir="+$aktelahir+"&status_anak="+$status+"&pendidikan_anak="+$pendidikan+"&keterangan_anak="+$keterangan);  --> 
            
        }
    });
    
}
function SimpanProfilPegawai(){

    var pilihan=confirm("Anda Akan Melakukan Penambahan Data Pegawaissdsdsdsd ?");
    
    var CI_ROOT = "<?php  echo base_url()  ?>";
    
    $(document).ready(function(){
        
        if(pilihan){
            
            

            
            
            
            
            
            
            $.ajax({
url:'<?php  echo base_url();?>master_pegawai_controller/master_pegawai_controller/SimpanProfilPegawai',
type:'POST',
data:$('#form_master_utama').serialize(),
dataType: "json",
success:function(data)
                {
                    alert(data.pesan);	
                    //window.location = base_path+'master_pegawai_controller/penempatan_controller/form_tambah_pegawai_baru/'+data.no_seleksi;
                    //$('#sisa_sppd').val(data); //isikan ke kotak sisa sppd
                } 
            });
            
            return false;
            
            
            //return true
        }else{
            return false
        }
        
    });	
}
</script>

<script type="text/javascript">
function konfirmasi_2(){
 	   
	   required = ["txtnama_pegawai","txtnik_hide","txt_tgl_lahir","select_jenis_kelamin_pegawai",
		       "select_status_kawin_pegawai","txt_tgl_masuk_pegawai2","txt_tgl_capeg2","status_kerja_pegawai",
		       "txt_tgl_sks","txt_nomor_sk","select_jabatan","select_lokasi_kerja","select_unit_kerja","select_pangkat",
		       "grup_roles"];
	   emptyerror = "Harus diisi";
	   errornotice = $("#error");
	   
		//Validate required fields
		for (i=0;i<required.length;i++) {
		
			var input = $('#'+required[i]);
			if ((input.val() == "")|| (input.val() == emptyerror)) {
				 if (i==required.length-1){
				 $('#dialog-alert').dialog('open');
				 $('#message-alert').html("Isi data dengan benar"); 
				 }

				 input.val(emptyerror);
				 input.addClass("needsfilled");				 
				 input.css("background-color","rgb(250, 203, 204)");
				 input.css("color","#fff");
			} else {
				 input.removeClass("needsfilled");
				 
			}
		}
		
		//if any inputs on the page have the class 'needsfilled' the form will not submit
		if (!$(":input").hasClass("needsfilled")) {
			$('#dialog-simpan').dialog('open');
		} 
	   
	   $(":input").focus(function(){		
	      if ($(this).val(emptyerror) ) {
		      $(this).val("");
		      $(this).removeClass("needsfilled");
		      $(this).css("background-color","#fff");
		      $(this).css("color","#000");

	      }
	   });
/*    var status_kawin=$("#select_status_kawin_pegawai").val()
    var select_jenis_kelamin_pegawai=$("#select_jenis_kelamin_pegawai").val()
    var status_kerja_pegawai=$("#status_kerja_pegawai").val()
    var nik =$("#txtnik_hide").val();
	var txt_tgl_lahir =$("#txt_tgl_lahir").val();
    
    if(nik=='')
    {
        $('#dialog-alert').dialog('open');
        $('#message-alert').html("Nik   Tidak Boleh Kosong");
        $("#txtnik_hide").css({"background-color":"#FACBCC"});
        return false
    }
    
    if(status_kawin=='')
    {
        $('#dialog-alert').dialog('open');
        $('#message-alert').html("Status Kawin Tidak Boleh Kosong");    
        $("#select_status_kawin_pegawai").css({"background-color":"#FACBCC"});
        return false
    }
    if(select_jenis_kelamin_pegawai=='')
    {
        $('#dialog-alert').dialog('open');
        $('#message-alert').html("Jenis Kelamin Boleh Kosong");  
        $("#select_jenis_kelamin_pegawai").css({"background-color":"#FACBCC"});
        return false
    }
	if(txt_tgl_lahir=='')
    {
        $('#dialog-alert').dialog('open');
        $('#message-alert').html("Tanggal Lahir Pegawai Boleh Kosong"); 
        $("#txt_tgl_lahir").css({"background-color":"#FACBCC"});
        return false
    }

    if(status_kerja_pegawai=='')
    {
        $('#dialog-alert').dialog('open');
        $('#message-alert').html("Status Kepegawaian Boleh Kosong"); 
        $("#status_kerja_pegawai").css({"background-color":"#FACBCC"});
        return false
    }
	
	$('#dialog-simpan').dialog('open');
	
    */
}	

function save_final_pegawai()
{
/*
var nik =$("#txtnik_hide").val();
    $('#table_anak tr').each(function() {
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
            $.ajax({
type: "POST",
url: CI_ROOT+ "pegawai/insert_anak/",
data: "nik="+nik+"&nama_anak="+$nm_anak+"&akte_lahir="+$aktelahir+"&status_anak="+$status+"&pendidikan_anak="+$pendidikan+"&tgl_lahir="+$tanggallahir+"&tmp_lahir="+$tmplahir+"&gender_anak="+$gender+"&keterangan_anak="+$keterangan,
cache: false,
success: function()
                { 
                }
            });
        }
    });	
    
    $('#table_pendidikan tr').each(function() {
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
            

            $.ajax({
type: "POST",
url: CI_ROOT+ "pegawai/insert_pendidikan/",
data: "nik="+nik+"&nama_sekolah="+$nm_sekolah+"&masuk_sekolah="+$tahun_masuk+"&keluar_sekolah="+$tahun_keluar+"&nilai="+$nilai_akhir+"&no_ijasah="+$no_ijasah+"&gelar="+$gelar+"&tgl_ijasah="+$tgl_ijasah+"&jenjang="+$jenjang+"&jurusan="+$jurusan,
cache: false,
success: function()
                { 
                }
            });
            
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
url: CI_ROOT+ "pegawai/insert_kursus/",
data: "nik="+nik+"&nama_kursus="+$nm_kursus+"&alamat_kursus="+$alamat+"&masuk_kursus="+$tahun_masuk+"&keluar_kursus="+$tahun_keluar+"&lembaga="+$lembaga+"&no_ijasah_kursus="+$no_sertifikat+"&tgl_sertifikat="+$tanggal_sertifikat,
cache: false,
success: function()
                { 
                }
            });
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
url: CI_ROOT+ "pegawai/insert_karir/",
data: "nik="+nik+"&nama_perusahaan_jabatan="+$nm_perusahaan_sb+"&nama_pekerjaan="+$nm_pekerjaan_sb+"&jabatan_terakhir_jabatan="+$jab_akhir+"&masuk_jabatan="+$tahun_masuk_sb+"&keluar_jabatan="+$tahun_keluar_sb+"&gaji_terakhir_jabatan="+$gj_akhir_sb+"&alasan_keluar_jabatan="+$alasan_kluar_sb,
cache: false,
success: function()
                {
                }
            });

            
            
            
        }
    });	 		
    //---------------------------------//*/
    
 $.ajax({
url:'<?php  echo base_url();?>pegawai/simpanProfil_fix',
type:'POST',
data:$('#form_master_utama').serialize(),						 
	   success:function(data2)
		   {
		    if(data2=='ok'){
		      $('#dialog-sukses').dialog('open');
		      window.location = '<?php  echo base_url() ?>pegawai/index';
		    }
		    else {
                        $('#dialog-gagal').dialog('open');
		    }
		   },
	   failure: function(){
                        $('#dialog-gagal').dialog('open');
                    }
	       });
	       
	       return false;

    
}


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
					 save_final_pegawai();
					 //$('#dialog-sukses').dialog('open');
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
					//window.location.href = "<?php  echo base_url()."master_pegawai_controller/master_pegawai_controller/index" ?>";
					$( this ).dialog( "close" );
				}
			 
			}
		});
	});
	</script>
<script>
function cekValidName()
{
    var fData=$('#txtnama_pegawai').val();
    var reg = new RegExp("^[a-z A-Z]*$");
    notf=(reg.test(fData));
    if(notf==false)
    {
        $('#dialog-alert').dialog('open');
        $('#message-alert').html("Penamaan Nama Tidak Sesuai");
        return false
    }
    
}
function cek_valid_tahun_masuk_sekolah()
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
<style>
.overlay
{
position: fixed;
    z-index: 12323230;
top: 0px;
left: 0px;
height:100%;
width:100%;
background: #232323;
display: none;
opacity:0.98;
}
input
{
height:20px;
    border-radius:0px;
} 
.table_grid_tampung2
{
border:#232323066 1px solid;
    -moz-border-radius-topleft:5px;
    -moz-border-radius-topright:5px;
    border-top-right-radius:5px;	
    border-top-left-radius:5px;
}
.style2 {	font-size: 10px;
color: #FF0000;
    font-style: italic;
    font-family: Calibri;
}
.style4 {font-size: 12px}
.filter_table{font-size: 13px}
</style>
</head>
<body>
<div id="dialog-alert" style="display:none" title="Pesan Kesalahan">
<table width="346" border="0">
<tr>
<td align="left" valign="top">&nbsp;</td>
<td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
<td width="24" align="left" valign="top">&nbsp;</td>
<td width="312" align="left" valign="top"><span class="style1 style4"><label id="message-alert"></label></span></td>
</tr>
</table>
<p style="font-size:12px">&nbsp; </p>
</div>
<div style="display:none" id="dialog-sukses" title="Sukses Menyimpan Data">
<table width="346" border="0">
<tr>
<td align="left" valign="top">&nbsp;</td>
<td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
<td width="24" align="left" valign="top">&nbsp;</td>
<td width="312" align="left" valign="top"><span class="style1 style4">Data Berhasil Disimpan</td>
</tr>
</table>
<p style="font-size:12px">&nbsp; </p>
</div>
<div style="display:none" id="dialog-simpan" title="Konfirmasi Penyimpanan Data">
  <table width="346" border="0">
    <tr>
      <td align="left" valign="top">&nbsp;</td>
      <td align="left" valign="top">&nbsp;</td>
    </tr>
    <tr>
      <td width="24" align="left" valign="top"><span class="ui-icon ui-icon-circle-check"></span></td>
      <td width="312" align="left" valign="top"><span class="style3 style1">Anda ingin <b>Menyimpan</b> data Pegawai Ini.... </span></td>
    </tr>
  </table>
  <p style="font-size:12px">&nbsp; </p>
</div>
<p/>




<script type="text/javascript">
CI_ROOT = "<?php  base_url() ?>";

</script>


<div class="row-fluid">
	<div class="span12">

    <div class="user_bar">
        <div class="row-fluid">
            <div class="float_left">
                <h4><span><i class="icon-plus"></i> Tambah Data Profil Pegawai</span></h4>
            </div>
        </div>
    </div>
	
        <div class="widgets_area">
                <div class="row-fluid">
                    <div class="span12">

            <form id="form_master_utama" name="form_master_utama" method="post"> 

                    <div class="demo">
                        <div id="tabs">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="#tabs-1" id="ta1" data-toggle="tab">Data Pokok Pegawai</a></li>
                                <li><a href="#tabs-2" id="ta2" data-toggle="tab">Keluarga</a></li>
                                <li><a href="#tabs-3" id="ta3" data-toggle="tab">Pendidikan</a></li>
                                <li><a href="#tabs-4" id="ta4" data-toggle="tab">Karir</a></li>
                            </ul>
                            <div class="tab-content">
                                                <div class="tab-pane active" id="tabs-1">
                                                    <p>
                                                        <div id="table_grid_tampung">
                                                            <table data-filter="#filter" class="table  filter_table">
                                                                <tr>
                                                                    <th colspan="9">Data Pokok Pegawai</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width:130px"><p>Nama Lengkap <span class="style2">*</span></p>
                                                                        <p>Tanpa Gelar  </p>
                                                                    </td>
                                                                    <td >:</td>
                                                                    <td> 
                                                                        <input name="txtnama_pegawai" type="text" id="txtnama_pegawai" onChange="return cekValidName()" /> 
                                                                    </td>
                                                                    <td >NPP<span class="style2">*</span></td>
                                                                    <td >:</td>

                                                                    <td>
                                                                        <input  name="txtnik_hide" type="text" id="txtnik_hide" readonly />
                                                                        <!--input name="no_seleksi" type="hidden" id="no_seleksi" value="" /-->     <!--/td>
                                                                        <td style="text-align:left"--> <div id="stts" style="text-align:left"></div>
                                                                        <input readonly="readonly" style="border:none;color:#FF2323230" name="ceknik" type="hidden" id="ceknik" />    
                                                                        <input readonly="readonly" style="border:none;color:#FF2323230" name="ceknik2" type="hidden" id="ceknik2" /></td>

                                                                </tr>
                                                                <tr>
                                                                    <td>Gelar Depan </td>
                                                                    <td>:</td>
                                                                    <td><input name="txt_gelar_depan" type="text" id="txt_gelar_depan" value="" /></td>
                                                                    <td>Gelar Belakang </td>
                                                                    <td>:</td>
                                                                    <td><input name="txt_gelar_belakang_pegawai" type="text" id="txt_gelar_belakang_pegawai" value="" /></td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Tempat Lahir </td>
                                                                    <td>:</td>
                                                                    <td><input name="txt_tmp_lahir" type="text" id="txt_tmp_lahir" /></td>
                                                                    <td>Tanggal Lahir <span class="style2">*</span> </td>
                                                                    <td>:</td>
                                                                    <td>
                                                                    <input class="hashdatepicker" name="txt_tgl_lahir" type="text" id="txt_tgl_lahir" /> </td>
                                                                    <td>&nbsp; </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Jenis Kelamin <span class="style2">*</span></td>
                                                                    <td>:</td>
                                                                    <td> 
                                                                    <select name="select_jenis_kelamin_pegawai" id="select_jenis_kelamin_pegawai">
                                                                    <option value="">-Pilih Jenis Kelamin-</option>
                                                                    <option value="P">Perempuan</option>
                                                                    <option value="L">Laki-laki</option>
                                                                    </select> </td>
                                                                    <td>Status Kawin <span class="style2">*</span></td>
                                                                    <td>:      
                                                                    <td><select name="select_status_kawin_pegawai" id="select_status_kawin_pegawai">
                                                                    <option value="">-Pilih Status Pernikahan-</option>
                                                                    <option value="K" >Kawin</option>
                                                                    <option value="BK">Belum Kawin</option>
                                                                    <option value="J">Janda</option>
                                                                    <option value="D">Duda</option>
                                                                    </select>
                                                                    <td>&nbsp;</td>
                                                                    <td width="1">&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Agama</td>
                                                                    <td>:</td>
                                                                    <td><select name="agama_pagawai" id="agama_pagawai" >
                                                                    <option value="">-Pilih Agama-</option>
                                                                    <option value="Islam">Islam</option>
                                                                    <option value="Kristen Katolik">Kristen Katolik</option>
                                                                    <option value="Kristen Protestan">Kristen Protestan</option>
                                                                    <option value="Hindu">Hindu</option>
                                                                    <option value="Budha">Budha</option>
                                                                    <option value="Konghuchu">Konghuchu</option>
                                                                    </select></td>
                                                                    <td>Suku Marga </td>
                                                                    <td>:</td>
                                                                    <td><input name="txt_suku_marga_pegawai" type="text" id="txt_suku_marga_pegawai"  value=""/></td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nomor Rekening </td>
                                                                    <td>:</td>
                                                                    <td><input name="no_rek_peg" type="text" id="no_rek_peg" value="" /></td>
                                                                    <td>Kebangsaan</td>
                                                                    <td>:</td>
                                                                    <td><select name="txt_kebangsaan" id="txt_kebangsaan">
                                                                    <option value="">-Pilih Warga Negara-</option>
                                                                    <option value="WNI">WNI</option>
                                                                    <option value="WNA">WNA</option>
                                                                    </select></td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>NPWP </td>
                                                                    <td>:</td>
                                                                    <td><input name="npwp" type="text" id="npwp" value="" /></td>
                                                                    <td>No.KTP</td>
                                                                    <td>:</td>
                                                                    <td><input name="no_ktp" type="text" id="no_ktp" value="" /></td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>No.Jamsostek</td>
                                                                    <td>:</td>
                                                                    <td><input name="no_jamsostek" type="text" id="no_jamsostek" value="" /></td>
                                                                </tr>
                                                            </table>    
                                                        </div>
                                                        <div id="table_grid_tampung" style="border-radius:5px">
                                                            <table data-filter="#filter" class="table  filter_table">
                                                                <tr>
                                                                    <th colspan="9">Alamat Tinggal </th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width:130px">Nama Jalan </td>
                                                                    <td>:</td>
                                                                    <td><input name="txt_alamat_pegawai" type="text" id="txt_alamat_pegawai"/></td>
                                                                    <td>&nbsp;</td>
                                                                    <td>Rt/Rw</td>
                                                                    <td>:</td>
                                                                    <td><input name="txt_rtrw_pegawai" type="text" id="txt_rtrw_pegawai"    value=""/></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Desa/Kelurahan</td>
                                                                    <td>:</td>
                                                                    <td ><input name="txt_desa_kelurahan_pegawai" type="text" id="txt_desa_kelurahan_pegawai"   value="" /></td>
                                                                    <td>&nbsp;</td>
                                                                    <td>Kecamatan</td>
                                                                    <td>:</td>
                                                                    <td><input name="txt_kecamatan" type="text" id="txt_kecamatan"  value="" /></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Kab/Kota</td>
                                                                    <td>:</td>
                                                                    <td>
                                                                    <select id="txt_kab_or_kota_pegawai" name="txt_kab_or_kota_pegawai">
                                                                    <option value="">-Pilih Kota-</option>
                                                                    <?php 
                                                                    if (empty ($kota)) {
                                                                        
                                                                    }
                                                                    else {
                                                                        foreach ($kota as $datap): 
                                                                        ?>
                                                                        <option> <?php  echo $datap->nama_kota ?> </option>
                                                                        <?php 
                                                                        endforeach; 
                                                                    }

                                                                    ?>
                                                                    </select>    </td>
                                                                    <td>&nbsp;</td>
                                                                    <td>Kode Pos </td>
                                                                    <td>:</td>
                                                                    <td><input name="txt_kode_pos" type="text" id="txt_kode_pos" value=""/></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Provinsi</td>
                                                                    <td>:</td>
                                                                    <td>
                                                                    <select id="txt_prov_pegawai" name="txt_prov_pegawai">
                                                                    <option value="">-Pilih Provinsi-</option>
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
                                                                    </select>     </td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Telepon</td>
                                                                    <td>:</td>
                                                                    <td><input name="txt_telf_pegawai" type="text" id="txt_telf_pegawai"/></td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Hp</td>
                                                                    <td>:</td>
                                                                    <td><input name="txt_hp_pegawai" type="text" id="txt_hp_pegawai"/></td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Email</td>
                                                                    <td>:</td>
                                                                    <td><input name="txtemail" type="text" id="txtemail" value="" /></td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                        <div id="table_grid_tampung" style="border-radius:5px">
                                                            <table data-filter="#filter" class="table  filter_table">
                                                                <tr>
                                                                    <th colspan="4">Data Kepegawaian </th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width:130px">Tanggal  Masuk <span class="style2">*</span></td>
                                                                    <td >:</td>
                                                                    <td><input class="hashdatepicker" name="txt_tgl_masuk_pegawai"   type="text" id="txt_tgl_masuk_pegawai2" />
                                                                    <input readonly="readonly" style="border:none;color:#FF2323230" name="cek_tgl_masuk" type="hidden" id="cek_tgl_masuk" /></td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Tanggal Capeg <span class="style2">*</span></td>
                                                                    <td>:</td>
                                                                    <td><input class="hashdatepicker" name="txt_tgl_capeg"   type="text" id="txt_tgl_capeg2" />
                                                                    <input readonly="readonly" style="border:none;color:#FF2323230" name="cek_tgl_capeg" type="hidden"  id="cek_tgl_capeg" />
                                                                    </td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Jenis Pegawai <span class="style2">*</span></td>
                                                                    <td>:</td>
                                                                    <td><select name="status_kerja_pegawai" id="status_kerja_pegawai" onchange='generate_npp();'>
                                                                    <option value="">-Pilih Jenis Pegawai-</option>
                                                                    <option>Pegawai Tetap</option>
                                                                    <option>Calon Pegawai</option>
                                                                    <option>Pegawai Kontrak</option>
                                                                    </select>
                                                                    <input readonly style="border:none;color:#FF2323230" name="cek_stat_kerja" type="hidden" id="cek_stat_kerja" />
                                                                    </td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Tanggal SK <span class="style2">*</span></td>
                                                                    <td>:</td>
                                                                    <td><input class="hashdatepicker" name="txt_tgl_sk"   type="text" id="txt_tgl_sks" /> 
                                                                    <input readonly style="border:none;color:#FF2323230"  name="cek_tgl_sk" type="hidden" id="cek_tgl_sk" />
                                                                    </td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nomor SK <span class="style2">*</span></td>
                                                                    <td>:</td>
                                                                    <td><input  name="txt_nomor_sk" type="text" id="txt_nomor_sk" size="40" />
                                                                    <input type="hidden"  readonly style="border:none;color:#FF2323230"  name="cek_no_sk"     id="cek_no_sk" />
                                                                    </td>
                                                                    <td>&nbsp;</td>
                                                                </tr>
                                                            </table>
                                                        </div>  
                                                        <div id="table_grid_tampung"  style="border-radius:5px">
                                                            <table data-filter="#filter" class="table  filter_table">
                                                                <tr>
                                                                    <th colspan="6">Kepegawaian</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width:130px">Jabatan <span class="style2">*</span></td>
                                                                    <td>:</td>
                                                                    <td  ><select name="select_jabatan" id="select_jabatan" style="width:180px">
                                                                    <option value="">-Pilih Jabatan-</option>
                                                                    <?php 
                                                                    if (empty ($data_jabatan)) {
                                                                        
                                                                    }
                                                                    else 
                                                                    {
                                                                        $no = 1;
                                                                        $d=base_url(); 
                                                                        foreach ($data_jabatan as $data_jabatan): 
                                                                        ?>
                                                                        <option value="<?php  echo $data_jabatan->kd_jabatan  ?>"> <?php  echo $data_jabatan->nama_jabatan  ?> </option>
                                                                        <?php 
                                                                        $no++;
                                                                        endforeach; 
                                                                    }
                                                                    ?>

                                                                    </select></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Area <span class="style2">*</span></td>
                                                                    <td>:</td>
                                                                    <td><select name="select_lokasi_kerja" id="select_lokasi_kerja" style="width:180px">
                                                                    <option value="">-Pilih Area-</option>
                                                                    <?php 
                                                                    if (empty ($data_cabang)) {
                                                                        
                                                                    }
                                                                    else 
                                                                    {
                                                                        $no = 1;
                                                                        $d=base_url(); 
                                                                        foreach ($data_cabang as $data_cabang): 
                                                                        ?>
                                                                        <option value="<?php  echo $data_cabang->kd_cabang  ?>"> <?php  echo $data_cabang->nama_cabang  ?> </option>
                                                                        <?php 
                                                                        $no++;
                                                                        endforeach; 
                                                                    }
                                                                    ?>

                                                                    </select></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Unit Kerja <span class="style2">*</span></td>
                                                                    <td>:</td>
                                                                    <td><select name="select_unit_kerja" id="select_unit_kerja" style="width:180px">
                                                                    <option value="">-Pilih Unit Kerja-</option>
                                                                    <?php 
                                                                    if (empty ($data_cabang)) {
                                                                        
                                                                    }
                                                                    else 
                                                                    {
                                                                        $no = 1;
                                                                        $d=base_url(); 
                                                                        foreach ($data_unit_kerja as $data_unit_kerja): 
                                                                        ?>
                                                                        <option value="<?php  echo $data_unit_kerja->kd_unit_kerja  ?>"> <?php  echo $data_unit_kerja->nama_unit_kerja  ?> </option>
                                                                        <?php 
                                                                        $no++;
                                                                        endforeach; 
                                                                    }
                                                                    ?>
                                                                    </select></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Pangkat Pegawai <span class="style2">*</span></td>
                                                                    <td>:</td>
                                                                    <td><select name="select_pangkat" id="select_pangkat"  style="width:180px">
                                                                    <option value="">-Pilih Pangkat-</option>
                                                                    <?php 
                                                                    if (empty ($rev_level)) {
                                                                        
                                                                    }
                                                                    else 
                                                                    {
                                                                        $no = 1;
                                                                        $d=base_url(); 
                                                                        foreach ($rev_level as $data): 
                                                                        ?>
                                                                        <option value="<?php  echo $data->kd_level  ?>"> <?php  echo $data->kd_level  ?> </option>
                                                                        <?php 
                                                                        $no++;
                                                                        endforeach; 
                                                                    }
                                                                    ?>
                                                                    <option value="" style="background-color:#DADFF1">-Pengurus-</option>
                                                                    <?php 
                                                                    if (empty ($rev_level_dll)) {
                                                                        
                                                                    }
                                                                    else 
                                                                    {
                                                                        $no = 1;
                                                                        $d=base_url(); 
                                                                        foreach ($rev_level_dll as $rev_level_dll): 
                                                                        ?>
                                                                        <option value="<?php  echo $rev_level_dll->kd_level  ?>"> <?php  echo $rev_level_dll->kd_level  ?> </option>
                                                                        <?php 
                                                                        $no++;
                                                                        endforeach; 
                                                                    }
                                                                    ?>

                                                                    </select></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Login Roles <span class="style2">*</span></td>
                                                                    <td>:</td>
                                                                    <td><select name="grup_roles"   id="grup_roles"  style="width:180px">
                                                                    <option value="">-Pilih Roles-</option>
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
                                                                    </select></td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="3"><span class="style2">*</span> Harus diisi<br></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </p>
                                                </div>
                                                <div class="tab-pane" id="tabs-2">
                                                    <p>
                                                        <div class="row-fluid">
                                                            <div class="span12">
                                                                <div class="well grey">
                                                                    <div class="well-content no_padding">
                                                                        <div class="navbar-inner">
                                                                            <ul class="nav nav-tabs">
                                                                                <li class="active"><a data-toggle="tab" id="div_istri" onClick="return showInfo('info_istri','info_ortu','info_mertua','info_anak','istri_link');"> Istri/Suami</a></li>
                                                                                <li><a data-toggle="tab" id="div_ortu" onClick="return showInfo('info_ortu','info_istri','info_mertua','info_anak','ortu_link');">Orang Tua</a></li>
                                                                                <li><a data-toggle="tab" id="div_mertua" onClick="return showInfo('info_mertua','info_ortu','info_istri','info_anak','mertua_link');">Mertua</a></li>
                                                                                <li><a data-toggle="tab" id="div_anak" onClick="return showInfo('info_anak','info_ortu','info_mertua','info_istri','anak_link');">Anak</a></li>                                          
                                                                            </ul>
                                                                        </div>

                                                                        <div class="tab-content">
                                                                            <div class="tab-pane active" id="info_istri" class="table_grid_tampung2">
                                                                                <table  class="table  filter_table" id="table_daftar">
                                                                                    <tr>
                                                                                        <th colspan=8> Biodata Istri/Suami</th>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Nama Istri/Suami </td>
                                                                                        <td><input name="txtnama_istri" type="text" id="txtnama_istri" value="" /></td>
                                                                                        <td>Tanggal  Pernikahan </td>
                                                                                        <td><input class="hashdatepicker" name="select_tgl_pernikahan_istri" type="text" id="select_tgl_pernikahan_istriselect_tgl_pernikahan_istri"  value="" /></td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Tempat Lahir </td>
                                                                                        <td><input name="txt_tmpt_lahir_istri" type="text" id="txt_tmpt_lahir_istri" value=""  /></td>
                                                                                        <td>Status</td>
                                                                                        <td><select name="select_status_istri" id="select_status_istri">
                                                                                        <option value="">-Pilih Status-</option>
                                                                                        <option value="Masih Hidup">Masih Hidup</option>
                                                                                        <option value="Sudah Meninggal">Sudah Meninggal</option>
                                                                                        </select>
                                                                                        </td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Tanggal  Lahir </td>
                                                                                        <td><input class="hashdatepicker" name="txt_tgl_lahir_istri" type="text" id="txt_tgl_lahir_istri" value="" /></td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Agama </td>
                                                                                        <td><select name="txt_agama_istri" id="txt_agama_istri">
                                                                                        <option value="">-Pilih Agama-</option>
                                                                                        <option value="Islam">Islam</option>
                                                                                        <option value="Kristen Katolik">Kristen Katolik</option>
                                                                                        <option value="Kristen Protestan">Kristen Protestan</option>
                                                                                        <option value="Hindu">Hindu</option>
                                                                                        <option value="Budha">Budha</option>
                                                                                        <option value="Konghuchu">Konghuchu</option>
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
                                                                                        <option value="">-Pilih Pendidikan-</option>    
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
                                                                                        <option value="">-Pilih Pekerjaan-</option> 
                                                                                        <option value="PNS">PNS</option>
                                                                                        <option value="SWASTA">SWASTA</option>
                                                                                        <option value="TNI">TNI</option>
                                                                                        <option value="POLRI">POLRI</option>

                                                                                        </select></td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td></td>
                                                                                        <td></td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                </table>
                                                                            </div>
                                                                            <div class="tab-pane" id="info_ortu" class="table_grid_tampung2">
                                                                                <table  class="table  filter_table" id="table_daftar">
                                                                                    <tr>
                                                                                        <th colspan=8> Biodata Orang Tua</th>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td><strong>Ayah Kandung</strong></td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input type="text" size="40" name="ayah_nama" value=""/></td>
                                                                                        <td>Pendidikan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="ayah_pendidikan" id="ayah_pendidikan">
                                                                                        <option value="">-Pilih Pendidikan-</option>    
                                                                                        <option value="SD">SD</option>
                                                                                        <option value="SMP">SMP</option>
                                                                                        <option value="SMA">SMA</option>
                                                                                        <option value="D-I">D-I</option>
                                                                                        <option value="D-II">D-II</option>
                                                                                        <option value="D-III">D-III</option>
                                                                                        <option value="D-IV">D-IV</option>
                                                                                        <option value="S-1">S-1</option>
                                                                                        <option value="S-2">S-2</option>
                                                                                        <option value="S-3">S-3</option>
                                                                                        </select></td>                                                      
                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td>Tempat Lahir</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input type="text" size="30" name="ayah_tmplahir" value=""></td>
                                                                                        <td>Pekerjaan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="ayah_pekerjaan" id="ayah_pekerjaan">
                                                                                        <option value="">-Pilih Pekerjaan-</option>     
                                                                                        <option value="PNS">PNS</option>
                                                                                        <option value="SWASTA">SWASTA</option>
                                                                                        <option value="TNI">TNI</option>
                                                                                        <option value="POLRI">POLRI</option>
                                                                                        </select></td>
                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td>Tanggal Lahir<br>
                                                                                        <font size="1">&nbsp; </font>                               </td>

                                                                                        <td><label>:</label></td>
                                                                                        <td><input class="hashdatepicker"  id="ayah_tgllahir" type="text" size="20" name="ayah_tgllahir" value="" /></td>
                                                                                        <td>Keterangan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="ayah_status">
                                                                                        <option value=""></option>  
                                                                                        <option value="Masih Hidup">Masih Hidup</option>
                                                                                        <option value="Sudah Meninggal">Sudah Meninggal</option>
                                                                                        </select></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Agama</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="ayah_agama">
                                                                                        <option value="">-Pilih Agama-</option>     
                                                                                        <option value="Islam">Islam</option>
                                                                                        <option value="Kristen Katolik">Kristen Katolik</option>
                                                                                        <option value="Kristen Protestan">Kristen Protestan</option>
                                                                                        <option value="Hindu">Hindu</option>
                                                                                        <option value="Budha">Budha</option>
                                                                                        <option value="Konghuchu">Konghuchu</option>
                                                                                        </select>                               </td>
                                                                                        <td>Alamat</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input type="text" size="40" name="ayah_alamat" value=""></td>
                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td colspan="6">&nbsp;</td>
                                                                                    </tr>


                                                                                    <tr>
                                                                                        <td><strong>Ibu Kandung</strong></td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input type="text" size="40" name="ibu_nama" value=""></td>
                                                                                        <td>Pendidikan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="ibu_pendidikan" id="ibu_pendidikan">
                                                                                        <option value="">-Pilih Pendidikan-</option>    
                                                                                        <option value="SD">SD</option>
                                                                                        <option value="SMP">SMP</option>
                                                                                        <option value="SMA">SMA</option>
                                                                                        <option value="D-I">D-I</option>
                                                                                        <option value="D-II">D-II</option>
                                                                                        <option value="D-III">D-III</option>
                                                                                        <option value="D-IV">D-IV</option>
                                                                                        <option value="S-1">S-1</option>
                                                                                        <option value="S-2">S-2</option>
                                                                                        <option value="S-3">S-3</option>
                                                                                        </select></td>
                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td>Tempat Lahir</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input type="text" size="30" name="ibu_tmplahir" value=""></td>
                                                                                        <td>Pekerjaan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="ibu_pekerjaan" id="ibu_pekerjaan">
                                                                                        <option value="">-Pilih Pekerjaan-</option>     
                                                                                        <option value="PNS">PNS</option>
                                                                                        <option value="SWASTA">SWASTA</option>
                                                                                        <option value="TNI">TNI</option>
                                                                                        <option value="POLRI">POLRI</option>

                                                                                        </select></td>
                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td>Tanggal Lahir<br>
                                                                                        <font size="1">(yyyy-mm-dd)</font>                              </td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input class="hashdatepicker"  id="ibu_tgllahir" type="text" size="20" name="ibu_tgllahir" value="" ></td>
                                                                                        <td>Keterangan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="ibu_status">
                                                                                        <option value="">-Pilih Status-</option>
                                                                                        <option value="Masih Hidup">Masih Hidup</option>
                                                                                        <option value="Sudah Meninggal">Sudah Meninggal</option>
                                                                                        </select></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Agama</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="ibu_agama">
                                                                                        <option value="">-Pilih Agama-</option>
                                                                                        <option value="Islam">Islam</option>
                                                                                        <option value="Kristen Katolik">Kristen Katolik</option>
                                                                                        <option value="Kristen Protestan">Kristen Protestan</option>
                                                                                        <option value="Hindu">Hindu</option>
                                                                                        <option value="Budha">Budha</option>
                                                                                        <option value="Konghuchu">Konghuchu</option>
                                                                                        </select></td>

                                                                                        <td>Alamat</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input type="text" size="40" name="ibu_alamat" value=" "></td>
                                                                                    </tr>
                                                                                </table>
                                                                            </div>
                                                                            <div class="tab-pane" id="info_mertua" class="table_grid_tampung2">
                                                                                <table  class="table  filter_table" id="table_daftar">
                                                                                    <tr>
                                                                                        <th colspan=8> Biodata Mertua</th>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td><strong>Ayah Mertua </strong></td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input type="text" size="40" name="mertua_laki_nama" value=" "></td>
                                                                                        <td>Pendidikan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="mertua_laki_pendidikan" id="mertua_laki_pendidikan">
                                                                                        <option value="">-Pilih Pendidikan-</option>    
                                                                                        <option value="SD">SD</option>
                                                                                        <option value="SMP">SMP</option>
                                                                                        <option value="SMA">SMA</option>
                                                                                        <option value="D-I">D-I</option>
                                                                                        <option value="D-II">D-II</option>
                                                                                        <option value="D-III">D-III</option>
                                                                                        <option value="D-IV">D-IV</option>
                                                                                        <option value="S-1">S-1</option>
                                                                                        <option value="S-2">S-2</option>
                                                                                        <option value="S-3">S-3</option>
                                                                                        </select></td>                                                      
                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td>Tempat Lahir</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input type="text" size="30" name="mertua_laki_tmp_lahir" value=""></td>
                                                                                        <td>Pekerjaan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="mertua_laki_pekerjaan" id="mertua_laki_pekerjaan">
                                                                                        <option value="">-Pilih Pekerjaan-</option>     
                                                                                        <option value="PNS">PNS</option>
                                                                                        <option value="SWASTA">SWASTA</option>
                                                                                        <option value="TNI">TNI</option>
                                                                                        <option value="POLRI">POLRI</option>

                                                                                        </select></td>
                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td>Tanggal Lahir<br>
                                                                                        <font size="1">&nbsp; </font></td>

                                                                                        <td><label>:</label></td>
                                                                                        <td><input class="hashdatepicker"  id="mertua_laki_tgl_lahir" type="text" size="20" name="mertua_laki_tgl_lahir" value="" /></td>
                                                                                        <td>Keterangan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="mertua_laki_status">
                                                                                        <option value="">-Pilih Status-</option>
                                                                                        <option value="Masih Hidup">Masih Hidup</option>
                                                                                        <option value="Sudah Meninggal">Sudah Meninggal</option>
                                                                                        </select></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Agama</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td><select name="select_agama_mertua_laki" id="select_agama_mertua_laki">
                                                                                        <option value="">-Pilih Agama-</option>
                                                                                        <option value="Islam">Islam</option>
                                                                                        <option value="Kristen Katolik">Kristen Katolik</option>
                                                                                        <option value="Kristen Protestan">Kristen Protestan</option>
                                                                                        <option value="Hindu">Hindu</option>
                                                                                        <option value="Budha">Budha</option>
                                                                                        <option value="Konghuchu">Konghuchu</option>
                                                                                        </select></td>

                                                                                        <td>Alamat</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input name="mertua_laki_alamat" type="text" id="mertua_laki_alamat" value="" size="40"></td>
                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td colspan="6">&nbsp;</td>
                                                                                    </tr>



                                                                                    <tr>
                                                                                        <td><strong>Ibu Mertua</strong></td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input type="text" size="40" name="mertua_perempuan_nama" value=""></td>
                                                                                        <td>Pendidikan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="mertua_perempuan_pendidikan" id="mertua_perempuan_pendidikan">
                                                                                        <option value="">-Pilih Pendidikan-</option>    
                                                                                        <option value="SD">SD</option>
                                                                                        <option value="SMP">SMP</option>
                                                                                        <option value="SMA">SMA</option>
                                                                                        <option value="D-I">D-I</option>
                                                                                        <option value="D-II">D-II</option>
                                                                                        <option value="D-III">D-III</option>
                                                                                        <option value="D-IV">D-IV</option>
                                                                                        <option value="S-1">S-1</option>
                                                                                        <option value="S-2">S-2</option>
                                                                                        <option value="S-3">S-3</option>
                                                                                        </select></td>
                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td>Tempat Lahir</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input type="text" size="30" name="mertua_perempuan_tmp_lahir" value=""></td>
                                                                                        <td>Pekerjaan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="mertua_perempuan_pekerjaan" id="mertua_perempuan_pekerjaan">
                                                                                        <option value="">-Pilih Pekerjaan-</option>     
                                                                                        <option value="PNS">PNS</option>
                                                                                        <option value="SWASTA">SWASTA</option>
                                                                                        <option value="TNI">TNI</option>
                                                                                        <option value="POLRI">POLRI</option>
                                                                                        </select></td>
                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td>Tanggal Lahir<br>
                                                                                        <font size="1">&nbsp; </font>                               </td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input  class="hashdatepicker"  id="mertua_perempuan_tgl_lahir" type="text" size="20" name="mertua_perempuan_tgl_lahir" value=""></td>
                                                                                        <td>Keterangan</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="mertua_perempuan_status">
                                                                                        <option value="">-Pilih Status-</option>
                                                                                        <option value="Masih Hidup">Masih Hidup</option>
                                                                                        <option value="Sudah Meninggal">Sudah Meninggal</option>
                                                                                        </select></td>
                                                                                    </tr>

                                                                                    <tr>
                                                                                        <td>Agama</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><select name="mertua_perempuan_agama">
                                                                                        <option value="">-Pilih Agama-</option>
                                                                                        <option value="Islam">Islam</option>
                                                                                        <option value="Kristen Katolik">Kristen Katolik</option>
                                                                                        <option value="Kristen Protestan">Kristen Protestan</option>
                                                                                        <option value="Hindu">Hindu</option>
                                                                                        <option value="Budha">Budha</option>
                                                                                        <option value="Konghuchu">Konghuchu</option>
                                                                                        </select></td>
                                                                                        <td>Alamat</td>
                                                                                        <td><label>:</label></td>
                                                                                        <td><input name="ibu_mertua_alamat" type="text" id="ibu_mertua_alamat" value="" size="40"></td>
                                                                                    </tr>
                                                                                </table>
                                                                            </div>
                                                                            <div class="tab-pane" class="table_grid_tampung2" id="info_anak">
                                                                                <table class="table  filter_table" id="table_anak">
                                                                                    <tr>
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
                                                                                    </tr>                       
                                                                                    <tr>
                                                                                       <td colspan="9" style="text-align:center" id="tdNullAnak"> Data Belum Tersedia</td>
                                                                                    </tr>
                                                                                </table>
                                                                                <table class="table_class_master_show" id="table_anak_nw">
                                                                                    <tr>
                                                                                        <th></th>
                                                                                    </tr>
                                                                                </table>
                                                                            </div>
                                                                        <br>
                                                                            <div class="table_grid_tampung2" id="info_tambah_anak">
                                                                                <table  class="table  filter_table" id="table_daftar">
                                                                                    <tr>
                                                                                        <th colspan="8">Tambah Data Anak</th>
                                                                                    </tr>
                                                                                    <tr> </tr>
                                                                                    <tr>
                                                                                        <td width="100">Nama</td>
                                                                                        <td>:</td>
                                                                                        <td><input name="txtnama_anak" type="text" id="txtnama_anak" size="50" /></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Tempat Lahir</td>
                                                                                        <td>:</td>
                                                                                        <td><input name="txttempat_lahir_anak" type="text" id="txttempat_lahir_anak" size="30" /></td>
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
                                                                                        <option value="">-Pilih Gender-</option>
                                                                                        <option value="P">Perempuan</option>
                                                                                        <option value="L">Laki-laki</option>
                                                                                        </select></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Akte Kelahiran</td>
                                                                                        <td>:</td>
                                                                                        <td><input name="txt_akte_kelahiran_anak" type="text" id="txt_akte_kelahiran_anak" /></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Status Nikah</td>
                                                                                        <td>:</td>
                                                                                        <td><select name="txtstatus_anak" id="txtstatus_anak">
                                                                                        <option value="">-Pilih Status-</option>
                                                                                        <option value="K">NIKAH</option>
                                                                                        <option value="BK">BELUM </option>
                                                                                        </select></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Pendidikan</td>
                                                                                        <td>:</td>
                                                                                        <td><select name="pendidikan_anak" id="pendidikan_anak">
                                                                                        <option value="">-Pilih Pendidikan-</option>    
                                                                                        <option value="SD">SD</option>
                                                                                        <option value="SMP">SMP</option>
                                                                                        <option value="SMA">SMA</option>
                                                                                        <option value="D-I">D-I</option>
                                                                                        <option value="D-II">D-II</option>
                                                                                        <option value="D-III">D-III</option>
                                                                                        <option value="D-IV">D-IV</option>
                                                                                        <option value="S-1">S-1</option>
                                                                                        <option value="S-2">S-2</option>
                                                                                        <option value="S-3">S-3</option>
                                                                                        </select>                 </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Keterangan</td>
                                                                                        <td>:</td>
                                                                                        <td><input name="txtketerangan_anak" type="text" id="txtketerangan_anak" /></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>
                                                                                        <div class="buttons"> <a  class="dark_blue    btn btn-large" id="tambah_anak_btn">   Simpan </a></div>
                                                                                        </td>
                                                                                    </tr>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </p>
                                                </div>
                                                <div class="tab-pane" id="tabs-3">
                                                    <p>
                                                        <div class="row-fluid">
                                                            <div class="span12">
                                                                <div class="well grey">
                                                                    <div class="well-content no_padding">
                                                                        <div class="navbar-inner">
                                                                            <ul class="nav nav-tabs">
                                                                              <li class="active"><a data-toggle="tab" id="div_pendidikan" onClick="return showPendidikan('info_pendidikan','pendidikan_link')">Pendidikan Pegawai</a></li>
                                                                              <li><a data-toggle="tab" id="div_pelatihan" onClick="return showPendidikan('info_pelatihan','pelatihan_link')">Pelatihan Pegawai</a></li>
                                                                            </ul>
                                                                        </div>
                                                                        <div class="tab-content">
                                                                            <div class="tab-pane active" class="table_grid_tampung2" id="info_pendidikan">
                                                                                <table class="table  filter_table"  id="table_pendidikan">
                                                                                    <tr>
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
                                                                                    </tr>                   
                                                                                </table>
                                                                                <table class="table_class_master_show" id="table_pendidikan_nw">
                                                                                </table>
                                                                            </div>

                                                                                <p align="left">    
                                                                                    <div class="table_grid_tampung2" id="info_tambah_pendidikan">
                                                                                        <table  class="table  filter_table" id="table_daftar">
                                                                                    <tr>
                                                                                        <th colspan="4">Tambah Pendidikan </th>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td width="100">Nama Sekolah </td>
                                                                                        <td width="10">:</td>
                                                                                        <td><input name="txt_nama_pendidikan" type="text" id="txt_nama_pendidikan" value=" " size="50" />                        </td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Jenjang</td>
                                                                                        <td>:</td>
                                                                                        <td><select name="jenjang" id="jenjang">
                                                                                        <option value="">-Pilih Jenjang-</option>   
                                                                                        <option value="SD">SD</option>
                                                                                        <option value="SMP">SMP</option>
                                                                                        <option value="SMA">SMA</option>
                                                                                        <option value="D-I">D-I</option>
                                                                                        <option value="D-II">D-II</option>
                                                                                        <option value="D-III">D-III</option>
                                                                                        <option value="D-IV">D-IV</option>
                                                                                        <option value="S-1">S-1</option>
                                                                                        <option value="S-2">S-2</option>
                                                                                        <option value="S-3">S-3</option>
                                                                                        </select></td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Jurusan</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td><input name="jurusan" type="text" id="jurusan" value="" size="35" /></td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Tahun Masuk</td>
                                                                                        <td>:</td>
                                                                                        <td><input name="txt_masuk_pendidikan" type="text" id="txt_masuk_pendidikan" size="20" /></td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Tahun Keluar</td>
                                                                                        <td>:</td>
                                                                                        <td><input name="txt_keluar_pendidikan" type="text" id="txt_keluar_pendidikan" value="" size="20" onChange="return cek_valid_tahun_masuk_sekolah()" /></td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>No Ijasah </td>
                                                                                        <td>:</td>
                                                                                        <td><input name="txt_no_ijasah" type="text" id="txt_no_ijasah" size="35" /></td>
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
                                                                                        <td><input name="txt_nilai_akhir" type="text" id="txt_nilai_akhir" /></td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>


                                                                                    <tr>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td><div class="buttons"> <a  id="btn_simpan_pendidikan"  class="yellow btn btn-large" >Simpan </a></div></td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                        </table>
                                                                                        <br/>
                                                                                </p>
                                                                                    </div>

                                                                            <div class="tab-pane" class="table_grid_tampung2" id="info_pelatihan">
                                                                                <table  class="table  filter_table"  id="table_kursus">
                                                                                    <tr>
                                                                                        <th>Noid</th>
                                                                                        <th>Nama Kursus</th>
                                                                                        <th>Lembaga</th>
                                                                                        <th>Alamat</th>
                                                                                        <th>Masuk</th>
                                                                                        <th>Keluar</th>
                                                                                        <th>No. Sertifikat</th>
                                                                                        <th>Tanggal Sertifikat</th>
                                                                                        <th>Edit</th>
                                                                                    </tr>
                                                                                </table>
                                                                                <table class="table_class_master_show" id="table_kursus_nw">
                                                                                </table>
                                                                            </div>
                                                                            <br>
                                                                            <div class="tab-pane" class="table_grid_tampung2" id="info_tambah_pelatihan">
                                                                                <table  class="table  filter_table" id="table_daftar">
                                                                                    <tr>
                                                                                        <th colspan="4">Tambah Kursus </th>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td width="100" >Nama Kursus </td>
                                                                                        <td width="10">:</td>
                                                                                        <td ><input name="txt_nama_kursus" type="text" id="txt_nama_kursus" size="50" />                             </td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Lembaga</td>
                                                                                        <td>:</td>
                                                                                        <td><input name="txt_kursus_lembaga" type="text" id="txt_kursus_lembaga" size="45" /></td>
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
                                                                                        <td><input class="hashdatepicker" name="txt_keluar_kursus" type="text" id="txt_keluar_kursus" /></td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>No Sertifikat </td>
                                                                                        <td>:</td>
                                                                                        <td><input name="txt_no_ijasah_kursus" type="text" id="txt_no_ijasah_kursus" size="35" /></td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Tanggal Sertifikat </td>
                                                                                        <td>:</td>
                                                                                        <td><input  class="hashdatepicker" name="txt_nilai_akhir_kursus" type="text" id="txt_nilai_akhir_kursus" /></td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>&nbsp;</td>
                                                                                        <td>&nbsp;</td>
                                                                                        <td><div class="buttons"> <a  id="btn_simpan_kursus"  class="yellow btn btn-large">  Simpan </a></div></td>
                                                                                        <td>&nbsp;</td>
                                                                                    </tr>
                                                                                </table>
                                                                            <p>&nbsp;</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </p>
                                                </div>
                                                <div class="tab-pane" id="tabs-4">
                                                    <div id="table_grid_tampung">
                                                        <table  class="table  filter_table" id="table_sebelum_menjadi_pegawai" >
                                                            <tr class="table-header" >
                                                                <th>No Id</th>
                                                                <th>Nama Perusahaan</th>
                                                                <th>Nama Pekerjaan</th>
                                                                <th>Jabatan Terakhir</th>
                                                                <th>Masuk</th>
                                                                <th>Keluar</th>
                                                                <th>Gaji Terakhir</th>
                                                                <th>Alasan Keluar</th>
                                                                <th>Edit</th>
                                                            </tr>
                                                        </table>
                                                        <table class="table_class_master_show" id="table_sebelum_menjadi_pegawai_nw">
                                                        </table>
                                                    </div>
                                                    <div id="table_grid_tampung">
                                                        <table id="table_daftar"  class="table  filter_table">
                                                            <tr>
                                                                <th colspan="4">Karir Pegawai </th>
                                                            </tr>
                                                            <tr>
                                                                <td width="100">Nama Perusahaan </td>
                                                                <td width="10">:</td>
                                                                <td ><input name="txt_nama_perusahaan_jabatan" type="text" id="txt_nama_perusahaan_jabatan" size="50" />            </td>
                                                                <td width="15">&nbsp;</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Nama Pekerjaan </td>
                                                                <td>:</td>
                                                                <td><input name="txt_nama_pekerjaan" type="text" id="txt_nama_pekerjaan" size="45" /></td>
                                                                <td>&nbsp;</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Jabatan Terakhir </td>
                                                                <td>:</td>
                                                                <td><input name="txt_jabatan_terakhir_jabatan" type="text" id="txt_jabatan_terakhir_jabatan" size="40" /></td>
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
                                                                <td><input name="txt_alasan_keluar_jabatan" type="text" id="txt_alasan_keluar_jabatan" size="60" /></td>
                                                                <td>&nbsp;</td>
                                                            </tr>
                                                            <tr>
                                                                <td>&nbsp;</td>
                                                                <td>&nbsp;</td>
                                                                <td><div class="buttons"> <a  id="btn_simpan_sebelum_jadi_pegawai"  class="dark_blue    btn btn-large">  Simpan</a></div></td>
                                                                <td>&nbsp;</td>
                                                            </tr>
                                                        </table>
                                                    <p><br/>
                                                    </p>
                                                </div>
                                                <div class="tab-pane" id="tabs-9">
                                                    <p>
                                                        <div style="border-radius:5px;border:solid 0px #2F97FF" id="info_kompetensi">
                                                        </div>
                                                    </p>
                                                </div>
                                            </div>
<!-- <div id="tabs-5">
<div id="table_grid_tampung" style="border-radius:5px;border:solid 1px #2F97FF">
<table id="table_daftar">
<tr>
<th colspan="3">Kompetensi Yang Dimiliki Pegawai </th>
</tr>
<tr>
<td>
<table >
<?php  								
$no = 1;
if(empty($data_combo_kompetensi))
{
    
}
else
{
    foreach ($data_combo_kompetensi as $data_f):
    $apr=$data_f->apr; 
    ?>
    <tr>
    <td style="font-size:12;"><?php  
    if($apr=='y')
    {
        ?>
        <input type="checkbox" value="Y" checked="checked" name="ck<?php  echo $data_f->id_kompetensi ?>"/>
        <?php  echo $data_f->nama_kompetensi; ?><br/>
        <?php 
    }
    else
    {
        ?>
        <input type="checkbox" value="Y" name="ck<?php  echo $data_f->id_kompetensi ?>"/>
        <?php  echo $data_f->nama_kompetensi; ?><br/>
        <?php 
    }
    ?>
    </td>
    </tr>
    <?php  
    $no++;
    endforeach; 
}
?>
</table></td>
<td>&nbsp;</td>
<td>&nbsp;</td>
</tr>
</table>
</div>

</div>-->


 <a style="margin-left:17px;" onClick="return konfirmasi_2();" class="yellow    btn btn-large"><i class="icon-plus"></i> Tambah Data Pegawai</a>
 <a href="<?php echo base_url() ?>pegawai" class="grey btn btn-large"><i class="icon-home"></i>Kembali</a>    
 
</form>
                </div> 
            </div>
        </div> 
    </div>
</div>
 
</body>
</html>