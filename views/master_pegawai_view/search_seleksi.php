<?php 
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
?>
<input disabled type="hidden" id="cetak1"  name="cetak1" value="<?php  echo $query_cetak ?>"/>
<input disabled type="hidden" id="recNum" value="<?php  echo $numrec ?>"/>
    

    
                            <table  id="" class="table footable">
                                <tr>
                                    <th>No Peserta</th>
                                    <th>Nama</th>
                                    <th>Level</th>
                                    <th>Area</th>
                                    <th >Unit Kerja</th>
                                    <th>Jabatan</th>
                                    <th>Status Pegawai</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tanggal Diterima</th>
                                    <!--th colspan="2">Aksi</th-->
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
                                        <tr  rel="tooltip" data-placement="left" title="Klik untuk memilih" style="cursor: pointer" onClick="return qopen('<?php  echo $data->id; ?>')">
                                            <td align="center" width="100">
                                            <?php  echo $data->nopes ?></td>
                                            <td><?php  echo $data->name ?></td>
                                            <td align="center"><?php  echo $data->pangkat ?></td>
                                            <td><?php  echo $data->nama_cabang ?></td>
                                            <td><?php  echo $data->nama_unit_kerja ?></td>
                                            <td><?php  echo $data->nama_jabatan ?></td>
                                            <td><?php  echo $data->term ?></td>
                                            <td><?php  echo $data->gender ?></td>
                                            <td align="center"  ><?php  echo $data->accepteddate; ?></td>
                                            <!--td align="center">
                                                    <a href="<?php  echo base_url() ?>pegawai/add_employee_seleksi/<?php  echo $data->id ?>"> 
                                                    <img class="edit" src="<?php  echo base_url() ?>/images/edit.png" alt= "" /></a></td><?php 
                                                ?>
                                            </td-->
                                            <!--td align="center">	 
                                                <a href="<?php  echo base_url() . 'pegawai/cetak_profil_pegawai/';
                                    echo $data->id ?>">	  
                                                    <img class="print_p" src="<?php  echo base_url() ?>/images/15.png" alt= "" /> </a>
                                            </td-->
                                        </tr>
                                        <tr class="accor<?php  echo $data->id; ?>" style="display:none;"></tr>
                                        <?php 
                                        $no++;
                                    endforeach;
                                }
                                ?>
                            </table>

<script>
/*    function qslide(id){
        $(".accor"+id).toggle('slow').load("<?php  echo base_url() . ('pegawai/detail_pegawai/') ?>"+id);	
        $( "#tabs" ).tabs();				
    }*/

    function qopen(id){
        window.location = "<?php  echo base_url() . ('pegawai/add_employee_seleksi/') ?>"+id;
    }
   
</script>


