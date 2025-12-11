<?php 
/* 	author : Dena Agus Suseno 
	last edited : 15.12.03 - 01.03
*/ 

class Jabatan_struktural extends CI_Controller {

	private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
		
		$this->load->model('jabatan_struktural_model');
    }

    public function index() {
        $this->load->model('tools');
        $this->load->model('utility');        
        //$this->tools->getMenu('jabatan_bidang');

        $data['title'] = '<i class="icon-tags"></i> Master Jabatan Struktural';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
       
        $data['button_group'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('jabatan_struktural/add')))
        );

        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Kode Jabatan", 1, 1, "Nama Jabatan", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
		$table->numbering = false;

        $table->model = 'jabatan_struktural_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

	 public function add($id = '') {
		//$this->load->model('kota_model');
		//$data['kota_options'] = $this->kota_model->options();

        $title = 'Tambah Data Jabatan Struktural';
        $data['form_action'] = $this->class_name . '/proses';

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Jabatan Struktural';

            $db = $this->jabatan_struktural_model->get_by_id($id);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        }

        $data['title'] = '<i class="icon-edit"></i> ' . $title;

        $this->load->view($this->class_name . '/form', $data);
    }

    public function edit($id) {
        $this->add($id);
    }

    public function proses() {
		
		if ($this->input->post('id') != $this->input->post('kd_jabatan'))
        	$this->form_validation->set_rules('kd_jabatan', 'Kode Jabatan', 'required|callback_cekId');
		else 
			$this->form_validation->set_rules('kd_jabatan', 'Kode Jabatan', 'required');
			
		$this->form_validation->set_rules('nama_jabatan', 'Nama Jabatan', 'required');
        //$this->form_validation->set_rules('kd_kota', 'Nama Kota', 'required');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                //'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                'kd_jabatan' => $this->input->post('kd_jabatan'),
				'nama_jabatan' => $this->input->post('nama_jabatan')
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            if ($id == '') {
                if ($this->jabatan_struktural_model->create($data)) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
            } else {
                if ($this->jabatan_struktural_model->update($data, $id)) {
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                }
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete($id) {
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->jabatan_struktural_model->delete($id)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
        }
        echo json_encode($message);
    }
	
	public function cekId($id) {
		$cek = $this->jabatan_struktural_model->get_data(array('kd_jabatan' => $id));
		if ($cek->num_rows() > 0)
		{
			$this->form_validation->set_message('cekId', 'Kode Jabatan <b>' . $id . '</b> sudah digunakan.');
			return FALSE;
		}
		else
		{
			return TRUE;
		}

    }
}
