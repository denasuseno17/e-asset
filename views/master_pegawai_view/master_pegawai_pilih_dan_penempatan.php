<html>
    <head>
    </head>
    <script type="text/javascript">
        $(document).ready(function(){
        });

        function searchPeg(id_permintaan){
	
            //alert(id_permintaan);
            $('#frm_penempatan_seleksi').load('<?php  echo base_url(); ?>master_pegawai_controller/master_pegawai_controller/search_peg_sesuai/'+id_permintaan);
        }
	
    </script>
    <script>
        function qslide(id){
            $(".accor"+id).toggle();
        }
    </script>	
    <body>
        <p/>
        <br>
    <center><strong>PENEMPATAN PEGAWAI</strong></center>
    <center><strong> PT BANK KALTIM </strong></center>  
    <?php 
    if (empty($noid_peminta)) {

        $noid_peminta = "";
    } else {

        $noid_peminta = $noid_peminta;
    }
    ?>
    <form name="form1" method="post" action="<?php  echo base_url() . "master_pegawai_controller/master_pegawai_controller/search_peg_sesuai"; ?>"> 
        <div id="table_grid_tampung" style="border-radius: 5px">
            <table  id="table_grid">
                <tr>
                    <th colspan="2">Permintaan Dari </th>
                    <th rowspan="2">Jabatan</th>
                    <th rowspan="2">Area</th>   
                    <th rowspan="2">Unit Kerja</th>
                    <th rowspan="2">Pilih</th>
                </tr>
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                </tr>
                <?php 
                if (empty($nik_perm)) {
                    ?>	
                    <td colspan="8" align="center">Tidak Ada Data Permintaan Pegawai</td>

                    <?php 
                } else {
                    foreach ($nik_perm as $data):
                        ?>
                        <tr>
                            <td align="center"><?php  echo $data->nik ?>  </td>
                            <td align="left"><?php  echo $data->nama ?>  </td>
                            <td align="left"><?php  echo $data->nama_jabatan ?>  </td>
                            <td align="left"><?php  echo $data->nama_cabang ?>  </td>
                            <td align="left"><?php  echo $data->nama_unit_kerja ?>  </td>
                            <td align="center">  
                                <input type="radio" name="select_nik_perm" id="select_nik_perm" onClick="return searchPeg('<?php  echo $data->permintaan_pegawai_id; ?>'); "  value="<?php  echo $data->permintaan_pegawai_id ?>">
                            </td>

                        </tr>
                        <?php 
                    endforeach;
                }
                ?>
            </table>
        </div>
    </form>	
    <div id="frm_penempatan_seleksi">
    </div>
</body>
</html>