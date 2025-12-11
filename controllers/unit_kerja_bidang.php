<?php 
/* 	author : Dena Agus Suseno 
	last edited : 13.12.03 - 13.15
*/

class Unit_kerja_bidang extends CI_Controller {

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
    }

    public function index() {
        $this->load->model('tools');
        $this->load->model('utility');        
        //$this->tools->getMenu('jabatan_bidang');

        $this->load->model('unit_kerja_bidang_model');
		$this->load->model('unit_kerja_model');
		$this->load->model('bidang_model');

        $data['title'] = '<i class="icon-globe"></i> Master Bidang Unit Kerja';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
       
		if ($this->access_right->otoritas('add')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('unit_kerja_bidang/add')))
			);
		}
			
		$data['namaunit_options'] = $this->unit_kerja_model->options();
		$data['namabidang_options'] = $this->bidang_model->options();

        $this->access_right->activity_logs('view','Master Referensi Bidang Unit Kerja');
		
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('unit_kerja_bidang_model');

        $table = new stdClass();
        $header[0] = array("Nama Unit Kerja", 1, 1, "Nama Bidang", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'unit_kerja_bidang_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }


    public function add($id = '') {
        if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))){

			$this->load->model('unit_kerja_bidang_model');
			$this->load->model('unit_kerja_model');
			$this->load->model('bidang_model');

			//$data['jenishari_options'] = $this->referensi_jenishari_model->options();
			$data['unitkerja_options'] = $this->unit_kerja_model->options();
			$data['bidang_options'] = $this->bidang_model->options();

			$title = 'Tambah Data Bidang Unit Kerja';
			$data['form_action'] = $this->class_name . '/proses';

			$data['id'] = $id;
			if ($id != '') {
				$title = 'Edit Data Bidang Unit Kerja';

				$db = $this->unit_kerja_bidang_model->get_by_id($id);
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
        $this->load->model('unit_kerja_bidang_model');

        $this->form_validation->set_rules('kd_unit_kerja', 'Nama Unit Kerja', 'required');
        $this->form_validation->set_rules('kd_bidang', 'Nama Bidang', 'required');
        //$this->form_validation->set_rules('jenis_hari', 'Jenis Hari', 'required');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                //'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                'kd_unit_kerja' => $this->input->post('kd_unit_kerja'),
                'kd_bidang' => $this->input->post('kd_bidang')
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            if ($id == '') {
                if ($this->unit_kerja_bidang_model->create($data)) {
					$this->access_right->activity_logs('add','Master Referensi Bidang Unit Kerja');
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
            } else {
                if ($this->unit_kerja_bidang_model->update($data, $id)) {
					$this->access_right->activity_logs('edit','Master Referensi Bidang Unit Kerja');
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                }
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete($id) {
        $this->access_right->otoritas('delete', true);
        $this->load->model('unit_kerja_bidang_model');
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->unit_kerja_bidang_model->delete($id)) {
			$this->access_right->activity_logs('delete','Master Referensi Bidang Unit Kerja');
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
        }
        echo json_encode($message);
    }
}
