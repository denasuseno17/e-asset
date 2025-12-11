<?php

/* 	author : Dena Agus Suseno 
  last edited : 15.12.03 - 01.39
 */

class mapping_jabatan extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
        $this->access_right->check();
        $this->access_right->otoritas('view', true);

        // Global Model
        $this->load->model($this->class_name . '_model');
    }

    public function index() {
        $data['title'] = '<i class="icon-tags"></i> Mapping Jabatan';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
		$data['load_option_nama'] = base_url($this->class_name.'/option_nama');	

		if ($this->access_right->otoritas('add')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url($this->class_name . '/add')))
			);
		}
			
        $data['namajab_options'] = $this->mapping_jabatan_model->options_nama('--Semua--');
        $data['kelompokjab_options'] = $this->mapping_jabatan_model->options_kelompok('--Semua--');
        $data['kd_klasifikasi_options'] = $this->mapping_jabatan_model->options_klasifikasi('--Semua--');
        
		$this->access_right->activity_logs('view','Mapping jabatan');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Id Mapping", 1, 1, "Nama Cabang", 1, 1, "Unit Kerja", 1, 1, "Jabatan", 1, 1, "Parent", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'kd_jabatan' => 'center', 'is_active' => 'center', 'kd_kelompok_jabatan' => 'center', 'id_jenis_jabatan' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = $this->class_name . '_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
			$this->load->model('referensi_kelompok_jabatan_model');

			$data['kelompokjabatan_options'] = $this->referensi_kelompok_jabatan_model->options();
            $data['kd_klasifikasi_options'] = $this->mapping_jabatan_model->options_klasifikasi();
		
			$title = 'Tambah Data Referensi Jabatan';
			$data['form_action'] = $this->class_name . '/proses';

			$data['id'] = $id;
			if ($id != '') {
				$title = 'Edit Data Referensi Jabatan';

				$db = $this->referensi_jabatan_model->get_by_id('', $id);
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

        if ($this->input->post('kd_jabatan_temp') != $this->input->post('kd_jabatan'))
            $this->form_validation->set_rules('kd_jabatan', 'Kode Jabatan', 'required|callback_cekId');
        else
            $this->form_validation->set_rules('kd_jabatan', 'Kode Jabatan', 'required');

        $this->form_validation->set_rules('nama_jabatan', 'Nama Jabatan', 'required');
        $this->form_validation->set_rules('kd_kelompok_jabatan', 'Kelompok Jabatan', 'required');
        $this->form_validation->set_rules('id_jenis_jabatan', 'Jenis Jabatan', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');
        $this->form_validation->set_rules('kd_klasifikasi', 'Kode Klasifikasi', 'required');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                'kd_jabatan' => $this->input->post('kd_jabatan'),
                'nama_jabatan' => $this->input->post('nama_jabatan'),
                'kd_kelompok_jabatan' => $this->input->post('kd_kelompok_jabatan'),
				'id_jenis_jabatan' => $this->input->post('id_jenis_jabatan'),
                'is_active' => $this->input->post('status'),
                'kd_klasifikasi' => $this->input->post('kd_klasifikasi')
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            if ($id == '') {
                if ($this->referensi_jabatan_model->create($data)) {
					$this->access_right->activity_logs('add','Master jabatan');
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                }
            } else {
                if ($this->referensi_jabatan_model->update($data, $id)) {
					$this->access_right->activity_logs('edit','Master jabatan');
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
                }
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete($id) {
        $this->access_right->otoritas('delete', true);
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->referensi_jabatan_model->delete($id)) {
			$this->access_right->activity_logs('delete','Master jabatan');
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'refresh_filter()');
        }
        echo json_encode($message);
    }

    public function cekId($id) {
        $cek = $this->referensi_jabatan_model->get_data(array('kd_jabatan' => $id));
        if ($cek->num_rows() > 0) {
            $this->form_validation->set_message('cekId', 'Kode Jabatan <b>' . $id . '</b> sudah digunakan.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

	function option_nama(){
		echo json_encode(hgenerator::array_to_option($this->mapping_jabatan_model->options_nama()));	
	}
	
	
}
