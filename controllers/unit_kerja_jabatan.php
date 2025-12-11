<?php 

class Unit_kerja_jabatan extends CI_Controller {

    public function Unit_kerja_jabatan() {
        parent::__construct();
        if ($this->session->userdata('login') != 'TRUE') {
            redirect('login');
        }
        $this->load->model('tools');
        $this->load->model('utility');
        $this->tools->getMenu('unit_kerja_jabatan');
        if (!$this->utility->cekAkses($this->session->userdata('user_id'), $this->session->userdata('id_menu'))) {
            redirect('index/home');
        } else {
            $this->load->model('log_activity');
        }
    }

    public function index() {
        $data['page'] = 'unit_kerja_jabatan/index';
        $this->load->view('template', $data);
    }
	function getData($limit='',$offset=''){
		if($limit==''){ $limit = 10; $offset=10 ;}
		if($limit!=''){ $limit = $limit ; $offset=$limit ;}
		$this->load->model('unit_kerja_jabatan_model');
		$dataTable->data = $this->unit_kerja_jabatan_model->getData(1,$offset,$offset);
        $header[0] = array("NAMA KOTA", 1,1,"NAMA PROPINSI", 1,1,"ACTION", 2,1);$dataTable->header = $header;
		$dataTable->style="table footable";
		$dataTable->link = array();
		$dataTable->title= array();
        $dataTable->status=array();
		$dataTable->status= array(); /* untuk membuat jumlah total */
		$dataTable->kolom=10; /* Didefinisikan Jumlah Kolom Buat Bikin Total Impotent*/
		$dataTable->limit = 10;
		$dataTable->offset = 0;
		$table = $this->custom_table->makeTable($dataTable);  
		$data['table']=$table ;
		/* PAGINATION */
		$data['count']		= $this->unit_kerja_jabatan_model->getData(2);
		$config['cur_tag_open'] = '<a class="pag_aktiv" style="margin-left:3px;color:#fff;background-color:#ec5210;">';
		$config['cur_tag_close'] = '</a>';
		$config['base_url']   = base_url().'unit_kerja_jabatan/getData/';
		$config['total_rows'] = $data['count'];
		$config['per_page']   = $this->limit;
		$this->pagination->initialize($config);
		/*------------*/
		$c="'";
		$path='images/loading.gif';
		echo'<script src="'.base_url().'js/jquery-1.10.2.js"></script>';
		echo'<script type="text/javascript">
			$(document).ready(function() { 
			  $(function() {
				applyPagination();
				function applyPagination() {
				  $(".pages a").click(function() {
				    var url = $(this).attr("href");
					$.ajax({
					  type: "POST",
					  url:url,
					  beforeSend: function() {
						$("#content_table").html("<center><img style='.$c.'margin-top:150px;'.$c.' src='.$c.base_url().$path.$c.'></center>");
					  },
					  success: function(msg) {
						$("#content_table").html(msg);
					  }
					});
					 return false;
					});
				}
			  }); 
			}); 
			</script>';
		echo $data['table'];
		echo "<p><p class='pages'>".$this->pagination->create_links()."</p>";		
	}
}
