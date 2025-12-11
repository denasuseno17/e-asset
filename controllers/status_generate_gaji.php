<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 16.12
 */

class status_generate_gaji extends CI_Controller {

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

        $this->load->model('status_generate_gaji_model');
        $this->load->model('pengguna_model');
        
        $data['title'] = '<i class="icon-flag"></i> Status Generate Gaji';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
        $data['lokasikerja_options'] = $this->pengguna_model->options_pengguna('--Semua--');
        $data['button_group'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('status_kepegawaian/add')))
        );
        $this->access_right->activity_logs('view', 'Status Generate Tagihan');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('status_generate_gaji_model');

        $table = new stdClass();
        $header[0] = array("Pengguna", 1, 1, "Periode Bulan", 1, 1, "Periode Tahun", 1, 1, "Jenis Pegawai", 1, 1, "Status", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('periode_bulan' => 'center','periode_tahun' => 'center','jenis_kepegawaian' => 'center', 'status' => 'center', 'aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'status_generate_gaji_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        $this->load->model('status_generate_gaji_model');

        $title = 'Tambah Data Status Kepegawaian';
        $data['form_action'] = $this->class_name . '/proses';

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Status Kepegawaian';

            $db = $this->status_generate_gaji_model->get_by_id($id);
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
        $this->load->model('status_generate_gaji_model');

        $this->form_validation->set_rules('kode_status_kepegawaian', 'Kode', 'required|callback_cek_redudance');
        $this->form_validation->set_rules('status_kepegawaian', 'Status Kepegawaian', 'required|callback_cek_redudance2');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                //'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                'kode_status_kepegawaian' => $this->input->post('kode_status_kepegawaian'),
                'status_kepegawaian' => $this->input->post('status_kepegawaian'),
                'is_active' => $this->input->post('status'),
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            if ($id == '') {
                if ($this->status_generate_gaji_model->create($data)) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
            } else {
                if ($this->status_generate_gaji_model->update($data, $id)) {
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

        $status_kepegawaian = $this->input->post('status_kepegawaian');
        //print_Debug($status_kepegawaian);
         $cond = array(
            'LOWER(status_kepegawaian)' => trim(strtolower($status_kepegawaian)),
            
        );
 

 
        $data = $this->status_generate_gaji_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
             //print_debug($row->predikat_id);
            if ($row->id_generate_gaji != $id) {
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
        $kode_status_kepegawaian = $this->input->post('kode_status_kepegawaian');
        $status_kepegawaian = $this->input->post('status_kepegawaian');
 
         $cond = array(
            'kode_status_kepegawaian' => $kode_status_kepegawaian,
            
        );
 

 
        $data = $this->status_generate_gaji_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
             //print_debug($row->predikat_id);
            if ($row->id_generate_gaji != $id) {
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
        $this->load->model('status_generate_gaji_model');
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->status_generate_gaji_model->delete($id)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
        }
        echo json_encode($message);
    }

}
