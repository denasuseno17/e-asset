<?php


class list_pegawai_login extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection for user access right, it took in construct
        hprotection::login();
       // $this->access_right->check();
       // $this->access_right->otoritas('view', true);
		
		// Global Model, digunakan untuk mengglobalkan pemanggilan file model, biar lebih fleksibel,
		// tidak harus dipanggil di tiap fuction file modelnya.
        $this->load->model($this->class_name . '_model');
    }
	// function yang secara default di baca CI saat ngerunning URL di localhost
	// jadi ini manggil file index.php di folder views
    public function index() {
		//echo ($is_sdm);
        $data['title'] = '<i class="icon-globe"></i> List Pegawai yang Telah Login';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

	// ini untuk button tambah data yang ada di tampilan dan menggunakan otoritas hak akses
		$data['button_group'] = array();
		if ($this->access_right->otoritas('delete')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Hapus Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('list_pegawai_login/delete')))
			);
		}
		 $data['last_login'] = date('d-m-Y');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
		//ini untuk bikin header di tabel
        $header[0] = array("NIK", 1, 1,"Nama", 1, 1,"Tanggal Login", 1, 1,"Kantor", 1, 1, "Unit Kerja", 1, 1,"Jabatan", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'nama' => 'center', 'last_login' => 'center', 'nama_cabang' => 'center', 'nama_unit_kerja' => 'center', 'nama_jabatan' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'list_pegawai_login_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

     /*public function add($id = '') {
        $this->load->model('log_activity_model');
       // $this->load->model('propinsi_model');

       // $data['propinsi_options'] = $this->propinsi_model->options();

        $title = 'Tambah Data Referensi Jenis Kompetensi';
        $data['form_action'] = $this->class_name . '/proses';

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Referensi Jenis Kompetensi';

            $db = $this->referensi_jenis_kompetensi_model->get_by_id($id);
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
    }  */

    //public function proses() {
	// buat hak akses di proses karena proses add & edit mengacu ke sini 
	// if ($this->access_right->otoritas('add')) {
     //   $this->load->model('log_activity_model'); }

        //$this->form_validation->set_rules('nama_jenis', 'Nama Jenis', 'required');
      //  $this->form_validation->set_rules('kd_propinsi', 'Nama Provinsi', 'required');

       /* if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                //'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                'nama_jenis' => $this->input->post('nama_jenis'),
                //'kd_propinsi' => $this->input->post('kd_propinsi')
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             

            if ($id == '') {
                if ($this->referensi_jenis_kompetensi_model->create($data)) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
            } else {
                if ($this->referensi_jenis_kompetensi_model->update($data, $id)) {
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                }
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
		}
		else 
		{
			$this->access_right->redirect();
		}
    } */

    public function delete($id) {
		if ($this->access_right->otoritas('delete')) {
			$this->load->model('list_pegawai_login_model');
			$message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
			if ($this->log_activity_model->delete($id)) {
				$message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
			}
			echo json_encode($message);
		}
    }
	// jangan lupa di function proses ama delete di kasih otoritas juga
}
