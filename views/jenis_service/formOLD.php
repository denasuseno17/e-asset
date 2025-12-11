
 <script>			
            /*function simpan(){
                 $.ajax({
                        url:'<?php  //echo base_url(); ?>bidang/simpan',		 
                        type:'POST',
                        data:$('#form1').serialize(),
                        success:function(data){
                            $('#helpdialog').html("DATA BERHASIL DISIMPAN");
								$("#helpdialog").dialog({title:"Info",width:'auto',height:'auto',modal:'true',
										buttons: {
										"OK": function() {
											window.location = "<?php //echo base_url()?>bidang/index";
										$( this ).dialog( "close" );
										}
									}							
								});		
							} 			
                    });			
            }*/
			
			function simpan(id,status_kepegawaian) {
		/*id = $("#id").val();
		nama = $("#nama").val();*/

		$.ajax({
            url: '<?php echo base_url(); ?>status_kepegawaian/simpan',
            type: 'POST',
            data: {id:id, status_kepegawaian:status_kepegawaian},
            success: function(data) {
                $('#helpdialog').html("DATA BERHASIL DITAMBAHKAN");
                $("#helpdialog").dialog({title: "Info", width: 'auto', height: 'auto', modal: 'true',
                    buttons: {
                        "OK": function() {
                            get_data();
                            $(this).dialog("close");
                        }
                    }
                });
            }
        });
	}
			
            function konfirmasi(){
		$("#helpdialog").dialog( "close" );		
	}

            function konfirmasi_2(id) {
				id = $("#id").val();
				status_kepegawaian = $("#status_kepegawaian").val();
				
                var error = 0;
                $.each($('._valid' + id), function(index, value){
                    var val = $(this).val();
                    if (val == '') {
                        error++;
                        $(this).css('border-color', 'red');
                    } else {
                        $(this).css('border-color', 'grey');
                    }
                });
                if (error == 0 ) {
                    $('#helpdialog').html("ANDA INGIN MENAMBAHKAN DATA INI");
                    $("#helpdialog").dialog({title:"Info",width:'auto',height:'auto',modal:'true',
                        buttons: {
                            "Ya , Tambah": function() {
                                simpan(id,status_kepegawaian);
                                $( this ).dialog( "close" );
                            },
                            "Batalkan": function() {
                                $( this ).dialog( "close" );
                            }
                        }
                    });
                }
            }
        </script>
  

        <form name="form1" id="form1" class="searchform" method="post" action="<?php  echo base_url() . "status_kepegawaian/simpanNaikPilihan" ?>">
            <input type="hidden" name="id" id="id" value="<?php echo $id ?>">  
             </div>
                                    <div class="pull-right">
				    </div>
            <div id="table_grid_tampung">	 	
               <table data-filter="#filter" class="table  filter_table">
                    <tr>
                        <th colspan="4" style="padding: 8px; border-color: transparent">Tambah Data Status Kepegawaian</th>
                    </tr>
                    <tr>
                        <td width="150">Status Kepegawaian</td>	  
                        <td>&nbsp;:</td>
                        <td>
                            <input   type="text" name="status_kepegawaian" id="status_kepegawaian" class="_valid<?php echo $id; ?>" style="width:300px"
                            value="<?php echo isset($info['status_kepegawaian']) ? $info['status_kepegawaian'] : ''; ?>">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">&nbsp;</td>
                        <td>
                        <a onClick="return konfirmasi_2('<?php echo $id; ?>');" class="yellow    btn btn-large"><i class="icon-plus"></i> Simpan</a>
                       					<a onClick="return konfirmasi();" class="btngrey    btn btn-large"><i class="icon-home"></i>Kembali</a>     
                       </td>
                    </tr>
                </table>		 
    </div>
            <br/>
        </form>