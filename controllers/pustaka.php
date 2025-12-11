<?php

/* 	author : Dena Agus Suseno 
  last edited : 15.12.03 - 02.11
 */

class pustaka extends CI_Controller {

    private $class_name;
    private $limit = 10;
    private $attachment_path;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
		
		/* Otoritas */
		$this->access_right->check();
		$this->access_right->otoritas('view', true);
        $this->attachment_path = FCPATH . 'file/dokumen/';
        $this->load->model('unit_kerja_model');
        $this->load->model('pustaka_model');
        $this->load->model('jenis_dokumen_model');
    }

    public function index() {
        $this->load->model('tools');
        $this->load->model('utility');
        $this->tools->getMenu('propinsi');
        
        $data['title'] = '<i class="icon-home"></i> Master Referensi arsip';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
		/* Otoritas Tombol tambah */
		if ($this->access_right->otoritas('add')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('arsip/add')))
			);
        }

        $data['options_unit_kerja'] = $this->unit_kerja_model->options();
        $data['options_jnsdok'] = $this->jenis_dokumen_model->options();
        
        $this->access_right->activity_logs('view','Master arsip');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('pustaka_model');
        
        $table = new stdClass();
        $header[0] = array("Kode arsip", 1, 1, "Nama arsip", 1, 1, "Unit Kerja", 1, 1, "Tanggal", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'is_active' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        
        //$table->id = "table_arsip";
        $datasource = base_url('arsip/detail');
        $table->model = 'pustaka_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);
        
        echo json_encode($data);
    }
        
        

        
    public function publish($id, $status = 'P') {
        $status_message = '';
        if ($status == 'P') {
            $data = array(
                'status' => 'P',
                'add_by' => $this->session->userdata('nik_session'),
                'add_tgl' => date('Y-m-d')
            );
            $data['status'] = 'P';
            $status_message = 'publish';
        } else {
            $data = array(
                'status' => 'U',
                'add_by' => $this->session->userdata('nik_session'),
                'add_tgl' => date('Y-m-d')
            );
            $data['status'] = 'U';
            $status_message = 'unpublish';
        }
        if ($this->pustaka_model->update($data, $id)) {
            $message = array(true, 'Proses Berhasil', 'Proses ' . $status_message . ' berhasil.', '#tbl_rekrutment');
        } else {
            $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        }
        echo json_encode($message);
    }



    public function add($id = '') {
        
		
	 if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))){
		$title = 'Tambah Data arsip';
        $data['form_action'] = $this->class_name . '/proses';

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data arsip';

            $db = $this->pustaka_model->get_by_id($id);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        }

        $data['title'] = '<i class="icon-edit"></i> ' . $title;
        $data['unit_options'] = $this->unit_kerja_model->options();
        $data['jenisdok_options'] = $this->jenis_dokumen_model->options();
        
        if ($id != '') {
        $this->load->view($this->class_name . '/form_edit', $data); 
        }else{
        $this->load->view($this->class_name . '/form', $data);             
        }
         } else {
            $this->access_right->redirect();
 
        }
    }

    public function edit($id) {
		$this->access_right->otoritas('edit', true);
        $this->add($id);
    }

    public function cektypedok($id) {

        $file_element_name = 'file_dokumen';


        // print_debug($file_element_name);
        if (!empty($_FILES[$file_element_name]["name"])) {
            //return TRUE; //Mengecek Lanscape atau Portrait
            $image_info = getimagesize($_FILES[$file_element_name]["tmp_name"]);
            $image_width = $image_info[0];
            $image_height = $image_info[1];


            //return TRUE; //Mengecek type file foto
            $tipe_file = $_FILES[$file_element_name]["type"];
            $ext = array('image/gif', 'image/jpg', 'image/jpeg', 'image/png');
            if (!in_array($tipe_file, $ext)) {
                $this->form_validation->set_message('cektypedok', 'File Dokumen diupload harus bertipe *.gif, *.jpg, *.jpeg, atau *.png');
                return FALSE;
            }
        }
    }

    public function proses() {
        if ($this->input->post('persekot') <> '') {
            $status = 'P';
        } else {
            $status = 'U';
        }
        
        //print_Debug($status);
        $rules_kode = 'required';
        if ($this->input->post('id') != $this->input->post('txtkd_arsip'))
            $rules_kode = 'required|callback_cekId';
        
        $rules_nama = 'required';
        $kode = $this->input->post('txtkd_arsip');
        $id      = $this->input->post('id');
        $insert_id = $kode;
            //$rules_nama = 'required|callback_cek_nama_unit';
        
        $this->form_validation->set_rules('txtkd_arsip', 'Kode arsip', 'required');
        $this->form_validation->set_rules('nama_arsip', 'Nama arsip', 'required');
        $this->form_validation->set_rules('kd_unit_kerja', 'Unit Kerja', 'required');
        $this->form_validation->set_rules('jenis_dok', 'Jenis Dokumen', 'required');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        //$this->form_validation->set_rules('file_dok', 'Dokumen', 'required');
        if ($this->form_validation->run()) {
            
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id      = $this->input->post('id');
             
                $data = array(
                    'kd_arsip' => $this->input->post('txtkd_arsip'),
                    'nama_arsip' => $this->input->post('nama_arsip'),
                    'kd_unit_kerja' => $this->input->post('kd_unit_kerja'),
                    'id_jenis_dok' => $this->input->post('jenis_dok'),
                    'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                    'status' => $status,
                    'add_by' => $this->session->userdata('nik_session'),
                    'add_tgl' => date('Y-m-d')
                );

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->pustaka_model->create($data)) {
    					$this->access_right->activity_logs('add','Master Referensi arsip');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
    					/* INSERT LOG */
    					$this->access_right->activity_logs('add','Master arsip');
    					/* END OF INSERT LOG */
                    }
                } else {
                    if ($this->pustaka_model->update($data, $id)) {
    					$this->access_right->activity_logs('edit','Master Referensi arsip');
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
    					/* INSERT LOG */
    					$this->access_right->activity_logs('edit','Master arsip');
    					/* END OF INSERT LOG */
                    }
                }
        




        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }

            // Proses upload foto
            $file_element_name = 'dokumen';
                        # Mengupload file foto
            $this->upload_file('file_dok', $insert_id);
            
        echo json_encode($message);
    }


     /*
     * METHOD UNTUK UPLOAD FILE
     * ------------------------
     * Memindahkan script untuk mengupload file yang sudah ada menjadi sebuah method supaya
     * bisa digunakan untuk mengupload file yang lainnya yang serupa.
     *
     * Edited by : Dena Agus Suseno  Dec, 17 2014
     *
     * @param  : type_file : foto, file_ktp, file_npwp, file_jamsostek
     *           nik       : NIK pegawai yang akan akan di upload file-nya.
     * @return : boolean;
     */

    public function upload_file($type_file, $kd_arsip) {
        $file_location = '';
//print_debug($kd_arsip);
        switch ($type_file) {
            case 'file_dok':
                $file_location = $this->attachment_path;
                break;
            
        }



        if (!empty($_FILES[$type_file]["name"]) && !empty($kd_arsip)) {
            $attachment_path = $file_location;
            
            $config['upload_path'] = $attachment_path;
            $config['allowed_types'] = 'doc|docx|zip|rar|pdf|jpg|jpeg|png|gif';
            $config['file_name'] = $type_file . '-' . $kd_arsip. date('YmdHis') . '-' . rand(0, 9);
            
            $this->load->library('upload');
            $this->upload->initialize($config);
//print_debug($type_file);
            if ($this->upload->do_upload($type_file)) {
                
                $data_upload = $this->upload->data();

                /* PATH */
                $source = $attachment_path . $data_upload['file_name'];

                // Permission Configuration
                chmod($source, 0777);

                # Cek field dari tabel hr_pegawai_detail yang akan diupdate berdasarkan type_file
                
                switch ($type_file) {
                    case 'file_dok':
                        $data_save = array(
                            'dokumen' => $data_upload['file_name']
                        );
                        break;
                    
                }

                $arsip_data = $this->pustaka_model->get_by_id_upload($kd_arsip);
                $arsip = $arsip_data->row();
                //print_debug($kd_arsip);
                $file_path = $attachment_path . $arsip->dokumen;
                
                
                switch ($type_file) {
                    case 'file_dok':
                        if (file_exists($file_path) && !empty($arsip->dokumen)) {
                            unlink($file_path);
                        }
                        break;
                    

                }

     
                
                $this->pustaka_model->save_foto($data_save, array('kd_arsip' => $kd_arsip));

                $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
            }

            @unlink($_FILES[$type_file]);
        }
    }

    public function delete($id) {
	 $this->access_right->otoritas('delete', true);
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->pustaka_model->delete($id)) {
			$this->access_right->activity_logs('delete','Master Referensi arsip');
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'refresh_filter()');
			/* INSERT LOG */
					$this->access_right->activity_logs('delete','Master arsip');
			/* END OF INSERT LOG */
        }
        echo json_encode($message);
    }

    public function cekId($id) {
        
        $cek = $this->pustaka_model->get_data(array('kd_arsip' => $id));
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

    public function get_code() {
        $kode = 2; // $this->input->post('kode');
       
        
        if (!empty($kode)) {
            $thn = date('Y');
            $bln = date('m');
            //$thn = substr($thn,2,2);

        if($bln=='1'){
            $bln='I';
        }else if($bln=='2'){
             $bln='II';
        }else if($bln=='3'){
             $bln='III';
        }else if($bln=='4'){
             $bln='IV';
        }else if($bln=='5'){
             $bln='V';
        }else if($bln=='6'){
             $bln='VI';
        }else if($bln=='7'){
             $bln='VII';
        }else if($bln=='8'){
             $bln='VII';
        }else if($bln=='9'){
             $bln='IX';
        }else if($bln=='10'){
             $bln='X';
        }else if($bln=='11'){
             $bln='XI';
        }else if($bln=='12'){
             $bln='XII';
        }

            $prefix_npp= $thn;
             //print_Debug($prefix_npp);
            
       
        
            $npp = $this->pustaka_model->get_generate($prefix_npp);
        } else {
            $npp = '';
        }

        echo $npp;
        //echo json_encode($npp);
    }


   

		 
	function option_jnsdok(){
        $this->load->model('jenis_dokumen_model');
		echo json_encode(hgenerator::array_to_option($this->jenis_dokumen_model->options()));	
	}
	function option_nama_unit(){
        $this->load->model('unit_kerja_model');
		echo json_encode(hgenerator::array_to_option($this->unit_kerja_model->options_nama()));	
	}


   public function foto($nik, $status) {
    //print_debug($nik);
        $data_arsip = $this->pustaka_model->get_by_id_detail($nik)->row();

        switch ($status) {
            case 'dokumen':
                $data['foto'] = $data_arsip->dokumen;
                break;
            
        }

        $data['status'] = $status;

        $this->load->view('master_pegawai_view/foto', $data);
    }    

    public function detail($id = '') {
        //print_debug($id);
        if (empty($id))
            $id = $this->input->post('id');

        $kode = $id;
        $data['kode'] = $id;
        if (empty($id)) {
            $judul = 'Tambah';
        } else {
            $db = $this->pustaka_model->get_by_id_detail($kode);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
                $data['detail'] = $this->pustaka_model->get_detail_view($row->id_arsip);
            }
        }
        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';

        $data['page'] = $this->class_name . '/tampil_detail';
        $this->load->view($this->class_name . '/tampil_detail', $data);
    }
    
}
