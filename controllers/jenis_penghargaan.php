<?php

/* 	
 * author : Dena Agus Suseno
 * last edited : 15.12.03 - 11.09
 */

class jenis_penghargaan extends CI_Controller {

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

        $this->load->model('jenis_penghargaan_model');
    }

    public function index() {

        $data['title'] = '<i class="icon-tags"></i> Master Jenis Penghargaan';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
        $data['load_option'] = base_url($this->class_name . '/option_penghargaan');

        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('jenis_penghargaan/add')))
            );
        }

        $data['jenispeng_options'] = $this->jenis_penghargaan_model->options_filter('--Semua--');
        $data['kelpeng_options'] = $this->jenis_penghargaan_model->options_kelompok('--Semua--');

        $this->access_right->activity_logs('view', 'Master Jenis Penghargaan');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Penghargaan", 1, 1, "Masa Kerja<br />(Tahun)", 1, 1, "Kelompok Penghargaan", 1, 1, 'Faktor Pengali (Thd. gaji kotor)', 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'masa_kerja' => 'center', 'kd_penghargaan' => 'center', 'kelompok_penghargaan' => 'center', 'faktor_pengali' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = true;

        $table->model = 'jenis_penghargaan_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))) {

            $title = 'Tambah Data Jenis Penghargaan';
            $data['form_action'] = $this->class_name . '/proses';

            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data Jenis Penghargaan';

                $db = $this->jenis_penghargaan_model->get_by_id($id);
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

        if ($this->input->post('id') == '')
            $this->form_validation->set_rules('nama_penghargaan', 'Nama Penghargaan', 'required|callback_cekId');
        else
            $this->form_validation->set_rules('nama_penghargaan', 'Nama Penghargaan', 'required');

        $this->form_validation->set_rules('kelompok_penghargaan', 'Kelompok Penghargaan', 'required');
        $this->form_validation->set_rules('range_tahun', 'Masa Kerja', 'required');
        $this->form_validation->set_rules('faktor_pengali', 'Nilai Pengali (thd. gaji kotor)', 'required');


        if ($this->form_validation->run()) {
            $id = $this->input->post('id');
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $condition['nama_penghargaan ILIKE '] = $this->input->post('nama_penghargaan');
            $condition['kelompok_penghargaan'] = $this->input->post('kelompok_penghargaan');
            $condition['range_tahun'] = $this->input->post('range_tahun');

            if ($id != '')
                $condition['a.kd_penghargaan <> '] = $id;

            if (count($this->jenis_penghargaan_model->get_data($condition)->result()) == 0) {
                $data = array(
                    'nama_penghargaan' => $this->input->post('nama_penghargaan'),
                    'kelompok_penghargaan' => $this->input->post('kelompok_penghargaan'),
                    'range_tahun' => $this->input->post('range_tahun'),
                    'faktor_pengali' => $this->input->post('faktor_pengali')
                );

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->jenis_penghargaan_model->create($data)) {
                        $this->access_right->activity_logs('add', 'Master Jenis Penghargaan');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                    }
                } else {
                    if ($this->jenis_penghargaan_model->update($data, $id)) {
                        $this->access_right->activity_logs('edit', 'Master Jenis Penghargaan');
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
                    }
                }
            } else {
                $message = array(false, 'Terjadi Kesalahan', 'Data Jenis Penghargaan yang anda inputkan sudah ada di database', '');
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete($id) {
        $this->access_right->otoritas('delete', true);
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->jenis_penghargaan_model->delete($id)) {
            $this->access_right->activity_logs('delete', 'Master Jenis Penghargaan');
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'refresh_filter()');
        }
        echo json_encode($message);
    }

    public function cekId($id) {
        $cek = $this->jenis_penghargaan_model->get_data(array("lower(nama_penghargaan) = '" . strtolower($id) . "'" => null));
        if ($cek->num_rows() > 0) {
            $this->form_validation->set_message('cekId', 'Nama Penghargaan <b>' . $id . '</b> sudah digunakan.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    function option_penghargaan() {
        echo json_encode(hgenerator::array_to_option($this->jenis_penghargaan_model->options_filter()));
    }

}
