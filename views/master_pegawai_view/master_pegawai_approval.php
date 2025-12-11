 
        <script type="text/javascript">
            function konfirmasi(){
                var pilihan=confirm("Yakin mau mengapus data ini");
                if(pilihan){
                    return true
                }else{
                    return false
                }
            }
        </script> 
        <script type="text/javascript">
            function konfirmasi_approve(){
                var pilihan=confirm("Yakin Approve perubahan data pegawai ini ke database ?");
                if(pilihan){
                    return true
                }else{
                    return false
                }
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
                $('#lokasi_kerja').change( function() {				 
                    get_data();			 
			 
                });
				 
                $('#txtnama').change( function() {		
				 	 
                    get_data();
				 
                });
                $('#unit_kerja').change( function() {
                    get_data();
                });
            });
            
			
            function get_data(){
                txtnik= $('#txtnik').val();
                unit_kerja= $('select#unit_kerja').val();
                lokasi_kerja= $('select#lokasi_kerja').val();
                txtnama= $('#txtnama').val();			
	 			
				 
                $.post(hn+'pegawai/get_data_approval', {txtnik: txtnik,unit_kerja:unit_kerja,lokasi_kerja:lokasi_kerja,txtnama:txtnama}, function(data) {
                    $("#content_table").html(data);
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
                        var txtnik = $('#txtnik').val();
                        $.post(hn+'pegawai/get_data_approval/ #content_barang', {txtnik: txtnik,unit_kerja:unit_kerja,lokasi_kerja:lokasi_kerja,txtnama:txtnama, pageNumber:pageNumber}, function(data) {
                            $("#content_table").html(data);
                        });
                        $('#pp').pagination({loading:false});
                    }
                });
            });
        </script>


   
        <div class="top_bar">
            <ul class="breadcrumb">
              <li><a href="<?php echo base_url() ?>pegawai"><i class="icon-home"></i></a> </li>
              <li class="active"><a href="<?php echo base_url() ?>pegawai">Kembali</a></li>
            </ul>
        </div>
	<div class="inner_content">
	    <center>
	    <div class="span11">
 
    <br/> 
    <form name="form1" method="post" action="<?php  echo base_url() . "pegawai/index" ?>">
		     <div class="row-fluid">
			<div class="span12">
			    <div class="well green2">
				<div class="well-header">
				    <h5>APPROVAL PEGAWAI</h5>
				</div>
			     
                            <div class="well-content">
                                    <div class="pull-left">
                                    </div>
                                    <div class="pull-right">
				    </div>
				<table data-filter="#filter" class="table filter_table">
				<tr>
				    <td>
					<div class="form_row span6">
					    <label class="field_name">Area</label>
					    <div class="field">
						<select name="lokasi_kerja" id="lokasi_kerja" >
						    <?php 
						    if (empty($data_last_cab)) {
							echo "<option></option>";
						    } else {
							foreach ($data_last_cab as $data):
							    echo "<option value='$data->kd_cabang'> $data->nama_cabang </option>";
							    echo "<option></option>";
			    
							endforeach;
						    }
						    ?>
						    <?php 
						    if (empty($data_cabang)) {
							echo "<option></option>";
						    } else {
							foreach ($data_cabang as $data):
							    echo "<option value='$data->kd_cabang'> $data->nama_cabang </option>";
							endforeach;
						    }
						    ?>
						</select>
					    </div>
					</div>
					<div class="form_row span6">
					    <label class="field_name">Unit Kerja</label>
					    <div class="field">
						<select name="unit_kerja" id="unit_kerja">
						    <?php 
						    if (empty($data_last_uk)) {
							echo "<option></option>";
						    } else {
							foreach ($data_last_uk as $data):
							    echo "<option value='$data->kd_unit_kerja'> $data->nama_unit_kerja </option>";
							    echo "<option></option>";
							endforeach;
						    }
						    ?>
						    <?php 
						    if (empty($data_unit_kerja)) {
							echo "<option></option>";
						    } else {
							foreach ($data_unit_kerja as $data):
							    echo "<option value='$data->kd_unit_kerja'> $data->nama_unit_kerja </option>";
							endforeach;
						    }
						    ?>
						</select>
					    </div>
					</div>
				    </td>
				</tr>
				<tr>
				    <td>
					<div class="form_row span6">
					    <label class="field_name">Nama Pegawai</label>
					    <div class="field">
						<input class="span12" name="txtnama" type="text" id="txtnama" />
					    </div>
					</div>
					<div class="form_row span6">
					    <label class="field_name">NIK Pegawai</label>
					    <div class="field">
						<input class="span12" name="txtnik" type="text" id="txtnik">
					    </div>
					</div>
				    </td>
				</tr>				
				
				</table>
				
    
		    </div>    
   
    </form>
    <div id="content_table">
    </div>
    <div id="pp"></div>
	
	    </div>
	    </center>
	</div>   
   
   


 