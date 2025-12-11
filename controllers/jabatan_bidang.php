<?php 
/* 	author : Dena Agus Suseno 
	last edited : 12.12.03 - 13.43
*/

class jabatan_bidang extends CI_Controller {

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
		
		//load model
        $this->load->model('jabatan_bidang_model');
		$this->load->model('jabatan_struktural_model');
		$this->load->model('bidang_model');
		
    }

    public function index() {


        $data['title'] = '<i class="icon-briefcase"></i> Master Bidang Jabatan';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
        /* Otoritas Tombol tambah */
	    if ($this->access_right->otoritas('add')) {
        $data['button_group'] = array(
			anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('jabatan_bidang/add')))
        );
        }
        $data['namajabatan_options'] = $this->jabatan_struktural_model->options('--Semua--');
        $data['namabidang_options'] = $this->bidang_model->options('--Semua--');
		
		$data['load_option_nama_jabatan'] = base_url($this->class_name.'/option_nama_jabatan');	
		$data['load_option_nama_bidang'] = base_url($this->class_name.'/option_nama_bidang');	
		/* INSERT LOG */
		$this->access_right->activity_logs('view','Master Jabatan Bidang');
        /* END OF INSERT LOG */
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('jabatan_bidang_model');

        $table = new stdClass();
        $header[0] = array("Nama Jabatan", 1, 1, "Nama Bidang", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'jabatan_bidang_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

 	public function add($id = '') {
		
	if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))){
        //$data['jenishari_options'] = $this->referensi_jenishari_model->options();
		$data['jabatanstruktural_options'] = $this->jabatan_struktural_model->options();
		$data['bidang_options'] = $this->bidang_model->options();

        $title = 'Tambah Data Bidang Jabatan';
        $data['form_action'] = $this->class_name . '/proses';

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Bidang Jabatan';

            $db = $this->jabatan_bidang_model->get_by_id($id);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        }

        $data['title'] = '<i class="icon-edit"></i> ' . $title;

        $this->load->view($this->class_name . '/form', $data); } else {
            $this->access_right->redirect();
 
        }
    }

    public function edit($id) {
		$this->access_right->otoritas('edit', true);
        $this->add($id);
    }

    public function proses() {

        $this->form_validation->set_rules('kd_jabatan', 'Nama Jabatan', 'required');
        $this->form_validation->set_rules('kd_bidang', 'Nama Bidang', 'required');
        //$this->form_validation->set_rules('jenis_hari', 'Jenis Hari', 'required');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                //'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                'kd_jabatan' => $this->input->post('kd_jabatan'),
                'kd_bidang' => $this->input->post('kd_bidang')
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            if ($id == '') {
                if ($this->jabatan_bidang_model->create($data)) {
					$message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
					/* INSERT LOG */
					$this->access_right->activity_logs('add','Master Jabatan Bidang');
					/* END OF INSERT LOG */
				}
            } else {
                if ($this->jabatan_bidang_model->update($data, $id)) {
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
					/* INSERT LOG */
					$this->access_right->activity_logs('edit','Master Jabatan Bidang');
					/* END OF INSERT LOG */
                }
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete($id) {
		$this->access_right->otoritas('delete', true);
        $this->load->model('jabatan_bidang_model');
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->jabatan_bidang_model->delete($id)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'refresh_filter()');
			/* INSERT LOG */
				$this->access_right->activity_logs('delete','Master Jabatan Bidang');
			/* END OF INSERT LOG */
        }
        echo json_encode($message);
    }
	function option_nama_jabatan(){
		echo json_encode(hgenerator::array_to_option($this->jabatan_struktural_model->options('--Semua--')));	
	}
	function option_nama_bidang(){
		echo json_encode(hgenerator::array_to_option($this->bidang_model->options('--Semua--')));	
	}
}
