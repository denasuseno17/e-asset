<html>
    <head>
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
                $.post(hn+'master_pegawai_controller/master_pegawai_controller/searchBirthday', {}, function(data) {
                    $("#content_barang").html(data);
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
                        $.post(hn+'master_pegawai_controller/master_pegawai_controller/searchBirthday/ #content_barang', {pageNumber:pageNumber}, function(data) {
                            $("#content_barang").html(data);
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
    </head>
    <body>
 
    <div id="content_barang">
    </div>
    <div id="pp"></div>
</body>
</html>