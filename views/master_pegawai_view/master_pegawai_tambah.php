<html>
    <head>
        <script type="text/javascript" src="<?php  echo base_url() ?>js/masked.js"></script>
        <script type="text/javascript" src="<?php  echo base_url() ?>js/autocomplete_simple.js"></script>
        <link rel="stylesheet" href="<?php  echo base_url(); ?>css/tabel_style_master.css">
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
                CI_ROOT = "<?php  echo base_url() ?>";
                var p_session = $("input#txtsession_id").val(); 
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
    
    
    
            });

        </script>
        <script type="text/javascript">
            $(document).ready(function(){
                $("#txtnik_hide").mask("99 99 999");
            }); 

            $(function() {
                $( "#tabs" ).tabs();
            });

            $(function() {
                $( "#tabs_2" ).tabs();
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
    
                $("#txt_tgl_lahir").datepicker({
                    changeMonth: true,
                    changeYear: true
                });
    
    
    
                $("#txt_tgl_lahir_istri").datepicker({
                    changeMonth: true,
                    changeYear: true
                });
    
    
                $("#select_tgl_pernikahan_istriselect_tgl_pernikahan_istri").datepicker({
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
        <!-- <script>
        var auto_refresh = setInterval(
        function()
        {
            $('#table_grid_tampung').fadeOut('slow').('').fadeIn("slow");
        }, 200);
        </script>-->

        <script type="text/javascript">
            $(document).ready(function(){
                CI_ROOT = "<?php  echo base_url() ?>";
    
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
    
                <!---------------------------------------------PERKEMBANGAN JABATAN---------------------------------------------!> 

                <!------------------------------------------ Kepangkatan ---------------------------------------------!> 

                <!------------------------------------------ PEENGHARGAAN ---------------------------------------------!> 

                <!------------------------------------------ SANKSI ADMINISTRATIV ---------------------------------------------!> 
    
                <!------------------------------------------ HUKUMAN JABATAN ---------------------------------------------!> 

                <!------------------------------------------  KETERANGAN LAIN ---------------------------------------------!> 
    
                <!------------------------------------------  KEAHLIAN KHUSUS ---------------------------------------------!> 
                <!-- $("#table_keahlian_khusus td").click(function(e) { 
                <!--	var x1_kl=currentCellText = $(this).prev().prev().text();
                <!-- 	var x2_kl=currentCellText = $(this).prev().text();



                <!-- 	$("input#nama_keahlian_khusus2").val(x1_kl); 
                <!--	$("input#kemampuan_keahlian_khusus2").val(x2_kl); 
        
        
        
                <!--	});
                <!------------------------------------------   KEAHLIAN KHUSUS---------------------------------------------!> 


                <!------------------------------------------  PENILAIAN ---------------------------------------------!> 

                <!---------------------------------------------- Hide And Show   --------------------------------------!> 



                <!---------------------------------------------- Anak ADD  --------------------------------------!> 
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
        

                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_anak_edit/",
                        data: "nik="+nik+"&nama_anak="+nama_anak+"&akte_lahir="+akte_kelahiran_anak+"&status_anak="+status_anak+"&pendidikan_anak="+pendidikan_anak+"&tgl_lahir="+tgl_lahir_anak+"&tmp_lahir="+temp_lahir_anak+"&gender_anak="+gender_anak+"&keterangan_anak="+keterangan_anak,
                        cache: false,
                        success: function()
                        { 
                        }
                    });
        
                    $("#table_anak").append("<tr> <td bgcolor='#FDB9BB' align='center'>"+ nama_anak +"</td> <td bgcolor='#FDB9BB' align='center'>" + temp_lahir_anak  + "</td> <td bgcolor='#FDB9BB' align='center'> " + tgl_lahir_anak  + "</td>  <td bgcolor='#FDB9BB' align='center'> " + gender_anak  + " </td> <td bgcolor='#FDB9BB' align='center'> " + akte_kelahiran_anak  + "</td> <td bgcolor='#FDB9BB' align='center'> " + status_anak  + " </td> <td bgcolor='#FDB9BB' align='center'> " + pendidikan_anak  + " </td> <td bgcolor='#FDB9BB' align='center'> "+ keterangan_anak +" </td> <td bgcolor='#FDB9BB align='center''> </td> </tr>");
        
                    $("input#txtnama_anak").val(''); 
                    $("input#txttempat_lahir_anak").val(''); 
                    $("input#tgl_lahir_anak").val(''); 
                    $("input#txt_akte_kelahiran_anak").val(''); 
                    $("input#txtketerangan_anak").val(''); 
                    $("input#txt_akte_kelahiran_anak").val(''); 
                    $("input#txtketerangan_anak").val(''); 
        
                });	
                <!---------------------------------------------- Anak EDIT  --------------------------------------!> 
                $('#tambah_anak_btn_2').click(function(){
                    close_windows();
        
                    var nik = $("input#txtnik_hide").val(); 
                    var nama_anak = $("input#txtnama_anak2").val(); 
                    var temp_lahir_anak = $("input#txttempat_lahir_anak2").val(); 
                    var tgl_lahir_anak = $("input#tgl_lahir_anak2").val(); 
                    var gender_anak = $("#select_gender_anak2").val(); 
                    var akte_kelahiran_anak = $("input#txt_akte_kelahiran_anak2").val(); 
                    var status_anak = $("#select_status_anak2").val(); 
                    var pendidikan_anak = $("#select_pendidikan_anak2").val(); 
                    var keterangan_anak = $("input#txtketerangan_anak2").val(); 	
                    var noid_anak = $("input#noid_anak").val();	
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/update_anak/",
                        data: "nik="+nik+"&nama_anak="+nama_anak+"&akte_lahir="+akte_kelahiran_anak+"&status_anak="+status_anak+"&pendidikan_anak="+pendidikan_anak+"&tgl_lahir="+tgl_lahir_anak+"&tmp_lahir="+temp_lahir_anak+"&gender="+gender_anak+"&tgl_lahir="+tgl_lahir_anak+"&noid_anak="+noid_anak,
                        cache: false,
                        success: function()
                        { 
                        }
                    });
        
        
        
                    $("#table_anak").append("<tr>   <td bgcolor='#FDB9BB' align='center'>"+ nama_anak +"</td> <td bgcolor='#FDB9BB' align='center'>" + temp_lahir_anak  + "</td> <td bgcolor='#FDB9BB' align='center'> " + gender_anak  + "</td>  <td bgcolor='#FDB9BB' align='center'> " + tgl_lahir_anak  + " </td> <td bgcolor='#FDB9BB' align='center'> " + akte_kelahiran_anak  + "</td> <td bgcolor='#FDB9BB' align='center'> " + status_anak  + " </td> <td bgcolor='#FDB9BB' align='center'> " + pendidikan_anak  + " </td> <td bgcolor='#FDB9BB' align='center'> "+ keterangan_anak +" </td> <td bgcolor='#FDB9BB' align='center'> </td> </tr>");
        
                });
    
                <!---------------------------------------------- Anak DELETE  --------------------------------------!> 
                $('#delete_anak').click(function(){
                    close_windows();
        
                    var nik = $("input#txtnik_hide").val(); 
                    var nama_anak = $("input#txtnama_anak2").val(); 
                    var temp_lahir_anak = $("input#txttempat_lahir_anak2").val(); 
                    var tgl_lahir_anak = $("input#tgl_lahir_anak2").val(); 
                    var gender_anak = $("#select_gender_anak2").val(); 
                    var akte_kelahiran_anak = $("input#txt_akte_kelahiran_anak2").val(); 
                    var status_anak = $("#select_status_anak2").val(); 
                    var pendidikan_anak = $("#select_pendidikan_anak2").val(); 
                    var keterangan_anak = $("input#txtketerangan_anak2").val(); 	
                    var noid_anak = $("input#noid_anak").val(); 
        
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/delete_anak/",
                        data: "nik="+nik+"&noid_anak="+noid_anak,
                        cache: false,
                        success: function()
                        { 
                        }
                    });	
        
        
                    $("#table_anak").append("<tr> <td bgcolor='#FDB9BB' align='center'>"+ nama_anak +"</td> <td bgcolor='#FDB9BB' align='center'>" + temp_lahir_anak  + "</td> <td bgcolor='#FDB9BB' align='center'> " + gender_anak  + "</td>  <td bgcolor='#FDB9BB' align='center'> " + tgl_lahir_anak  + " </td> <td bgcolor='#FDB9BB' align='center'> " + akte_kelahiran_anak  + "</td> <td bgcolor='#FDB9BB' align='center'> " + status_anak  + " </td> <td bgcolor='#FDB9BB' align='center'> " + pendidikan_anak  + " </td> <td bgcolor='#FDB9BB' align='center'> "+ keterangan_anak +" </td> <td bgcolor='#FDB9BB' align='center'> </td> </tr>");
        
                });	
                <!---------------------------------------------- Pendidikan   --------------------------------------!> 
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


                    $("#table_pendidikan").append("<tr> <td  bgcolor='#FDB9BB' align='center'>"+ nama_sekolah +
                        "</td> <td  bgcolor='#FDB9BB' align='center'>"+ jenjang_sekolah +
                        "</td> <td  bgcolor='#FDB9BB' style='text-align:center'> " + jurusan  +
                        "</td> <td   bgcolor='#FDB9BB' style='text-align:center'>"+ masuk_sekolah +
                        "</td> <td  bgcolor='#FDB9BB' style='text-align:center'>" + keluar_sekolah  + 
                        "</td> <td  bgcolor='#FDB9BB' style='text-align:center'> " + ijasah  + 
                        "</td>  <td  bgcolor='#FDB9BB'style='text-align:center'> " + tglijasah  +
                        " </td> <td  bgcolor='#FDB9BB' style='text-align:center'> " + gelar  + 
                        "</td> <td  bgcolor='#FDB9BB' style='text-align:center'> " + nilai  +
                        " </td> <td bgcolor='#FDB9BB' align='center'> </td> </tr>");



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
                $('#btn_simpan_pendidikan_2').click(function(){
                    close_windows();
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
        
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/update_pendidikan/",
                        data: "nik="+nik+"&nama_sekolah="+nama_sekolah+"&masuk_sekolah="+masuk_sekolah+"&keluar_sekolah="+keluar_sekolah+"&nilai="+nilai+"&no_ijasah="+ijasah+		"&gelar="+gelar+"&noid_pendidikan="+noid_pendidikan+"&tgl_ijasah="+tgl_ijasah+"&jenjang="+jenjang_sekolah,
                        cache: false,
                        success: function()
                        { 
                        }
                    });

        
                    $("#table_pendidikan").append("<tr> <td  bgcolor='#FDB9BB' >"+ nama_sekolah +"</td> <td bgcolor='#FDB9BB' style='text-align:center'>" + jenjang_sekolah  + "</td> <td bgcolor='#FDB9BB' style='text-align:center'> " + masuk_sekolah  + "</td>  <td bgcolor='#FDB9BB' align='center'> " + keluar_sekolah  + " </td> <td bgcolor='#FDB9BB' align='center'> " + ijasah  + "</td> <td bgcolor='#FDB9BB' align='center'> " + tgl_ijasah  + " </td> <td bgcolor='#FDB9BB' style='text-align:center'> " + gelar  + " </td> <td bgcolor='#FDB9BB' align='center'> "+ nilai +" </td> <td bgcolor='#FDB9BB' align='center'> "+ ' ' +" </td>  </tr>");
        
                });
                <!---------------------------------------------- PENDIDIKAN DELETE  --------------------------------------!> 
                $('#delete_pendidikan').click(function(){
                    close_windows();
                    var nik = $("input#txtnik_hide").val(); 
                    var nama_sekolah = $("input#txt_nama_pendidikan2").val(); 
                    var alamat_sekolah = $("input#txt_alamat_sekolah2").val(); 
                    var jenjang_sekolah = $("#select_pendidikan2").val(); 
                    var jurusan_sekolah = $("input#txt_jurusan_pendidikan2").val(); 
                    var masuk_sekolah = $("input#txt_masuk_pendidikan2").val(); 
                    var keluar_sekolah = $("input#txt_keluar_pendidikan2").val(); 
                    var nilai = $("input#txt_nilai_akhir2").val(); 
                    var ijasah = $("input#txt_no_ijasah2").val(); 
                    var noid_pendidikan = $("input#noid_pendidikan").val(); 
                    var tgl_ijasah= $("input#txt_tgl_ijasah2").val(); 
                    var noid_pendidikan = $("input#noid_pendidikan").val(); 
        
        
        
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/delete_pendidikan/",
                        data: "nik="+nik+"&no_id="+noid_pendidikan,
                        cache: false,
                        success: function()
                        { 
                        }
                    });
                    ;
        
        
                    $("#table_pendidikan").append("<tr> <td  bgcolor='#FDB9BB' align='center'>"+ nama_sekolah +"</td> <td bgcolor='#FDB9BB' align='center'>" + masuk_sekolah  + "</td> <td bgcolor='#FDB9BB' align='center'> " + keluar_sekolah  + "</td>  <td bgcolor='#FDB9BB' align='center'> " + ijasah  + " </td> <td bgcolor='#FDB9BB' align='center'> " + tgl_ijasah  + "</td> <td bgcolor='#FDB9BB' align='center'> " + ijasah  + " </td> <td bgcolor='#FDB9BB' align='center'> " + nilai  + " </td> <td bgcolor='#FDB9BB' align='center'> "+ ' ' +" </td>  </tr>");
        
                });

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



                    $("#table_kursus").append("<tr> <td bgcolor='#FDB9BB'>"+ nama_kursus +"</td> <td bgcolor='#FDB9BB' align='center'>"+ lembaga +"</td> <td bgcolor='#FDB9BB' align='center'>" + alamat_kursus  + "</td> <td bgcolor='#FDB9BB' align='center'> " + masuk_kursus  + "</td>  <td bgcolor='#FDB9BB' align='center'> " + keluar_kursus  + " </td> <td bgcolor='#FDB9BB' align='center'> " + no_ijasah_kursus  + "</td> <td bgcolor='#FDB9BB' align='center'> " + tanggal_sertifikat + " </td>  <td  bgcolor='#FDB9BB' align='center'> </td></tr>"); 

                    $("input#txt_nama_kursus").val(); 
                    $("input#txt_kursus_alamat").val(''); 
                    $("input#txt_masuk_kursus").val(''); 
                    $("input#txt_keluar_kursus").val(''); 
                    $("input#txt_kursus_lembaga").val(''); 
                    $("input#txt_masuk_pendidikan").val(''); 
                    $("input#txt_no_ijasah_kursus").val(''); 
                    $("input#txt_nilai_akhir_kursus").val(''); 
        

                });	
                <!---------------------------------------------- KURSUS EDIT  --------------------------------------!> 
                $('#btn_simpan_kursus_2').click(function(){
                    close_windows();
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
        
        
        


                    $("#table_kursus").append("<tr> <td bgcolor='#FDB9BB' align='center'>"+ nama_kursus +"</td> <td bgcolor='#FDB9BB' align='center'>"+ lembaga +"</td> <td bgcolor='#FDB9BB' align='center'>" + alamat_kursus  + "</td> <td bgcolor='#FDB9BB' align='center'> " + masuk_kursus  + "</td>  <td bgcolor='#FDB9BB' align='center'> " + keluar_kursus  + " </td> <td bgcolor='#FDB9BB' align='center'> " + no_ijasah_kursus  + "</td> <td  bgcolor='#FDB9BB' align='center'> " + tanggal_sertifikat_kursus + " </td>  <td bgcolor='#FDB9BB' align='center'>   </td> </tr>"); 
                });	

                <!---------------------------------------------- KURSUS DELETE  --------------------------------------!> 
                $('#delete_kursus').click(function(){
                    close_windows();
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
        
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/delete_kursus/",
                        data: "nik="+nik+"&no_id="+noid_kursus,
                        cache: false,
                        success: function()
                        { 
                        }
                    }); 

        
        
                    $("#table_kursus").append("<tr> <td bgcolor='#FDB9BB' align='center'>"+ nama_kursus +"</td> <td bgcolor='#FDB9BB' align='center'>"+ lembaga +"</td> <td bgcolor='#FDB9BB' align='center'>" + alamat_kursus  + "</td> <td bgcolor='#FDB9BB' align='center'> " + masuk_kursus  + "</td>  <td bgcolor='#FDB9BB' align='center'> " + keluar_kursus  + " </td> <td bgcolor='#FDB9BB' > " + no_ijasah_kursus  + "</td> <td bgcolor='#FDB9BB'> " + tanggal_sertifikat_kursus + " </td> <td bgcolor='#FDB9BB'>   </td>  </tr>   "); 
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
                    var noid_sebelum_menjadi_pegawai = $("input#noid_sebelum_menjadi_pegawai").val(); 
        
        

                    $("#table_sebelum_menjadi_pegawai").append("<tr> <td  bgcolor='#FDB9BB'>"+ nama_perusahaan_jabatan +"</td> <td  bgcolor='#FDB9BB'>" + nama_pekerjaan  + "</td> <td  bgcolor='#FDB9BB'> " + jabatan_terakhir_jabatan  + "</td>  <td  bgcolor='#FDB9BB'> " + masuk_jabatan  + " </td> <td  bgcolor='#FDB9BB'> " + keluar_jabatan  + "</td> <td  bgcolor='#FDB9BB'> " + gaji_terakhir_jabatan  + " </td> <td  bgcolor='#FDB9BB'> " + alasan_keluar_jabatan  + " </td> <td  bgcolor='#FDB9BB'> </td> </tr>");
                });	

                <!---------------------------------------------- SEBELUM JADI PEGAWAI EDIT  --------------------------------------!> 
                $('#btn_simpan_sebelum_jadi_pegawai_2').click(function(){
                    close_windows();
                    var nik = $("input#txtnik_hide").val(); 
                    var nama_perusahaan_jabatan = $("input#txt_nama_perusahaan_jabatan2").val(); 
                    var nama_pekerjaan = $("input#txt_nama_pekerjaan2").val(); 
                    var jabatan_terakhir_jabatan = $("input#txt_jabatan_terakhir_jabatan2").val(); 
                    var masuk_jabatan = $("input#txt_masuk_jabatan2").val(); 
                    var keluar_jabatan = $("input#txt_keluar_jabatan2").val(); 
                    var gaji_terakhir_jabatan = $("input#txt_gaji_terakhir2").val(); 
                    var alasan_keluar_jabatan = $("input#txt_alasan_keluar_jabatan2").val(); 
                    var noid_sebelum_menjadi_pegawai = $("input#noid_sebelum_menjadi_pegawai").val(); 
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/update_karir/",
                        data: "nik="+nik+"&nama_perusahaan_jabatan="+nama_perusahaan_jabatan+"&nama_pekerjaan="+nama_pekerjaan+"&jabatan_terakhir_jabatan="+jabatan_terakhir_jabatan+"&masuk_jabatan="+masuk_jabatan+"&keluar_jabatan="+keluar_jabatan+"&gaji_terakhir_jabatan="+gaji_terakhir_jabatan+"&alasan_keluar_jabatan="+alasan_keluar_jabatan+"&noid="+noid_sebelum_menjadi_pegawai,
                        cache: false,
                        success: function()
                        {
                        }
                    });
        
                    $("#table_sebelum_menjadi_pegawai").append("<tr> <td  bgcolor='#FDB9BB' align='center'>"+ nama_perusahaan_jabatan +"</td> <td  bgcolor='#FDB9BB' align='center'>" + nama_pekerjaan  + "</td> <td  bgcolor='#FDB9BB' align='center'> " + jabatan_terakhir_jabatan  + "</td>  <td  bgcolor='#FDB9BB' align='center'> " + masuk_jabatan  + " </td> <td  bgcolor='#FDB9BB' align='center'> " + keluar_jabatan  + "</td> <td  bgcolor='#FDB9BB' align='center'> " + gaji_terakhir_jabatan  + " </td> <td  bgcolor='#FDB9BB' align='center'> " + alasan_keluar_jabatan  + " </td>   <td bgcolor='#FDB9BB' align='center'>  </td></tr>");
                });	
    
                <!---------------------------------------------- SEBELUM JADI PEGAWAI DELETE  --------------------------------------!> 
                $('#delete_karir').click(function(){
                    close_windows();
                    var nik = $("input#txtnik_hide").val(); 
                    var nama_perusahaan_jabatan = $("input#txt_nama_perusahaan_jabatan2").val(); 
                    var nama_pekerjaan = $("input#txt_nama_pekerjaan2").val(); 
                    var jabatan_terakhir_jabatan = $("input#txt_jabatan_terakhir_jabatan2").val(); 
                    var masuk_jabatan = $("input#txt_masuk_jabatan2").val(); 
                    var keluar_jabatan = $("input#txt_keluar_jabatan2").val(); 
                    var gaji_terakhir_jabatan = $("input#txt_gaji_terakhir2").val(); 
                    var alasan_keluar_jabatan = $("input#txt_alasan_keluar_jabatan2").val(); 
                    var noid_sebelum_menjadi_pegawai = $("input#noid_sebelum_menjadi_pegawai").val(); 
                    $.ajax({
                        type: "POST",
                        url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/delete_karir/",
                        data: "nik="+nik+"&no_id="+noid_sebelum_menjadi_pegawai,
                        cache: false,
                        success: function()
                        {
                        }
                    });
        
                    $("#table_sebelum_menjadi_pegawai_nw").append("<tr> <td bgcolor='#FDB9BB'>"+ nama_perusahaan_jabatan +"</td> <td bgcolor='#FDB9BB'>" + nama_pekerjaan  + "</td> <td bgcolor='#FDB9BB'> " + jabatan_terakhir_jabatan  + "</td>  <td bgcolor='#FDB9BB'> " + masuk_jabatan  + " </td> <td bgcolor='#FDB9BB'> " + keluar_jabatan  + "</td> <td bgcolor='#FDB9BB'> " + gaji_terakhir_jabatan  + " </td> <td bgcolor='#FDB9BB'> " + alasan_keluar_jabatan  + " </td> <td bgcolor='#FDB9BB'> </td> </tr>");
                });	
    
    
            });

        </script>
        <script type="text/javascript">
            $(document).ready(function(){
                CI_ROOT = "<?php  echo base_url() ?>";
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
    
                var CI_ROOT = "<?php  echo base_url() ?>";
    
                $(document).ready(function(){
        
                    if(pilihan){
            
            

            
            
            
            
            
            
                        $.ajax({
                            url:'<?php  echo base_url(); ?>master_pegawai_controller/master_pegawai_controller/SimpanProfilPegawai',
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
                var status_kawin=$("#select_status_kawin_pegawai").val()
                var select_jenis_kelamin_pegawai=$("#select_jenis_kelamin_pegawai").val()
                var status_kerja_pegawai=$("#status_kerja_pegawai").val()
                var nik =$("#txtnik_hide").val();
    
                if(nik=='')
                {
                    $.prompt('Nik Pegawai Tidak Boleh Kosong');
                    //$.prompt('Data Berhasil Disimpan...');
                    $("#txtnik_hide").css({"background-color":"#FACBCC"});
                    return false
                }
    
                if(status_kawin=='')
                {
                    $.prompt('Status Kawin Pegawai Tidak Boleh Kosong');
                    $("#select_status_kawin_pegawai").css({"background-color":"#FACBCC"});
                    return false
                }
                if(select_jenis_kelamin_pegawai=='')
                {
                    $.prompt('Jenis Kelamin Pegawai Tidak Boleh Kosong');
                    $("#select_jenis_kelamin_pegawai").css({"background-color":"#FACBCC"});
                    return false
                }
                if(status_kerja_pegawai=='')
                {
                    $.prompt('Status Pegawai Pegawai Tidak Boleh Kosong');
                    $("#status_kerja_pegawai").css({"background-color":"#FACBCC"});
                    return false
                }
    
                var answer = confirm ("Apakah anda yakin untuk melakukan penyimpanan data ?")
                if (answer)
                {
                    // Masukan Ke Detail Detail Pegawai //
        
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
                                url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_pendidikan/",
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
                                url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_kursus/",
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
                                url: CI_ROOT+ "/master_pegawai_controller/master_pegawai_controller/insert_karir/",
                                data: "nik="+nik+"&nama_perusahaan_jabatan="+$nm_perusahaan_sb+"&nama_pekerjaan="+$nm_pekerjaan_sb+"&jabatan_terakhir_jabatan="+$jab_akhir+"&masuk_jabatan="+$tahun_masuk_sb+"&keluar_jabatan="+$tahun_keluar_sb+"&gaji_terakhir_jabatan="+$gj_akhir_sb+"&alasan_keluar_jabatan="+$alasan_kluar_sb,
                                cache: false,
                                success: function()
                                {
                                }
                            });
                            <!-- alert('Curr Source Language: ' + $nm_perusahaan_sb +' '+ $nm_pekerjaan_sb + ''+ $jab_akhir +' '+ $tahun_masuk_sb + $tahun_keluar_sb +' '+ $gj_akhir_sb +' '+ $alasan_kluar_sb); -->
                
                
                
                        }
                    });	 		
                    //---------------------------------//
        
                    $.ajax({
                        url:'<?php  echo base_url(); ?>master_pegawai_controller/master_pegawai_controller/SimpanProfilPegawai',
                        type:'POST',
                        data:$('#form_master_utama').serialize(),						 
                        success:function(data)
                        {
                            window.location = '<?php  echo base_url() ?>master_pegawai_controller/penempatan_controller/listPenempatan';
                        } 
                    });
        
                    return false;
                }		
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
        </style>
    </head>
    <body>
        <p/>

    <center><strong>   TAMBAH DATA PROFIL PEGAWAI</strong></center>
    <center><strong> PT BANK KALTIM </strong></center> 
    <script type="text/javascript">
        CI_ROOT = "<?php  base_url() ?>";

    </script>



    <?php 
    if (empty($data_pegawai)) {
        echo "Tidak ada data";
    } else {
        ?>
        <?php 
        $d = base_url();
        $no = 1;
        foreach ($data_pegawai as $data):
            ?>
            <form id="form_master_utama" name="form_master_utama" method="post"> 

                <p> 
                <div class="demo">
                    <div id="tabs">
                        <ul>
                            <li><a href="#tabs-1">Data Pokok Pegawai</a></li>
                            <li><a href="#tabs-2">Keluarga</a></li>
                            <li><a href="#tabs-3">Pendidikan</a></li>
                            <li><a href="#tabs-4">Karir</a></li>
                            <li><a href="#tabs-5">Kompetensi</a></li>



                        </ul>
                        <div id="tabs-1">
                            <p> <div id="table_grid_tampung" style="border-radius:5px">
                                <table id="table_daftar">
                                    <tr>
                                        <th colspan="9">Data Pokok Pegawai</th>
                                    </tr>
                                    <tr>
                                        <td  width="140"><p>Nama Lengkap </p>
                                            <p>Tanpa Gelar  </p></td>
                                        <td >:</td>
                                        <td> 
                                            <input name="txtnama_pegawai" type="text" id="txtnama_pegawai" value="<?php  echo $data->nama ?>" />      </td>
                                        <td >NIK</td>
                                        <td >:</td>

                                        <td>
                                            <input  name="txtnik_hide" type="text" id="txtnik_hide" />
                                            <input name="no_seleksi" type="hidden" id="no_seleksi" value="<?php  echo $data->no_seleksi ?>" />    
                                        </td>
                                        <td style="text-align:left"> <div id="stts" style="text-align:left"></div>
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
                                        <td><input name="txt_tmp_lahir" type="text" id="txt_tmp_lahir" value="<?php  echo $data->tmp_lahir ?>" /></td>
                                        <td>Tanggal Lahir  </td>
                                        <td>:</td>
                                        <td>
                                            <input name="txt_tgl_lahir" type="text" id="txt_tgl_lahir" value="<?php  echo $data->tgl_lahir ?>" /></td>
                                        <td>mm-dd-yy</td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Kelamin </td>
                                        <td>:</td>
                                        <td> 
                                            <select name="select_jenis_kelamin_pegawai" id="select_jenis_kelamin_pegawai">
                                                <option value="">Pilih Jenis Kelamin</option>
                                                <option value="P" <?php  echo $data->gender == 'Perempuan' ? 'selected="selected"' : ''; ?> >Perempuan</option>
                                                <option value="L" <?php  echo $data->gender == 'Laki-laki' ? 'selected="selected"' : ''; ?>>Laki-laki</option>
                                            </select>      </td>
                                        <td>Status Kawin </td>
                                        <td>:      
                                        <td><select name="select_status_kawin_pegawai" id="select_status_kawin_pegawai">
                                                <option value="">Pilih Status Pernikahan</option>
                                                <option value="K" <?php  echo $data->status_kawin == 'K' ? 'selected="selected"' : ''; ?>>Kawin</option>
                                                <option value="BK" <?php  echo $data->status_kawin == 'BK' ? 'selected="selected"' : ''; ?>>Belum Kawin</option>
                                                <option value="J" <?php  echo $data->status_kawin == 'J' ? 'selected="selected"' : ''; ?>>Janda</option>
                                                <option value="D" <?php  echo $data->status_kawin == 'D' ? 'selected="selected"' : ''; ?>>Duda</option>
                                            </select>
                                        <td>&nbsp;</td>
                                        <td width="1">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Agama</td>
                                        <td>:</td>
                                        <td><select name="agama_pagawai" id="agama_pagawai" >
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
                                        <td><input name="txt_suku_marga_pegawai" type="text" id="txt_suku_marga_pegawai"  value=""/></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Nomor Rekening Pegawai </td>
                                        <td>:</td>
                                        <td><input name="no_rek_peg" type="text" id="no_rek_peg" value="" /></td>
                                        <td>Kebangsaan</td>
                                        <td>:</td>
                                        <td><select name="txt_kebangsaan" id="txt_kebangsaan">
                                                <option value="">Pilih Warga Negara</option>
                                                <option value="WNI">WNI</option>
                                                <option value="WNA">WNA</option>
                                            </select></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                </table>	
                            </div>

                            <div id="table_grid_tampung" style="border-radius:5px">
                                <table id="table_daftar">
                                    <th colspan="9">Alamat Tinggal </th>
                                    </tr>
                                    <tr>
                                        <td width="131" >Nama Jalan </td>
                                        <td width="3">:</td>
                                        <td width="144"><input name="txt_alamat_pegawai" type="text" id="txt_alamat_pegawai"  value="<?php  echo $data->alamat ?>"/></td>
                                        <td width="74">&nbsp;</td>
                                        <td width="108">Rt/Rw</td>
                                        <td width="3">:</td>
                                        <td width="316"><input name="txt_rtrw_pegawai" type="text" id="txt_rtrw_pegawai"    value=""/></td>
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
                                        <td><input name="txt_kode_pos" type="text" id="txt_kode_pos" value=""/></td>
                                    </tr>
                                    <tr>
                                        <td>Provinsi</td>
                                        <td>:</td>
                                        <td>
                                            <select id="txt_prov_pegawai" name="txt_prov_pegawai">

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
                                        <td><input name="txtemail" type="text" id="txtemail" value="" /></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </table>
                            </div>


                            <div id="table_grid_tampung" style="border-radius:5px">
                                <table id="table_daftar">
                                    <tr>
                                        <th colspan="4">Data Kepegawaian </th>
                                    </tr>
                                    <tr>
                                        <td width="132">Tanggal  Masuk </td>
                                        <td width="3">:</td>
                                        <td width="402"><input name="txt_tgl_masuk_pegawai" readonly="readonly" type="text" id="txt_tgl_masuk_pegawai2" value="<?php  echo $tgl_sk; ?>" />
                                            <span class="style2">*</span>
                                            <input readonly="readonly" style="border:none;color:#FF2323230" name="cek_tgl_masuk" type="text" id="cek_tgl_masuk" /> </td>
                                        <td width="132">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Capeg </td>
                                        <td>:</td>
                                        <td><input name="txt_tgl_capeg" readonly="readonly" type="text" id="txt_tgl_capeg2" value="<?php  echo $tgl_sk; ?>" />
                                            <span class="style2">*</span>
                                            <input readonly="readonly" style="border:none;color:#FF2323230" name="cek_tgl_capeg" type="text"  id="cek_tgl_capeg" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Pegawai </td>
                                        <td>:</td>
                                        <td><select name="status_kerja_pegawai" id="status_kerja_pegawai">
                                                <option value="">Pilih Jenis Pegawai </option>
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
                                        <td><input name="txt_tgl_sk" readonly="readonly" type="text" id="txt_tgl_sks"  value="<?php  echo $tgl_sk; ?>" /> <span class="style2">*
                                                <input readonly style="border:none;color:#FF2323230"  name="cek_tgl_sk" type="text" id="cek_tgl_sk" />
                                            </span></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Nomor SK </td>
                                        <td>:</td>
                                        <td><input  name="txt_nomor_sk" type="text" id="txt_nomor_sk" value="<?php  echo $no_sk; ?>" size="40" />
                                            <span class="style2">*</span>
                                            <input type="text"  readonly style="border:none;color:#FF2323230"  name="cek_no_sk"     id="cek_no_sk" />
                                        </td>
                                        <td>&nbsp;</td>
                                    </tr>

                                </table>
                            </div>  

        <?php 
        if (empty($data_permintaan)) {
            echo "Tidak ada data";
        } else {
            ?>
            <?php 
            $d = base_url();
            $no = 1;
            foreach ($data_permintaan as $data):
                ?>
                                    <div id="table_grid_tampung"  style="border-radius:5px">
                                        <table id="table_daftar">
                                            <tr>
                                                <th colspan="6">Kepegawaian</th>
                                            </tr>
                                            <tr>
                                                <td width="122">Jabatan</td>
                                                <td width="3">:</td>
                                                <td width="291"><input readonly name="txtnama_jabatan" type="text" id="txtnama_jabatan" value="<?php  echo $data->nama_jabatan ?>" size="30" width="100"  style="border:none"/>
                                                    <input type="hidden" name="txtid_peminta" id="txtid_peminta"  value="<?php  echo $data->permintaan_pegawai_id ?>"  />
                                              </td>
                                            <input type="hidden" name="txtid_penempatan" id="txtid_penempatan"  value="<?php  echo $penempatan_id ?>"  />
                                            <td width="1">&nbsp;</td>
                                            <td width="144"><input name="select_jabatan" type="hidden" id="select_jabatan" value="<?php  echo $data->kd_jabatan ?>" size="30" width="100"   />
                                            </td>
                                            <td width="132">&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td>Area </td>
                                                <td>:</td>
                                                <td><input  readonly name="txt_lokasi_kerja" type="text" id="txt_lokasi_kerja" value="<?php  echo $data->nama_cabang ?>" size="40" style="border:none"  /></td>
                                                <td>&nbsp;</td>
                                                <td><input name="select_lokasi_kerja" type="hidden" id="select_lokasi_kerja" value="<?php  echo $data->kd_cabang ?>" /></td>
                                                <td>&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td>Unit Kerja </td>
                                                <td>:</td>
                                                <td><input readonly name="txtunit_kerja" type="text" id="txtunit_kerja" value="<?php  echo $data->nama_unit_kerja ?>" size="40" style="border:none"/></td>
                                                <td>&nbsp;</td>
                                                <td><input name="select_unit_kerja" type="hidden" id="select_unit_kerja" value="<?php  echo $data->kd_unit_kerja ?>" /></td>
                                                <td>&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td>Pangkat Pegawai </td>
                                                <td>:</td>
                                                <td><select name="select_pangkat" id="select_pangkat" style="width:80px">
                <?php 
                if (empty($rev_level)) {
                    
                } else {
                    $no = 1;
                    $d = base_url();
                    foreach ($rev_level as $data):
                        ?>
                                                                <option value="<?php  echo $data->kd_level ?>"> <?php  echo $data->kd_level ?> </option>
                                                                <?php 
                                                                $no++;
                                                            endforeach;
                                                        }
                                                        ?>
                                                        <!--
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
                                                        -->
                                                    </select></td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td>Login Roles </td>
                                                <td>:</td>
                                                <td><select name="grup_roles" readonly="yes" id="grup_roles">
                <?php 
                if (empty($data_grup)) {
                    
                } else {
                    $no = 1;
                    $d = base_url();
                    foreach ($data_grup as $data):
                        ?>
                                                                <option value="<?php  echo $data->grup_id ?>"> <?php  echo $data->grup_nama ?> </option>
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


                            </p>
                        </div>
                        <div id="tabs-2">
                            <div id="d_nav" style="border-radius:5px;border:#232323066 1px solid">
                                <table   border="0" id="t_nav" >
                                    <tr>
                                        <td>
                                            <a href="#" style="font-size:11px"  id="div_istri" onClick="return showInfo('info_istri','info_ortu','info_mertua','info_anak','istri_link');"> Istri/Suami</a>
                                        </td>
                                        <td>
                                            <a href="#" style="font-size:11px"  id="div_ortu" onClick="return showInfo('info_ortu','info_istri','info_mertua','info_anak','ortu_link');">Orang Tua</a>
                                        </td>
                                        <td>
                                            <a href="#" style="font-size:11px"  id="div_mertua" onClick="return showInfo('info_mertua','info_ortu','info_istri','info_anak','mertua_link');">Mertua</a>
                                        </td>
                                        <td>
                                            <a href="#" style="font-size:11px"  id="div_anak" onClick="return showInfo('info_anak','info_ortu','info_mertua','info_istri','anak_link');">Anak</a>
                                        </td>
                                        <td style="width:500px">

                                        </td>

                                    </tr>
                                </table>
                            </div>
                            <br>
                            <div class="table_grid_tampung2" id="info_istri" style="border-radius:5px;border:solid 1px #2F97FF">

                                <table id="table_daftar">
                                    <tr>
                                        <th colspan=8> Biodata Istri/Suami</th>
                                    </tr>
                                    <tr>
                                        <td>Nama Istri/Suami </td>
                                        <td><input name="txtnama_istri" type="text" id="txtnama_istri" value="" /></td>
                                        <td>Tanggal  Pernikahan </td>
                                        <td><input name="select_tgl_pernikahan_istri" type="text" id="select_tgl_pernikahan_istriselect_tgl_pernikahan_istri"  value="" /></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tempat Lahir </td>
                                        <td><input name="txt_tmpt_lahir_istri" type="text" id="txt_tmpt_lahir_istri" value=""  /></td>
                                        <td>Status</td>
                                        <td><select name="select_status_istri" id="select_status_istri">
                                                <option value="">Pilih Status</option>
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
                                        <td><input name="txt_tgl_lahir_istri" type="text" id="txt_tgl_lahir_istri" value="" /></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Agama </td>
                                        <td>	  <select name="txt_agama_istri" id="txt_agama_istri">


                                                <option value="">Pilih Agama</option>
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
                                                <option value="">Pilih Pendidikan</option>	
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
                                                <option value="">Pilih Pekerjaan</option>	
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

                            <div class="table_grid_tampung2" id="info_ortu" style="border-radius:5px;border:solid 1px #2F97FF">
                                <table id="table_daftar">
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
                                                <option value="">Pilih Pendidikan</option>	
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
                                                <option value="">Pilih Pekerjaan</option>		
                                                <option value="PNS">PNS</option>
                                                <option value="SWASTA">SWASTA</option>
                                                <option value="TNI">TNI</option>
                                                <option value="POLRI">POLRI</option>
                                            </select></td>
                                    </tr>

                                    <tr>
                                        <td>Tanggal Lahir<br>
                                            <font size="1">(yyyy-mm-dd)</font>								</td>

                                        <td><label>:</label></td>
                                        <td><input   id="ayah_tgllahir" type="text" size="20" name="ayah_tgllahir" value="" /></td>
                                        <td>Keterangan</td>
                                        <td><label>:</label></td>
                                        <td><select name="ayah_status">
                                                <option value=""></option>	
                                                <option value="Masih Hidup">Masih Hidup</option>
                                                <option value="Sudah Meninggal">Sudah Meninggal</option>
                                            </select>								</td>
                                    </tr>
                                    <tr>

                                        <td>Agama</td>
                                        <td><label>:</label></td>
                                        <td><select name="ayah_agama">
                                                <option value="">Pilih Agama</option>		
                                                <option value="Islam">Islam</option>
                                                <option value="Kristen Katolik">Kristen Katolik</option>
                                                <option value="Kristen Protestan">Kristen Protestan</option>
                                                <option value="Hindu">Hindu</option>
                                                <option value="Budha">Budha</option>
                                                <option value="Konghuchu">Konghuchu</option>
                                            </select>								</td>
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
                                                <option value="">Pilih Pendidikan</option>	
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
                                                <option value="">Pilih Pekerjaan</option>		
                                                <option value="PNS">PNS</option>
                                                <option value="SWASTA">SWASTA</option>
                                                <option value="TNI">TNI</option>
                                                <option value="POLRI">POLRI</option>

                                            </select></td>
                                    </tr>

                                    <tr>
                                        <td>Tanggal Lahir<br>
                                            <font size="1">(yyyy-mm-dd)</font>								</td>
                                        <td><label>:</label></td>
                                        <td><input   id="ibu_tgllahir" type="text" size="20" name="ibu_tgllahir" value="" ></td>
                                        <td>Keterangan</td>
                                        <td><label>:</label></td>
                                        <td><select name="ibu_status">
                                                <option value="">Pilih Status</option>
                                                <option value="Masih Hidup">Masih Hidup</option>
                                                <option value="Sudah Meninggal">Sudah Meninggal</option>
                                            </select>								</td>
                                    </tr>
                                    <tr>

                                        <td>Agama</td>
                                        <td><label>:</label></td>
                                        <td><select name="ibu_agama">
                                                <option value="">Pilih Agama</option>
                                                <option value="Islam">Islam</option>
                                                <option value="Kristen Katolik">Kristen Katolik</option>
                                                <option value="Kristen Protestan">Kristen Protestan</option>
                                                <option value="Hindu">Hindu</option>
                                                <option value="Budha">Budha</option>
                                                <option value="Konghuchu">Konghuchu</option>
                                            </select>								</td>

                                        <td>Alamat</td>
                                        <td><label>:</label></td>
                                        <td><input type="text" size="40" name="ibu_alamat" value=" "></td>
                                    </tr>
                                </table>
                            </div>

                            <div class="table_grid_tampung2" id="info_mertua" style="border-radius:5px;border:solid 1px #2F97FF">

                                <table id="table_daftar">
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
                                                <option value="">Pilih Pendidikan</option>	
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
                                                <option value="">Pilih Pekerjaan</option>		
                                                <option value="PNS">PNS</option>
                                                <option value="SWASTA">SWASTA</option>
                                                <option value="TNI">TNI</option>
                                                <option value="POLRI">POLRI</option>

                                            </select></td>
                                    </tr>

                                    <tr>

                                        <td>Tanggal Lahir<br>
                                            <font size="1">(yyyy-mm-dd)</font>								</td>

                                        <td><label>:</label></td>
                                        <td><input  id="mertua_laki_tgl_lahir" type="text" size="20" name="mertua_laki_tgl_lahir" value="" /></td>
                                        <td>Keterangan</td>
                                        <td><label>:</label></td>
                                        <td><select name="mertua_laki_status">
                                                <option value="">Pilih Status</option>
                                                <option value="Masih Hidup">Masih Hidup</option>
                                                <option value="Sudah Meninggal">Sudah Meninggal</option>
                                            </select>								</td>
                                    </tr>
                                    <tr>
                                        <td>Agama</td>
                                        <td>&nbsp;</td>
                                        <td><select name="select_agama_mertua_laki" id="select_agama_mertua_laki">
                                                <option value="">Pilih Agama</option>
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
                                                <option value="">Pilih Pendidikan</option>	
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
                                                <option value="">Pilih Pekerjaan</option>		
                                                <option value="PNS">PNS</option>
                                                <option value="SWASTA">SWASTA</option>
                                                <option value="TNI">TNI</option>
                                                <option value="POLRI">POLRI</option>
                                            </select></td>
                                    </tr>

                                    <tr>

                                        <td>Tanggal Lahir<br>
                                            <font size="1">(yyyy-mm-dd)</font>								</td>
                                        <td><label>:</label></td>
                                        <td><input   id="mertua_perempuan_tgl_lahir" type="text" size="20" name="mertua_perempuan_tgl_lahir" value=""></td>
                                        <td>Keterangan</td>
                                        <td><label>:</label></td>
                                        <td><select name="mertua_perempuan_status">
                                                <option value="">Pilih Status</option>
                                                <option value="Masih Hidup">Masih Hidup</option>
                                                <option value="Sudah Meninggal">Sudah Meninggal</option>
                                            </select>								</td>
                                    </tr>

                                    <tr>

                                        <td>Agama</td>

                                        <td><label>:</label></td>

                                        <td><select name="mertua_perempuan_agama">
                                                <option value="">Pilih Agama</option>
                                                <option value="Islam">Islam</option>
                                                <option value="Kristen Katolik">Kristen Katolik</option>
                                                <option value="Kristen Protestan">Kristen Protestan</option>
                                                <option value="Hindu">Hindu</option>
                                                <option value="Budha">Budha</option>
                                                <option value="Konghuchu">Konghuchu</option>
                                            </select>								</td>

                                        <td>Alamat</td>
                                        <td><label>:</label></td>
                                        <td><input name="ibu_mertua_alamat" type="text" id="ibu_mertua_alamat" value="" size="40"></td>
                                    </tr>
                                </table>
                                <br/>
                            </div>

                            
                                <table class="unv_tab" id="table_anak">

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


                                    <tr>
        <?php 
        if (empty($data_anak)) {
            ?>
                                            <td colspan="8" align="center">Tidak Ada Data</td>

            <?php 
        } else {

            $d = base_url();
            $no = 1;
            foreach ($data_anak as $data):
                ?>
                                            <tr>		
                                                <td><?php  echo $data->mpeg_anak_id ?></td>
                                                <td align="left"><?php  echo $data->nama ?></td>
                                                <td><?php  echo $data->tmp_lahir ?></td>
                                                <td align="center"><?php 
                                $status = $data->gender;
                                if ($status == 'L')
                                    echo 'LAKI-LAKI';
                                if ($status == 'P')
                                    echo 'PEREMPUAN';
                ?></td>
                                                <td align="center"><?php  echo $data->tgl_lahir ?></td>
                                                <td align="center"><?php  echo $data->no_akte_lahir ?></td>
                                                <td align="center"><?php 
                                $status = $data->status_nikah;
                                if ($status == 'K')
                                    echo 'KAWIN';
                                if ($status == 'BK')
                                    echo 'BELUM KAWIN';
                                ?></td>
                                                <td align="center"><?php  echo $data->pendidikan ?></td>
                                                <td align="center"><?php  echo $data->keterangan ?></td>
                                                <td><a id=edit_peg <?php  $data->mpeg_anak_id ?>>Edit</a></td>

                                            </tr>						
                                                    <?php 
                                                endforeach;
                                            }
                                            ?>
                                    <tr>
                                </table>
                                <table class="table_class_master_show" id="table_anak_nw">
                                    <tr>
                                        <th></th>
                                    </tr>
                                </table>
                           
                            <br>
                            <div class="table_grid_tampung2" id="info_tambah_anak" style="border-radius:5px;border:solid 1px #2F97FF" >
                                <table id="table_daftar">
                                    <tr>
                                        <th colspan="8"><p align="left"> Tambah Data Anak</p></th>
                                    </tr>
                                    <tr> </tr>
                                    <tr>
                                        <td width="100">Nama</td>
                                        <td>:</td>
                                        <td><input name="txtnama_anak" type="text" id="txtnama_anak" /></td>
                                    </tr>
                                    <tr>
                                        <td>Tempat Lahir</td>
                                        <td>:</td>
                                        <td><input name="txttempat_lahir_anak" type="text" id="txttempat_lahir_anak" /></td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Lahir</td>
                                        <td>:</td>
                                        <td><input name="tgl_lahir_anak" type="text" id="tgl_lahir_anak" /></td>
                                    </tr>
                                    <tr>
                                        <td>Gender</td>
                                        <td>:</td>
                                        <td><select name="gender" id="gender">
                                                <option value="">Pilih Gender</option>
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
                                                <option value="">Pilih Status</option>
                                                <option value="K">NIKAH</option>
                                                <option value="BK">BELUM </option>
                                            </select></td>
                                    </tr>
                                    <tr>
                                        <td>Pendidikan</td>
                                        <td>:</td>
                                        <td><select name="pendidikan_anak" id="pendidikan_anak">
                                                <option value="">Pilih Pendidikan</option>	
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
                                        <td><div class="buttons"> <a   class="regular" id="tambah_anak_btn"> <img src="<?php  echo base_url() ?>images/edit.png" alt=""/> Simpan </a></div>

                                        </td>
                                    </tr>
                                </table>
                            </div>


                        </div>
                        <div id="tabs-3">
                            <div id="d_nav" style="border-radius:5px;border:#232323066 1px solid">
                                <table   border="0" id="t_nav" style="width:450px" >
                                    <tr>
                                      <td width="132"><a href="#"  style="font-size:11px;" onClick="return showPendidikan('info_pendidikan','pendidikan_link')">Pendidikan Pegawai</a> </td>
                                        <td width="285">
                                            <a href="#" style="font-size:11px;" onClick="return showPendidikan('info_pelatihan','pelatihan_link')">Pelatihan Pegawai</a>                                        </td>
                                        <td width="19">&nbsp;</td>
                                    </tr>
                                </table>
                            </div>
                            <br>
                      
                                <table class="unv_tab" id="table_pendidikan">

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
                                    <tr>
        <?php 
        if (empty($data_sekolah)) {
            ?>
                                        <tr>
                                            <td colspan="5" align="center">Tidak Ada Data</td>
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
                                                <td  style="text-align:center"><?php  echo $data->tahun_masuk ?></td>
                                                <td  style="text-align:center"><?php  echo $data->tahun_keluar ?></td>
                                                <td  style="text-align:center"><?php  echo $data->no_ijazah ?></td>
                                                <td  style="text-align:center"><?php  echo $data->tanggal_ijazah ?></td>									
                                                <td align="center"><?php  echo $data->gelar ?></td>
                                                <td  style="text-align:center"><?php  echo $data->nilai ?></td>
                                                <td> <a id=edit_peg>Edit</a>  </td>
                                            </tr>					


                                            <?php 
                                        endforeach;
                                    }
                                    ?>
                                    </tr>
                                </table>
                                <table class="table_class_master_show" id="table_pendidikan_nw">
                                </table>
                           
                            <p align="left">	
                            <div class="table_grid_tampung2" id="info_tambah_pendidikan" style="border-radius:5px;border:solid 1px #2F97FF">
                                <table id="table_daftar">
        <?php 
        if (empty($sekolah)) {
            
        } else {
            foreach ($sekolah as $data) {
                ?>
                                            <tr>
                                                <th colspan="4">Tambah Pendidikan </th>
                                            </tr>
                                            <tr>
                                                <td width="100">Nama Sekolah </td>
                                                <td width="10">:</td>
                                                <td><input name="txt_nama_pendidikan" type="text" id="txt_nama_pendidikan" value="<?php  echo $data->nama_sekolah ?>" size="50" />                        </td>
                                                <td>&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td>Jenjang</td>
                                                <td>:</td>
                                                <td><select name="jenjang" id="jenjang">

                                                        <option value="<?php  echo $data->kualifikasi_pddk ?>"><?php  echo $data->kualifikasi_pddk ?></option>	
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
                                                <td><input name="jurusan" type="text" id="jurusan" value="<?php  echo $data->jurusan ?>" /></td>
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
                                                <td><input name="txt_keluar_pendidikan" type="text" id="txt_keluar_pendidikan" value="<?php  echo $data->tahun_lulus ?>" /></td>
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
                                                <td><input name="txt_tgl_ijasah" type="text" id="txt_tgl_ijasah" /></td>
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

                <?php 
            }
        }
        ?>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td><div class="buttons"> <a  id="btn_simpan_pendidikan" class="regular"> <img src="<?php  echo base_url() ?>/images/edit.png" alt=""/> Simpan </a></div></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </table>
                                <br/>
                                </p>
                            </div>

                         
                                <table class="unv_tab" id="table_kursus">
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
                                    <tr>
        <?php 
        if (empty($data_kursus)) {
            ?>
                                        <tr>
                                            <td colspan="4" align="center">Tidak Ada Data</td>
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
                                                <td  align="center"><?php  echo $data->tanggal_masuk ?></td>
                                                <td  align="center"><?php  echo $data->tanggal_keluar ?></td>
                                                <td  align="center"><?php  echo $data->no_sertifikat ?></td>
                                                <td  align="center"><?php  echo $data->tanggal_sertifikat ?></td>

                                                <td> <a id=edit_peg <?php  echo $data->mpeg_khusus_id ?>>Edit</a>  </td>
                                            </tr>
                                                <?php 
                                            endforeach;
                                        }
                                        ?>
                                    <tr>
                                        <td></tr></td>
                                    </tr>
                                </table>
                                <table class="table_class_master_show" id="table_kursus_nw">

                                </table>

                           
                            <br>
                            <div class="table_grid_tampung2" id="info_tambah_pelatihan" style="border-radius:5px;border:solid 1px #2F97FF">
                                <table id="table_daftar">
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
                                        <td><input name="txt_no_ijasah_kursus" type="text" id="txt_no_ijasah_kursus" size="35" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Sertifikat </td>
                                        <td>:</td>
                                        <td><input name="txt_nilai_akhir_kursus" type="text" id="txt_nilai_akhir_kursus" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td><div class="buttons"> <a  id="btn_simpan_kursus" class="regular"> <img src="<?php  echo base_url() ?>/images/edit.png" alt=""/> Simpan </a></div></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </table>
                                <p>&nbsp;</p>
                            </div>
                        </div>
                        <div id="tabs-4">

                          
                                <table class="unv_tab" id="table_sebelum_menjadi_pegawai" >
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
                                                <td><?php  echo $data->nama_perusahaan ?></td>
                                                <td align="center"><?php  echo $data->nama_pekerjaan ?></td>
                                                <td align="center"><?php  echo $data->jabatan_terakhir ?></td>

                                                <td align="center"><?php  echo $data->tanggal_masuk ?></td>
                                                <td align="center"><?php  echo $data->tanggal_keluar ?></td>
                                                <td align="center"><?php  echo $data->gaji ?></td>
                                                <td align="center"><?php  echo $data->alasan_keluar ?></td>
                                                <td align="center"> <a id=edit_peg <?php  $data->mpeg_karir_id ?>>Edit</a> </td>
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
                                </table>
                            
                            <div id="table_grid_tampung" style="border-radius:5px">
                                <table id="table_daftar">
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
                                        <td><input name="txt_alasan_keluar_jabatan" type="text" id="txt_alasan_keluar_jabatan" size="60" /></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td><div class="buttons"> <a  id="btn_simpan_sebelum_jadi_pegawai" class="regular"> <img src="<?php  echo base_url() ?>images/edit.png" alt=""/> Simpan</a></div></td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </table>
                                <p><br/>
                                </p>
                            </div>
                            <p> </p>
                        </div>
                        <div id="tabs-5">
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
        if (empty($data_combo_kompetensi)) {
            
        } else {
            foreach ($data_combo_kompetensi as $data_f):
                $apr = $data_f->apr;
                ?>
                                                        <tr>
                                                            <td style="font-size:12;"><?php 
                if ($apr == 'y') {
                    ?>
                                                                    <input type="checkbox" value="Y" checked="checked" name="ck<?php  echo $data_f->id_kompetensi ?>"/>
                    <?php  echo $data_f->nama_kompetensi; ?><br/>
                    <?php 
                } else {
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

                        </div>



                        <table width="200" border="0" style="margin-left:20px">
                            <tr>
                                <td>    <button  id="save_btn"   class="save_all" type="button"  onClick="return konfirmasi_2();">Simpan</button></td>
                                <td><a href="<?php  echo base_url() ?>index/home'">
                                        <button type="button" class="reguler" id="save_btn"> &nbsp;&nbsp;Batal&nbsp;&nbsp;</button></a>  </td>
                            </tr>
                        </table>

                        </form>
                    </div> 



                    <div class="overlay">    
                        <p align="right">
                        <div class="buttons" style="float:right">
                            <a id="close_overlay" class="regular"> 
                                <img src="../../../images/cross.png" alt=""/>
                                Keluar
                            </a>      
                        </div>	  
                        </p>
                        <p>&nbsp;</p>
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
    </body>
</html>