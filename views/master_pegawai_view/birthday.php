<?php 
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
?>
<input disabled type="hidden" id="recNum" value="<?php  echo $numrec ?>"/>
<div><img src="<?php echo base_url() ?>images/present.png" style="float:left"> <h1 style="float:left">Yang Berulang Tahun Hari Ini !!! </h1></div>
 
<table  id="table_grid">
    <tr>
        <th>Nip</th>
        <th>Nama</th>
        <th>Tanggal Lahir</th>
        <th>Level</th>
        <th>Area</th>
        <th>Unit Kerja</th>
        <th>Jabatan</th>
        <th>Status Pegawai</th>
        <th>Jenis Kelamin</th>
      	 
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
                <td style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" align="center" width="100">
				<?php  echo $data->nik ?></td>
                <td style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" ><?php  echo $data->nama ?></td>
                <td style="cursor: pointer" class="hist" onClick="return qslide('<?php  echo $data->id; ?>')" ><?php echo date('d-F-Y', strtotime( $data->tgl_lahir)); ?></td>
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
            	 
            </tr>
            <tr class="accor<?php  echo $data->id; ?>" style="display:none;"></tr>
            <?php 
            $no++;
        endforeach;
    }
    ?>
</table>
<script type="text/javascript">
    $(document).ready(function() {
        $('.edit').qtip({
            content: 'Edit',
            style: 
                { 
                background: '#262626',
                color: '#ffffff' 
            }
        });
        $('.hist').qtip({
            content: 'Click untuk melihat rincian data',
            style: 
                { 
                background: '#262626',
                color: '#ffffff' 
            }
        });
        $('.print_p').qtip({
            content: 'Print Detail',
            style: 
                { 
                background: '#262626',
                color: '#ffffff' 
            }
        });	
    });
</script>
<script>
    function qslide(id){
        <?php if($this->session->userdata('kd_roles')=='4') { ?>
		$(".accor"+id).toggle('slow').load("<?php  echo base_url() . ('master_pegawai_controller/master_pegawai_controller/detail_pegawai/') ?>"+id);	
        <?php } ?>
		$( "#tabs" ).tabs();				
    }
</script>