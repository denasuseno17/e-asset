<?php

/**
 * Description of shift_pegawai
 *
 * @author Dena Agus Suseno
 */
class shift_pegawai extends CI_Controller {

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

        $this->is_sdm      = $this->access_right->get_role('data') == '1' ? false : true;
        $this->nik_session = $this->session->userdata('nik_session');

        // Global Model
        $this->load->model($this->class_name . '_model');
    }

    public function index() {
        $this->load->model('lokasi_kerja_model');
        $this->load->model('unit_kerja_model');
        $this->load->model('jabatan_model');
        $this->load->model('referensi_shift_model');
        $this->load->model('pengguna_model');

        $data['title']          = '<i class="icon-time"></i> Shift Pegawai';
        $data['page']           = $this->class_name . '/index';
        $data['data_source']    = base_url($this->class_name . '/load');
        $data['pegawai_source'] = base_url('pegawai/search_pegawai');        
        $data['is_sdm']         = $this->is_sdm;
        $data['button_group']   = array();

        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form(this.id)', 'data-source' => base_url($this->class_name . '/add')))
            );
        }

        $base_url        = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';

        if ($this->access_right->otoritas('print')) {
            $data['print_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/doc_pdf.png" />', array('id' => 'button-print-pdf', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak PDF', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/pdf')),
                anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
            );

            $data['dropdown_print_options'] = array(
                '' => array('title' => '--Pilih Cetak Laporan--', 'icon' => ''),
                $base_url . '/pdf' => array('title' => 'Cetak PDF', 'icon' => $base_url_images . '/doc_pdf.png'),
                $base_url . '/excel' => array('title' => 'Cetak Excel', 'icon' => $base_url_images . '/doc_excel.png')
            );
        }


        
        $data['cabang_source'] = base_url('pegawai/get_cabang');
        $data['jabatan_source'] = base_url('pegawai/get_jabatan');
        $data['lokasikerja_options'] = $this->pengguna_model->options_pengguna('--Semua--');
        $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Semua--');
  
        $data['shift_options']       = $this->referensi_shift_model->options('--Semua Shift--');
        
        
        $data['range1']              = ''; //date('d-m-Y');
        $data['range2']              = ''; //date('d-m-Y');
        $this->access_right->activity_logs('view', 'Shift Pegawai');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Unit Kerja", 1, 1, "Tanggal", 1, 1, "Shift", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'tanggal' => 'center', 'aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;
        $table->kolom = 8;

        $table->model = $this->class_name . '_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add() {
        if ($this->access_right->otoritas('add', true)) {
            $this->load->model('referensi_shift_model');

            $data['button_group'] = array(
                //anchor(null, '<i class="icon-plus"></i> Tambah Data Pegawai', array('id' => 'button-add-pegawai', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-modal-pegawai\')', 'data-source' => base_url($this->class_name . '/filter_pegawai'))),
                anchor(null, '<i class="icon-plus"></i> Tambah Data Pegawai', array('id' => 'button-add-pegawai', 'class' => 'btn yellow', 'onclick' => 'tambah_data(this.id)')),
                anchor(null, '<i class="icon-undo"></i> Reset Daftar Pegawai', array('id' => 'button-add-pegawai', 'class' => 'btn', 'onclick' => 'reset_pegawai_dipilih()'))
            );

            $title = 'Tambah Data';
            $data['form_action'] = $this->class_name . '/proses_add';
            $data['title'] = '<i class="icon-edit"></i> ' . $title;
            $data['shift_options'] = $this->referensi_shift_model->options();

            $this->load->view($this->class_name . '/form', $data);
        }
    }

    public function edit($id) {
        if ($this->access_right->otoritas('edit', true)) {
            $this->load->model('referensi_shift_model');

            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-pegawai', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-modal-pegawai\')', 'data-source' => base_url($this->class_name . '/filter_pegawai')))
            );

            $title = 'Edit Data';
            $data['form_action'] = $this->class_name . '/proses_edit';
            $data['title'] = '<i class="icon-edit"></i> ' . $title;
            $data['shift_options'] = $this->referensi_shift_model->options();

            $data['id'] = $id;

            $db = $this->shift_pegawai_model->get_by_id($id);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }

            $this->load->view($this->class_name . '/form_edit', $data);
        }
    }

    public function filter_pegawai() {
        $this->load->model('lokasi_kerja_model');
        $this->load->model('unit_kerja_model');
        $this->load->model('jabatan_model');
        $this->load->model('pengguna_model');

        $data['cabang_source'] = base_url('pegawai/get_cabang');
        $data['jabatan_source'] = base_url('pegawai/get_jabatan');
        $data['lokasikerja_options'] = $this->pengguna_model->options_pengguna('--Semua--');
        $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Semua--');


        $data['pegawai_source'] = base_url('pegawai/search_pegawai'); 
        
        $title                       = 'Filter Tambah Pegawai';
        $data['form_action']         = $this->class_name . '/proses';
        $data['data_source']         = base_url($this->class_name . '/load_pegawai');
        $data['title']               = '<i class="icon-edit"></i> ' . $title;

        $this->load->view($this->class_name . '/filter', $data);
    }

    public function load_pegawai($page = 0) {
        $this->load->library("custom_table");
	
        $table = new stdClass();
        $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Area", 1, 1, "Unit Kerja", 1, 1, "Jabatan", 1, 1, "Status", 1, 1, '', 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'tanggal' => 'center', 'cb' => 'center');
        $table->id = "getdatatable";
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = $this->class_name . '_model->data_table_pegawai';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }


    public function cek_redudance() {
        $id = $this->input->post('id');
       
        $nik = $this->input->post('nik');
        
        $tanggal = $this->input->post('tanggal');
 
         $cond = array(
            'a.nik' => $nik,
            
        );
 
         if (!empty($tanggal)) {
            $cond['a.tanggal'] = $tanggal;
        }
 
        $data = $this->shift_pegawai_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
             //print_debug($row->predikat_id);
            if ($row->shift_id != $id) {
                $this->form_validation->set_message('cek_redudance', '%s sudah ada.');
                return FALSE;
            } else {
                return TRUE;
            }
        } else {
            return TRUE;
        }
    }


    public function proses_add() {
        if ($this->access_right->otoritas('add', true)) {
            $this->form_validation->set_rules('nama_shift', 'Nama Shift', 'required');
            $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
            $this->form_validation->set_rules('nik', 'Daftar Pegawai', 'callback_count_array');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $data = array(
                    'ref_shift_id' => $this->input->post('nama_shift'),
                    'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                    'nik' => $this->input->post('nik')
                );

                if ($this->shift_pegawai_model->create($data)) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        }
    }

    public function proses_edit() {
        if ($this->access_right->otoritas('edit', true)) {
            $this->form_validation->set_rules('nama_shift', 'Nama Shift', 'required');
            $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');

                $data = array(
                    'ref_shift_id' => $this->input->post('nama_shift'),
                    'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal'))
                );

                if ($this->shift_pegawai_model->update($data, $id)) {
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                }
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        }
    }

    public function delete($id) {
        if ($this->access_right->otoritas('delete', true)) {
            $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
            if ($this->shift_pegawai_model->delete($id)) {
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
            }
            echo json_encode($message);
        }
    }

    public function count_array($array) {
        if (is_array($array) && count($array) > 0) {
            return true;
        } else {
            $this->form_validation->set_message('count_array', '%s tidak boleh kosong.');
            return false;
        }
    }

    public function pdf() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->library("custom_table");
            $this->load->helper('hpdf');

            $pdf = new hpdf('A4-L');

            $pdf->judul('SHIFT PEGAWAI');

            $table = new stdClass();
            $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Unit Kerja", 1, 1, "Tanggal", 1, 1, "Shift", 1, 1);
            $table->header = $header;
            $table->align = array('nik' => 'center', 'tanggal' => 'center', 'nama_shift' => 'center');
            $table->style = "table";
            $table->numbering = false;
            $table->kolom = 7;

            $table->model = $this->class_name . '_model->data_table_report';
            $data = $this->custom_table->generate($table);

            $pdf->html($data['table']);
            $pdf->cetak();
        }
    }

    public function excel() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->helper('hexcel');

            $cell = new stdClass();
            $cell->judul = 'SHIFT PEGAWAI';
            $cell->kolom = 7;
            $cell->header[0] = array(
                'NPP' => array('width' => 14.17, 'colspan' => 3, 'rowspan' => 2),
                'Nama' => 33.5,
                'Jabatan' => 29.17,
                'Area' => 27.33,
                'Unit Kerja' => 34.5,
                'Tanggal' => 18.33,
                'Shift' => 14.33
            );
            // $cell->header[1] = array(
            //     'Lokasi Kerja 1' => 27.33,
            //     'Lokasi Kerja 2' => 27.33,
            //     'Lokasi Kerja 3' => 27.33,
            //     'Lokasi Kerja' => array('width' => 14.17, 'colspan' => 2, 'rowspan' => 1),
            //     'Unit Kerja' => 34.5,
            //     'Tanggal' => 18.33,
            //     'Shift' => 14.33
            // );

            // Set Content Table
            $cell->align = array('nik' => 'center', 'tanggal' => 'center', 'status' => 'center', 'action' => 'center');
            $cell->data = $this->shift_pegawai_model->data_table_report();
            $cell->message = 'Data tidak ditemukan';

            hexcel::generate_table($cell, 'shift_pegawai', 'Excel2007');
        }
    }

    public function search_pegawai() {
        $this->load->model('master_pegawai_model');

        $query = $this->input->get('query');

        $condition = array();
        $condition["LOWER(a.nik) || ' - ' || LOWER(a.nama)  LIKE " . " '%" . strtolower($query) . "%'"] = null;

        $data = array();
        $source = $this->master_pegawai_model->get_data($condition);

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

}

/* End of file referensi_shift.php */
/* Location: ./application/controllers/referensi_shift.php */