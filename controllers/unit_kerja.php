<?php

/* 	author : Dena Agus Suseno 
  last edited : 15.12.03 - 02.11
 */

class unit_kerja extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
		
		/* Otoritas */
		$this->access_right->check();
		$this->access_right->otoritas('view', true);
		
        $this->load->model('unit_kerja_model');
    }

    public function index() {

        $data['title'] = '<i class="icon-home"></i> Master Referensi Unit Kerja';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
		/* Otoritas Tombol tambah */
		if ($this->access_right->otoritas('add')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('unit_kerja/add')))
			);
        }
        $data['kodeunit_options'] = $this->unit_kerja_model->options_kode('--Semua--');
        $data['namaunit_options'] = $this->unit_kerja_model->options_nama('--Semua--');
		
		$data['load_option_kode_unit'] = base_url($this->class_name.'/option_nama_kompetensi');	
		$data['load_option_nama_unit'] = base_url($this->class_name.'/option_nama_bidang');	
		$data['load_option_status'] = base_url($this->class_name.'/option_status');	

        $this->access_right->activity_logs('view','Master Unit Kerja');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Kode Unit Kerja", 1, 1, "Nama Unit Kerja", 1, 1, "Status", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'is_active' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'unit_kerja_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);
        
        echo json_encode($data);
    }

    public function add($id = '') {
        
		
	 if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))){
		$title = 'Tambah Data Unit Kerja';
        $data['form_action'] = $this->class_name . '/proses';

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Unit Kerja';

            $db = $this->unit_kerja_model->get_by_id($id);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        }

        $data['title'] = '<i class="icon-edit"></i> ' . $title;

        $this->load->view($this->class_name . '/form', $data);  } else {
            $this->access_right->redirect();
 
        }
    }

    public function edit($id) {
		$this->access_right->otoritas('edit', true);
        $this->add($id);
    }

    public function proses() {
        $rules_kode = 'required';
        if ($this->input->post('id') != $this->input->post('kd_unit_kerja'))
            $rules_kode = 'required|callback_cekId';
        
        $rules_nama = 'required';
        if ($this->input->post('nama_unit_kerja_temp') != $this->input->post('nama_unit_kerja'))
            $rules_nama = 'required|callback_cek_nama_unit';
        
        $this->form_validation->set_rules('kd_unit_kerja', 'Kode Unit Kerja', $rules_kode);
        $this->form_validation->set_rules('nama_unit_kerja', 'Nama Unit Kerja', $rules_nama);
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run()) {
            $id      = $this->input->post('id');
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $condition['a.kd_unit_kerja ILIKE ']     = $this->input->post('kd_unit_kerja');
            $condition['a.nama_unit_kerja ILIKE ']   = $this->input->post('nama_unit_kerja');

            if($id != '')
                $condition['a.kd_unit_kerja <> '] = $id;

            if(count($this->unit_kerja_model->get_data($condition)->result()) == 0)
            {               
                $data = array(
                    'kd_unit_kerja' => $this->input->post('kd_unit_kerja'),
                    'nama_unit_kerja' => $this->input->post('nama_unit_kerja'),
                    'is_active' => $this->input->post('status')
                );

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->unit_kerja_model->create($data)) {
    					$this->access_right->activity_logs('add','Master Referensi Unit Kerja');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
    					/* INSERT LOG */
    					$this->access_right->activity_logs('add','Master Unit Kerja');
    					/* END OF INSERT LOG */
                    }
                } else {
                    if ($this->unit_kerja_model->update($data, $id)) {
    					$this->access_right->activity_logs('edit','Master Referensi Unit Kerja');
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
    					/* INSERT LOG */
    					$this->access_right->activity_logs('edit','Master Unit Kerja');
    					/* END OF INSERT LOG */
                    }
                }
            }
            else
            {
                $message = array(false, 'Terjadi Kesalahan', 'Data Unit Kerja yang anda masukkan sudah ada di database', '');
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }

        echo json_encode($message);
    }

    public function delete($id) {
	 $this->access_right->otoritas('delete', true);
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->unit_kerja_model->delete($id)) {
			$this->access_right->activity_logs('delete','Master Referensi Unit Kerja');
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'refresh_filter()');
			/* INSERT LOG */
					$this->access_right->activity_logs('delete','Master Unit Kerja');
			/* END OF INSERT LOG */
        }
        echo json_encode($message);
    }

    public function cekId($id) {
        $status = $this->input->post('status');
        $cek = $this->unit_kerja_model->get_data(array('kd_unit_kerja' => $id, 'is_active' => $status));
        if ($cek->num_rows() > 0) {
            $this->form_validation->set_message('cekId', '%s <b>' . $id . '</b> sudah digunakan.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function cek_nama_unit($id) {
        $status = $this->input->post('status');
        $cek = $this->unit_kerja_model->get_data(array('nama_unit_kerja' => $id, 'is_active' => $status));
        if ($cek->num_rows() > 0) {
            $this->form_validation->set_message('cek_nama_unit', '%s <b>' . $id . '</b> sudah digunakan.');
            return FALSE;
        } else {
            return TRUE;
        }
    }
		 
	function option_nama_kompetensi(){
        $this->load->model('unit_kerja_model');
		echo json_encode(hgenerator::array_to_option($this->unit_kerja_model->options_kode()));	
	}
	function option_nama_bidang(){
        $this->load->model('unit_kerja_model');
		echo json_encode(hgenerator::array_to_option($this->unit_kerja_model->options_nama()));	
	}
    
    
}
