        <script type="text/javascript">
            var hn = '<?php  echo base_url() ?>';    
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
                $('#jabatan').change( function() {
                    get_data();
                });				
                $('#level').change( function() {
                    get_data();
                });                
                $('#status').change( function() {
                    get_data();
                });
                $('#gender').change( function() {
                    get_data();
                });
                $('#jenjang').change( function() {
                    get_data();
                });
                $('#tahun_masuk').change( function() {
                    get_data();
                });
            });            
			
            function get_data(){                   
                txtnik= $('#txtnik').val();
                unit_kerja= $('select#unit_kerja').val();
                lokasi_kerja= $('select#lokasi_kerja').val();
                txtnama= $('#txtnama').val();		
                jabatan= $('select#jabatan').val();
                level= $('select#level').val();				 
                status= $('select#status').val();				 
                gender= $('select#gender').val();				 
                jenjang= $('select#jenjang').val();				 
                tahun_masuk= $('select#tahun_masuk').val();	
				$("#content_table").html("<center><img src='"+hn+"images/loading.gif'></center>");
                $.post(hn+'pegawai/get_data_seleksi', {txtnik: txtnik,unit_kerja:unit_kerja,lokasi_kerja:lokasi_kerja,txtnama:txtnama,jabatan:jabatan,level:level, status:status, gender:gender, jenjang:jenjang, tahun_masuk:tahun_masuk}, function(data) {
                    $("#content_table").html(data);
                    $('#pp').pagination({
                        pageNumber:1,
                        total:$('#recNum').val(),
                        pageList:[10],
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
                        $.post(hn+'pegawai/get_data/ #content_table', {txtnik: txtnik,unit_kerja:unit_kerja,lokasi_kerja:lokasi_kerja,txtnama:txtnama,jabatan:jabatan,level:level, status:status, gender:gender, jenjang:jenjang, tahun_masuk:tahun_masuk, pageNumber:pageNumber}, function(data) {
                            $("#content_table").html(data);
                        });
                        $('#pp').pagination({loading:false});
                    }
                });
            });
        </script>
        <script type="text/javascript">
            $('document').ready(function(){
                $("#select_cetak").hover(function(){
                    $("#select_cetak").css("background-color","#D6D6FF");
                    query=$("#cetak1").val();
                    $("#query_paper").val(query); 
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

        <?php 
        $adding_data = $this->session->userdata('adding_data');
        $approval_data = $this->session->userdata('approval_data');
        ?>
    <form name="form1" method="post" action="<?php  echo base_url() . "pegawai/index" ?>">
		     <div class="row-fluid">
			<div class="span12">
			    <div class="well green2">
				<div class="well-header">
				    <h5>Hasil Seleksi Online Recruitment</h5>
				</div>
			     
                            <div class="well-content">
                                    <div class="pull-left">
                                    </div>
                                    <div class="pull-right">
				    </div>
				<table data-filter="#filter" class="table filter_table">
				<tr>
				    <td>
					<div class="form_row span5">
					    <label class="field_name">No Peserta</label>
					    <div class="field">
						<input class="span8" name="txtnik" type="text" id="txtnik">
					    </div>
					</div>
					<div class="form_row span4">
					    <label class="field_name">Nama</label>
					    <div class="field">
						<input class="span12" name="txtnama" type="text" id="txtnama">
					    </div>
					</div>				
				    </td>
				</tr>
				<tr>
				    <td>
					<div class="form_row span5">
					    <label class="field_name">Jabatan</label>
					    <div class="field">
						<select name="jabatan" id="jabatan" >
							<?php 
							if (empty($jabatan)) {
							    echo "<option></option>";
							} else {
							    echo "<option value=''></option>";
							    foreach ($jabatan as $data_j):
								echo "<option value='$data_j->kd_jabatan'> $data_j->nama_jabatan </option>";
			    
							    endforeach;
							}
							?>
						</select>
					    </div>
					</div>
					<div class="form_row span4">
					    <label class="field_name">Level</label>
					    <div class="field">
						<select name="level" id="level">
						    <option> </option> 	
						    <?php 
						    if (empty($level)) {
							echo "<option></option>";
						    } else {
							foreach ($level as $data_l):
							    echo "<option value='$data_l->kd_level'> $data_l->kd_level </option>";
			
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
					<div class="form_row span5">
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
					<div class="form_row span4">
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
				</table>
				
    
		    </div>    
   
    </form>
    <div id="content_table">
    </div>
    <div id="pp"></div>
	
	    </div>
	    </center>
	</div>
