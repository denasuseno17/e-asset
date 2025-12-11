<script>
    function simpanPenempatan(){
        $.ajax({
            url:'<?php  echo base_url(); ?>master_pegawai_controller/penempatan_controller/aksi_simpan_data_penempatan',
            type:'POST',
            data:$('#frm_input_penempatan').serialize(),
            dataType: "json",
            success:function(data)
            {
                if(data.status==1){ //==== jika berhasil
                    $( "#dialog:ui-dialog" ).dialog( "destroy" );
                    $( "#detailnya" ).attr('title','Confirm');
                    $( "#detailnya" ).html(data.msg);
                    $( "#detailnya" ).dialog({
                        height: 200,
                        minWidth: 400,
                        modal: true,
                        buttons: {
                            "Tutup": function() {
                                $( this ).dialog( "close" );
                                window.location = base_path+'master_pegawai_controller/penempatan_controller/listPenempatan';
                            }
                        }
                    })				
                }else{
                    $( "#dialog:ui-dialog" ).dialog( "destroy" );
                    $( "#detailnya" ).attr('title','Confirm');
                    $( "#detailnya" ).html(data.msg);
                    $( "#detailnya" ).dialog({
                        height: 200,
                        minWidth: 400,
                        modal: true,
                        buttons: {
                            "Tutup": function() {
                                $( this ).dialog( "close" );
                            }
                        }
                    })		
                    return false;
                }
            } 
        });
        return false;
    }
	
</script>
<form name="form1" id="frm_input_penempatan">
    <div id="table_grid_tampung">
        <table  id="table_grid">
            <tr>
                <th> </th>
                <th width="100">No Seleksi</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Jenis Kelamin</th>   
                <th>Tanggal Testing</th>
                <th>Nilai Rata Rata</th>
                <th style="text-align:right;margin-right:10px">Pilih</th>
            </tr>
            <?php 
            $data_permintaan = $data_permintaan->result();
            if(empty($data_permintaan)) {
                ?>	
                <tr>
                    <td colspan="8" align="center"> Data Tidak Ditemukan </td>  
                </tr>
                <?php 
            } else {
                $no = 1;
                $d = base_url();
                foreach ($data_permintaan as $datas):
                    $id_p = $datas->seleksi_pegawai_id;
                    ?>
                    <tr>
                        <td><img src="<?php  echo base_url() . 'images/bawah.png' ?>" onClick="return qslide('<?php  echo $no ?>');" /></td>	  
                        <td align="center"><?php  echo $datas->no_seleksi ?></td>
                        <td align="left"><?php  echo $datas->nama ?></td>
                        <td align="left"><?php  echo $datas->tmp_lahir ?></td>
                        <td align="center"><?php 
            $status = $datas->gender;
            if ($status == 'P') {
                echo 'Perempuan';
            }
            if ($status == 'L') {
                echo 'Laki-laki';
            }
                    ?>
                        </td>
                        <td align="center" ><?php  echo $datas->tgl_seleksi ?></td>
                        <td align="center" ><?php  echo floor($datas->nilai_rata) ?></td>
                        <td align="right" style="padding-right:15px">
                            <input type="radio" name="select_noid_seleksi"  id="select_noid_seleksi"  value="<?php  echo $datas->no_seleksi ?>">  
                            <input type="hidden" name="kd_cabang"  id="kd_cabang"  value="<?php  echo $datas->kd_cabang ?>">  
                            <input type="hidden" name="kd_jabatan"  id="kd_jabatan"  value="<?php  echo $datas->kd_jabatan ?>">  
                            <input type="hidden" name="kd_unit_kerja"  id="kd_unit_kerja"  value="<?php  echo $datas->kd_unit_kerja ?>">  
                            <input type="hidden" name="nama"  id="nama"  value="<?php  echo $datas->nama ?>">  
                            <input type="hidden" name="no_seleksi"  id="no_seleksi"  value="<?php  echo $datas->no_seleksi ?>">  
                            <input type="hidden" name="pendidikan"  id="pendidikan"  value="<?php  echo $datas->kualifikasi_pddk ?>">  
                            <input type="hidden" name="nilai"  id="nilai"  value="<?php  echo $datas->nilai_rata ?>">  
                            <input type="hidden" name="seleksi_pegawai_id"  id="seleksi_pegawai_id"  value="<?php  echo $datas->seleksi_pegawai_id ?>">
                        </td>
                    </tr>
                    <tr>
                    <tr class="accor<?php  echo $no ?>" style="display:none;"> 
                        <td colspan="14">
                            <div id="page_information" style="margin-top:10px">
                                					History Nilai
                            </div>
                            <div id="table_grid_tampung" style="width:400px;">
                                <table id="table_noborder" style="width:400px;">
                                    <tr >
                                        <th style="border-bottom:none;" width="152">Urutan Seleksi <?php  echo 'sds' . $datas->seleksi_pegawai_id; ?></th>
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
							 hr_nilai_seleksi.seleksi_pegawai_id =  '$datas->seleksi_pegawai_id'
							 ")->result_array();
                                    if (empty($q1)) {
                                        echo "<tr><td colspan='4'>&nbsp;</td></tr>";
                                    } else {
                                        foreach ($q1 as $row) {
                                            ?>
                                            <tr>
                                                <td style="text-align:left"><strong><?php  echo $row['nama_test'] ?></strong></td>
                                                <td style="text-align:center"><?php  echo $row['bobot'] ?>%</td>
                                                <td style="text-align:center"><?php  echo $row['nilai_seleksi'] ?> </td>	
                                                <td style="text-align:center"><?php  echo $row['nilai_bobot'] ?> </td>
                                            </tr>                                            
                                            <?php 
                                        }
                                    }
                                    ?>
                                </table>
                            </div> 
                            <div id="d_nav" style="width:400px;">
                                <table   border="0" id="t_nav" width="100%">
                                    <tr>
                                        <td width="400" >    </td>
                                    </tr>	 
                                </table>
                            </div>	
                            <br>
                        </td>
                    </tr>	
                    <?php 
                    $no++;
                endforeach;
            }
            ?>
        </table>
    </div>
    <?php 
    if (empty($noid_peminta)) {
        ?>	
        <input name="select_nik_perm" type="hidden" id="select_nik_perm" size="5" value="">
        <?php 
    } else {
        ?>				
        <input name="select_nik_perm" type="hidden" id="select_nik_perm" size="5" value="<?php  echo $noid_peminta ?>"> 
        <?php 
    }
    ?>
    </p>
    <table width="200" border="0">
        <tr>
            <td width="23"><input type="button" id="save_btn" class='save_all' onclick="return simpanPenempatan(); "  value="Proses" /></td>
            <td width="167">  

                <a href="<?php  echo base_url() . 'master_pegawai_controller/master_pegawai_controller/index' ?>">
                    <button type="button" class="reguler" id="save_btn"> &nbsp;&nbsp;Batal&nbsp;&nbsp;</button></a>
            </td>
        </tr>
    </table>
</form>
<div id='detailnya' style="font-color:#ffffff">
</div>