<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Welcome extends CI_Controller {
	  public function Welcome() {
        parent::__construct();
        $this->load->model('mp_model');
		$this->load->library("obj_seaching");
		$this->load->library("custom_table");
	 }
 
	public function index(){
		$data['data_pegawai']=$this->mp_model->getPegawai();
		$data['lokasi_kerja']=$this->obj_seaching->comboCabang();
		$data['level']=$this->obj_seaching->comboLevel();
		$data['jabatan']=$this->obj_seaching->comboJabatan();
		$data['jenjang']=$this->obj_seaching->comboJenjang();	
		$data['unit']=$this->obj_seaching->comboUnitkerja();	
		/*$data['gender']=$this->obj_seaching->comboGender();*/
		$dataTable->data = $this->mp_model->getPegawai();
        $header[0] = array("NIK", 1,1,"NAMA", 1,1,"LEVEL", 1,1,"JABATAN",1,1,"UNIT KERJA",1,1,"AREA",1,1,"TAHUN MASUK",1,1,"GENDER",1,1,);
		$dataTable->header = $header;
		$dataTable->style="table footable";
		$dataTable->link = array();
		$dataTable->title= array();
        $dataTable->status=array();
		$dataTable->status= array(); /* untuk membuat jumlah total */
		$dataTable->kolom=10; /* Didefinisikan Jumlah Kolom Buat Bikin Total Impotent*/
		$dataTable->limit = 10;
		$dataTable->offset = 0;
		$table = $this->custom_table->makeTable($dataTable);  
		$data['page']='user/main';
		$data['data_table']=$table ;
		$this->load->view('template',$data);
	}
	function generateTable(){
	
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */