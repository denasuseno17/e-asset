<?php

/* 	author : Dena Agus Suseno 
 */

class pengguna extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);
		/* Otoritas */
		$this->access_right->check();
		$this->access_right->otoritas('view', true);

        // Global Model
        $this->load->model($this->class_name . '_model');


		// Protection 
        hprotection::login();
        $this->attachment_path = FCPATH . 'file/pengguna/';
    }

    public function index() {
        $this->load->model('tools');
        $this->load->model('utility');
        $this->tools->getMenu('propinsi');

        $this->load->model('pengguna_model');

        $data['title'] = '<i class="icon-globe"></i> Master Pengguna';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
		$data['load_option_pengguna'] = base_url($this->class_name.'/option_pengguna');	
		/* Otoritas Tombol tambah */
		if ($this->access_right->otoritas('add')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('pengguna/add')))
			);
        }
		/*-----------------------*/
        $data['namapengguna_options'] = $this->pengguna_model->options_pengguna('--Semua--');
		/* INSERT LOG */
		$this->access_right->activity_logs('view','Master Pengguna');
        /* END OF INSERT LOG */
		$this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('pengguna_model');

        $table = new stdClass();
        $header[0] = array("Nama Pengguna", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = 'mytable';
        $table->model = 'pengguna_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }


    public function detail($id = '') {
        //print_debug($id);
        if (empty($id))
            $id = $this->input->post('id');
        $data['id'] = str_replace('-', ' ', $id);
        $kode_nik = str_replace(' ', '-', $id);
        $kode = str_replace(' ', '-', $id);
        $data['kode'] = $kode;
        if (empty($id)) {
            $judul = 'Tambah';
        } else {
            $db = $this->pengguna_model->get_by_id_detail($kode);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
                $data['detail'] = $this->pengguna_model->get_detail_view($row->kd_pengguna);
            }
        }
        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';

        $data['page'] = $this->class_name . '/tampil_detail';
        $this->load->view($this->class_name . '/tampil_detail', $data);
    }

//    public function load() {
//
//        $this->load->model('pengguna_model');
//        $data['pengguna_group'] = $this->pengguna_model->get_data();
//        $data['pengguna'] = $this->pengguna_model->parsing_data();
//        $this->load->view($this->class_name . '/index', $data);
//    }


    public function add($id = '') {
	 if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))){
        $this->load->model('pengguna_model');

        $title = 'Tambah Data Pengguna';
        $data['form_action'] = $this->class_name . '/proses';
		$data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Pengguna';

            $db = $this->pengguna_model->get_by_id($id);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        }

        $data['pengguna_options'] = $this->pengguna_model->options_lokasi();
        $data['jenis_dokumen'] = hgenerator::opsi_dokumen_pengguna();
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
        $this->load->model('pengguna_model');

        $this->form_validation->set_rules('nama_pengguna', 'Nama Pengguna', 'required');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id     = $this->input->post('id');

            $condition["a.nama_pengguna ILIKE '".$this->input->post('nama_pengguna')."'"] = NULL;

            if($id != '')
                $condition['a.kd_pengguna <> '] = $id;
            $this->form_validation->set_rules('status', 'Status', 'required');

            if(count($this->pengguna_model->get_data($condition)->result()) == 0)
            {                
                $data   = array(
                    'tanggal_kontrak' => hgenerator::switch_tanggal($this->input->post('tanggal_kontrak')),
                    'tanggal_akhir' => hgenerator::switch_tanggal($this->input->post('tanggal_akhir')),
                    'nama_pengguna' => $this->input->post('nama_pengguna'),
                    'no_dokumen' => $this->input->post('no_dokumen'),
                    'jenis_dokumen' => $this->input->post('jenis_dokumen'),
                    'nama_dokumen' => $this->input->post('nama_dokumen'),
                    'keterangan' => $this->input->post('keterangan'),
                    'is_active' => $this->input->post('status')
                );




            $file_element_name = 'attachment';
            if (!empty($_FILES[$file_element_name]["name"])) {
                $attachment_path = $this->attachment_path;
                $config['upload_path'] = $attachment_path;
                $config['allowed_types'] = 'gif|jpg|jpeg|png|pdf|doc|docx|ppt|pptx|txt|xls|xlsx';
                $config['file_name'] = 'attachment-' . date('YmdHis');

                $this->load->library('upload');
                $this->upload->initialize($config);

                if ($this->upload->do_upload($file_element_name)) {
                    //$this->delete_attachment($insert_id, $attachment_path);

                    $data_upload = $this->upload->data();
                    $data['dokumen_pendukung'] = $data_upload['file_name'];

//                    $this->mutasi_jabatan_model->simpan_attachment($data_save, $insert_id);
                }

                @unlink($_FILES[$file_element_name]);
            }


                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->pengguna_model->create($data)) {
    					/* INSERT LOG */
    					$this->access_right->activity_logs('add','Master Referensi Pengguna');
    					/* END OF INSERT LOG */
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                    }
                } else {
                    if ($this->pengguna_model->update($data, $id)) {
    					/* INSERT LOG */
    					$this->access_right->activity_logs('edit','Master Referensi Pengguna');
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
        if ($this->pengguna_model->delete($id)) {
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
