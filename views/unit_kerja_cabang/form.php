
 <script>			
            /*function simpan(){
                 $.ajax({
                        url:'<?php  //echo base_url(); ?>Unit_kerja_cabang/simpan',		 
                        type:'POST',
                        data:$('#form1').serialize(),
                        success:function(data){
                            $('#helpdialog').html("DATA BERHASIL DISIMPAN");
								$("#helpdialog").dialog({title:"Info",width:'auto',height:'auto',modal:'true',
										buttons: {
										"OK": function() {
										  window.location = "<?php //echo base_url()?>Unit_kerja_cabang/index";
										}
									}							
								});		
							} 			
                    });			
            }*/
			
	function simpan(id,kode,nama) {
		$.ajax({
            url: '<?php echo base_url(); ?>Unit_kerja_cabang/simpan',
            type: 'POST',
            data: {id:id, kode:kode, nama:nama},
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
	
	function deletedata(){
		$.ajax({
			url:'<?php  echo base_url(); ?>Unit_kerja_cabang/delete',		 
			type:'POST',
			data:$('#form1').serialize(),
			success:function(data){
				$('#helpdialog').html("DATA BERHASIL DIHAPUS");
				$("#helpdialog").dialog({title:"Info",width:'auto',height:'auto',modal:'true',
					buttons: {
						"OK": function() {
							window.location = "<?php echo base_url()?>Unit_kerja_cabang/index";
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
		kode = $("#kode").val();
		nama = $("#nama").val();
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
						simpan(id,kode,nama);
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

        <form name="form1" id="form1" class="searchform" method="post" action="<?php  echo base_url() . "mutasi_pegawai/simpanNaikPilihan" ?>">
            <input type="hidden" name="id" id="id" value="<?php echo $id ?>"> 
             </div>
                                    <div class="pull-right">
				    </div>
            <div id="table_grid_tampung">	 	
               <table data-filter="#filter" class="table  filter_table">
                    <tr>
                        <th colspan="4" style="padding: 8px; border-color: transparent">Lokasi Unit Kerja</th>
                    </tr>
                    <tr>
                        <td width="150"> Lokasi kerja</td>	  
                        <td>&nbsp;:</td>
                        <td><select name='kode' id='kode' class="_valid<?php echo $id; ?>">
                           <?php echo isset($info['kode']) ? $info['kode'] : ''; ?>
                            </select></td>
                    </tr>
                    <tr>
                      <td>Nama Unit Kerja</td>
                      <td>:</td>
                      <td><select name='nama' id='nama' class="_valid<?php echo $id; ?>">
					  <?php echo isset($info['nama']) ? $info['nama'] : ''; ?>
                      </select></td>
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
