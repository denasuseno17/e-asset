<?php 
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
?>


<input disabled type="hidden" id="cetak1"  name="cetak1" value="<?php  //echo $query_cetak   ?>"/>
<script type="text/javascript" src="<?php  echo base_url() ?>js/zebra.js"></script>

<input disabled type="hidden" id="recNum" value="<?php  echo $numrec ?>"/>
<div id="table_grid_tampung">			
    <table id="table_grid">
        <th>&nbsp;</th> 
        <th>Nomor Seleksi</th>
        <th>Nama</th>
        <th>Cabang</th>
        <th>Unit Kerja</th>
        <th>Status</th>

        <?php 
        if (empty($query)) {
            ?><tr><td colspan="12" align="center"><?php  echo"Data Tidak Ditemukan / Masih Kosong" ?></td></tr><?php 
    } else {

        $d = base_url();
        $no = 0;
        $current = 0;
        foreach ($query as $data):
                ?>
                <tr><tr>
                    <td><img src="<?php  echo base_url() . 'images/bawah.png' ?>" onClick="return qslide('<?php  echo $no; ?>');" /></td>
                    <td width = "75px" align="center"><?php  echo"$data->no_seleksi "; ?></td>
                    <td><?php  echo"$data->nama" ?></td>
                    <td><?php  echo"$data->nama_cabang" ?></td>
                    <td><?php  echo"$data->nama_unit_kerja" ?></td>
                    <td align="center">
                        <?php 
                        /* $status=$data->status; 
                          $query=$this->db->query("select grup_deskripsi from hr_grup where grup_id='$data->status'");
                          foreach($query->result as $data)
                          {	$status_2=$data->deskripsi;	}
                          if($status_2=='')
                          echo $data->status;
                          else if($status_2 !='') */
                        echo $data->status;
                        ?>
                    </td>
                </tr>
                <tr class="accor<?php  echo $no; ?>" style="display:none;"> 
                    <td colspan="12">
                        <table id="table_noborder" style="width:400px">		
                            <br />				
                            <tr>
                                <td style="border:none">Nomor Sk</td>
                                <td  style="border:none">: </td>
                                <td  style="border:none"><?php  echo $data->no_sk ?></td>
                            </tr>
                            <tr>
                                <td  style="border:none">Tanggal Sk</td>
                                <td  style="border:none">: </td>
                                <td  style="border:none"><?php  echo date('d-m-Y', strtotime($data->tgl_sk)); ?>
                                </td>
                            </tr>
                        </table>
                        <br/>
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