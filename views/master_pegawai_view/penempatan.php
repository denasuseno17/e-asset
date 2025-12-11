<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <link rel="stylesheet" type="text/css" href="<?php  echo base_url() ?>/assets/easyui/themes/default/easyui.css"/>
    <link rel="stylesheet" type="text/css" href="<?php  echo base_url() ?>/assets/easyui/themes/icon.css"/>
    <script type="text/javascript" src="<?php  echo base_url() ?>/assets/easyui/jquery.easyui.min.js"></script>
    <script>
        function qslide(id){
            $(".accor"+id).toggle();
        }
    </script>
    <script type="text/javascript">
        var hn = '<?php echo base_url() ?>';    
        var msg = $('#txtnik').val();      
        $('document').ready(function(){
            get_data();
            $('#txtnik').change( function() {
                get_data();
				 
            });
            $('#select_cabang').change( function() {				 
                get_data();			 
			 
            });
            $('#nik').change( function() {
                get_data();
            });
            $('#select_nama').change( function() {		
				 	 
                get_data();
				 
            });
            $('#select_unit_kerja').change( function() {
                get_data();
            });
        });
            
			
        function get_data(){
            nik_p= $('#txtnik').val();
            unit_kerja_p= $('select#select_unit_kerja').val();
            lokasi_kerja_p= $('select#select_cabang').val();
            nama_p= $('#select_nama').val();			
	 			
				 
            $.post(hn+'master_pegawai_controller/penempatan_controller/get_data_penempatan', {nik: nik_p,select_unit_kerja:unit_kerja_p,select_cabang:lokasi_kerja_p,select_nama:nama_p}, function(data) {
                $("#content").html(data);
                $('#pp').pagination({
                    pageNumber:1,
                    total:$('#recNum').val(),
                    //tentukan banyak rec yg mau ditampilkan disini
                    pageList:[10],
                    //sembunyikan pagelist pagintion easyui
                    showPageList:false
                });
            });
			 
        }
            
        $(function(){
            $('#pp').pagination({
                total:$('#recNum').val(),
                pageList:[10],
                showPageList:true,
                onSelectPage:function(pageNumber, pageSize){
                    $('#pp').pagination({loading:true});
                    var msg = $('#select_nik').val();
                    $.post(hn+'master_pegawai_controller/penempatan_controller/get_data_penempatan/ #content', {nik: msg, pageNumber:pageNumber}, function(data) {
                        $("#content").html(data);
                    });
                    $('#pp').pagination({loading:false});
                }
            });
        });
    </script>   
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
        <title>Untitled Document</title>
    </head>

    <body>
        <?php 
        $grup_id = $this->session->userdata('kd_roles');
        ?>
        <p/>
        <br> 
            <center><strong>   DATA PENEMPATAN PELAMAR PEGAWAI BANK KALTIM </strong></center>
            <center><strong> PT BANK KALTIM </strong>
                <div id="d_nav">
                    <table   border="0" id="t_nav">
                        <tr>
                            <td>
                                <a href="<?php  echo base_url(); ?>master_pegawai_controller/penempatan_controller/listPenempatan" class="cetak">Daftar Pengajuan Penempatan</a>&nbsp;&nbsp;
                                <?php  if ($grup_id == 4): ?><a href="<?php  echo base_url(); ?>master_pegawai_controller/master_pegawai_controller/add_new_employee_form" class="cetak">Tambah Penempatan Pegawai</a><?php  endif; ?>&nbsp;&nbsp;
                                <a href="<?php  echo base_url(); ?>master_pegawai_controller/penempatan_controller/listApproval" > Approval </a>&nbsp;&nbsp;</td>
                        </tr>
                    </table>
                </div>
                <div id="table_grid_tampung" style="border-radius:5px">
                    <table id="table_noborder">
                        <tr>
                            <th colspan="7">Filter</th>
                        </tr>
                        <tr>
                            <td width="117">Nomor Seleksi </td>
                            <td width="234"><input name="txtnik" type="text" id="txtnik" />
                            </td>
                            <td width="117">Nama Pelamar </td>
                            <td width="234"><input name="select_nama" type="text" id="select_nama" />
                            </td>
                            <td width="99">&nbsp;</td>
                        </tr>
                        <tr>	
                        </tr>
                        <tr>
                            <td>Area</td>
                            <td><select name='select_cabang' id='select_cabang' class='select_cabang'>
                                    <option> </option>
                                    <?php 
                                    $no = 1;
                                    foreach ($data_combo_cabang as $data):
                                        ?>
                                        <option value="<?php  echo $data->kd_cabang ?>"> <?php  echo $data->nama_cabang; ?></option>
                                        <?php 
                                        $no++;
                                    endforeach;
                                    ?>
                                </select>
                            </td>
                            <td>Unit Kerja</td>
                            <td><select name='select_unit_kerja' id='select_unit_kerja' class='select_unit_kerja'>
                                    <option> </option>
                                    <?php 
                                    $no = 1;
                                    foreach ($data_combo_unit_kerja as $data):
                                        ?>
                                        <option value="<?php  echo $data->kd_unit_kerja ?>"> <?php  echo $data->nama_unit_kerja; ?></option>
                                        <?php 
                                        $no++;
                                    endforeach;
                                    ?>
                                </select>
                            </td>
                        </tr>
                    </table>
                </div>
            </center>
            <div id="content">
            </div>
            <div id="pp" >	                  
            </div>
    </body>
</html>
