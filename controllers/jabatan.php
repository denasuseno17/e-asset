<?php

/* 	author : Dena Agus Suseno 
  last edited : 13.12.03 - 16.59
 */

class jabatan extends CI_Controller {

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

        $this->load->model('jabatan_model');
        $this->load->model('referensi_jabatan_model');
        $this->load->model('kota_model');
        $this->load->model('pengguna_model');
    }

    public function index() {

        $data['title'] = '<i class="icon-globe"></i> Mapping Jabatan';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('jabatan/add')))
            );
        }

        $data['kode_options'] = $this->jabatan_model->options('--Semua--');
        $data['jenis_options'] = $this->pengguna_model->options_lokasi();
        $data['namakota_options'] = $this->kota_model->options('--Semua--');

        $data['load_option'] = base_url($this->class_name . '/load_option');

        $this->access_right->activity_logs('view', 'Master Jabatan');

        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Kode", 1, 1, "Nama", 1, 1, "Pengguna", 1, 1,
             "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'kd_jabatan' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'jabatan_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))) {

            $data['kota_options'] = $this->kota_model->options();
            $data['option_kelas'] = $this->jabatan_model->options_kelas();
            //$data['jenis_option'] = $this->referensi_jenis_cabang_model->options();
            //$data['jenis_options'] = $this->jabatan_model->options_kelas();
            $data['jenis_options'] = $this->pengguna_model->options_lokasi();
            $data['lokasi_source'] = base_url($this->class_name . '/search_lokasi');
            $title = 'Tambah Data Map Jabatan';
            $data['form_action'] = $this->class_name . '/proses';
            $data['jabatan_options'] = $this->referensi_jabatan_model->options_with_condition();
            
            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data Map Jabatan';

                $db = $this->jabatan_model->get_by_id($id);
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

    public function cek_redudance() {
        $id = $this->input->post('id');

        $nama = $this->input->post('nama_jabatan');


        $cond = array(
            'LOWER(a.nama_jabatan)' => trim(strtolower($nama)),
        );

        $data = $this->jabatan_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
            //print_debug($row->predikat_id);
            if ($row->kd_jabatan != $id) {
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

        if ($this->input->post('id') != $this->input->post('kd_jabatan'))
            $this->form_validation->set_rules('kd_jabatan', 'Kode Jabatan', 'required|callback_cekId');
        else
            $this->form_validation->set_rules('kd_jabatan', 'Kode Jabatan', 'required');
      $kd_jabatan = $this->input->post('kd_jabatan_induk');
      
      $nm_jabatan = $this->db->query("select nama_jabatan from hr_master_jabatan 
                                            where kd_jabatan='$kd_jabatan' ");  
      $nm_jabatan=$nm_jabatan->row()->nama_jabatan;   

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                'kd_jabatan' => $this->input->post('kd_jabatan'),
                'kd_jabatan_induk' => $this->input->post('kd_jabatan_induk'),
                'nama_jabatan' => $nm_jabatan,
                'kd_pengguna' => $this->input->post('kd_pengguna'),
                'is_active' => $this->input->post('status'),
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            if ($id == '') {
                if ($this->jabatan_model->create($data)) {
                    $this->access_right->activity_logs('add', 'Master Map Jabatan');
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                }
            } else {
                if ($this->jabatan_model->update($data, $id)) {
                    $this->access_right->activity_logs('edit', 'Master Map Jabatan');
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
                }
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete($id) {
        $this->access_right->otoritas('delete', true);
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->jabatan_model->delete($id)) {
            $this->access_right->activity_logs('delete', 'Master Jabatan');
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'refresh_filter()');
        }
        echo json_encode($message);
    }

    public function cekId($id) {
        $cek = $this->jabatan_model->get_data(array('a.kd_jabatan' => $id));
        if ($cek->num_rows() > 0) {
            $this->form_validation->set_message('cekId', 'Kode Jabatan <b>' . $id . '</b> sudah digunakan.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function search_lokasi() {
        $this->load->model('jabatan_model');

        $query = $this->input->get('query');
     
        $query = str_replace("'", "''", $query);

        $condition = array();
        $condition["(a.nama_jabatan  iLIKE " . " '%" . strtolower($query) . "%')"] = NULL;
        //$condition["LOWER(a.nik) || ' - ' || LOWER(a.nama)  LIKE " . " '%" . strtolower($query) . "%'"] = null;
            
        $data = array();
        $source = $this->jabatan_model->get_data($condition, true);

        foreach ($source->result() as $value) {
            $data[] = array(
                'kd_jabatan'        => $value->kd_jabatan,
                'nama_jabatan'      => $value->nama_jabatan

            );
        }

        echo json_encode($data);
    }

    function load_option() {
        echo json_encode(hgenerator::array_to_option($this->jabatan_model->options()));
    }

}
