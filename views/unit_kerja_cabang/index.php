  <link rel="stylesheet" href="<?php echo base_url()?>js/ui/themes/base/jquery.ui.all.css">
 
 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.core.js"></script>
 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.widget.js"></script>
 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.datepicker.js"></script>
 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.position.js"></script>
 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.menu.js"></script>
 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.autocomplete.js"></script>
 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.draggable.js"></script>
 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.position.js"></script>
 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.resizable.js"></script>
 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.button.js"></script>
 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.dialog.js"></script>
 <link rel="stylesheet" href="<?php echo base_url()?>js/ui/demos/demos.css">
 
        <script type="text/javascript">
            var hn = '<?php echo base_url() ?>';    
            var msg = $('#txtnik').val();      
            $('document').ready(function(){
                get_data();
            });           
			
            function get_data(){ 			
			    key = $('#key').val();
                $.post(hn+'Unit_kerja_cabang/getData', {key:key}, function(data) {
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
                    total:<?php echo $totalPagesize; ?>,
                    pageList:[10],
                    showPageList:true,
                    onSelectPage:function(pageNumber, pageSize){
                        $('#pp').pagination({loading:true});
						var key = $('#key').val();
                        $.post(hn+'Unit_kerja_cabang/getdata #content_table', {key: key,pageNumber:pageNumber}, function(data) {
                            $("#content_table").html(data);
                        });
                        $('#pp').pagination({loading:false});
                    }
                });
            });
		function confirmdelete(id){
			$('#helpdialog').html("ANDA INGIN MENGHAPUS DATA INI ?");
					$("#helpdialog").dialog({title:"Info",width:'auto',height:'auto',modal:'true',
  					  buttons: {
					  "OK": function() {
					  deletedata(id);
					  $( this ).dialog( "close" );
							},
					  "CANCEL": function() {
					  $( this ).dialog( "close" );
					}
				}							
			});	
		}
		function deletedata(id){
				$.ajax({
                        url:'<?php  echo base_url(); ?>Unit_kerja_cabang/delete/'+id,		 
                        type:'POST',
                        data:$('#form1').serialize(),
                        success:function(data){
                           		$('#helpdialog').html("DATA BERHASIL DIHAPUS");
								$("#helpdialog").dialog({title:"Info",width:'auto',height:'auto',modal:'true',
										buttons: {
										"OK": function() {
										get_data();
										 $( this ).dialog( "close" );
										}
									}							
								});		
							} 			
                    });					
			}
			
				
        </script>
 
<!--<center><strong> PENGATURAN LOKASI UNIT KERJA</strong></center>
<center><strong> BANK PEMBANGUNAN DAERAH KALIMANTAN TIMUR </strong></center>-->
<br />
<div class="inner_content">
	    <center>
	    <div class="span11">
    <div class="row-fluid">
			<div class="span12">
			    <div class="well green2">
				<div class="well-header">
				    <h5>PENGATURAN LOKASI UNIT KERJA</h5>
				</div>
			     
                            <div class="well-content">
                                    <div class="pull-left">
<div>
<a href="javascript:void(0);" onclick="add_dialog('Tambah Data', '<?php echo base_url('unit_kerja_cabang/loadForm'); ?>', '', 800, 250)" class="yellow btn btn-large"><i class="icon-plus"></i> Tambah Data </a>
</div>
    </div>
    <div class="pull-right">
<input style="width:300px;" onchange="return get_data()" type="text" name="key" id="key"  class="fieldserachmaster" placeholder="Pencarian">
</div>
<br /><br />
<div id="content_table">
<?php  if(!empty($table)){ echo $table; } else { echo "<center><strong>DATA TIDAK DITEMUKAN</strong></center>"; }  ?>
</div>
<div id="pp">
</div>
        <br />
     </div>
	    </center>
	</div>