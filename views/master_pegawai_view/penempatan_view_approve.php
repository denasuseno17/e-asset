<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
    <script src="<?php  echo base_url(); ?>js/ui/jquery.ui.datepicker.js"></script>
	<script src="<?php  echo base_url(); ?>js/external/jquery.bgiframe-2.1.2.js"></script>
	<script src="<?php  echo base_url(); ?>js/ui/jquery.ui.core.js"></script>
	<script src="<?php  echo base_url(); ?>js/ui/jquery.ui.widget.js"></script>
 	<script src="<?php  echo base_url(); ?>js/ui/jquery.ui.dialog.js"></script>
 
	 
    <head>
		  <script type="text/javascript">          
            $('document').ready(function(){
                $('#dialog').hide();
            });
		</script> 	
		<script type="text/javascript">
	$(function() {
  		$("#dialog").dialog({
			bgiframe: true,
			autoOpen: false,
			height:175,
			width :400,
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
            var base_path='<?php  echo base_url(); ?>';
            function qslide(id){
                $(".accor"+id).toggle();
            }
            
            $(function() {
                $("#tgl_mulai").datepicker();
                $("#tgl_sampai").datepicker();		 	
                $("#tgl_mulai" ).change(function() {
                    $( "#tgl_mulai" ).datepicker( "option", "dateFormat","dd-mm-yy" );
                });		 
                $("#tgl_sampai" ).change(function() {
                    $( "#tgl_sampai" ).datepicker( "option", "dateFormat","dd-mm-yy" );
                });		 
            });
	 
            function getUnitKerja(id) 
            {		 
                var param1	= $('select#txtjab'+id).val();		 
                $.ajax({
                    url:'<?php  echo base_url(); ?>mutasi_controller/getUnitKerjaPenempatan',
                    type: 'POST',					
                    data:({id:param1}),
                    success:function(data)
                    {
                        $("#txtunitkerja"+id).html(data);
                        getKompetensiJabatan(id);
                    } 
                });
                return false;				
            }
            
            function getLokasiKerja(id) 
            {
                var param1	= $('select#txtjab'+id).val();	
                var param2	= $('select#txtunitkerja'+id).val();	
                $.ajax({
                    url:'<?php  echo base_url(); ?>mutasi_controller/getLokasiKerjaPenempatan',
                    type: 'POST',					
                    data:({id:param1, unit:param2}),
                    success:function(data)
                    {
                        $("#txtlokasikerja"+id).html(data);
                        getKompetensiJabatan();
                    } 
                });
                return false;				
            } 			
			
            function approve(id){ 		 
                var komen=$('#komen'+id).val();
                if(komen==''){
                   $('#dialog').dialog('open');
                    $("#komen"+id).css({"background-color":"#FACBCC"});
                }
                else{
                    var answer = confirm ("Apakah anda yakin untuk melakukan penyimpanan data ?")
                    if (answer)
                        $.ajax({
                            url:'<?php  echo base_url(); ?>master_pegawai_controller/penempatan_controller/task_approved',
                            type:'POST',
                            data:$('#formApproval'+id).serialize(),
                            //dataType: "json",
                            success:function(data)
                            {
                                window.location = base_path+'master_pegawai_controller/penempatan_controller/listApproval';
                            } 
                    });
                    else
                        return false;		 
                }		
            }
 
            function kembalikan(id){
                var komen=$('#komen'+id).val();
                if(komen==''){
                   $('#dialog').dialog('open');
                    $("#komen"+id).css({"background-color":"#FACBCC"});
                }
                else{
                    var answer = confirm ("Apakah anda yakin untuk melakukan penyimpanan data ?")
                    if (answer)
		
                    $.ajax({
                        url:'<?php  echo base_url(); ?>master_pegawai_controller/penempatan_controller/task_return',
                        type:'POST',
                        data:$('#formApproval'+id).serialize(),
                        //dataType: "json",
                        success:function(data)
                        {
                            alert(data);
                            window.location = base_path+'master_pegawai_controller/penempatan_controller/listApproval';
                        } 
                });
                return false;
            }
        }
 
        function tolak(sppd_id){
            var komen=$('#komen'+sppd_id).val();
            if(komen==''){
                $('#dialog').dialog('open');
            }
            else{
                $.ajax({
                    url:'<?php  echo base_url(); ?>master_pegawai_controller/penempatan_controller/task_reject',
                    type:'POST',
                    data:$('#formApproval'+sppd_id).serialize(),
                    //dataType: "json",
                    success:function(data)
                    {
                        alert(data);
                        window.location = base_path+'master_pegawai_controller/penempatan_controller/listApproval';
					
                        //window.location = base_path+'sppd/sppd_controller/listsppd';
                        //$('#sisa_sppd').val(data); //isikan ke kotak sisa sppd
                    } 
                });
                return false;
            }
        }
        </script>
    </head>
    <body>
	<div id="dialog" title="Ini Adalah Message Tittle">
	<table width="346" border="0">
      <tr>
        <td align="left" valign="top">&nbsp;</td>
        <td align="left" valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td width="24" align="left" valign="top"><span class="ui-icon ui-icon-circle-check"></span></td>
        <td width="312" align="left" valign="top"><span class="style3 style1 style1">Komentar Harus Diisi.... </span></td>
      </tr>
    </table>
  <p style="font-size:12px">&nbsp; </p>
</div>
        <br /><p/>
    <center><strong> PERSETUJUAN PENEMPATAN PEGAWAI </strong></center>
    <center><strong> PT BANK KALTIM </strong></center>
    <div id=table_grid_tampung style="border-radius:5px">
        <table id="table_grid"> 
            <tr>
                <th align="center">&nbsp;</th> 
                <th align="center">No Seleksi</th> 
                <th align="center">Nama Pegawai Baru</th>
                <th align="center">Area </th>
                <th align="center">Unit Kerja</th>
                <th align="center">Jabatan</th>
                <th>Status Dokumen</th>
            </tr>
            <?php 
            $d = base_url();
            if (empty($listApproval)) {
                echo "<td colspan=10  align='center'>Tidak ada data</td>";
            } else {
                $d = base_url();
                $no = 1;
                foreach ($listApproval as $data):
                    $sql_status = $this->db->query("select step from hr_apr_penempatan where penempatan_id='" . $data->penempatan_id . "' AND status='ENABLED'");
                    $histori_komen = $this->db->query("select * from hr_komentar where cuti_id='" . $data->penempatan_id . "' ");
                    foreach ($sql_status->result() as $row_status)
                        ;
                    $get_status_doc = $this->db->query("select grup_deskripsi from hr_grup where grup_id='$data->status'");
                    if ($get_status_doc->num_rows() > 0):
                        $row_profil = $get_status_doc->row();
                        $stat_doc = $row_profil->grup_deskripsi;
                    endif;
                    ?>
                    <tr>
                        <td><img src="<?php  echo base_url() . 'images/arrow_down.png' ?>" onClick="return qslide('<?php  echo $data->penempatan_id; ?>');" /></td>
                        <td width="100"><?php  echo"$data->no_seleksi" ?></td>
                        <td><?php  echo"$data->nama" ?></td>
                        <td><?php  echo $data->nama_cabang ?></td>
                        <td><?php  echo $data->nama_unit_kerja ?></td>
                        <td><?php  echo $data->nama_jabatan; ?></td>
                        <td align="center"><?php  echo $stat_doc; ?></td>
                    </tr>
                    <tr class="accor<?php  echo $data->penempatan_id; ?>" style="display:none; background-color:#e7e7e7"> 
                        <td colspan="12">
                            <div id="table_grid_tampung" style="width:600px;border-radius:5px">
                                <table id="table_noborder" style="width:600px;">
                                    <tr >
                                        <th style="border-bottom:none;" width="152">Urutan Seleksi</th>
                                        <th width="244" style="border-bottom:none;">Bobot</th>
                                        <th width="244" style="border-bottom:none;">Nilai </th>
                                        <th width="244" style="border-bottom:none;">Nilai (x) Bobot </th>
                                    </tr>
                                    <?php 
                                    $q1 = $this->db->query("select  
							 hr_nilai_seleksi.seleksi_ke, 
							 hr_nilai_seleksi.kd_nilai_seleksi,		
							 hr_nilai_seleksi.nilai_seleksi,
							 hr_nilai_seleksi.nilai_bobot,
							 hr_ref_jabatan_tes.nama_test,
							 hr_ref_jabatan_tes.bobot 			 
							 from 
							 hr_nilai_seleksi
                                                         left join hr_ref_jabatan_tes  on hr_nilai_seleksi.id_tahapan=hr_ref_jabatan_tes.noid             where                                                 
							 hr_nilai_seleksi.seleksi_pegawai_id =  '$data->seleksi_pegawai_id'
							 ");
                                    foreach ($q1->result_array() as $row) {
                                        ?>
                                        <tr>
                                            <td style="text-align:left"><strong><?php  echo $row['nama_test'] ?></strong></td>
                                            <td style="text-align:center"><?php  echo $row['bobot'] ?>%</td>
                                            <td style="text-align:center"><?php  echo $row['nilai_seleksi'] ?> </td>	
                                            <td style="text-align:center"><?php  echo $row['nilai_bobot'] ?> </td>
                                        </tr>
                                        <?php 
                                    }
                                    ?>
                                </table>
                            </div>
                            <form id="formApproval<?php  echo $data->penempatan_id; ?>">
                                <div id="table_grid_tampung" style="width:600px;border-radius:5px">
                                    <table width="200" id="table_grid">
                                        <tr>
                                            <th colspan="3">Penempatan Pegawai </th>
                                        </tr>
                                        <?php 
                                        $grup_id = $this->session->userdata('kd_roles');
                                        if ($grup_id == 4) {
                                            ?>
                                            <tr>
                                                <td>Penempatan</td>
                                                <td>:</td>
                                                <td>

                                                    <select name="txtjab" id="txtjab<?php  echo $data->penempatan_id; ?>" style="width:250px;height:25px" onChange="return getUnitKerja('<?php  echo $data->penempatan_id; ?>');">
                                                        <option></option>
                                                        <?php 
                                                        if (empty($kd_jab)) {
                                                            echo "<option></option>";
                                                        } else {
                                                            foreach ($kd_jab as $data_j):
                                                                echo "<option value='$data_j->permintaan_pegawai_id'> $data_j->nama_jabatan </option>";
                                                            endforeach;
                                                        }
                                                        ?>
                                                    </select></td>
                                            </tr>
                                            <tr>
                                                <td>Unit Kerja </td>
                                                <td>:</td>
                                                <td><select name="txtunitkerja" id="txtunitkerja<?php  echo $data->penempatan_id; ?>"  style="width:200px;height:25px" onChange="return getLokasiKerja('<?php  echo $data->penempatan_id; ?>');">
                                                    </select></td>
                                            </tr>
                                            <tr>
                                                <td>Area </td>
                                                <td>:</td>
                                                <td><select name="txtlokasikerja" id="txtlokasikerja<?php  echo $data->penempatan_id; ?>"  style="width:270px;height:25px">
                                                    </select></td>
                                            </tr>
                                            <?php 
                                        }
                                        ?>
                                        <tr>
                                            <td>Komentar</td>
                                            <td>:</td>
                                            <td><textarea name="komentar" cols="30" rows="5" id="komen<?php  echo $data->penempatan_id; ?>"></textarea></td>
                                        </tr>
                                    </table>
                                </div>
                                <input type="hidden" name="penempatan_id" id="penempatan_id" value="<?php  echo $data->penempatan_id; ?>" />
                                <div id="d_nav" style="width:600px;">
                                    <table   border="0" id="t_nav">
                                        <tr>
                                            <td> <input type="button" id="save" onClick="return approve('<?php  echo $data->penempatan_id; ?>');" value="Approve" 
                                                        style="height:25px;width:80px;border:#666666 solid 1px;background-color:#A3A3A3"></td>
                                            <td> <input type="button" id="save" onClick="return kembalikan('<?php  echo $data->penempatan_id; ?>');" value="Return" 
                                                        style="height:25px;width:80px;border:#666666 solid 1px;background-color:#A3A3A3"></td>
                                            <td> <input type="button" id="save" onClick="return tolak('<?php  echo $data->penempatan_id; ?>');" value="Reject" 
                                                        style="height:25px;width:80px;border:#666666 solid 1px;background-color:#A3A3A3"></td>
                                            <td style="width:500px"></td>		
                                        </tr>
                                    </table>
                                </div>
                            </form>
                            <p>
                                &nbsp History Komentar:<br>	 
                                &nbsp;
                                <?php 
                                $query = $this->db->query("select * from hr_komentar where cuti_id='$data->penempatan_id' and id_workflow='13'");
                                foreach ($query->result_array() as $row) {
                                    $add = $row['add_by'];
                                    $komentar = $row['detail'];
                                    echo ' ' . $add . '/' . $komentar . "<br> &nbsp;";
                                }
                                ?>
                        </td>

                    </tr>

                    <?php 
                    $no++;
                endforeach;
                ?>

                <?php 
            }
            ?> 
        </table>
    </div>    
</body>
</html>