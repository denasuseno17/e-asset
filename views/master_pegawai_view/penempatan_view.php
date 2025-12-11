<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
    <script src="<?php  echo base_url(); ?>js/ui/jquery.ui.datepicker.js"></script>
    <script src="<?php  echo base_url(); ?>js/jquery-impromptu.4.0.min.js"></script>
    <head>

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
	 
            function kembalikan(id){
                var komen=$('#komen'+id).val();
                if(komen==''){
                    alert('Komentar Harus Diisi');
                    $("#komen"+id).css({"background-color":"#FACBCC"});

                }
                else{
                    var answer = confirm ("Apakah anda yakin untuk mengembalikan data ini?")
                    if (answer)
		
                    $.ajax({
                        url:'<?php  echo base_url(); ?>master_pegawai_controller/penempatan_controller/task_return_sdm',
                        type:'POST',
                        data:$('#formApproval'+id).serialize(),
                        //dataType: "json",
                        success:function(data)
                        {
                            alert(data);
                            window.location = base_path+'master_pegawai_controller/penempatan_controller/listPenempatan';
					
                            //window.location = base_path+'sppd/sppd_controller/listsppd';
                            //$('#sisa_sppd').val(data); //isikan ke kotak sisa sppd
                        } 
                });
                return false;
            }
        }
 
        function approve(sppd_id){
            /*var komen=$('#komen'+sppd_id).val();
            if(komen==''){
                alert('Komentar Harus Diisi');
            }
            else{
                $.ajax({
                    url:'<?php  echo base_url(); ?>master_pegawai_controller/penempatan_controller/proses_penempatan',
                    type:'POST',
                    data:$('#formApproval'+sppd_id).serialize(),
                    dataType: "json",
                    success:function(data)
                    {
                        myInteger = parseInt(data.sisa);
					    if(myInteger >0)
                        {
                            window.location = base_path+'master_pegawai_controller/penempatan_controller/form_tambah_pegawai_baru/'+data.no_seleksi;
                        }
                        if(myInteger <=0)
                        {
                            $.prompt('Jumlah pegawai untuk jabatan tersebut sudah terpenuhi, Silahkan melakukan <b>Return</b>....');
                        }
					
                        //$('#sisa_sppd').val(data); //isikan ke kotak sisa sppd
                    } 
                });
                return false;
            }*/
			window.location="<?php echo base_url()?>/master_pegawai_controller/master_pegawai_controller/add_employee_manual";
        }
 
 
        </script>

        <style type="text/css">
            <!--
            .style1 {color: #F0F0F0}
            -->
        </style>
    </head>
    <body>



        <?php 
        $d = base_url();
        ?> 
        <p/>
        <p class="style1"/>

        <p/>

        <center><strong> DAFTAR REKRUITMEN PEGAWAI </strong></center>
        <center><strong> PT BANK KALTIM </strong></center>

 
            <table id="table_grid"> 
                <tr>
                    <th align="center">&nbsp;</th> 
                    <th align="center">No Seleksi</th> 
                    <th align="center">Nama Pegawai Baru</th>
                    <th align="center">Area </th>
                    <th align="center">Unit Kerja</th>
                    <th align="center">Jabatan</th>
    				<th align="center">Gender</th>
                    <th>Approve</th>
                    <!-- <th>Return</th> -->
                    <th>&nbsp;</th>
                    <!-- <th>Edit</th>
                    <th>Delete</th> -->


<!--<th>Edit</th>
<th>Delete</th>-->
                </tr>
                <?php 
                $stat_doc = "";
                if (empty($listPenempatan)) {
                    echo "<td colspan=10  align='center'>Tidak ada data</td>";
                } else {
                    $d = base_url();
                    $no = 1;
                    foreach ($listPenempatan as $data):
                        $sql_status = $this->db->query("select step from hr_apr_penempatan where penempatan_id='" . $data->penempatan_id . "' AND status='ENABLED'");
                        $histori_komen = $this->db->query("select * from hr_komentar where cuti_id='" . $data->penempatan_id . "' ");
                        foreach ($sql_status->result() as $row_status)
                            ;
                        /* $get_status_doc=$this->db->query("select grup_deskripsi from hr_grup where grup_id='$data->status'");
                          if($get_status_doc->num_rows() > 0):
                          $row_profil=$get_status_doc->row();
                          $stat_doc=$row_profil->grup_deskripsi;

                          endif; */
                        ?>
                        <tr>
                            <td><img src="<?php  echo base_url() . 'images/arrow_down.png' ?>" onclick="return qslide('<?php  echo $data->penempatan_id; ?>');" /></td>
                            <td width="100"><?php  echo"$data->no_seleksi" ?></td>
                            <td><?php  echo"$data->nama" ?></td>
                            <td><?php  echo"$data->nama_cabang  </td>"; ?></td>
                            <td><?php  echo"$data->nama_unit_kerja" ?></td>
                            <td><?php  echo $data->nama_jabatan; ?></td>
							<td><?php  
				
				  $gender=$data->gender;if($gender=='P') { echo "Perempuan"; } if($gender=='L') {echo"Laki-Laki";} ?></td>
							
 
                            <td align="center"><form id="formApproval<?php  echo $data->penempatan_id; ?>" type="POST">
                                    <input type="hidden" name="penempatan_id" value="<?php  echo $data->penempatan_id; ?>" /> 
                                    <input type="hidden" name="permintaan_id" value="<?php  echo $data->permintaan_id; ?>" /> 
                                    <input type="hidden" name="no_seleksi" value="<?php  echo $data->no_seleksi; ?>" /> 
                                    <input type="hidden" name="seleksi_pegawai_id" value="<?php  echo $data->seleksi_pegawai_id; ?>" /> 
                                    <?php  $grup_id = $this->session->userdata('kd_roles');
                                    if ($data->status_seleksi == 'Lulus' && $grup_id == 4): ?>
                                        <!--<input type="button" id="save_btn" onclick="return approve('<?php  echo $data->penempatan_id; ?>');" value="+"> -->
                                        <img src="<?php  echo base_url() . 'images/2.png' ?>" style="cursor:pointer"  onclick="return approve('<?php  echo $data->penempatan_id; ?>');" /> 
                                    <?php  endif; ?>

                                </form> </td>
                           <!-- <td><img src="<?php  echo base_url() . 'images/12.png' ?>"  onclick="return kembalikan('<?php  echo $data->penempatan_id; ?>');" /></td> -->
                            <td>&nbsp;</td>
                        </tr>
                        <tr class="accor<?php  echo $data->penempatan_id; ?>" style="display:none; background-color:#e7e7e7"> 
                            <td colspan="13">
                                <div id="table_grid_tampung" style="width:600px;">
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
                                            </tr><?php 
        }
        ?>
                                    </table>
                                </div> 
                                
                                <br>
                                    &nbsp History Komentar:<br>	<br> 
                                            &nbsp;
        <?php 
        $query = $this->db->query("select * from hr_komentar where cuti_id='$data->penempatan_id' and id_workflow='13'");
        foreach ($query->result_array() as $row) {
            $add = $row['add_by'];
            $komentar = $row['detail'];
            echo ' ' . $add . '/' . $komentar . "<br> &nbsp;";
        }
        ?>
                                          <!-- <table>
                                          <tr >
                                          <td style="border-bottom:none;">
        	History Komentar :	</td>
                                          <td style="border-bottom:none;">
                                  &nbsp History Komentar:<br>	 
        	  &nbsp;
        	  </td>
        	</tr>
                                          <tr>
        	<form id="formApproval<?php  echo $data->penempatan_id; ?>" type="POST">
                                          <tr>
                                          
                                          <td>
                                          <input type="hidden" name="penempatan_id" value="<?php  echo $data->penempatan_id; ?>" /> 
                                          <input type="hidden" name="permintaan_id" value="<?php  echo $data->permintaan_id; ?>" /> 
                                          <input type="hidden" name="no_seleksi" value="<?php  echo $data->no_seleksi; ?>" /> 
                                          <input type="hidden" name="seleksi_pegawai_id" value="<?php  echo $data->seleksi_pegawai_id; ?>" /> 
        <?php  $grup_id = $this->session->userdata('kd_roles');
        if ($data->status == 'Finished' && $grup_id == 4): ?>
                                              <input type="button" id="save_btn" onclick="return approve('<?php  echo $data->penempatan_id; ?>');" value="Proses">
        <?php  endif; ?>	</td>
        	</form>
        	</tr>
                                    </table>
        	-->	</td>
                                            </tr>

                                            <?php 
                                            $no++;
                                        endforeach;
                                        ?>

                                        <?php 
                                    }
                                    ?> 
                                    </table>
                                     
                                    
                                   
                                    </body>
                                    </html>