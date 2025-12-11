<?php

/* 	author : Dena Agus Suseno 
 */

class cabang extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);
		/* Otoritas */
		$this->access_right->check();
		$this->access_right->otoritas('view', true);
		// Protection 
        hprotection::login();
    }

    public function index() {
        $this->load->model('tools');
        $this->load->model('utility');
        $this->tools->getMenu('propinsi');

        $this->load->model('cabang_model');
        $this->load->model('kanwil_model');

        $data['title'] = '<i class="icon-globe"></i> Master Cabang';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
		$data['load_option_cabang'] = base_url($this->class_name.'/option_cabang');	
		/* Otoritas Tombol tambah */
		if ($this->access_right->otoritas('add')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('cabang/add')))
			);
        }
		/*-----------------------*/
        $data['namacabang_options'] = $this->cabang_model->options_cabang('--Semua--');
        $data['namakanwil_options'] = $this->kanwil_model->options_kanwil('--Semua--');
		/* INSERT LOG */
		$this->access_right->activity_logs('view','Master Cabang');
        /* END OF INSERT LOG */
		$this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('cabang_model');

        $table = new stdClass();
        $header[0] = array("Kode Cabang", 1, 1,"Nama Cabang", 1, 1,"Alamat", 1, 1,"Telp", 1, 1,"Fax", 1, 1,"Kanwil", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'cabang_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
	 if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))){
        $this->load->model('cabang_model');
        $this->load->model('kanwil_model');
        $title = 'Tambah Data Kanwil';
        $data['form_action'] = $this->class_name . '/proses';
		$data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Kanwil';

            $db = $this->cabang_model->get_by_id($id);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        }
        $data['kanwil_options'] = $this->kanwil_model->options_kanwil();
        $data['title'] = '<i class="icon-edit"></i> ' . $title;
		$this->load->view($this->class_name . '/form', $data); 
    } else {
            $this->access_right->redirect();
 
        }
    }

    public function edit($id) {
        $this->access_right->otoritas('edit', true);
		$this->add($id);
    }

    public function proses() {
        $this->load->model('cabang_model');

        $this->form_validation->set_rules('nama_cabang_bjb', 'Nama Cabang', 'required');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id     = $this->input->post('id');

            $condition["a.nama_cabang_bjb ILIKE '".$this->input->post('nama_cabang_bjb')."'"] = NULL;
            $condition["a.kd_kanwil = '".$this->input->post('kd_kanwil')."'"] = NULL;
            if($id != '')
                $condition['a.kd_cabang_bjb <> '] = $id;

            if(count($this->cabang_model->get_data($condition)->result()) == 0)
            {                
                $data   = array(
                    'kd_cabang_bjb' => $this->input->post('kd_cabang_bjb'),
                    'kd_kanwil' => $this->input->post('kd_kanwil'),
                    'nama_cabang_bjb' => $this->input->post('nama_cabang_bjb'),
                    'alamat' => $this->input->post('alamat'),
                    'telp' => $this->input->post('telp'),
                    'fax' => $this->input->post('fax')
                );

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->cabang_model->create($data)) {
    					/* INSERT LOG */
    					$this->access_right->activity_logs('add','Master Referensi Cabang');
    					/* END OF INSERT LOG */
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                    }
                } else {
                    if ($this->cabang_model->update($data, $id)) {
    					/* INSERT LOG */
    					$this->access_right->activity_logs('edit','Master Referensi Cabang');
    					/* END OF INSERT LOG */
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
                    }
                }
            }
            else
            {
                $message = array(false, 'Terjadi Kesalahan', 'Data yang anda inputkan sudah ada di dalam database', '');
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete($id) {
		$this->access_right->otoritas('delete', true);
        $this->load->model('cabang_model');
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->cabang_model->delete($id)) {
			/* INSERT LOG */
			$this->access_right->activity_logs('delete','Master Referensi Propinsi');
			/* END OF INSERT LOG */
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'refresh_filter()');
        }
        echo json_encode($message);
    }
	function option_propinsi(){
        $this->load->model('propinsi_model');
		echo json_encode(hgenerator::array_to_option($this->propinsi_model->options_provinsi()));	
	}

	function urut_cabang(){
		$hasil=array();
		$urut     ='000';        		
		$i		  =0;
				
  		$kd_kanwil = $this->input->post('id');
        //print_Debug($kd_kanwil)	;  		
								

        $query1 = $this->db->query("select kd_cabang_bjb from hr_cabang where kd_kanwil='$kd_kanwil' ORDER BY kd_cabang_bjb desc limit 1");
        $urut =  $kd_kanwil;       
        foreach($query1->result_array() as $resulte){    
			$i++;
	
			$urut     =$resulte['kd_cabang_bjb'];      
            	
		}
        //print_debug($urut);	
		$n_urut  =($urut*1)+1;
	
//
		$hasil=array(
					'urut' => $n_urut					
					);
		
		return $hasil;
		

	}

        
    function cari_cabang() {

    $kd_cbg=$this->urut_cabang();
    $kd_cbg =$kd_cbg['urut'];
    			
    	$nextkdcbg=array( 'urut'=>$kd_cbg);								
    	echo json_encode($nextkdcbg);		
    	//$query1->free_result();
    			
    } 


}
