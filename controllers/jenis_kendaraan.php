<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 16.12
 */

class jenis_kendaraan extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
    }

    public function index() {
        $this->load->model('tools');
        $this->load->model('utility');
        //$this->tools->getMenu('jabatan_bidang');

        $this->load->model('jenis_kendaraan_model');

        $data['title'] = '<i class="icon-flag"></i> Master Jenis Kendaraan';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['button_group'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('jenis_kendaraan/add')))
        );
        $this->access_right->activity_logs('view', 'Master Jenis Kendaraan');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('jenis_kendaraan_model');

        $table = new stdClass();
        $header[0] = array( "Jenis Kendaraan", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('kode_jenis_asset' => 'center', 'status' => 'center', 'aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'jenis_kendaraan_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        $this->load->model('jenis_kendaraan_model');

        $title = 'Tambah Data Jenis Kendaraan';
        $data['form_action'] = $this->class_name . '/proses';
        $data['nopol_options'] = $this->jenis_kendaraan_model->options();
        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Jenis Kendaraan';

            $db = $this->jenis_kendaraan_model->get_by_id($id);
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
        $this->load->model('jenis_kendaraan_model');

        //$this->form_validation->set_rules('jenis_kendaraan', 'Kode', 'required|callback_cek_redudance');
        $this->form_validation->set_rules('nama_jenis', 'Jenis Kendaraan', 'required|callback_cek_redudance2');
       

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                //'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                'nama_jenis' => $this->input->post('nama_jenis'),
                
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            if ($id == '') {
                if ($this->jenis_kendaraan_model->create($data)) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
            } else {
                if ($this->jenis_kendaraan_model->update($data, $id)) {
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                }
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function cek_redudance2() {
        $id = $this->input->post('id');

        $nama_jenis = $this->input->post('nama_jenis');
        //print_Debug($nama_jenis);
         $cond = array(
            'LOWER(nama_jenis)' => trim(strtolower($nama_jenis)),
            
        );
 

 
        $data = $this->jenis_kendaraan_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
             //print_debug($row->predikat_id);
            if ($row->id_jenis_asset != $id) {
                $this->form_validation->set_message('cek_redudance2', '%s sudah ada.');
                return FALSE;
            } else {
                return TRUE;
            }
        } else {
            return TRUE;
        }
    }

    public function cek_redudance() {
        $id = $this->input->post('id');
        // print_debug($id);
        $kode_jenis_asset = $this->input->post('jenis_kendaraan');
        $nama_jenis = $this->input->post('nama_jenis');
 
         $cond = array(
            'jenis_kendaraan' => $kode_jenis_asset,
            
        );
 

 
        $data = $this->jenis_kendaraan_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
             //print_debug($row->predikat_id);
            if ($row->jenis != $id) {
                $this->form_validation->set_message('cek_redudance', '%s sudah ada.');
                return FALSE;
            } else {
                return TRUE;
            }
        } else {
            return TRUE;
        }
    }

    public function delete($id) {
        $this->load->model('jenis_kendaraan_model');
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->jenis_kendaraan_model->delete($id)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
        }
        echo json_encode($message);
    }

}
