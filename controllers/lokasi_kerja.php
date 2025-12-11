<?php

/* 	author : Dena Agus Suseno 
  last edited : 13.12.03 - 16.59
 */

class lokasi_kerja extends CI_Controller {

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

        $this->load->model('lokasi_kerja_model');
        $this->load->model('cabang_model');
        $this->load->model('kota_model');
        $this->load->model('pengguna_model');
    }

    public function index() {

        $data['title'] = '<i class="icon-globe"></i> Master Cabang';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('lokasi_kerja/add')))
            );
        }

        $data['kode_options'] = $this->lokasi_kerja_model->options('--Semua--');
        $data['jenis_options'] = $this->pengguna_model->options_lokasi();
        $data['namakota_options'] = $this->kota_model->options('--Semua--');

        $data['load_option'] = base_url($this->class_name . '/load_option');

        $this->access_right->activity_logs('view', 'Master Area');

        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Kode", 1, 1, "Nama", 1, 1, "Pengguna", 1, 1,
            "Alamat", 1, 1, "No Telp", 1, 1,
            "Fax", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'kd_cabang' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'lokasi_kerja_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))) {

            $data['kota_options'] = $this->kota_model->options();
            $data['option_kelas'] = $this->lokasi_kerja_model->options_kelas();
            //$data['jenis_option'] = $this->referensi_jenis_cabang_model->options();
            //$data['jenis_options'] = $this->lokasi_kerja_model->options_kelas();
            $data['jenis_options'] = $this->pengguna_model->options_lokasi();
            $data['lokasi_source'] = base_url($this->class_name . '/search_lokasi');
            $title = 'Tambah Data Cabang';
            $data['form_action'] = $this->class_name . '/proses';
            $data['cabang_options'] = $this->cabang_model->options_cabang();
            
            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data Cabang';

                $db = $this->lokasi_kerja_model->get_by_id($id);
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

        $nama = $this->input->post('nama_cabang');


        $cond = array(
            'LOWER(a.nama_cabang)' => trim(strtolower($nama)),
        );

        $data = $this->lokasi_kerja_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
            //print_debug($row->predikat_id);
            if ($row->kd_cabang != $id) {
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

        if ($this->input->post('id') != $this->input->post('kd_cabang'))
            $this->form_validation->set_rules('kd_cabang', 'Kode Lokasi', 'required|callback_cekId');
        else
            $this->form_validation->set_rules('kd_cabang', 'Kode Lokasi', 'required');
      $kd_cabang = $this->input->post('kd_cabang_bjb');
      $nm_cabang = $this->db->query("select nama_cabang_bjb from hr_cabang 
                                            where kd_cabang_bjb='$kd_cabang' ");  
      $nm_cabang=$nm_cabang->row()->nama_cabang_bjb;   
       /// print_debug($this->input->post('kd_cabang_bjb'));

        //$this->form_validation->set_rules('nama_cabang', 'Nama Lokasi', 'required|callback_cek_redudance');
//        $this->form_validation->set_rules('kd_kota', 'Nama Kota', 'required');
//        $this->form_validation->set_rules('induk', 'Cabang Induk', 'required');
//        $this->form_validation->set_rules('no_tlp', 'Nomor Telepon', 'required');
//        # $this->form_validation->set_rules('jenis_cabang', 'Jenis Cabang', 'required');
//        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
//        $this->form_validation->set_rules('fax', 'Fax', 'required');
//        $this->form_validation->set_rules('npwp', 'NPWP', 'required');


        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');

            $data = array(
                'kd_cabang' => $this->input->post('kd_cabang'),
                'kd_cabang_induk' => $this->input->post('kd_cabang_bjb'),
                'nama_cabang' => $nm_cabang,
                'kd_pengguna' => $this->input->post('kd_pengguna')

            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            if ($id == '') {
                if ($this->lokasi_kerja_model->create($data)) {
                    $this->access_right->activity_logs('add', 'Master Area');
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                }
            } else {
                if ($this->lokasi_kerja_model->update($data, $id)) {
                    $this->access_right->activity_logs('edit', 'Master Area');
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
        if ($this->lokasi_kerja_model->delete($id)) {
            $this->access_right->activity_logs('delete', 'Master Area');
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'refresh_filter()');
        }
        echo json_encode($message);
    }

    public function cekId($id) {
        $cek = $this->lokasi_kerja_model->get_data(array('a.kd_cabang' => $id));
        if ($cek->num_rows() > 0) {
            $this->form_validation->set_message('cekId', 'Kode Lokasi <b>' . $id . '</b> sudah digunakan.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function search_lokasi() {
        $this->load->model('lokasi_kerja_model');

        $query = $this->input->get('query');
     
        $query = str_replace("'", "''", $query);

        $condition = array();
        $condition["(a.nama_cabang  iLIKE " . " '%" . strtolower($query) . "%')"] = NULL;
        //$condition["LOWER(a.nik) || ' - ' || LOWER(a.nama)  LIKE " . " '%" . strtolower($query) . "%'"] = null;
            
        $data = array();
        $source = $this->lokasi_kerja_model->get_data($condition, true);

        foreach ($source->result() as $value) {
            $data[] = array(
                'kd_cabang'        => $value->kd_cabang,
                'nama_cabang'      => $value->nama_cabang

            );
        }

        echo json_encode($data);
    }

    function load_option() {
        echo json_encode(hgenerator::array_to_option($this->lokasi_kerja_model->options()));
    }

}
