<?php 
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
?>
<input disabled type="hidden" id="cetak1"  name="cetak1" value="<?php  echo $query_cetak ?>"/>
<input disabled type="hidden" id="recNum" value="<?php  echo $numrec ?>"/>
    

    
                            <table id="" class="table footable">
                                <tr>
                                    <th>Nip</th>
                                    <th>Nama</th>
                                    <th>Level</th>
                                    <th>Area</th>
                                    <th >Unit Kerja</th>
                                    <th>Jabatan</th>
                                    <th>Status Pegawai</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tahun Masuk</th>
                                    <th colspan="2">Aksi</th>
                                </tr>
                                <?php 
                                if (empty($query)) {
                                    echo " <center><td colspan='20' align='center'>Tidak ada data</td></center>";
                                } else {
                                    $no = 1;
                                    $d = base_url();
                                    foreach ($query as $data):
                                        ?>
                                        <tr>
                                        <tr>
                                            <td style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" align="center" width="100"><?php  echo $data->nik ?></td>
                                            <td style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" ><?php  echo $data->nama ?></td>
                                            <td style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" align="center"><?php  echo $data->kd_level ?></td>
                                            <td style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" ><?php  echo $data->nama_cabang ?></td>
                                            <td style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" ><?php  echo $data->nama_unit_kerja ?></td>
                                            <td style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" ><?php  echo $data->nama_jabatan ?></td>
                                            <td align="center" style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" >
                                                <?php 
                                                if ($data->kd_level != '0')
                                                    echo 'Tetap'; else
                                                    echo 'Kontrak';
                                                ?>
                                            </td>
                                            <td style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" ><?php  echo $data->gender ?></td>
                                            <td align="center" style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" ><?php  echo $data->tahun_masuk ?></td>
                                            <td align="center">
                                                <?php 
                                                $status = $data->apr;
                                                if ($status == 'T') {
                                                    ?>
                                                    <a href="<?php  echo base_url() ?>pegawai/edit_pegawai/<?php  echo $data->nik ?>"> 
                                                    <i class="icon-zoom-in"></i></a>
                                            </td>
                                                <?php } ?>
                                            </td>
                                            <td align="center">	 
                                                <a href="<?php  echo base_url() ?>pegawai/cetak_profil_pegawai/<?php echo $data->nik ?>">	  
                                                <i class="icon-print"></i></a>
                                            </td>
                                        </tr>
                                        <tr class="accor<?php  echo $data->id; ?>" style="display:none;"></tr>
                                        <?php 
                                        $no++;
                                    endforeach;
                                }
                                ?>
                            </table>
<script>
    function qslide(id){
        $(".accor"+id).toggle('slow').load("<?php  echo base_url() . ('pegawai/detail_pegawai/') ?>"+id);	
        $( "#tabs" ).tabs();				
    }
</script>