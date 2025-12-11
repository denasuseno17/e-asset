<?php

/* 	author : Dena Agus Suseno 
  last edited : 13.12.03 - 19.12
 */

class lokasi_unit_kerja extends CI_Controller {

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
		
		//load model
        $this->load->model('lokasi_unit_kerja_model');
        $this->load->model('lokasi_kerja_model');
        $this->load->model('unit_kerja_model');
		
    }

    public function index() {
        $this->load->model('tools');
        $this->load->model('utility');
        //$this->tools->getMenu('jabatan_bidang');

        $this->load->model('lokasi_unit_kerja_model');

        $data['title'] = '<i class="icon-home"></i> Master Lokasi Unit Kerja';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

		if ($this->access_right->otoritas('add')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('lokasi_unit_kerja/add')))
			);
		}
			
        $data['namacabang_options'] = $this->lokasi_kerja_model->options('--Semua--');
        $data['namaunit_options']   = $this->unit_kerja_model->options('--Semua--');

        $this->load->view('template', $data);
        $this->access_right->activity_logs('view', 'Master Lokasi Unit Kerja');
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('lokasi_unit_kerja_model');

        $table = new stdClass();
        $header[0] = array("Nama Cabang", 1, 1, "Nama Unit Kerja", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'lokasi_unit_kerja_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function load_unitkerja($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('lokasi_unit_kerja_model');

        $table = new stdClass();
        $header[0] = array("Nama Kantor", 1, 1, "Nama Unit Kerja", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
		
        $table->model = 'lokasi_unit_kerja_model->data_table_unit';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))){

			//$data['jenishari_options'] = $this->referensi_jenishari_model->options();
			$data['lokasikerja_options'] = $this->lokasi_kerja_model->options();
			$data['unitkerja_options'] = $this->unit_kerja_model->options_for_master();

			$title = 'Tambah Data Lokasi Unit Kerja';
			$data['form_action'] = $this->class_name . '/proses';

			$data['id'] = $id;
			if ($id != '') {
				$title = 'Edit Data Lokasi Unit Kerja';

				$db = $this->lokasi_unit_kerja_model->get_by_id($id);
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
        $this->load->model('lokasi_unit_kerja_model');

        $this->form_validation->set_rules('kd_cabang', 'Area', 'required');
        $this->form_validation->set_rules('kd_unit_kerja', 'Nama Unit Kerja', 'required');
        //$this->form_validation->set_rules('jenis_hari', 'Jenis Hari', 'required');

        if ($this->form_validation->run()) {
            $id         = $this->input->post('id');
            $message    = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $condition['a.kd_cabang']     = $this->input->post('kd_cabang');
            $condition['a.kd_unit_kerja'] = $this->input->post('kd_unit_kerja');

            if($id != '')
                $condition['a.id <> '] = $id;

            if(count($this->lokasi_unit_kerja_model->get_data($condition)->result()) == 0)
            {                
                $data   = array(
                    //'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                    'kd_cabang' => $this->input->post('kd_cabang'),
                    'kd_unit_kerja' => $this->input->post('kd_unit_kerja')
                );

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->lokasi_unit_kerja_model->create($data)) {
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                    }
                } else {
                    if ($this->lokasi_unit_kerja_model->update($data, $id)) {
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                    }
                }
            }
            else
            {
                $message = array(false, 'Terjadi Kesalahan', 'Data Lokasi Unit Kerja yang anda masukkan sudah ada di database', '');
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete($id) {
        $this->access_right->otoritas('delete', true);
        $this->load->model('lokasi_unit_kerja_model');
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->lokasi_unit_kerja_model->delete($id)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
        }
        echo json_encode($message);
    }

}
