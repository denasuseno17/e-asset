     <link rel="stylesheet" href="<?php echo base_url()?>js/ui/themes/base/jquery.ui.all.css">
     <script src="<?php echo base_url()?>js/ui/jquery-1.9.1.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.core.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.widget.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.position.js"></script>
 	 <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.button.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.dialog.js"></script>
 
     
     <link rel="stylesheet" href="<?php echo base_url()?>js/ui/demos/demos.css">
	<script type="text/javascript">
    function konfirmasApprovei(nik){
        $('#dialog').dialog('open');
        $('#idApprove').val(nik);
        return false
    }
</script> 
<script type="text/javascript">
    function konfirmasi_reject(nik){
        $('#dialog-tolak').dialog('open');
        $('#idApprove').val(nik);
        return false
    }
</script> 

<script type="text/javascript">          
    $('document').ready(function(){
        $('#dialog-sukses').hide();
        $('#dialog').hide();
        $('#dialog-tolak').hide();	
    });
</script>	  
<script type="text/javascript">
    $(function() { 
        //$("#dialog").css({'display': 'none'});
        $("#Approve").click( function (){
            $('#dialog').dialog('open');
        });
		 
        $("#dialog").dialog({
            bgiframe: true,
            autoOpen: false,
            height:190,
            width :420,
            modal: true,
            buttons: {
				
                Cancel: function() {
                    $( this ).dialog( "close" );
                },
                "Ok": function() {
                    var mynik=$('#idApprove').val();
                    $.ajax({
                        url:'<?php  echo base_url(); ?>master_pegawai_controller/master_pegawai_controller/approve_pegaawai_approval/'+mynik,
                        type:'POST',
                        data:'nik='+mynik,
                        //dataType: "json",
                        success:function(data)
                        {
                            //window.location = '<?php  echo base_url(); ?>kenaikan_pangkat_controller/approval'; 
                            $('html, body').animate({scrollTop:0}, 'slow');
                            $('#dialog-sukses').dialog('open');
                            txtnik= $('#txtnik').val();
                            unit_kerja= $('select#unit_kerja').val();
                            lokasi_kerja= $('select#lokasi_kerja').val();
                            txtnama= $('#txtnama').val();			
                            $.post(hn+'master_pegawai_controller/master_pegawai_controller/get_data_approval', {txtnik: txtnik,unit_kerja:unit_kerja,lokasi_kerja:lokasi_kerja,txtnama:txtnama}, function(data) {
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
                    });
				
                    $( this ).dialog( "close" );
					
                }
			 
            }
        });
    });
</script>
<script type="text/javascript">
    $(function() { 
        //$("#dialog").css({'display': 'none'});
		 
        $("#btnReject").click( function (){
            $('#dialog-tolak').dialog('open');
        });
        $("#dialog-tolak").dialog({
            bgiframe: true,
            autoOpen: false,
            height:190,
            width :420,
            modal: true,
            buttons: {
				
                Cancel: function() {
                    $( this ).dialog( "close" );
                },
                "Ok": function() {
                    var mynik=$('#idApprove').val();
                    $.ajax({
                        url:'<?php  echo base_url(); ?>master_pegawai_controller/master_pegawai_controller/reject_pegaawai_approval/'+mynik,
                        type:'POST',
                        data:'nik='+mynik,
                        //dataType: "json",
                        success:function(data)
                        {
                            //window.location = '<?php  echo base_url(); ?>kenaikan_pangkat_controller/approval'; 
                            $('html, body').animate({scrollTop:0}, 'slow');
                            $('#dialog-sukses').dialog('open');
                            txtnik= $('#txtnik').val();
                            unit_kerja= $('select#unit_kerja').val();
                            lokasi_kerja= $('select#lokasi_kerja').val();
                            txtnama= $('#txtnama').val();			
                            $.post(hn+'master_pegawai_controller/master_pegawai_controller/get_data_approval', {txtnik: txtnik,unit_kerja:unit_kerja,lokasi_kerja:lokasi_kerja,txtnama:txtnama}, function(data) {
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
                    });
				
                    $( this ).dialog( "close" );
					
                }
			 
            }
        });
    });
</script>
<script>
    $(function() {
        $("#dialog-sukses").dialog({
            bgiframe: true,
            autoOpen: false,
            height:190,
            width :420,
            modal: true,
            buttons: {
                "Ok": function() {
                    var id=$('#idApprove').val();
                    $( this ).dialog( "close" );
                }
            }
        });
    });
</script>
<style type="text/css">
    <!--
    .style1 {font-size: 12px}
    -->
</style>

<div id="dialog" style="display:none" title="Konfirmasi Approval Perubahan Data Pegawai">
 	  Anda ingin  <b>Melakukan Approval</b> Kepada Pegawai Ini  ....
    <p style="font-size:12px">&nbsp; </p>
</div>
<div style="display:none"  id="dialog-tolak" title="Konfirmasi Penolakan Perubahan Data Pegawai">
  Anda ingin  <b>Melakukan Reject / Penolakan </b>Approval  Kepada Pegawai Ini  .... 
    <p style="font-size:12px">&nbsp; </p>
</div>

<div  style="display:none"  id="dialog-sukses" title="Sukses Penyimapanan Data">
   Data Berhasil Disimpan   .... 
    <p style="font-size:12px">&nbsp; </p>
</div>

<input disabled type="hidden" id="recNum" value="<?php  echo $numrec ?>"/>
<input disabled type="hidden" id="idApprove"/>
<table  id="" class="table footable">
    <tr>
        <th>Nik</th>
        <th>Nama</th>
        <th>Area </th>
        <th>Unit Kerja </th>
        <th>Jabatan</th>
        <th colspan="3">Aksi</th>
    </tr>
    <?php 
    $d = base_url();
    if (empty($data_pegawai)) {
        echo"	<td align='center' colspan='10'> Tidak Ada Data </td> ";
    } else {
        ?>
        <?php 
        foreach ($data_pegawai as $data):
            $nik = $data->nik;
            ?>
            <tr>
                <td align="center"><?php  echo $data->nik ?></td>
                <td><?php  echo $data->nama ?></td>
                <td><?php  echo $data->nama_cabang ?></td>
                <td><?php  echo $data->nama_unit_kerja ?></td>
                <td><?php  echo $data->nama_jabatan ?></td>
                <td> 
                      <a title="Approve" data-original-title="Approve" onClick="return konfirmasApprovei('<?php  echo $data->nik ?>')"> <span class="icon success">
		      <img src="<?php  echo base_url() ?>/images/1.png" alt= "" /></span></a> 
             	 
                    <a title="Tolak" data-original-title="Tolak" onClick="return konfirmasi_reject('<?php  echo $data->nik ?>')">
		    <img src="<?php  echo base_url() ?>/images/8.png" alt= "" /></a>  
                <a data-original-title="Lihat Perbedaan" title="Lihat Perbedaan" href="<?php echo base_url()?>pegawai/view_detail_perbedaaan/<?php echo $data->nik ?>">
		<img src="<?php  echo base_url() ?>/images/11.png" alt= "" /></i>
		</a>
			</td>	  
            </tr>
        <?php 
    endforeach;
    ?>
                <?php 
            }
            ?> 
</table>