<?php 

class Unit_kerja_cabang extends CI_Controller {
	private $pagesize = 10;
    public function Unit_kerja_cabang()
    {
       parent::__construct();
        if ($this->session->userdata('login') != 'TRUE') {
            redirect('login/index');
        }
        $this->load->model('tools');
        $this->load->model('utility');
        $this->tools->getMenu('unit_kerja_cabang');
		$this->load->library("obj_seaching");
		$this->load->library("custom_table");    
        if(!$this->utility->cekAkses($this->session->userdata('user_id'), $this->session->userdata('id_menu'))){
            redirect('index/home');
        }
        else {
            $this->load->model('log_activity');
			}
    }

    public function index() {
		$this->load->model('unit_kerja_cabang_model');
		$data['totalPagesize']=$this->unit_kerja_cabang_model->getData(2);
        $data['page'] = 'unit_kerja_cabang/index';
        $this->load->view('template', $data);
    }   
	function getData($limit='',$offset=''){
		 
		$this->load->model('unit_kerja_cabang_model');
		/*PAGING PENTING*/
		$idoffset = 0;
		if (isset($_POST['pageNumber']) && $_POST['pageNumber'] != NULL)
            $idoffset = $_POST['pageNumber'] - 1;
		$this->unit_kerja_cabang_model->limit = $this->pagesize;
        $this->unit_kerja_cabang_model->offset = $idoffset * $this->pagesize;
		/*--------------*/
        $dataTable = new stdClass();
		$dataTable->data = $this->unit_kerja_cabang_model->getData(1,$offset,$offset);
        $header[0] = array("AREA", 1,1,"NAMA UNIT KERJA", 1,1,"ACTION", 2,1);$dataTable->header = $header;
		$dataTable->style="table footable";
		$dataTable->link = array();
		$dataTable->title= array();
        $dataTable->status=array();
		$dataTable->status= array(); /* untuk membuat jumlah total */
		$dataTable->kolom=10; /* Didefinisikan Jumlah Kolom Buat Bikin Total Impotent*/
		$dataTable->limit = 10;
		$dataTable->offset = 0;
		$table = $this->custom_table->makeTable($dataTable);  
		$this->obj_seaching->helptotal($this->unit_kerja_cabang_model->getData(2));
		$data['table']=$table ;
		echo $data['table'];
		 
	}
	function cekfield(){
        $kode=$this->input->post('kode');
		$nama=$this->input->post('nama');
		 
		if($kode==''){
			echo "NAMA CABANG TIDAK BOLEH KOSONG";
			return false;
		} else if($nama==''){
			echo "NAMA UNIT KERJA TIDAK BOLEH KOSONG";
			return false;
		}else{
			echo "";
			return false;
		}
	}
	function loadForm($id=''){
		$id = $this->input->post('id');
		$this->load->model('unit_kerja_cabang_model');
		$data['judul']="";
		if(empty($id)){
		  $data['id'] ="";
		  $data['info']['kode']=$this->unit_kerja_cabang_model->generate_cabang('');
		  $data['info']['nama']=$this->unit_kerja_cabang_model->generate_unit_kerja('');
		} else {
		    $this->load->model('unit_kerja_cabang_model');
			$info=$this->unit_kerja_cabang_model->getUpdate($id);
			$data['info']['kode']=$this->unit_kerja_cabang_model->generate_cabang($info->kd_cabang);
			$data['info']['nama']=$this->unit_kerja_cabang_model->generate_unit_kerja($info->kd_unit_kerja);
			$data['id']=$id;
		}
		$this->load->view('unit_kerja_cabang/form', $data);
		/*$data['page'] = 'unit_kerja_cabang/form';
		$this->load->view('template',$data);*/
	}
	function simpan(){
		$this->load->model('unit_kerja_cabang_model');
		$this->unit_kerja_cabang_model->simpan();
	}
	function delete($id){
		$this->load->model('unit_kerja_cabang_model');
		$this->unit_kerja_cabang_model->delete($id);
	}
   
}
