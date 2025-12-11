<?php

/*
  	author : Dena Agus Suseno 
	last edited : 05.04.14
 */

class workflow extends CI_Controller {

    private $class_name;
    private $limit = 10;
    public static $nama_jenis = array('up' => 'Up', 'down' => 'Down', '360' => '360');

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
        $this->access = $this->access_right->check();
        $this->access_right->otoritas('view', true);
        
        //Load Model Utama
        $this->load->model($this->class_name.'_model');
		$this->load->model('menu_model');
    }

    public function index() {

        $data['title'] = '<i class="icon-user"></i> Master Workflow';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name.'/load');

	    $data['menu_options'] = $this->menu_model->options();
	    $data['jenis_options'] = $this->opsi_jenis();

        if ($this->access_right->otoritas('add')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url($this->class_name.'/add')))
			);
		}
		$this->access_right->activity_logs('view','Workflow');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Menu", 1, 1,"Level", 1, 1,"Jenis", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('step' => 'center','aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = $this->class_name.'_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $title = 'Tambah Data Workflow';
            $data['form_action'] = $this->class_name . '/proses';
	
			$data['menu_options'] = $this->menu_model->options();
			$data['jenis_options'] = $this->opsi_jenis();
    
            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data Referensi Perihal Penilaian Kerja';
    
                $db = $this->workflow_model->get_by_id($id);
                if ($db->num_rows() > 0) {
                    $row = $db->row();
                    $data['default'] = $row;
                }
            }
    
            $data['title'] = '<i class="icon-edit"></i> ' . $title;
    
            $this->load->view($this->class_name . '/form', $data);
        } else {
            $this->access_right->redirect();
        }
    }

    public function edit($id) {
        if ($this->access_right->otoritas('edit')) {
            $this->add($id);
        } else {
            $this->access_right->redirect();
        }
    }

    public function proses() {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->form_validation->set_rules('kd_menu', 'Menu', 'required');
            $this->form_validation->set_rules('step', 'Step', 'required');
            $this->form_validation->set_rules('jenis', 'Jenis', 'required');
            $this->form_validation->set_rules('step', 'Step', 'callback_count_step');	
    
            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');
                $id = $this->input->post('id');
    
                $data = array(
                    'kd_menu' => $this->input->post('kd_menu'),
                    'step' => $this->input->post('step'),
                    'jenis' => $this->input->post('jenis')
                );
                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */
    
                if ($id == '') {
                    if ($this->workflow_model->create($data)) {
						$this->access_right->activity_logs('add','Workflow');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                    }
                } else {
                    if ($this->workflow_model->update($data, $id)) {
						$this->access_right->activity_logs('edit','Workflow');
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                    }
                }
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        } else {
            $this->access_right->redirect();
        }            
    }

    public function delete($id) {
        if ($this->access_right->otoritas('delete', true)) {
            $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
            if ($this->workflow_model->delete($id)) {
            	$this->access_right->activity_logs('delete','Workflow');
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
            }
            echo json_encode($message);
        } else {
            $this->access_right->redirect();
        }            
    }

    public static function opsi_jenis($default = '--Pilih Jenis--') {
        $options = array(''=>$default,'up'=>'Up', 'down'=>'Down', '360'=>'360', '360_self'=>'360 and self');
	
        return $options;
    }
    
    public function count_step($val){
	if ($val == 0 ){
            $this->form_validation->set_message('count_step', 'Jumlah %s harus harus lebih dari 0.');
	    return false;
	}
	return true;
    }
    
}
