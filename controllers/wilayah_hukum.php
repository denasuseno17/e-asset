<?php

/* 	author : Dena Agus Suseno 
  last edited : 18.12.03 - 18.14
 */

class wilayah_hukum extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
        
        $this->load->model('wilayah_hukum_model');
    }

    public function index() {
        $this->load->model('tools');
        $this->load->model('utility');
        //$this->tools->getMenu('kota');


        $data['title'] = '<i class="icon-user"></i> Master Referensi Wilayah Hukum';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['button_group'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('wilayah_hukum/add')))
        );
        $this->access_right->activity_logs('view', 'Master Referensi Wilayah Hukum');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Wilayah Hukum", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'nama_wilkum' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'wilayah_hukum_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {

        $title = 'Tambah Data Referensi Wilayah Hukum';
        $data['form_action'] = $this->class_name . '/proses';

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Referensi Wilayah Hukum';

            $db = $this->wilayah_hukum_model->get_by_id($id);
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

    public function cek_redudance() {
        $id = $this->input->post('id');
       
        $nama = $this->input->post('nama_wilkum');
    
         $cond = array(
            'lower(nama_wilkum)' => trim(strtolower($nama)),
            
        );
 
        $data = $this->wilayah_hukum_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
             //print_debug($row->predikat_id);
            if ($row->wilkum_id != $id) {
                $this->form_validation->set_message('cek_redudance', '%s sudah ada.');
                return FALSE;
            } else {
                return TRUE;
            }
        } else {
            return TRUE;
        }
    }

    public function proses() {

        $this->form_validation->set_rules('nama_wilkum', 'Wilayah Hukum', 'required|callback_cek_redudance');
       // $this->form_validation->set_rules('st_tunjangan_kesehatan', 'Status Tunjangan Kesehatan', 'required');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                'nama_wilkum' => $this->input->post('nama_wilkum'),
                //'st_tunjangan_kesehatan' => $this->input->post('st_tunjangan_kesehatan'),
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            if ($id == '') {
                if ($this->wilayah_hukum_model->create($data)) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
            } else {
                if ($this->wilayah_hukum_model->update($data, $id)) {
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
        if ($this->wilayah_hukum_model->delete($id)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
        }
        echo json_encode($message);
    }

}
