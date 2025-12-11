<?php

class log_activity extends CI_Controller {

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
        $this->tools->getMenu('log_activity');

        $this->load->model('log_activity_model');

        $data['title'] = '<i class="icon-globe"></i> Log Activity';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
        $data['pegawai_source'] = base_url('pegawai/search_pegawai');
        $data['button_group'] = array(
            //anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('log_activity/add'))) );
        
        //$data['namakota_options'] = $this->kota_model->options_kota('--Semua--');
        //$data['namaprovinsi_options'] = $this->kota_model->options_provinsi('--Semua--');
        
		
        $this->load->view('template', $data));
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('log_activity_model');

        $table = new stdClass();
        $header[0] = array("IP Address", 1, 1, "Nama Pegawai", 1, 1, "Username", 1, 1, "Waktu Akses", 1, 1, "Aktifitas", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'log_activity_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function search_pegawai() {
        $this->load->model('master_pegawai_model');

        $query = $this->input->get('query');
        $query = str_replace("'","''",$query);
        $condition = array();
        $condition["LOWER(a.nik) || ' - ' || LOWER(a.nama)  LIKE " . " '%" . strtolower($query) . "%'"] = null;

        $data = array();
        $source = $this->master_pegawai_model->get_data($condition, true);

        foreach ($source->result() as $value) {
            $data[] = array(
                'nik' => $value->nik,
                'nama' => $value->nik . ' - ' . $value->nama,
                'kd_cabang' => $value->kd_cabang,
                'nama_cabang' => $value->nama_cabang,
                'kd_unit_kerja' => $value->kd_unit_kerja,
                'nama_unit_kerja' => $value->nama_unit_kerja,
                'kd_jabatan' => $value->kd_jabatan,
                'nama_jabatan' => $value->nama_jabatan,
                'kd_level' => $value->kd_level,
                'keterangan_level' => $value->keterangan_level
            );
        }

        echo json_encode($data);
    }


   /* public function add($id = '') {
        $this->load->model('log_activity_model');
        //$this->load->model('propinsi_model');

        //$data['propinsi_options'] = $this->propinsi_model->options();

        $title = 'Tambah Data Referensi Kota';
        $data['form_action'] = $this->class_name . '/proses';

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Referensi Kota';

            $db = $this->kota_model->get_by_id($id);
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
        $this->load->model('kota_model');

        $this->form_validation->set_rules('nama_kota', 'Nama Kota', 'required');
        $this->form_validation->set_rules('kd_propinsi', 'Nama Provinsi', 'required');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                //'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                'nama_kota' => $this->input->post('nama_kota'),
                'kd_propinsi' => $this->input->post('kd_propinsi')
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             

            if ($id == '') {
                if ($this->kota_model->create($data)) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
            } else {
                if ($this->kota_model->update($data, $id)) {
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                }
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }*/

    public function delete($id) {
        $this->load->model('log_activity_model');
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->log_activity_model->delete($id)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
        }
        echo json_encode($message);
    }

}
