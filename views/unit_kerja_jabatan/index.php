<script>
$( document ).ready(function() {
	$.ajax({
		url:'<?php  echo base_url(); ?>Unit_kerja_jabatan/getData',
		type: 'POST',					
		success:function(data){
	 		$("#content_table").html(data);
		} 
	});
});
</script>
<center><strong> PENGATURAN KOMPETENSI BIDANG UNIT KERJA  </strong></center>
<center><strong> PT BANK KALTIM </strong></center>
<div id="content_table">
<?php  if(!empty($table)){ echo $table; } else { echo "<center><strong>DATA TIDAK DITEMUKAN</strong></center>"; }  ?>
</div>
 