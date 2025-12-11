<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 16.12
 */

class jenis_kepegawaian extends CI_Controller {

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

        $this->load->model('jenis_pegawai_model');

        $data['title'] = '<i class="icon-flag"></i> Master Jenis Kepegawaian';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['button_group'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('jenis_kepegawaian/add')))
        );
        $this->access_right->activity_logs('view', 'Master Jenis Kepegawaian');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('jenis_pegawai_model');

        $table = new stdClass();
        $header[0] = array("Kode", 1, 1, "Jenis Kepegawaian", 1, 1, "Status", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('kode_jenis_kepegawaian' => 'center', 'status' => 'center', 'aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'jenis_pegawai_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        $this->load->model('jenis_pegawai_model');

        $title = 'Tambah Data Jenis Kepegawaian';
        $data['form_action'] = $this->class_name . '/proses';

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Jenis Kepegawaian';

            $db = $this->jenis_pegawai_model->get_by_id($id);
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
        $this->load->model('jenis_pegawai_model');

        $this->form_validation->set_rules('kode_jenis_kepegawaian', 'Kode', 'required|callback_cek_redudance');
        $this->form_validation->set_rules('jenis_kepegawaian', 'Jenis Kepegawaian', 'required|callback_cek_redudance2');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                //'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                'kode_jenis_kepegawaian' => $this->input->post('kode_jenis_kepegawaian'),
                'jenis_kepegawaian' => $this->input->post('jenis_kepegawaian'),
                'is_active' => $this->input->post('status'),
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            if ($id == '') {
                if ($this->jenis_pegawai_model->create($data)) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
            } else {
                if ($this->jenis_pegawai_model->update($data, $id)) {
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

        $jenis_kepegawaian = $this->input->post('jenis_kepegawaian');
        //print_Debug($jenis_kepegawaian);
         $cond = array(
            'LOWER(jenis_kepegawaian)' => trim(strtolower($jenis_kepegawaian)),
            
        );
 

 
        $data = $this->jenis_pegawai_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
             //print_debug($row->predikat_id);
            if ($row->id_jenis_peg != $id) {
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
        $kode_jenis_kepegawaian = $this->input->post('kode_jenis_kepegawaian');
        $jenis_kepegawaian = $this->input->post('jenis_kepegawaian');
 
         $cond = array(
            'kode_jenis_kepegawaian' => $kode_jenis_kepegawaian,
            
        );
 

 
        $data = $this->jenis_pegawai_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
             //print_debug($row->predikat_id);
            if ($row->id_jenis_peg != $id) {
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
        $this->load->model('jenis_pegawai_model');
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->jenis_pegawai_model->delete($id)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
        }
        echo json_encode($message);
    }

}
