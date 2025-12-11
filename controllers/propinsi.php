<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 13.38
 */

class propinsi extends CI_Controller {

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

        $this->load->model('propinsi_model');

        $data['title'] = '<i class="icon-globe"></i> Master Referensi Provinsi';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
		$data['load_option_propinsi'] = base_url($this->class_name.'/option_propinsi');	
		/* Otoritas Tombol tambah */
		if ($this->access_right->otoritas('add')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('propinsi/add')))
			);
        }
		/*-----------------------*/
        $data['namaprovinsi_options'] = $this->propinsi_model->options_provinsi('--Semua--');
		/* INSERT LOG */
		$this->access_right->activity_logs('view','Master Referensi Propinsi');
        /* END OF INSERT LOG */
		$this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('propinsi_model');

        $table = new stdClass();
        $header[0] = array("Nama Provinsi", 1, 1,"Zona", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'propinsi_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
	 if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))){
        $this->load->model('propinsi_model');
        $title = 'Tambah Data Referensi Provinsi';
        $data['form_action'] = $this->class_name . '/proses';
		$data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Referensi Provinsi';

            $db = $this->propinsi_model->get_by_id($id);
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
        $this->access_right->otoritas('edit', true);
		$this->add($id);
    }

    public function proses() {
        $this->load->model('propinsi_model');

        $this->form_validation->set_rules('nama_propinsi', 'Nama Provinsi', 'required');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id     = $this->input->post('id');

            $condition["a.nama_propinsi ILIKE '".$this->input->post('nama_propinsi')."'"] = NULL;

            if($id != '')
                $condition['a.kd_propinsi <> '] = $id;

            if(count($this->propinsi_model->get_data($condition)->result()) == 0)
            {                
                $data   = array(
                    //'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                    'nama_propinsi' => $this->input->post('nama_propinsi'),
                    'zona' => $this->input->post('zona')
                );

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->propinsi_model->create($data)) {
    					/* INSERT LOG */
    					$this->access_right->activity_logs('add','Master Referensi Propinsi');
    					/* END OF INSERT LOG */
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                    }
                } else {
                    if ($this->propinsi_model->update($data, $id)) {
    					/* INSERT LOG */
    					$this->access_right->activity_logs('edit','Master Referensi Propinsi');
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
        $this->load->model('propinsi_model');
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->propinsi_model->delete($id)) {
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

}
